<?php

namespace App\Plugins\ShortcodesPack;

use App\Contracts\PluginInterface;
use App\Models\FileItem;

class Plugin implements PluginInterface
{
    public function slug(): string
    {
        return 'shortcodes-pack';
    }

    public function register(): void {}

    public function boot(): void
    {
        add_shortcode('callout', function (array $attrs, string $content): string {
            $type = strtolower($attrs['type'] ?? 'info');
            $styles = [
                'info' => ['border-blue-500 bg-blue-50/80 text-blue-900 dark:bg-blue-950/40 dark:text-blue-100', 'fa-solid fa-circle-info text-blue-500', 'Informasi'],
                'success' => ['border-emerald-500 bg-emerald-50/80 text-emerald-900 dark:bg-emerald-950/40 dark:text-emerald-100', 'fa-solid fa-circle-check text-emerald-500', 'Tips'],
                'warning' => ['border-amber-500 bg-amber-50/80 text-amber-900 dark:bg-amber-950/40 dark:text-amber-100', 'fa-solid fa-triangle-exclamation text-amber-500', 'Perhatian'],
                'danger' => ['border-rose-500 bg-rose-50/80 text-rose-900 dark:bg-rose-950/40 dark:text-rose-100', 'fa-solid fa-circle-exclamation text-rose-500', 'Peringatan'],
            ];
            [$classes, $icon, $defaultTitle] = $styles[$type] ?? $styles['info'];
            $title = e($attrs['title'] ?? $defaultTitle);

            return '<div class="not-prose my-6 rounded-xl border-l-4 p-4 '.$classes.'">'
                .'<div class="flex items-center gap-2 font-semibold text-sm mb-1"><i class="'.$icon.'"></i><span>'.$title.'</span></div>'
                .'<div class="text-sm leading-relaxed">'.$content.'</div>'
                .'</div>';
        });

        add_shortcode('youtube', function (array $attrs): string {
            $id = preg_replace('/[^a-zA-Z0-9_-]/', '', (string) ($attrs['id'] ?? ''));
            if ($id === '') {
                return '';
            }

            return '<div class="not-prose my-6 aspect-video w-full overflow-hidden rounded-xl border border-slate-200 dark:border-slate-800 shadow-sm">'
                .'<iframe class="h-full w-full" src="https://www.youtube-nocookie.com/embed/'.e($id).'" title="YouTube video" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen loading="lazy"></iframe>'
                .'</div>';
        });

        add_shortcode('gallery', function (array $attrs): string {
            $folderId = (int) ($attrs['folder'] ?? 0);
            $limit = min(24, max(1, (int) ($attrs['limit'] ?? 9)));
            $query = FileItem::where('file_type', 'image')->where('status', true);
            if ($folderId > 0) {
                $query->where('folder_id', $folderId);
            }
            $images = $query->latest('id_file')->limit($limit)->get();
            if ($images->isEmpty()) {
                return '<div class="not-prose my-4 rounded-lg border border-dashed border-slate-300 p-4 text-center text-sm text-slate-500">Galeri media kosong.</div>';
            }

            $cards = '';
            foreach ($images as $img) {
                $cards .= '<figure class="overflow-hidden rounded-xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900">'
                    .'<img src="'.e($img->url()).'" alt="'.e($img->alt_text ?: $img->file_title).'" class="h-44 w-full object-cover" loading="lazy">'
                    .'<figcaption class="px-3 py-2 text-xs text-slate-600 dark:text-slate-400 truncate">'.e($img->file_title).'</figcaption>'
                    .'</figure>';
            }

            return '<div class="not-prose my-6 grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4">'.$cards.'</div>';
        });

        add_shortcode('code', function (array $attrs, string $content): string {
            $lang = e(strtolower($attrs['lang'] ?? 'text'));
            $escaped = e(trim($content));

            return '<div class="not-prose my-6 overflow-hidden rounded-xl border border-slate-800 bg-slate-950 text-slate-100 shadow-sm">'
                .'<div class="flex items-center justify-between border-b border-slate-800 bg-slate-900 px-4 py-2 text-xs text-slate-400">'
                .'<span class="font-mono uppercase tracking-wider"><i class="fa-solid fa-terminal mr-1.5"></i>'.$lang.'</span>'
                .'<button type="button" onclick="window.lpCopyCode(this)" class="rounded px-2 py-0.5 text-xs hover:bg-slate-800 hover:text-white transition"><i class="fa-regular fa-copy mr-1"></i>Salin</button>'
                .'</div>'
                .'<pre class="overflow-x-auto p-4 text-sm leading-relaxed font-mono"><code>'.$escaped.'</code></pre>'
                .'</div>';
        });

        add_filter('filter_post_content', fn (string $content): string => do_shortcode($content), 8);
    }

    public function activate(): void {}

    public function deactivate(): void {}
}
