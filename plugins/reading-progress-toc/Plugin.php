<?php

namespace App\Plugins\ReadingProgressToc;

use App\Contracts\PluginInterface;
use Illuminate\Support\Str;

class Plugin implements PluginInterface
{
    public function slug(): string
    {
        return 'reading-progress-toc';
    }

    public function register(): void {}

    public function boot(): void
    {
        add_filter('filter_post_content', function (string $content): string {
            $minHeadings = max(1, (int) plugin_option($this->slug(), 'min_headings', 2));
            $headings = [];
            $usedIds = [];

            $processed = preg_replace_callback('/<(h[23])([^>]*)>(.*?)<\/\1>/is', function (array $m) use (&$headings, &$usedIds) {
                $tag = strtolower($m[1]);
                $attrs = $m[2];
                $innerHtml = $m[3];
                $plain = trim(strip_tags($innerHtml));

                if ($plain === '') {
                    return $m[0];
                }

                if (preg_match('/id=["\']([^"\']+)["\']/i', $attrs, $idMatch)) {
                    $id = $idMatch[1];
                } else {
                    $baseId = Str::slug($plain) ?: 'bagian';
                    $id = $baseId;
                    $n = 2;
                    while (in_array($id, $usedIds, true)) {
                        $id = $baseId.'-'.$n++;
                    }
                    $attrs .= ' id="'.$id.'"';
                }
                $usedIds[] = $id;

                $headings[] = [
                    'level' => $tag === 'h3' ? 3 : 2,
                    'id' => $id,
                    'text' => $plain,
                ];

                return "<{$tag}{$attrs}>{$innerHtml}</{$tag}>";
            }, $content) ?? $content;

            if (count($headings) < $minHeadings) {
                return $processed;
            }

            $items = '';
            foreach ($headings as $h) {
                $indent = $h['level'] === 3 ? 'pl-4 text-xs opacity-85' : 'font-medium';
                $items .= '<li class="'.$indent.'"><a href="#'.e($h['id']).'" class="hover:underline flex items-center gap-2"><i class="fa-solid fa-angle-right text-[10px] opacity-60"></i><span>'.e($h['text']).'</span></a></li>';
            }

            $tocHtml = '<nav aria-label="Daftar Isi" class="lp-toc not-prose mb-8 rounded-xl border border-slate-200/80 bg-slate-50/80 dark:border-slate-800 dark:bg-slate-900/60 p-5">'
                .'<div class="flex items-center gap-2 text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400 mb-3">'
                .'<i class="fa-solid fa-list-ul"></i><span>Daftar Isi Artikel</span></div>'
                .'<ol class="space-y-1.5 text-sm">'.$items.'</ol></nav>';

            return $tocHtml.$processed;
        }, 15);

        add_action('footer_scripts', function (): string {
            $color = e((string) plugin_option($this->slug(), 'bar_color', '#2563eb'));

            return <<<HTML
<div id="lp-reading-progress" style="position:fixed;top:0;left:0;height:3px;width:0%;background:{$color};z-index:9999;transition:width 80ms linear;"></div>
<script>
(function(){
    const bar = document.getElementById('lp-reading-progress');
    if (!bar) return;
    window.addEventListener('scroll', function(){
        const h = document.documentElement;
        const max = h.scrollHeight - h.clientHeight;
        bar.style.width = max > 0 ? Math.min(100, (h.scrollTop / max) * 100) + '%' : '0%';
    }, { passive: true });
})();
</script>
HTML;
        }, 20);
    }

    public function activate(): void {}

    public function deactivate(): void {}
}
