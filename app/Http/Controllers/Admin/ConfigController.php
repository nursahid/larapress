<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ConfigCategory;
use App\Models\ConfigItem;
use App\Support\ThemeManager;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ConfigController extends Controller
{
    public function index(ThemeManager $themes): View
    {
        $categories = ConfigCategory::with('configs')->orderBy('category_order')->get();
        $availableThemes = $themes->allThemes();

        return view('admin.config.index', compact('categories', 'availableThemes'));
    }

    public function update(Request $request): RedirectResponse
    {
        $configs = $request->input('configs', []);

        if (is_array($configs)) {
            foreach ($configs as $name => $value) {
                ConfigItem::where('config_name', (string) $name)->update([
                    'config_value' => is_scalar($value) ? (string) $value : '',
                ]);
            }
        }

        config_db('__flush__');

        return back()->with('success', 'Pengaturan situs berhasil disimpan.');
    }
}
