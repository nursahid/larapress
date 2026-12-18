<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class FileManagerSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();
        $adminId = DB::table('users')->where('username', 'admin')->value('id') ?: 1;

        $folders = [
            ['id' => 1, 'parent_id' => 0, 'name' => 'Media Artikel', 'slug' => 'media-artikel', 'path' => 'uploads/media'],
            ['id' => 2, 'parent_id' => 0, 'name' => 'Cover Blog', 'slug' => 'cover-blog', 'path' => 'uploads/blogs/features'],
            ['id' => 3, 'parent_id' => 0, 'name' => 'Lampiran Dokumen', 'slug' => 'lampiran-dokumen', 'path' => 'uploads/blogs/attachments'],
        ];

        foreach ($folders as $f) {
            DB::table('file_folders')->updateOrInsert(
                ['path' => $f['path']],
                array_merge($f, ['user_id' => $adminId, 'created_at' => $now, 'updated_at' => $now])
            );
        }

        $folderId = DB::table('file_folders')->where('path', 'uploads/blogs/features')->value('id') ?: 2;

        DB::table('files')->updateOrInsert(
            ['file_name' => 'default-editorial-cover.png'],
            [
                'folder_id' => $folderId,
                'user_id' => $adminId,
                'file_title' => 'Cover Default Artikel LaraPress',
                'file_original_name' => 'default-editorial-cover.png',
                'file_description' => 'Gambar sampul standar untuk artikel tanpa gambar khusus.',
                'file_type' => 'image',
                'mime_type' => 'image/png',
                'file_size' => 0,
                'file_path' => 'uploads/blogs/features',
                'file_width_height' => '1200x630',
                'disk' => 'public',
                'alt_text' => 'LaraPress Editorial Cover',
                'status' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ]
        );
    }
}
