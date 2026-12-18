<?php

namespace Tests\Feature;

use App\Models\FileFolder;
use App\Models\FileItem;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class FileManagerSecurityTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
        config_db('__flush__');
    }

    public function test_admin_can_create_folder_and_upload_valid_image(): void
    {
        Storage::fake('public');
        $admin = User::where('username', 'admin')->firstOrFail();
        $folder = FileFolder::firstOrFail();

        $this->actingAs($admin)
            ->post(route('admin.files.folders.store'), [
                'name' => 'Dokumentasi 2026',
                'parent_id' => $folder->id,
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('file_folders', ['slug' => 'dokumentasi-2026']);

        $png = UploadedFile::fake()->image('diagram.png', 640, 360);

        $this->actingAs($admin)
            ->post(route('admin.files.upload'), [
                'file' => $png,
                'folder_id' => $folder->id,
                'alt_text' => 'Diagram Arsitektur',
            ])
            ->assertRedirect();

        $item = FileItem::where('alt_text', 'Diagram Arsitektur')->first();
        $this->assertNotNull($item);
        $this->assertEquals('image', $item->file_type);
        Storage::disk('public')->assertExists($item->relativePath());

        // Picker JSON returns the uploaded image
        $this->actingAs($admin)
            ->getJson(route('admin.files.picker', ['type' => 'image']))
            ->assertOk()
            ->assertJsonFragment(['alt_text' => 'Diagram Arsitektur']);
    }

    public function test_file_manager_blocks_php_executable_uploads(): void
    {
        Storage::fake('public');
        $admin = User::where('username', 'admin')->firstOrFail();
        $folder = FileFolder::firstOrFail();

        $malicious = UploadedFile::fake()->createWithContent('shell.php', '<?php system($_GET["c"]); ?>');

        $resp = $this->actingAs($admin)
            ->postJson(route('admin.files.upload'), [
                'file' => $malicious,
                'folder_id' => $folder->id,
            ]);

        $resp->assertStatus(422)->assertJson(['ok' => false]);
        $this->assertDatabaseMissing('files', ['file_original_name' => 'shell.php']);
    }

    public function test_sync_unregistered_files_indexes_disk_files(): void
    {
        Storage::fake('public');
        $admin = User::where('username', 'admin')->firstOrFail();
        $folder = FileFolder::where('path', 'uploads/media')->firstOrFail();

        Storage::disk('public')->put('uploads/media/manual-ftp-note.txt', 'Uploaded via FTP');

        $this->actingAs($admin)
            ->post(route('admin.files.sync'))
            ->assertRedirect();

        $this->assertDatabaseHas('files', [
            'file_name' => 'manual-ftp-note.txt',
            'file_path' => 'uploads/media',
            'file_type' => 'document',
        ]);
    }
}
