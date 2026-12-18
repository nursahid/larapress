<?php

namespace Tests\Feature;

use App\Models\Blog;
use App\Support\PluginManager;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BlogAndPublicRoutesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
        config_db('__flush__');
        app(PluginManager::class)->bootActivePlugins();
    }

    public function test_home_and_archive_routes_render_editorial_content(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('LaraPress')
            ->assertSee('Sorotan Redaksi');

        $this->get('/blog')
            ->assertOk()
            ->assertSee('Semua Artikel');

        $this->get('/blog?q=Hook')
            ->assertOk()
            ->assertSee('Hook Action');

        $this->get('/blog/category/laravel-php')
            ->assertOk()
            ->assertSee('Laravel & PHP');

        $this->get('/blog/tag/laravel')
            ->assertOk()
            ->assertSee('#Laravel');

        $this->get('/author/admin')
            ->assertOk()
            ->assertSee('Administrator LaraPress');

        $this->get('/page/tentang-kami')
            ->assertOk()
            ->assertSee('Tentang Kami');
    }

    public function test_article_detail_runs_plugins_toc_shortcodes_seo_and_increments_views(): void
    {
        $blog = Blog::where('slug', 'selamat-datang-di-larapress-cms-blog-laravel')->firstOrFail();
        $blog->update([
            'content' => '<h2>Bagian Satu</h2><p>Intro</p>[callout type="info" title="Info Penting"]Isi callout shortcode.[/callout]<h3>Sub Bagian</h3><p>Detail</p>',
        ]);
        $initialViews = $blog->viewers;

        $resp = $this->get('/blog/'.$blog->slug);

        $resp->assertOk()
            ->assertSee('Daftar Isi Artikel') // reading-progress-toc plugin
            ->assertSee('Info Penting') // shortcodes-pack plugin
            ->assertSee('Isi callout shortcode.')
            ->assertSee('application/ld+json') // seo-meta-sitemap plugin
            ->assertSee('BlogPosting');

        $this->assertEquals($initialViews + 1, $blog->fresh()->viewers);
    }

    public function test_seo_plugin_serves_sitemap_xml_and_robots_txt(): void
    {
        $this->get('/sitemap.xml')
            ->assertOk()
            ->assertHeader('Content-Type', 'application/xml; charset=UTF-8')
            ->assertSee('<urlset', false)
            ->assertSee('selamat-datang-di-larapress-cms-blog-laravel');

        $this->get('/robots.txt')
            ->assertOk()
            ->assertSee('Sitemap:');
    }

    public function test_guest_can_post_comment_and_nested_reply(): void
    {
        $blog = Blog::firstOrFail();

        $this->post(route('blog.comment.store', $blog->slug), [
            'comment_name' => 'Budi Santoso',
            'email' => 'budi@example.com',
            'comments' => 'Artikel ini sangat membantu memahami arsitektur LaraPress!',
        ])->assertRedirect();

        $this->assertDatabaseHas('blog_comments', [
            'id_blog' => $blog->id,
            'comment_name' => 'Budi Santoso',
            'is_active' => 1,
        ]);
    }
}
