<?php

namespace App\Support;

class ShortcodeParser
{
    /** @var array<string, callable> */
    protected array $shortcodes = [];

    public function addShortcode(string $tag, callable $callback): void
    {
        $this->shortcodes[strtolower($tag)] = $callback;
    }

    public function hasShortcode(string $tag): bool
    {
        return isset($this->shortcodes[strtolower($tag)]);
    }

    /** @return array<int, string> */
    public function registeredTags(): array
    {
        return array_keys($this->shortcodes);
    }

    public function parse(string $content): string
    {
        if (empty($this->shortcodes) || ! str_contains($content, '[')) {
            return $content;
        }

        $tagNames = implode('|', array_map(fn ($t) => preg_quote($t, '/'), array_keys($this->shortcodes)));

        // Enclosing shortcodes: [tag attr="val"]inner[/tag]
        $enclosingPattern = '/\[('.$tagNames.')(?:\s+([^\]]*))?\](.*?)\[\/\1\]/is';
        $content = preg_replace_callback($enclosingPattern, function (array $matches) {
            $tag = strtolower($matches[1]);
            $attrs = $this->parseAttributes($matches[2] ?? '');
            $inner = $matches[3] ?? '';

            return (string) ($this->shortcodes[$tag])($attrs, $inner, $tag);
        }, $content) ?? $content;

        // Self-closing shortcodes: [tag attr="val"] or [tag attr="val" /]
        $selfClosingPattern = '/\[('.$tagNames.')(?:\s+([^\]]*))?\s*\/?\]/i';
        $content = preg_replace_callback($selfClosingPattern, function (array $matches) {
            $tag = strtolower($matches[1]);
            $attrs = $this->parseAttributes($matches[2] ?? '');

            return (string) ($this->shortcodes[$tag])($attrs, '', $tag);
        }, $content) ?? $content;

        return $content;
    }

    /** @return array<string, string> */
    protected function parseAttributes(string $text): array
    {
        $attrs = [];
        $text = trim($text);
        if ($text === '') {
            return $attrs;
        }

        if (preg_match_all('/([\w-]+)\s*=\s*(?:"([^"]*)"|\'([^\']*)\'|([^\s"\']+))/', $text, $matches, PREG_SET_ORDER)) {
            foreach ($matches as $m) {
                $key = strtolower($m[1]);
                $val = $m[2] !== '' ? $m[2] : ($m[3] !== '' ? $m[3] : ($m[4] ?? ''));
                $attrs[$key] = $val;
            }
        }

        return $attrs;
    }
}
