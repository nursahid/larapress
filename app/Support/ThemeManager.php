<?php

namespace App\Support;

use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Str;
use RuntimeException;
use ZipArchive;

class ThemeManager
{
    public const DEFAULT_THEME = 'larapress-editorial';

    public function themesPath(?string $sub = null): string
    {
        $base = resource_path('views/Themes');

        return $sub ? $base.DIRECTORY_SEPARATOR.ltrim($sub, '/\\') : $base;
    }

    public function activeTheme(): string
    {
        $configured = (string) config_db('site_theme', env('LARAPRESS_THEME', self::DEFAULT_THEME));
        if ($configured !== '' && is_dir($this->themesPath($configured))) {
            return $configured;
        }

        return self::DEFAULT_THEME;
    }

    /** @return array<int, array<string, mixed>> */
    public function allThemes(): array
    {
        $base = $this->themesPath();
        if (! is_dir($base)) {
            return [];
        }

        $active = $this->activeTheme();
        $themes = [];

        foreach (File::directories($base) as $dir) {
            $slug = basename($dir);
            $metaFile = $dir.DIRECTORY_SEPARATOR.'theme.json';
            $meta = [];

            if (is_file($metaFile)) {
                $decoded = json_decode((string) file_get_contents($metaFile), true);
                if (is_array($decoded)) {
                    $meta = $decoded;
                }
            }

            $themes[] = [
                'slug' => $slug,
                'name' => $meta['name'] ?? Str::headline($slug),
                'description' => $meta['description'] ?? 'Tema editorial LaraPress.',
                'version' => $meta['version'] ?? '1.0.0',
                'author' => $meta['author'] ?? 'LaraPress Core',
                'mode' => $meta['mode'] ?? 'light',
                'accent' => $meta['accent'] ?? '#2563eb',
                'preview_bg' => $meta['preview_bg'] ?? '#fafafa',
                'preview_fg' => $meta['preview_fg'] ?? '#0f172a',
                'is_active' => $slug === $active,
                'is_core' => in_array($slug, ['larapress-editorial', 'midnight-ink', 'paper-minimal'], true),
                'has_screenshot' => is_file($dir.DIRECTORY_SEPARATOR.'screenshot.png') || is_file(public_path("themes/{$slug}/screenshot.png")),
            ];
        }

        usort($themes, fn ($a, $b) => ($b['is_active'] <=> $a['is_active']) ?: strcmp($a['name'], $b['name']));

        return $themes;
    }

    public function themePart(string $part): string
    {
        $active = $this->activeTheme();
        $candidate = "Themes.{$active}.partials.{$part}";
        if (View::exists($candidate)) {
            return $candidate;
        }

        $direct = "Themes.{$active}.{$part}";
        if (View::exists($direct)) {
            return $direct;
        }

        return 'Themes.'.self::DEFAULT_THEME.".partials.{$part}";
    }

    public function themeView(string $view): string
    {
        $active = $this->activeTheme();
        $candidate = "Themes.{$active}.{$view}";
        if (View::exists($candidate)) {
            return $candidate;
        }

        return 'Themes.'.self::DEFAULT_THEME.".{$view}";
    }

    /**
     * Safely extract a theme ZIP archive with path-traversal protection
     * and blocking of executable non-Blade PHP files.
     *
     * @return array{slug: string, meta: array<string, mixed>}
     */
    public function safeExtractThemeZip(string $zipPath, ?string $themesBaseDir = null): array
    {
        $baseDir = $themesBaseDir ?: $this->themesPath();
        $zip = new ZipArchive;
        if ($zip->open($zipPath) !== true) {
            throw new RuntimeException('Gagal membuka berkas ZIP tema.');
        }

        $themeJsonContent = null;
        $rootPrefix = null;
        $entries = [];

        try {
            for ($i = 0; $i < $zip->numFiles; $i++) {
                $name = str_replace('\\', '/', $zip->getNameIndex($i));

                // Block path traversal and absolute paths
                if (str_contains($name, '../') || str_starts_with($name, '/') || preg_match('/^[A-Za-z]:/', $name)) {
                    throw new RuntimeException("Path tidak aman terdeteksi dalam ZIP tema: {$name}");
                }

                // Skip macOS metadata
                if (str_starts_with($name, '__MACOSX/') || str_ends_with($name, '/.DS_Store')) {
                    continue;
                }

                // Block dangerous executable files (allow .blade.php only)
                if (! str_ends_with($name, '/')) {
                    $lower = strtolower($name);
                    $isBlade = str_ends_with($lower, '.blade.php');
                    if (! $isBlade && preg_match('/\.(php|phtml|phar|sh|exe|bat|cmd|js\.php)$/i', $lower)) {
                        throw new RuntimeException("Berkas PHP/eksekutabel non-Blade dilarang dalam tema: {$name}");
                    }
                }

                $entries[] = $name;

                if (basename($name) === 'theme.json' && substr_count(trim($name, '/'), '/') <= 1) {
                    $themeJsonContent = $zip->getFromIndex($i);
                    $dirName = dirname($name);
                    $rootPrefix = ($dirName === '.' || $dirName === '') ? '' : trim($dirName, '/').'/';
                }
            }

            if ($themeJsonContent === null) {
                throw new RuntimeException('Berkas theme.json wajib ada di dalam arsip tema.');
            }

            $meta = json_decode($themeJsonContent, true);
            if (! is_array($meta) || empty($meta['name'])) {
                throw new RuntimeException('Format theme.json tidak valid (field "name" wajib diisi).');
            }

            $slug = Str::slug((string) ($meta['slug'] ?? $meta['name']));
            if ($slug === '' || ! preg_match('/^[a-z0-9-]+$/', $slug)) {
                throw new RuntimeException('Slug tema tidak valid.');
            }

            $destDir = rtrim($baseDir, '/\\').DIRECTORY_SEPARATOR.$slug;
            File::ensureDirectoryExists($destDir);
            $realDest = realpath($destDir);

            foreach ($entries as $entryName) {
                $relative = $rootPrefix !== '' && str_starts_with($entryName, $rootPrefix)
                    ? substr($entryName, strlen($rootPrefix))
                    : $entryName;

                $relative = ltrim($relative, '/');
                if ($relative === '') {
                    continue;
                }

                $targetPath = $destDir.DIRECTORY_SEPARATOR.str_replace('/', DIRECTORY_SEPARATOR, $relative);

                if (str_ends_with($entryName, '/')) {
                    File::ensureDirectoryExists($targetPath);

                    continue;
                }

                File::ensureDirectoryExists(dirname($targetPath));
                $realParent = realpath(dirname($targetPath));
                if ($realParent === false || ! str_starts_with($realParent, (string) $realDest)) {
                    throw new RuntimeException("Target ekstraksi keluar dari direktori tema: {$relative}");
                }

                $stream = $zip->getStream($entryName);
                if ($stream === false) {
                    continue;
                }
                file_put_contents($targetPath, stream_get_contents($stream));
                fclose($stream);
            }

            return ['slug' => $slug, 'meta' => $meta];
        } finally {
            $zip->close();
        }
    }
}
