<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ConfigAndMenuSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        $categories = [
            1 => ['category_name' => 'Umum & Identitas Situs', 'category_order' => 1],
            2 => ['category_name' => 'Tema & Tampilan Editorial', 'category_order' => 2],
            3 => ['category_name' => 'Blog, SEO & Komentar', 'category_order' => 3],
            4 => ['category_name' => 'Integrasi & AI Writer', 'category_order' => 4],
        ];

        foreach ($categories as $id => $cat) {
            DB::table('config_category')->updateOrInsert(
                ['id' => $id],
                array_merge($cat, ['created_at' => $now, 'updated_at' => $now])
            );
        }

        $configs = [
            ['config_name' => 'site_name', 'config_value' => 'LaraPress', 'config_category' => 1, 'config_core' => true, 'jenis' => 'input', 'config_order' => 1, 'config_description' => 'Nama Website Blog'],
            ['config_name' => 'site_tagline', 'config_value' => 'Publikasi Teknologi, Tutorial & Catatan Kode Modern', 'config_category' => 1, 'config_core' => true, 'jenis' => 'input', 'config_order' => 2, 'config_description' => 'Tagline Utama Website'],
            ['config_name' => 'site_description', 'config_value' => 'Platform blog modern berbasis Laravel dengan desain editorial baru, File Manager terpusat, dan arsitektur Plugins ala WordPress.', 'config_category' => 1, 'config_core' => true, 'jenis' => 'textarea', 'config_order' => 3, 'config_description' => 'Deskripsi Meta SEO Default'],
            ['config_name' => 'site_theme', 'config_value' => 'larapress-editorial', 'config_category' => 2, 'config_core' => true, 'jenis' => 'select', 'config_order' => 10, 'config_description' => 'Tema Frontpage Aktif'],
            ['config_name' => 'posts_per_page', 'config_value' => '9', 'config_category' => 3, 'config_core' => false, 'jenis' => 'number', 'config_order' => 20, 'config_description' => 'Jumlah Artikel per Halaman'],
            ['config_name' => 'allow_comments', 'config_value' => '1', 'config_category' => 3, 'config_core' => false, 'jenis' => 'boolean', 'config_order' => 21, 'config_description' => 'Aktifkan Komentar Artikel'],
            ['config_name' => 'auto_approve_comments', 'config_value' => '1', 'config_category' => 3, 'config_core' => false, 'jenis' => 'boolean', 'config_order' => 22, 'config_description' => 'Setujui Komentar Otomatis'],
            ['config_name' => 'gemini_api_key', 'config_value' => '', 'config_category' => 4, 'config_core' => false, 'jenis' => 'password', 'config_order' => 30, 'config_description' => 'API Key Gemini untuk Plugin AI Writer'],
        ];

        foreach ($configs as $cfg) {
            DB::table('config')->updateOrInsert(
                ['config_name' => $cfg['config_name']],
                array_merge($cfg, ['created_at' => $now, 'updated_at' => $now])
            );
        }

        // Menu Groups
        DB::table('menu_group')->updateOrInsert(
            ['slug' => 'header-main'],
            ['id' => 1, 'title' => 'Navigasi Utama Header', 'description' => 'Menu bar atas frontpage blog', 'created_at' => $now, 'updated_at' => $now]
        );
        DB::table('menu_group')->updateOrInsert(
            ['slug' => 'footer-links'],
            ['id' => 2, 'title' => 'Tautan Footer', 'description' => 'Tautan informasi di footer website', 'created_at' => $now, 'updated_at' => $now]
        );

        $menus = [
            ['group_id' => 1, 'parent_id' => 0, 'title' => 'Beranda', 'url' => '/', 'icon' => 'fa-solid fa-house', 'position' => 1],
            ['group_id' => 1, 'parent_id' => 0, 'title' => 'Artikel', 'url' => '/blog', 'icon' => 'fa-solid fa-newspaper', 'position' => 2],
            ['group_id' => 1, 'parent_id' => 0, 'title' => 'Laravel & PHP', 'url' => '/blog/category/laravel-php', 'icon' => 'fa-brands fa-laravel', 'position' => 3],
            ['group_id' => 1, 'parent_id' => 0, 'title' => 'DevOps & Linux', 'url' => '/blog/category/devops-server', 'icon' => 'fa-solid fa-server', 'position' => 4],
            ['group_id' => 1, 'parent_id' => 0, 'title' => 'Tentang', 'url' => '/page/tentang-kami', 'icon' => 'fa-solid fa-circle-info', 'position' => 5],
            ['group_id' => 2, 'parent_id' => 0, 'title' => 'Tentang Kami', 'url' => '/page/tentang-kami', 'icon' => 'fa-solid fa-users', 'position' => 1],
            ['group_id' => 2, 'parent_id' => 0, 'title' => 'Kebijakan Privasi', 'url' => '/page/privacy', 'icon' => 'fa-solid fa-shield-halved', 'position' => 2],
            ['group_id' => 2, 'parent_id' => 0, 'title' => 'Syarat & Ketentuan', 'url' => '/page/terms', 'icon' => 'fa-solid fa-file-contract', 'position' => 3],
        ];

        foreach ($menus as $m) {
            DB::table('menu')->updateOrInsert(
                ['group_id' => $m['group_id'], 'title' => $m['title']],
                array_merge($m, ['target' => '_self', 'is_active' => true, 'created_at' => $now, 'updated_at' => $now])
            );
        }
    }
}
