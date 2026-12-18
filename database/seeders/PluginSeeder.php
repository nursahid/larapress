<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PluginSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        $plugins = [
            [
                'slug' => 'seo-meta-sitemap',
                'name' => 'SEO Meta & Sitemap XML',
                'description' => 'Menyuntikkan OpenGraph, Twitter Card, Schema.org Article JSON-LD pada hook head_meta dan menyediakan route /sitemap.xml otomatis.',
                'version' => '1.0.0',
                'author' => 'LaraPress Core',
                'author_url' => 'https://larapress.test',
                'entry_class' => 'App\\Plugins\\SeoMetaSitemap\\Plugin',
                'icon' => 'fa-solid fa-magnifying-glass-chart',
                'is_active' => true,
                'is_core' => true,
                'manifest_json' => json_encode([
                    'hooks' => ['head_meta', 'routes'],
                    'shortcodes' => [],
                ]),
                'options' => [
                    'enable_schema_article' => '1',
                    'enable_sitemap' => '1',
                ],
            ],
            [
                'slug' => 'reading-progress-toc',
                'name' => 'Reading Progress & Auto TOC',
                'description' => 'Menampilkan indikator progres baca di bagian atas serta Daftar Isi otomatis dari heading H2/H3 melalui hook filter_post_content.',
                'version' => '1.0.0',
                'author' => 'LaraPress Core',
                'author_url' => 'https://larapress.test',
                'entry_class' => 'App\\Plugins\\ReadingProgressToc\\Plugin',
                'icon' => 'fa-solid fa-list-ol',
                'is_active' => true,
                'is_core' => false,
                'manifest_json' => json_encode([
                    'hooks' => ['filter_post_content', 'footer_scripts'],
                    'shortcodes' => [],
                ]),
                'options' => [
                    'min_headings' => '2',
                    'bar_color' => '#2563eb',
                ],
            ],
            [
                'slug' => 'shortcodes-pack',
                'name' => 'Shortcodes Pack (WordPress-Style)',
                'description' => 'Mengaktifkan shortcode [callout], [youtube], [gallery], dan [code] di dalam isi artikel blog.',
                'version' => '1.0.0',
                'author' => 'LaraPress Core',
                'author_url' => 'https://larapress.test',
                'entry_class' => 'App\\Plugins\\ShortcodesPack\\Plugin',
                'icon' => 'fa-solid fa-brackets-curly',
                'is_active' => true,
                'is_core' => false,
                'manifest_json' => json_encode([
                    'hooks' => ['filter_post_content'],
                    'shortcodes' => ['callout', 'youtube', 'gallery', 'code'],
                ]),
                'options' => [
                    'highlight_theme' => 'github-dark',
                ],
            ],
            [
                'slug' => 'ai-writer-gemini',
                'name' => 'AI Blog Writer (Gemini)',
                'description' => 'Ekstensi penulis draf artikel dan metadata SEO berbasis Google Gemini AI (adaptasi AiBlogService dari website asal).',
                'version' => '1.0.0',
                'author' => 'LaraPress Core',
                'author_url' => 'https://larapress.test',
                'entry_class' => 'App\\Plugins\\AiWriterGemini\\Plugin',
                'icon' => 'fa-solid fa-wand-magic-sparkles',
                'is_active' => false,
                'is_core' => false,
                'manifest_json' => json_encode([
                    'hooks' => ['admin_blog_editor_toolbar', 'admin_routes'],
                    'shortcodes' => [],
                ]),
                'options' => [
                    'model' => 'gemini-2.5-flash',
                    'default_tone' => 'informatif-profesional',
                ],
            ],
        ];

        foreach ($plugins as $p) {
            $options = $p['options'];
            unset($p['options']);

            DB::table('plugins')->updateOrInsert(
                ['slug' => $p['slug']],
                array_merge($p, [
                    'requires_php' => '8.3',
                    'requires_larapress' => '1.0',
                    'activated_at' => $p['is_active'] ? $now : null,
                    'created_at' => $now,
                    'updated_at' => $now,
                ])
            );

            foreach ($options as $key => $val) {
                DB::table('plugin_options')->updateOrInsert(
                    ['plugin_slug' => $p['slug'], 'option_key' => $key],
                    ['option_value' => $val, 'autoload' => true, 'created_at' => $now, 'updated_at' => $now]
                );
            }
        }
    }
}
