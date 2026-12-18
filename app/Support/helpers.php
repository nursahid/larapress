<?php

use App\Models\ConfigItem;
use App\Models\MenuGroup;
use App\Support\HookManager;
use App\Support\PluginManager;
use App\Support\ShortcodeParser;
use App\Support\ThemeManager;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Schema;

if (! function_exists('config_db')) {
    function config_db(string $key, mixed $default = null): mixed
    {
        static $cache = null;

        if ($cache === null) {
            try {
                if (! Schema::hasTable('config')) {
                    return $default;
                }
                $cache = ConfigItem::pluck('config_value', 'config_name')->toArray();
            } catch (Throwable) {
                return $default;
            }
        }

        if ($key === '__flush__') {
            $cache = null;

            return null;
        }

        return array_key_exists($key, $cache) && $cache[$key] !== null && $cache[$key] !== ''
            ? $cache[$key]
            : $default;
    }
}

if (! function_exists('set_config_db')) {
    function set_config_db(string $key, mixed $value): void
    {
        ConfigItem::updateOrCreate(
            ['config_name' => $key],
            ['config_value' => is_scalar($value) || $value === null ? (string) $value : json_encode($value)]
        );
        config_db('__flush__');
    }
}

if (! function_exists('active_theme')) {
    function active_theme(): string
    {
        return app(ThemeManager::class)->activeTheme();
    }
}

if (! function_exists('theme_part')) {
    function theme_part(string $part): string
    {
        return app(ThemeManager::class)->themePart($part);
    }
}

if (! function_exists('theme_view')) {
    function theme_view(string $view): string
    {
        return app(ThemeManager::class)->themeView($view);
    }
}

if (! function_exists('safe_extract_theme_zip')) {
    function safe_extract_theme_zip(string $zipPath, ?string $targetDir = null): array
    {
        return app(ThemeManager::class)->safeExtractThemeZip($zipPath, $targetDir);
    }
}

if (! function_exists('hooks')) {
    function hooks(): HookManager
    {
        return app(HookManager::class);
    }
}

if (! function_exists('add_action')) {
    function add_action(string $hook, callable $callback, int $priority = 10): void
    {
        hooks()->addAction($hook, $callback, $priority);
    }
}

if (! function_exists('do_action')) {
    function do_action(string $hook, mixed ...$args): void
    {
        hooks()->doAction($hook, ...$args);
    }
}

if (! function_exists('render_action')) {
    function render_action(string $hook, mixed ...$args): string
    {
        return hooks()->renderAction($hook, ...$args);
    }
}

if (! function_exists('add_filter')) {
    function add_filter(string $hook, callable $callback, int $priority = 10): void
    {
        hooks()->addFilter($hook, $callback, $priority);
    }
}

if (! function_exists('apply_filters')) {
    function apply_filters(string $hook, mixed $value, mixed ...$args): mixed
    {
        return hooks()->applyFilters($hook, $value, ...$args);
    }
}

if (! function_exists('add_shortcode')) {
    function add_shortcode(string $tag, callable $callback): void
    {
        app(ShortcodeParser::class)->addShortcode($tag, $callback);
    }
}

if (! function_exists('do_shortcode')) {
    function do_shortcode(string $content): string
    {
        return app(ShortcodeParser::class)->parse($content);
    }
}

if (! function_exists('plugin_option')) {
    function plugin_option(string $slug, string $key, mixed $default = null): mixed
    {
        return app(PluginManager::class)->getOption($slug, $key, $default);
    }
}

if (! function_exists('set_plugin_option')) {
    function set_plugin_option(string $slug, string $key, mixed $value): void
    {
        app(PluginManager::class)->setOption($slug, $key, $value);
    }
}

if (! function_exists('menu_items')) {
    function menu_items(string $groupSlug): Collection
    {
        try {
            if (! Schema::hasTable('menu_group') || ! Schema::hasTable('menu')) {
                return collect();
            }

            $group = MenuGroup::where('slug', $groupSlug)->first();
            if (! $group) {
                return collect();
            }

            return $group->menus()
                ->where('parent_id', 0)
                ->where('is_active', true)
                ->with('children')
                ->orderBy('position')
                ->get();
        } catch (Throwable) {
            return collect();
        }
    }
}
