<?php

namespace App\Support;

class HookManager
{
    /** @var array<string, array<int, array<int, callable>>> */
    protected array $actions = [];

    /** @var array<string, array<int, array<int, callable>>> */
    protected array $filters = [];

    public function addAction(string $hook, callable $callback, int $priority = 10): void
    {
        $this->actions[$hook][$priority][] = $callback;
    }

    public function doAction(string $hook, mixed ...$args): void
    {
        if (empty($this->actions[$hook])) {
            return;
        }

        ksort($this->actions[$hook]);

        foreach ($this->actions[$hook] as $callbacks) {
            foreach ($callbacks as $callback) {
                $callback(...$args);
            }
        }
    }

    public function renderAction(string $hook, mixed ...$args): string
    {
        if (empty($this->actions[$hook])) {
            return '';
        }

        ksort($this->actions[$hook]);
        $output = '';

        foreach ($this->actions[$hook] as $callbacks) {
            foreach ($callbacks as $callback) {
                ob_start();
                $result = $callback(...$args);
                $buffered = ob_get_clean();
                if (is_string($result) && $result !== '') {
                    $output .= $result;
                }
                if (is_string($buffered) && $buffered !== '') {
                    $output .= $buffered;
                }
            }
        }

        return $output;
    }

    public function addFilter(string $hook, callable $callback, int $priority = 10): void
    {
        $this->filters[$hook][$priority][] = $callback;
    }

    public function applyFilters(string $hook, mixed $value, mixed ...$args): mixed
    {
        if (empty($this->filters[$hook])) {
            return $value;
        }

        ksort($this->filters[$hook]);

        foreach ($this->filters[$hook] as $callbacks) {
            foreach ($callbacks as $callback) {
                $value = $callback($value, ...$args);
            }
        }

        return $value;
    }

    public function hasAction(string $hook): bool
    {
        return ! empty($this->actions[$hook]);
    }

    public function hasFilter(string $hook): bool
    {
        return ! empty($this->filters[$hook]);
    }

    public function clear(string $hook): void
    {
        unset($this->actions[$hook], $this->filters[$hook]);
    }
}
