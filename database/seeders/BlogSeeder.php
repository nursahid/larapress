<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BlogSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();
        $adminId = DB::table('users')->where('username', 'admin')->value('id') ?: 1;

        $categories = [
            ['category_id' => 1, 'category_name' => 'Laravel & PHP', 'category_slug' => 'laravel-php', 'category_description' => 'Panduan arsitektur, Blade, Eloquent, optimasi, dan praktik terbaik Laravel.', 'category_order' => 1],
            ['category_id' => 2, 'category_name' => 'DevOps & Server', 'category_slug' => 'devops-server', 'category_description' => 'Konfigurasi Linux, Nginx, SSL, Docker, dan deployment VPS produksi.', 'category_order' => 2],
            ['category_id' => 3, 'category_name' => 'UI/UX & Frontend', 'category_slug' => 'ui-ux-frontend', 'category_description' => 'Desain antarmuka modern, tipografi editorial, Tailwind CSS, dan JavaScript.', 'category_order' => 3],
            ['category_id' => 4, 'category_name' => 'Database & Performa', 'category_slug' => 'database-performa', 'category_description' => 'Indexing MySQL/MariaDB, query tuning, caching Redis, dan migrasi data.', 'category_order' => 4],
            ['category_id' => 5, 'category_name' => 'Opini & Produktivitas', 'category_slug' => 'opini-produktivitas', 'category_description' => 'Catatan rekayasa perangkat lunak, manajemen proyek, dan kebiasaan developer.', 'category_order' => 5],
        ];

        foreach ($categories as $cat) {
            DB::table('blog_category')->updateOrInsert(
                ['category_slug' => $cat['category_slug']],
                array_merge($cat, ['category_parent' => 0, 'show_on_menu' => true, 'created_at' => $now, 'updated_at' => $now])
            );
        }

        $tags = [
            ['tag_name' => 'Laravel', 'tag_slug' => 'laravel'],
            ['tag_name' => 'PHP 8.4', 'tag_slug' => 'php-8-4'],
            ['tag_name' => 'CMS', 'tag_slug' => 'cms'],
            ['tag_name' => 'Plugin Architecture', 'tag_slug' => 'plugin-architecture'],
            ['tag_name' => 'File Manager', 'tag_slug' => 'file-manager'],
            ['tag_name' => 'MySQL', 'tag_slug' => 'mysql'],
            ['tag_name' => 'Tailwind CSS', 'tag_slug' => 'tailwind-css'],
            ['tag_name' => 'SEO', 'tag_slug' => 'seo'],
        ];

        foreach ($tags as $t) {
            DB::table('blog_tags')->updateOrInsert(['tag_slug' => $t['tag_slug']], $t);
        }

        $posts = [
            [
                'title' => 'Selamat Datang di LaraPress: CMS Blog Laravel Modern dengan Sistem Tema & Plugins',
                'slug' => 'selamat-datang-di-larapress-cms-blog-laravel',
                'preview_content' => 'Mengenal arsitektur LaraPress yang memisahkan modul blog murni dari beban toko online, dilengkapi desain editorial baru, File Manager terpusat, dan ekosistem Plugins ala WordPress.',
                'content' => '<h2>Kenapa LaraPress Dibangun?</h2><p>Banyak proyek website berkembang terlalu kompleks ketika blog disatukan dengan modul e-commerce atau MLM. <strong>LaraPress</strong> hadir untuk mengambil kekuatan inti publikasi artikel, kategori, tag, komentar berjenjang, serta sistem tema modular—lalu memadukannya dengan desain editorial baru yang ringan.</p><h3>Fitur Unggulan</h3><ul><li><strong>Desain Editorial Fokus Pembaca:</strong> Tipografi nyaman, Table of Contents otomatis, serta mode gelap/terang.</li><li><strong>File Manager Terstruktur:</strong> Folder hierarkis, unggah multi-file, dan penyisipan langsung ke editor.</li><li><strong>Sistem Plugins Gaya WordPress:</strong> Ekspansi fungsi menggunakan Action/Filter Hooks dan Shortcode tanpa mengubah kode inti.</li></ul>',
                'category' => '1',
                'tags' => 'Laravel,CMS,Plugin Architecture',
                'keywords' => 'larapress, laravel blog cms, wordpress hook laravel',
                'description' => 'Pengenalan LaraPress sebagai CMS blog Laravel modern dengan file manager dan arsitektur plugins.',
                'is_featured' => true,
                'is_slider' => true,
                'read_time' => 4,
                'difficulty_level' => 'beginner',
                'cat_slug' => 'laravel-php',
                'tag_slugs' => ['laravel', 'cms', 'plugin-architecture'],
            ],
            [
                'title' => 'Membangun Sistem Hook Action & Filter ala WordPress di Laravel',
                'slug' => 'membangun-hook-action-filter-ala-wordpress-di-laravel',
                'preview_content' => 'Panduan lengkap merancang HookManager dengan addAction, doAction, addFilter, dan applyFilters agar plugin pihak ketiga dapat memperluas fitur LaraPress secara bersih.',
                'content' => '<h2>Pola Event Hook yang Fleksibel</h2><p>Keunggulan terbesar WordPress adalah kemampuannya diperluas tanpa menyentuh file inti. Di LaraPress, pola ini diimplementasikan lewat <code>App\\Support\\HookManager</code> yang diregistrasikan sebagai singleton di Service Container Laravel.</p><p>Setiap plugin cukup meletakkan manifes <code>plugin.json</code> di direktori <code>plugins/nama-plugin/</code> dan mendaftarkan listener pada hook seperti <code>filter_post_content</code> atau <code>sidebar_widgets</code>.</p>',
                'category' => '1',
                'tags' => 'Laravel,Plugin Architecture,PHP 8.4',
                'keywords' => 'hook action filter laravel, plugin system php',
                'description' => 'Arsitektur sistem plugin berbasis Action & Filter Hook di Laravel.',
                'is_featured' => true,
                'is_slider' => false,
                'read_time' => 6,
                'difficulty_level' => 'intermediate',
                'cat_slug' => 'laravel-php',
                'tag_slugs' => ['laravel', 'php-8-4', 'plugin-architecture'],
            ],
            [
                'title' => 'Merancang File Manager Aman & Cepat untuk Blog Laravel',
                'slug' => 'merancang-file-manager-aman-laravel',
                'preview_content' => 'Strategi penyimpanan media berbasis folder tanggal, validasi MIME byte asli, anti path-traversal, serta deteksi file otomatis di disk.',
                'content' => '<h2>Manajemen Aset Terpusat</h2><p>Artikel tutorial berkualitas selalu membutuhkan gambar ilustrasi dan lampiran kode yang tertata. File Manager LaraPress menyimpan metadata di tabel <code>files</code> dan <code>file_folders</code> sehingga pencarian, salin URL, hingga penyisipan gambar ke editor berlangsung dalam satu klik.</p>',
                'category' => '2',
                'tags' => 'File Manager,Laravel,CMS',
                'keywords' => 'file manager laravel, upload media aman',
                'description' => 'Panduan desain dan keamanan File Manager modern untuk blog Laravel.',
                'is_featured' => false,
                'is_slider' => true,
                'read_time' => 5,
                'difficulty_level' => 'intermediate',
                'cat_slug' => 'devops-server',
                'tag_slugs' => ['file-manager', 'laravel', 'cms'],
            ],
            [
                'title' => 'Tipografi Editorial & Prinsip Desain Tema Blog Modern',
                'slug' => 'tipografi-editorial-prinsip-desain-tema-blog',
                'preview_content' => 'Cara menjaga rasio kontras, lebar kolom baca ideal 65–72 karakter, dan pemanfaatan ikon FontAwesome lokal di seluruh tema.',
                'content' => '<h2>Mengutamakan Kenyamanan Pembaca</h2><p>Tema baru <strong>LaraPress Editorial</strong> membatasi panjang baris paragraf antara 65 hingga 72 karakter agar mata tidak cepat lelah saat membaca artikel teknis panjang. Seluruh ikon antarmuka dibundel lokal via <code>@fortawesome/fontawesome-free</code> untuk menjamin kecepatan render.</p>',
                'category' => '3',
                'tags' => 'Tailwind CSS,SEO,CMS',
                'keywords' => 'desain tema blog, tailwind editorial theme',
                'description' => 'Prinsip desain tema baru LaraPress yang bersih, cepat, dan ramah pembaca.',
                'is_featured' => true,
                'is_slider' => false,
                'read_time' => 4,
                'difficulty_level' => 'beginner',
                'cat_slug' => 'ui-ux-frontend',
                'tag_slugs' => ['tailwind-css', 'seo', 'cms'],
            ],
            [
                'title' => 'Optimasi Query MySQL untuk Ribuan Artikel Blog (proyek_larapress)',
                'slug' => 'optimasi-query-mysql-ribuan-artikel-blog',
                'preview_content' => 'Penerapan indeks komposit pada kolom status, visibility, dan published_at serta penghindaran query N+1 memakai Eager Loading.',
                'content' => '<h2>Indeks Cerdas &amp; Pivot Relasional</h2><p>Berbeda dengan kolom teks dipisah koma pada sistem lama, LaraPress memaksimalkan tabel pivot berindeks <code>blog_post_categories</code> dan <code>blog_post_tags</code> sehingga filter kategori dan tag tetap cepat meski artikel bertumbuh hingga puluhan ribu.</p>',
                'category' => '4',
                'tags' => 'MySQL,Laravel',
                'keywords' => 'optimasi mysql blog, indexing laravel eloquent',
                'description' => 'Tips indexing skema proyek_larapress untuk performa tinggi.',
                'is_featured' => false,
                'is_slider' => false,
                'read_time' => 5,
                'difficulty_level' => 'advanced',
                'cat_slug' => 'database-performa',
                'tag_slugs' => ['mysql', 'laravel'],
            ],
        ];

        $firstBlogId = null;
        foreach ($posts as $idx => $post) {
            $catId = DB::table('blog_category')->where('category_slug', $post['cat_slug'])->value('category_id') ?: 1;
            $tagSlugs = $post['tag_slugs'];
            unset($post['cat_slug'], $post['tag_slugs']);

            $existing = DB::table('blogs')->where('slug', $post['slug'])->first();
            if ($existing) {
                $blogId = $existing->id;
            } else {
                $blogId = DB::table('blogs')->insertGetId(array_merge($post, [
                    'user_id' => $adminId,
                    'category' => (string) $catId,
                    'author' => 'Administrator LaraPress',
                    'status' => 'publish',
                    'published_at' => $now->copy()->subDays(5 - $idx),
                    'visibility' => 1,
                    'post_comment_status' => true,
                    'viewers' => 120 + ($idx * 45),
                    'created_at' => $now->copy()->subDays(5 - $idx),
                    'updated_at' => $now,
                ]));
            }

            if ($firstBlogId === null) {
                $firstBlogId = $blogId;
            }

            DB::table('blog_post_categories')->updateOrInsert([
                'blog_id' => $blogId,
                'category_id' => $catId,
            ]);

            foreach ($tagSlugs as $tslug) {
                $tagId = DB::table('blog_tags')->where('tag_slug', $tslug)->value('id_tag');
                if ($tagId) {
                    DB::table('blog_post_tags')->updateOrInsert([
                        'id_blog' => $blogId,
                        'id_tag' => $tagId,
                    ]);
                }
            }
        }

        // Contoh komentar berjenjang
        if ($firstBlogId && !DB::table('blog_comments')->where('id_blog', $firstBlogId)->exists()) {
            $parentId = DB::table('blog_comments')->insertGetId([
                'parent_id' => 0,
                'id_blog' => $firstBlogId,
                'user_id' => null,
                'comment_name' => 'Rizky Pratama',
                'email' => 'rizky@example.com',
                'comments' => 'Arsitektur pemisahan blog + sistem plugin gaya WordPress ini sangat rapi!',
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ]);

            DB::table('blog_comments')->insert([
                'parent_id' => $parentId,
                'id_blog' => $firstBlogId,
                'user_id' => $adminId,
                'comment_name' => 'Administrator LaraPress',
                'email' => 'admin@larapress.test',
                'comments' => 'Terima kasih Rizky! Semoga bermanfaat untuk proyek blog Laravel Anda.',
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        // Halaman statis CMS inti
        $pages = [
            [
                'title' => 'Tentang Kami',
                'slug' => 'tentang-kami',
                'description' => 'Profil media publikasi LaraPress.',
                'content' => '<h2>Tentang LaraPress</h2><p>LaraPress adalah platform blog modern berbasis Laravel yang berfokus pada publikasi artikel berkualitas, manajemen media yang tertata, serta ekspansi fitur modular melalui tema dan plugin.</p>',
            ],
            [
                'title' => 'Kebijakan Privasi',
                'slug' => 'privacy',
                'description' => 'Kebijakan privasi pengunjung dan kontributor LaraPress.',
                'content' => '<h2>Kebijakan Privasi</h2><p>Kami menjaga kerahasiaan data komentar, sesi login penulis, dan statistik kunjungan secara aman.</p>',
            ],
            [
                'title' => 'Syarat & Ketentuan',
                'slug' => 'terms',
                'description' => 'Ketentuan penggunaan konten dan komentar di LaraPress.',
                'content' => '<h2>Syarat &amp; Ketentuan</h2><p>Seluruh artikel pada situs ini ditujukan untuk edukasi dan referensi pengembangan perangkat lunak.</p>',
            ],
        ];

        foreach ($pages as $pg) {
            DB::table('pages')->updateOrInsert(
                ['slug' => $pg['slug']],
                array_merge($pg, [
                    'type' => 'front',
                    'link' => $pg['slug'],
                    'fresh_content' => $pg['content'],
                    'template' => 'default',
                    'is_active' => true,
                    'created_at' => $now,
                    'updated_at' => $now,
                ])
            );
        }
    }
}
