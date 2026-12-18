<?php

namespace App\Support;

use App\Contracts\PluginInterface;
use App\Models\Plugin;
use App\Models\PluginOption;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Throwable;

class PluginManager
{
    /** @var array<string, PluginInterface> */
    protected array $loadedInstances = [];

    /** @var array<string, array<string, mixed>> */
    protected array $optionCache = [];

    public function pluginsPath(?string $sub = null): string
    {
        $base = base_path('plugins');

        return $sub ? $base.DIRECTORY_SEPARATOR.ltrim($sub, '/\\') : $base;
    }

    /**
     * Scan plugins/* /plugin.json and synchronize with database `plugins` table.
     */
    public function discover(): int
    {
        if (! Schema::hasTable('plugins')) {
            return 0;
        }

        $base = $this->pluginsPath();
        if (! is_dir($base)) {
            return 0;
        }

        $synced = 0;
        foreach (File::directories($base) as $dir) {
            $manifestPath = $dir.DIRECTORY_SEPARATOR.'plugin.json';
            if (! is_file($manifestPath)) {
                continue;
            }

            $manifest = json_decode((string) file_get_contents($manifestPath), true);
            if (! is_array($manifest) || empty($manifest['slug']) || empty($manifest['entry_class'])) {
                continue;
            }

            $plugin = Plugin::firstOrNew(['slug' => $manifest['slug']]);
            $plugin->name = $manifest['name'] ?? $manifest['slug'];
            $plugin->description = $manifest['description'] ?? null;
            $plugin->version = $manifest['version'] ?? '1.0.0';
            $plugin->author = $manifest['author'] ?? 'LaraPress Community';
            $plugin->author_url = $manifest['author_url'] ?? null;
            $plugin->entry_class = $manifest['entry_class'];
            $plugin->icon = $manifest['icon'] ?? 'fa-solid fa-plug';
            $plugin->requires_php = $manifest['requires_php'] ?? '8.3';
            $plugin->requires_larapress = $manifest['requires_larapress'] ?? '1.0';
            $plugin->manifest_json = $manifest;
            if (! $plugin->exists) {
                $plugin->is_active = false;
                $plugin->is_core = (bool) ($manifest['is_core'] ?? false);
            }
            $plugin->save();

            // Seed default options if provided in manifest
            if (! empty($manifest['default_options']) && is_array($manifest['default_options'])) {
                foreach ($manifest['default_options'] as $key => $val) {
                    PluginOption::firstOrCreate(
                        ['plugin_slug' => $plugin->slug, 'option_key' => $key],
                        ['option_value' => is_scalar($val) ? (string) $val : json_encode($val), 'autoload' => true]
                    );
                }
            }

            $synced++;
        }

        return $synced;
    }

    public function resolvePluginInstance(Plugin $plugin): ?PluginInterface
    {
        if (isset($this->loadedInstances[$plugin->slug])) {
            return $this->loadedInstances[$plugin->slug];
        }

        $pluginFile = $this->pluginsPath($plugin->slug.DIRECTORY_SEPARATOR.'Plugin.php');
        if (! is_file($pluginFile)) {
            return null;
        }

        require_once $pluginFile;

        $class = $plugin->entry_class;
        if (! class_exists($class)) {
            return null;
        }

        $instance = app()->make($class);
        if (! $instance instanceof PluginInterface) {
            return null;
        }

        $this->loadedInstances[$plugin->slug] = $instance;

        return $instance;
    }

    public function bootActivePlugins(): void
    {
        try {
            if (! Schema::hasTable('plugins')) {
                return;
            }
        } catch (Throwable) {
            return;
        }

        $activePlugins = Plugin::where('is_active', true)->orderBy('id')->get();

        foreach ($activePlugins as $plugin) {
            try {
                $instance = $this->resolvePluginInstance($plugin);
                if (! $instance) {
                    continue;
                }

                // Load plugin views if present
                $viewsDir = $this->pluginsPath($plugin->slug.DIRECTORY_SEPARATOR.'resources'.DIRECTORY_SEPARATOR.'views');
                if (is_dir($viewsDir)) {
                    app('view')->addNamespace('plugin-'.$plugin->slug, $viewsDir);
                }

                // Load plugin routes if present
                $routesFile = $this->pluginsPath($plugin->slug.DIRECTORY_SEPARATOR.'routes.php');
                if (is_file($routesFile)) {
                    require $routesFile;
                }

                $instance->register();
                $instance->boot();
            } catch (Throwable $e) {
                Log::error("Gagal memuat plugin [{$plugin->slug}]: {$e->getMessage()}");
            }
        }
    }

    public function activate(string $slug): Plugin
    {
        $plugin = Plugin::where('slug', $slug)->firstOrFail();
        $plugin->is_active = true;
        $plugin->activated_at = now();
        $plugin->save();

        if ($instance = $this->resolvePluginInstance($plugin)) {
            $instance->activate();
        }

        return $plugin;
    }

    public function deactivate(string $slug): Plugin
    {
        $plugin = Plugin::where('slug', $slug)->firstOrFail();
        $plugin->is_active = false;
        $plugin->save();

        if ($instance = $this->resolvePluginInstance($plugin)) {
            $instance->deactivate();
        }

        return $plugin;
    }

    public function getOption(string $slug, string $key, mixed $default = null): mixed
    {
        if (! isset($this->optionCache[$slug])) {
            try {
                if (! Schema::hasTable('plugin_options')) {
                    return $default;
                }
                $this->optionCache[$slug] = PluginOption::where('plugin_slug', $slug)
                    ->pluck('option_value', 'option_key')
                    ->toArray();
            } catch (Throwable) {
                return $default;
            }
        }

        return array_key_exists($key, $this->optionCache[$slug])
            ? $this->optionCache[$slug][$key]
            : $default;
    }

    public function setOption(string $slug, string $key, mixed $value): void
    {
        PluginOption::updateOrCreate(
            ['plugin_slug' => $slug, 'option_key' => $key],
            ['option_value' => is_scalar($value) || $value === null ? $value : json_encode($value), 'autoload' => true]
        );
        unset($this->optionCache[$slug]);
    }

    public function flushOptionCache(?string $slug = null): void
    {
        if ($slug === null) {
            $this->optionCache = [];
        } else {
            unset($this->optionCache[$slug]);
        }
    }
}
