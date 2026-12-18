<?php

namespace App\Contracts;

interface PluginInterface
{
    public function slug(): string;

    public function register(): void;

    public function boot(): void;

    public function activate(): void;

    public function deactivate(): void;
}
