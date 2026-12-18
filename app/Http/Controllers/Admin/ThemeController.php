<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\ThemeManager;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\View\View;
use Throwable;

class ThemeController extends Controller
{
    public function index(ThemeManager $themes): View
    {
        return view('admin.themes.index', [
            'themes' => $themes->allThemes(),
            'activeTheme' => $themes->activeTheme(),
        ]);
    }

    public function activate(Request $request, ThemeManager $themes): RedirectResponse
    {
        $slug = $request->validate(['slug' => ['required', 'string', 'regex:/^[a-z0-9-]+$/']])['slug'];

        if (! is_dir($themes->themesPath($slug))) {
            return back()->with('error', 'Tema tidak ditemukan.');
        }

        set_config_db('site_theme', $slug);

        return back()->with('success', "Tema \"{$slug}\" berhasil diaktifkan.");
    }

    public function upload(Request $request, ThemeManager $themes): RedirectResponse
    {
        $request->validate([
            'theme_zip' => ['required', 'file', 'mimes:zip', 'max:20480'],
        ]);

        try {
            $result = $themes->safeExtractThemeZip($request->file('theme_zip')->getRealPath());

            return back()->with('success', 'Tema "'.($result['meta']['name'] ?? $result['slug']).'" berhasil dipasang.');
        } catch (Throwable $e) {
            return back()->with('error', 'Gagal memasang tema: '.$e->getMessage());
        }
    }

    public function destroy(string $slug, ThemeManager $themes): RedirectResponse
    {
        if (in_array($slug, ['larapress-editorial', 'midnight-ink', 'paper-minimal'], true)) {
            return back()->with('error', 'Tema bawaan tidak dapat dihapus.');
        }

        if ($themes->activeTheme() === $slug) {
            return back()->with('error', 'Nonaktifkan tema ini terlebih dahulu sebelum menghapusnya.');
        }

        $dir = $themes->themesPath($slug);
        if (is_dir($dir)) {
            File::deleteDirectory($dir);
        }

        return back()->with('success', "Tema kustom \"{$slug}\" berhasil dihapus.");
    }
}
