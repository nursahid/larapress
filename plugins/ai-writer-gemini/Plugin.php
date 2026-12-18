<?php

namespace App\Plugins\AiWriterGemini;

use App\Contracts\PluginInterface;

class Plugin implements PluginInterface
{
    public function slug(): string
    {
        return 'ai-writer-gemini';
    }

    public function register(): void {}

    public function boot(): void
    {
        add_action('admin_blog_editor_toolbar', function (): string {
            $endpoint = e(route('plugin.ai-writer.generate'));

            return '<button type="button" onclick="window.lpOpenAiWriter(\''.$endpoint.'\')" class="inline-flex items-center gap-1.5 rounded-lg bg-violet-600 px-3 py-1.5 text-xs font-semibold text-white hover:bg-violet-700 transition shadow-sm">'
                .'<i class="fa-solid fa-wand-magic-sparkles"></i><span>AI Writer (Gemini)</span></button>';
        }, 10);
    }

    public function activate(): void {}

    public function deactivate(): void {}
}
