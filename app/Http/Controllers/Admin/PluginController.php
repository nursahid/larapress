<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Plugin;
use App\Support\PluginManager;
use App\Support\SafePluginZipExtractor;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\View\View;
use Throwable;

class PluginController extends Controller
{
    public function index(PluginManager $manager): View
    {
        $manager->discover();
        $plugins = Plugin::with('options')->orderByDesc('is_active')->orderBy('name')->get();

        return view('admin.plugins.index', compact('plugins'));
    }

    public function discover(PluginManager $manager): RedirectResponse
    {
        $count = $manager->discover();

        return back()->with('success', "Pemindaian selesai: {$count} plugin tersinkronisasi dari direktori plugins/.");
    }

    public function toggle(string $slug, PluginManager $manager): RedirectResponse
    {
        $plugin = Plugin::where('slug', $slug)->firstOrFail();

        if ($plugin->is_active) {
            $manager->deactivate($slug);

            return back()->with('success', "Plugin \"{$plugin->name}\" berhasil dinonaktifkan.");
        }

        $manager->activate($slug);

        return back()->with('success', "Plugin \"{$plugin->name}\" berhasil diaktifkan.");
    }

    public function upload(Request $request, SafePluginZipExtractor $extractor, PluginManager $manager): RedirectResponse
    {
        $request->validate([
            'plugin_zip' => ['required', 'file', 'mimes:zip', 'max:20480'],
        ]);

        try {
            $result = $extractor->extract($request->file('plugin_zip')->getRealPath());
            $manager->discover();

            return back()->with('success', 'Plugin "'.($result['manifest']['name'] ?? $result['slug']).'" berhasil diunggah dan siap diaktifkan.');
        } catch (Throwable $e) {
            return back()->with('error', 'Gagal memasang plugin: '.$e->getMessage());
        }
    }

    public function updateOptions(Request $request, string $slug, PluginManager $manager): RedirectResponse
    {
        $plugin = Plugin::where('slug', $slug)->firstOrFail();
        $options = $request->input('options', []);

        if (is_array($options)) {
            foreach ($options as $key => $val) {
                $manager->setOption($plugin->slug, (string) $key, is_scalar($val) ? (string) $val : '');
            }
        }

        return back()->with('success', "Pengaturan plugin \"{$plugin->name}\" berhasil disimpan.");
    }

    public function destroy(string $slug, PluginManager $manager): RedirectResponse
    {
        $plugin = Plugin::where('slug', $slug)->firstOrFail();
        if ($plugin->is_core) {
            return back()->with('error', 'Plugin inti LaraPress tidak dapat dihapus.');
        }

        if ($plugin->is_active) {
            $manager->deactivate($slug);
        }

        $dir = $manager->pluginsPath($slug);
        if (is_dir($dir)) {
            File::deleteDirectory($dir);
        }

        $plugin->delete();

        return back()->with('success', "Plugin \"{$plugin->name}\" telah dihapus.");
    }
}
