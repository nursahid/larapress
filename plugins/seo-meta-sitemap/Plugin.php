<?php

namespace App\Plugins\SeoMetaSitemap;

use App\Contracts\PluginInterface;
use App\Models\Blog;

class Plugin implements PluginInterface
{
    public function slug(): string
    {
        return 'seo-meta-sitemap';
    }

    public function register(): void {}

    public function boot(): void
    {
        add_action('head_meta', function (?Blog $blog = null, array $meta = []): string {
            $siteName = e((string) config_db('site_name', 'LaraPress'));
            $title = e($blog ? $blog->title : ($meta['title'] ?? $siteName));
            $description = e($blog ? ($blog->description ?: $blog->excerpt(160)) : ($meta['description'] ?? (string) config_db('site_description', '')));
            $url = e(url()->current());
            $image = e($blog ? $blog->coverUrl() : asset('storage/uploads/blogs/features/default-editorial-cover.png'));
            $type = $blog ? 'article' : 'website';

            $html = implode("\n    ", [
                "<meta property=\"og:site_name\" content=\"{$siteName}\">",
                "<meta property=\"og:type\" content=\"{$type}\">",
                "<meta property=\"og:title\" content=\"{$title}\">",
                "<meta property=\"og:description\" content=\"{$description}\">",
                "<meta property=\"og:url\" content=\"{$url}\">",
                "<meta property=\"og:image\" content=\"{$image}\">",
                '<meta name="twitter:card" content="summary_large_image">',
                "<meta name=\"twitter:title\" content=\"{$title}\">",
                "<meta name=\"twitter:description\" content=\"{$description}\">",
                "<meta name=\"twitter:image\" content=\"{$image}\">",
            ]);

            if ($blog && plugin_option($this->slug(), 'enable_schema_article', '1') === '1') {
                $schema = [
                    '@context' => 'https://schema.org',
                    '@type' => 'BlogPosting',
                    'headline' => $blog->title,
                    'description' => $blog->description ?: $blog->excerpt(160),
                    'image' => $blog->coverUrl(),
                    'url' => url('/blog/'.$blog->slug),
                    'datePublished' => optional($blog->published_at ?? $blog->created_at)->toIso8601String(),
                    'dateModified' => optional($blog->updated_at)->toIso8601String(),
                    'author' => [
                        '@type' => 'Person',
                        'name' => $blog->user?->fullname ?: $blog->author,
                    ],
                    'publisher' => [
                        '@type' => 'Organization',
                        'name' => (string) config_db('site_name', 'LaraPress'),
                    ],
                ];
                $json = json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
                $html .= "\n    <script type=\"application/ld+json\">{$json}</script>";
            }

            return $html;
        }, 5);
    }

    public function activate(): void {}

    public function deactivate(): void {}
}
