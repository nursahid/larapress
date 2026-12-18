<?php

namespace Tests\Feature;

use App\Models\Blog;
use App\Models\BlogCategory;
use App\Models\BlogComment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminBlogAndCommentModerationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
        config_db('__flush__');
    }

    public function test_guest_is_redirected_and_subscriber_is_forbidden_from_admin(): void
    {
        $this->get('/admin')->assertRedirect(route('login'));

        $subscriber = User::create([
            'fullname' => 'Pembaca Biasa',
            'username' => 'pembaca1',
            'email' => 'pembaca@example.com',
            'password' => 'Secret123!',
            'role' => 'subscriber',
            'active' => true,
        ]);

        $this->actingAs($subscriber)->get('/admin')->assertForbidden();
    }

    public function test_admin_can_crud_blog_and_trigger_blog_published_hook(): void
    {
        $admin = User::where('username', 'admin')->firstOrFail();
        $category = BlogCategory::firstOrFail();

        $hookTriggered = false;
        add_action('blog_published', function (Blog $b) use (&$hookTriggered) {
            if ($b->title === 'Artikel Pengujian Baru') {
                $hookTriggered = true;
            }
        });

        $this->actingAs($admin)
            ->post(route('admin.blogs.store'), [
                'title' => 'Artikel Pengujian Baru',
                'content' => '<h2>Pendahuluan</h2><p>Konten artikel pengujian lengkap.</p>',
                'status' => 'publish',
                'visibility' => 1,
                'difficulty_level' => 'intermediate',
                'category_ids' => [$category->category_id],
                'new_tags' => 'Testing,PHPUnit',
            ])
            ->assertRedirect(route('admin.blogs.index'));

        $this->assertTrue($hookTriggered);
        $blog = Blog::where('slug', 'artikel-pengujian-baru')->firstOrFail();
        $this->assertEquals('publish', $blog->status);
        $this->assertTrue($blog->categories->contains('category_id', $category->category_id));

        // Update
        $this->actingAs($admin)
            ->put(route('admin.blogs.update', $blog), [
                'title' => 'Artikel Pengujian Diperbarui',
                'content' => '<p>Konten diperbarui.</p>',
                'status' => 'draft',
                'visibility' => 1,
            ])
            ->assertRedirect(route('admin.blogs.index'));

        $this->assertEquals('draft', $blog->fresh()->status);

        // Soft delete
        $this->actingAs($admin)->delete(route('admin.blogs.destroy', $blog))->assertRedirect();
        $this->assertSoftDeleted('blogs', ['id' => $blog->id]);
    }

    public function test_admin_can_moderate_comments_and_manage_site_config(): void
    {
        $admin = User::where('username', 'admin')->firstOrFail();
        $comment = BlogComment::firstOrFail();
        $initial = $comment->is_active;

        $this->actingAs($admin)
            ->patch(route('admin.comments.toggle', $comment))
            ->assertRedirect();

        $this->assertEquals(! $initial, $comment->fresh()->is_active);

        $this->actingAs($admin)
            ->put(route('admin.config.update'), [
                'configs' => [
                    'site_name' => 'LaraPress Pro',
                    'posts_per_page' => '12',
                ],
            ])
            ->assertRedirect();

        $this->assertEquals('LaraPress Pro', config_db('site_name'));
    }

    public function test_all_admin_and_auth_pages_render_without_errors(): void
    {
        $this->get(route('login'))->assertOk();
        $this->get(route('register'))->assertOk();

        $admin = User::where('username', 'admin')->firstOrFail();

        $adminRoutes = [
            'admin.dashboard',
            'admin.blogs.index',
            'admin.blogs.create',
            'admin.taxonomy.index',
            'admin.comments.index',
            'admin.files.index',
            'admin.themes.index',
            'admin.plugins.index',
            'admin.menus.index',
            'admin.pages.index',
            'admin.pages.create',
            'admin.users.index',
            'admin.config.index',
            'profile',
        ];

        foreach ($adminRoutes as $routeName) {
            $this->actingAs($admin)
                ->get(route($routeName))
                ->assertOk();
        }
    }
}
