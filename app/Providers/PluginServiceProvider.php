<?php

namespace App\Providers;

use App\Support\HookManager;
use App\Support\PluginManager;
use App\Support\SafePluginZipExtractor;
use App\Support\ShortcodeParser;
use App\Support\ThemeManager;
use Illuminate\Support\ServiceProvider;

class PluginServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(HookManager::class, fn () => new HookManager);
        $this->app->singleton(ShortcodeParser::class, fn () => new ShortcodeParser);
        $this->app->singleton(ThemeManager::class, fn () => new ThemeManager);
        $this->app->singleton(SafePluginZipExtractor::class, fn () => new SafePluginZipExtractor);
        $this->app->singleton(PluginManager::class, fn () => new PluginManager);
    }

    public function boot(): void
    {
        $this->app->make(PluginManager::class)->bootActivePlugins();
    }
}
