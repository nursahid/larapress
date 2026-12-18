<?php

namespace App\Support;

use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use RuntimeException;
use ZipArchive;

class SafePluginZipExtractor
{
    /**
     * Safely extract a plugin ZIP archive after validating plugin.json & path safety.
     *
     * @return array{slug: string, manifest: array<string, mixed>}
     */
    public function extract(string $zipPath, ?string $pluginsBaseDir = null): array
    {
        $baseDir = $pluginsBaseDir ?: base_path('plugins');
        $zip = new ZipArchive;

        if ($zip->open($zipPath) !== true) {
            throw new RuntimeException('Gagal membuka berkas ZIP plugin.');
        }

        $manifestContent = null;
        $rootPrefix = '';
        $entries = [];

        try {
            for ($i = 0; $i < $zip->numFiles; $i++) {
                $name = str_replace('\\', '/', $zip->getNameIndex($i));

                if (str_contains($name, '../') || str_starts_with($name, '/') || preg_match('/^[A-Za-z]:/', $name)) {
                    throw new RuntimeException("Path tidak aman terdeteksi dalam ZIP plugin: {$name}");
                }

                if (str_starts_with($name, '__MACOSX/') || str_ends_with($name, '/.DS_Store')) {
                    continue;
                }

                if (! str_ends_with($name, '/') && preg_match('/\.(phar|sh|exe|bat|cmd|dll|so)$/i', strtolower($name))) {
                    throw new RuntimeException("Ekstensi berkas berbahaya dilarang dalam plugin: {$name}");
                }

                $entries[] = $name;

                if (basename($name) === 'plugin.json' && substr_count(trim($name, '/'), '/') <= 1) {
                    $manifestContent = $zip->getFromIndex($i);
                    $dirName = dirname($name);
                    $rootPrefix = ($dirName === '.' || $dirName === '') ? '' : trim($dirName, '/').'/';
                }
            }

            if ($manifestContent === null) {
                throw new RuntimeException('Berkas plugin.json wajib ada di dalam arsip plugin.');
            }

            $manifest = json_decode($manifestContent, true);
            if (! is_array($manifest) || empty($manifest['name']) || empty($manifest['entry_class'])) {
                throw new RuntimeException('Format plugin.json tidak valid (field "name" dan "entry_class" wajib ada).');
            }

            $slug = Str::slug((string) ($manifest['slug'] ?? $manifest['name']));
            if ($slug === '' || ! preg_match('/^[a-z0-9-]+$/', $slug)) {
                throw new RuntimeException('Slug plugin tidak valid.');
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
                    throw new RuntimeException("Target ekstraksi keluar dari direktori plugin: {$relative}");
                }

                $stream = $zip->getStream($entryName);
                if ($stream === false) {
                    continue;
                }
                file_put_contents($targetPath, stream_get_contents($stream));
                fclose($stream);
            }

            return ['slug' => $slug, 'manifest' => $manifest];
        } finally {
            $zip->close();
        }
    }
}
