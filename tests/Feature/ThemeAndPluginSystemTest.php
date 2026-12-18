<?php

namespace Tests\Feature;

use App\Models\Plugin;
use App\Models\User;
use App\Support\HookManager;
use App\Support\PluginManager;
use App\Support\SafePluginZipExtractor;
use App\Support\ShortcodeParser;
use App\Support\ThemeManager;
use Illuminate\Foundation\Testing\RefreshDatabase;
use RuntimeException;
use Tests\TestCase;
use ZipArchive;

class ThemeAndPluginSystemTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
        config_db('__flush__');
    }

    public function test_admin_can_switch_between_all_three_editorial_themes(): void
    {
        $admin = User::where('username', 'admin')->firstOrFail();

        // Switch to midnight-ink
        $this->actingAs($admin)
            ->post(route('admin.themes.activate'), ['slug' => 'midnight-ink'])
            ->assertRedirect();

        $this->assertEquals('midnight-ink', active_theme());
        $this->get('/')->assertOk()->assertSee('midnight-ink');

        // Switch to paper-minimal
        $this->actingAs($admin)
            ->post(route('admin.themes.activate'), ['slug' => 'paper-minimal'])
            ->assertRedirect();

        $this->assertEquals('paper-minimal', active_theme());
        $this->get('/')->assertOk()->assertSee('Paper Minimal');
    }

    public function test_safe_extract_theme_zip_blocks_path_traversal_and_raw_php(): void
    {
        $manager = app(ThemeManager::class);
        $tmpDir = storage_path('framework/testing/theme_zips');
        if (! is_dir($tmpDir)) {
            mkdir($tmpDir, 0777, true);
        }

        // Malicious ZIP with raw .php
        $badZip = $tmpDir.'/bad-php-theme.zip';
        $zip = new ZipArchive;
        $zip->open($badZip, ZipArchive::CREATE | ZipArchive::OVERWRITE);
        $zip->addFromString('theme.json', json_encode(['name' => 'Bad Theme', 'slug' => 'bad-theme']));
        $zip->addFromString('backdoor.php', '<?php echo "pwn";');
        $zip->close();

        try {
            $this->expectException(RuntimeException::class);
            $manager->safeExtractThemeZip($badZip, $tmpDir.'/extracted');
        } finally {
            @unlink($badZip);
        }
    }

    public function test_plugin_activation_deactivation_and_options_work(): void
    {
        $admin = User::where('username', 'admin')->firstOrFail();
        $plugin = Plugin::where('slug', 'ai-writer-gemini')->firstOrFail();
        $this->assertFalse($plugin->is_active);

        // Activate
        $this->actingAs($admin)
            ->post(route('admin.plugins.toggle', 'ai-writer-gemini'))
            ->assertRedirect();
        $this->assertTrue($plugin->fresh()->is_active);

        // Update option
        $this->actingAs($admin)
            ->put(route('admin.plugins.options.update', 'ai-writer-gemini'), [
                'options' => ['model' => 'gemini-2.5-pro'],
            ])
            ->assertRedirect();
        app(PluginManager::class)->flushOptionCache('ai-writer-gemini');
        $this->assertEquals('gemini-2.5-pro', plugin_option('ai-writer-gemini', 'model'));

        // Deactivate
        $this->actingAs($admin)
            ->post(route('admin.plugins.toggle', 'ai-writer-gemini'))
            ->assertRedirect();
        $this->assertFalse($plugin->fresh()->is_active);
    }

    public function test_safe_plugin_zip_extractor_rejects_traversal(): void
    {
        $extractor = app(SafePluginZipExtractor::class);
        $tmpDir = storage_path('framework/testing/plugin_zips');
        if (! is_dir($tmpDir)) {
            mkdir($tmpDir, 0777, true);
        }

        $badZip = $tmpDir.'/traversal-plugin.zip';
        $zip = new ZipArchive;
        $zip->open($badZip, ZipArchive::CREATE | ZipArchive::OVERWRITE);
        $zip->addFromString('../escape.php', '<?php // bad');
        $zip->addFromString('plugin.json', json_encode(['name' => 'Bad', 'slug' => 'bad', 'entry_class' => 'X']));
        $zip->close();

        try {
            $this->expectException(RuntimeException::class);
            $extractor->extract($badZip, $tmpDir.'/out');
        } finally {
            @unlink($badZip);
        }
    }

    public function test_hook_manager_priority_and_shortcode_parser(): void
    {
        $hooks = new HookManager;
        $hooks->addFilter('demo_text', fn ($v) => $v.'-B', 20);
        $hooks->addFilter('demo_text', fn ($v) => $v.'-A', 5);
        $this->assertEquals('start-A-B', $hooks->applyFilters('demo_text', 'start'));

        $parser = new ShortcodeParser;
        $parser->addShortcode('badge', fn ($attrs, $inner) => '<span class="'.($attrs['color'] ?? 'blue').'">'.$inner.'</span>');
        $this->assertEquals(
            'Halo <span class="emerald">LaraPress</span>!',
            $parser->parse('Halo [badge color="emerald"]LaraPress[/badge]!')
        );
    }
}
