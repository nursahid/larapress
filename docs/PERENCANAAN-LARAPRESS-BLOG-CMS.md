# Perencanaan Pengembangan **LaraPress** — Website Blog & Editorial CMS Modern Berbasis Laravel

Dokumen ini merupakan rancangan arsitektur dan cetak biru implementasi proyek **LaraPress** (`D:\www\proyek\larapress`), sebuah sistem **Blog & Editorial CMS berbasis Laravel** yang mengekstrak dan menyempurnakan **khusus modul blog/artikel** dari repositori sumber [`d:\www\monorepo\nursahid.com\website`](file:///d:/www/monorepo/nursahid.com/website), sambil mengabaikan seluruh modul non-blog.

---

## 1. Tujuan & Cakupan Ekstraksi dari Sumber

| Aspek | Sumber Asal (`website`) | Target Baru (**LaraPress**) |
| :--- | :--- | :--- |
| **Database Lokal** | `nursahid_db` (87 tabel: blog, toko, MLM, lisensi, donasi) | **`proyek_larapress`** (fokus blog, halaman statis, menu, file manager, plugins, RBAC) |
| **Konten & Artikel** | `Blog`, `BlogCategory`, `BlogTag`, `BlogComment`, `BlogFile`, `blog_media_gallery`, `contributor_applications` | **Dipertahankan & Disempurnakan**: tambah jadwal tayang (`published_at`), waktu baca (`read_time`), `difficulty_level`, dan indeks relasional pivot murni |
| **Modul Non-Blog** | Produk digital, `carts`, `orders`, `payments`, `donations`, `projects`, `affiliate_*`, `binary_*` (MLM), `licenses`, `memberships` | **Dihapus Sepenuhnya** agar codebase bersih, ringan, dan terfokus sebagai CMS Blog |
| **Konsep Tema** | Folder `resources/views/Themes/{slug}` + `theme.json` + `theme_part()` + `safe_extract_theme_zip()` | **Konsep Dipertahankan**, namun dibuat **3 desain tema editorial baru** khusus pembaca blog |
| **Manajemen File** | Tabel `files` + upload produk/blog terpisah | **Diupgrade menjadi File Manager Terpusat** dengan folder hierarkis, preview media, MIME validation, dan *Editor Insert Picker* |
| **Ekstensi Fungsi** | Hardcoded di `AdminController` & `AiBlogService` | **Arsitektur Plugins ala WordPress** (`plugins/{slug}/plugin.json`, Hook Action/Filter, Shortcodes, dan panel `/admin/plugins`) |

---

## 2. Arsitektur Basis Data (`DB_DATABASE=proyek_larapress`)

Seluruh file migrasi dan seeder telah disiapkan dan diverifikasi sintaksnya di:
- **Konfigurasi Lingkungan:** [`D:\www\proyek\larapress\.env.example`](file:///D:/www/proyek/larapress/.env.example) (`DB_DATABASE=proyek_larapress`)
- **Migrasi:** `D:\www\proyek\larapress\database\migrations\` (9 berkas)
- **Seeder:** `D:\www\proyek\larapress\database\seeders\` (7 berkas)

### Diagram Entitas Basis Data (ERD)

```mermaid
erDiagram
    users ||--o{ blogs : writes
    users ||--o{ contributor_applications : submits
    users ||--o{ files : uploads
    blogs ||--o{ blog_comments : has
    blogs ||--o{ blog_files : attaches
    blogs }o--o{ blog_category : blog_post_categories
    blogs }o--o{ blog_tags : blog_post_tags
    file_folders ||--o{ files : contains
    plugins ||--o{ plugin_options : configures
    menu_group ||--o{ menu : groups
```

### Daftar Migrasi Tersedia
1. `0001_01_01_000000_create_users_table.php` — `users` (profil penulis/editor tanpa kolom afiliasi/MLM), `password_reset_tokens`, `sessions`.
2. `0001_01_01_000001_create_cache_and_jobs_tables.php` — `cache`, `cache_locks`, `jobs`, `job_batches`, `failed_jobs`.
3. `2026_12_18_000001_create_permission_tables.php` — Skema RBAC `spatie/laravel-permission` (`roles`, `permissions`, pivot).
4. `2026_12_18_000002_create_config_and_menus_tables.php` — `config_category`, `config`, `menu_group`, `menu` (termasuk `icon` FontAwesome lokal).
5. `2026_12_18_000003_create_blog_taxonomy_tables.php` — `blog_category`, `blog_tags`.
6. `2026_12_18_000004_create_blogs_and_relations_tables.php` — `blogs`, `blog_post_categories`, `blog_post_tags`, `blog_comments`, `blog_files`, `blog_media_gallery`, `contributor_applications`.
7. `2026_12_18_000005_create_pages_table.php` — `pages` untuk halaman mandiri (`tentang-kami`, `privacy`, `terms`).
8. `2026_12_18_000006_create_file_manager_tables.php` — `file_folders` dan `files` terstruktur untuk File Manager modern.
9. `2026_12_18_000007_create_plugins_tables.php` — `plugins` dan `plugin_options` untuk sistem ekstensi ala WordPress.

### Data Awal (Seeders)
- `RolePermissionSeeder`: Role `superadmin`, `admin`, `editor`, `author`, `subscriber` beserta izin modular (`blogs.manage`, `files.manage`, `plugins.manage`, `themes.manage`, dll.).
- `UserSeeder`: 3 akun bawaan (`admin@larapress.test`, `editor@larapress.test`, `penulis@larapress.test`).
- `ConfigAndMenuSeeder`: Pengaturan situs awal (`site_theme = larapress-editorial`) serta menu header/footer dengan kelas ikon FontAwesome 6 lokal.
- `BlogSeeder`: 5 kategori, 8 tag, 5 artikel contoh lengkap dengan relasi pivot & komentar berjenjang, serta 3 halaman statis CMS.
- `FileManagerSeeder`: 3 folder awal (`Media Artikel`, `Cover Blog`, `Lampiran Dokumen`) dan aset sampul default.
- `PluginSeeder`: 4 plugin bawaan (`seo-meta-sitemap`, `reading-progress-toc`, `shortcodes-pack`, `ai-writer-gemini`).

---

## 3. Konsep Tema Tetap Diambil, Desain Baru Editorial

Konsep *Multi-Theme Engine* dari `website` dipertahankan sepenuhnya:
- Lokasi tema: `resources/views/Themes/{slug}/` dengan metadata `theme.json` dan pratinjau `screenshot.png`.
- Rendering parsial memakai helper `theme_part('header' | 'navbar' | 'sidebar' | 'footer')` berdasarkan `config_db('site_theme')`.
- Instalasi tema kustom melalui ZIP menggunakan fungsi pengaman `safe_extract_theme_zip()` (anti *path-traversal* & blokir ekstensi PHP non-Blade berbahaya).
- Kepatuhan mutlak pada aturan `.agents/rules/fontawesome-embed-rule.md` (**FontAwesome lokal** dibundel Vite) dan `.agents/rules/sweetalert-notification-rule.md` (**SweetAlert2** tanpa `alert`/`confirm`/`prompt`).

### Desain 3 Tema Baru Khusus Blog (Menggantikan Tema Toko Lama)

1. **`larapress-editorial` (Tema Default — Magazine Clean Modern)**
   - **Karakter Visual:** Latar putih kertas (`#FAFAFA`), kartu artikel bersih, tipografi *Inter + Merriweather/Newsreader* untuk isi artikel dengan lebar kolom optimal `65ch–72ch`.
   - **Tata Letak Beranda:** Hero Bento *Featured Story* (1 artikel utama besar + 2 sorotan samping), *Category Filter Pills* interaktif, grid artikel 2–3 kolom, serta sidebar *Artikel Populer* & *Tag Cloud*.
   - **Halaman Artikel (`blog/show`):** Breadcrumb rapi, estimasi waktu baca (`read_time`), kartu penulis + link sosial media, Daftar Isi otomatis (`TOC`), blok kutipan kode dengan tombol salin, lampiran unduhan aman, serta komentar berjenjang.

2. **`midnight-ink` (Tema Gelap — Developer & Tech Reader)**
   - **Karakter Visual:** Palet gelap `#0B1120` dengan aksen cyan/emerald `#10B981`, sorotan blok kode bertema dark IDE, kontras tinggi tanpa silau.
   - **Fokus:** Pembaca artikel pemrograman, dokumentasi teknis, dan catatan DevOps.

3. **`paper-minimal` (Tema Minimalis — Single-Column Essay & Jurnal)**
   - **Karakter Visual:** Desain satu kolom *distraction-free* tanpa sidebar padat, navigasi header tipis, fokus penuh pada cerita/esay panjang dan tipografi elegan.

---

## 4. Fitur Baru 1: File Manager Terpusat (`/admin/files`)

Mengembangkan `AdminController::files()` & `detectUnregisteredFiles()` dari `website` menjadi File Manager lengkap:

1. **Hierarki Folder & Direktori (`file_folders` + `files`):**
   - Mendukung pembuatan subfolder (misal `uploads/media/2026/12`), perpindahan file antar-folder, dan penyaringan tipe (`image`, `document`, `archive`, `video`, `all`).
2. **Keamanan Unggah Ketat:**
   - Dukungan *chunked upload* (berkas besar) dengan validasi **Magic Bytes / MIME asli** memakai `finfo`, sanitasi nama file UUID/slug, dan pemblokiran ekstensi eksekutabel (`.php`, `.phar`, `.sh`, `.exe`) kecuali aturan role Superadmin khusus lampiran tertentu.
3. **Antarmuka Grid & List + Aksi Cepat:**
   - Tampilan Grid (thumbnail gambar) & List (tabel detail ukuran/tanggal/pengunggah).
   - Pratinjau lightbox gambar, salin URL langsung / tag Markdown `![alt](url)`, edit atribut `alt_text` untuk SEO, hapus lembut (`SoftDeletes`), serta tombol **"Sinkron File Tak Terdaftar"** (mengadaptasi `detectUnregisteredFiles` untuk mendaftarkan berkas lama yang diunggah langsung via FTP/WinSCP).
4. **Integrasi Selector dengan Editor Artikel:**
   - Tombol *"Pilih dari File Manager"* pada modal gambar sampul maupun editor konten artikel sehingga gambar tidak perlu diunggah berulang kali.

---

## 5. Fitur Baru 2: Sistem Plugins ala WordPress (`app/Plugins/` & `/admin/plugins`)

Dirancang agar fungsionalitas blog dapat diperluas secara modular tanpa memodifikasi kode inti (*Core CMS*).

### 5.1 Struktur Direktori Setiap Plugin
```text
plugins/
└── reading-progress-toc/
    ├── plugin.json           # Nama, slug, versi, author, entry_class, daftar hooks
    ├── Plugin.php            # Implementasi PluginInterface (register, boot, activate, deactivate)
    ├── routes.php            # (Opsional) Route web/admin tambahan milik plugin
    ├── resources/views/      # (Opsional) View Blade namespace "plugin-reading-progress-toc::..."
    └── assets/               # (Opsional) CSS/JS statis yang dipublikasikan ke public/plugins/{slug}/
```

### 5.2 Mekanisme Hook (Action, Filter & Shortcode)
Dikelola oleh singleton `App\Support\HookManager`:

| Mekanisme | Contoh API & Titik Ekstensi |
| :--- | :--- |
| **Action Hooks (`addAction` / `doAction`)** | `head_meta`, `after_navbar`, `before_post_content`, `after_post_content`, `sidebar_widgets`, `footer_scripts`, `admin_sidebar_menu`, `blog_published` |
| **Filter Hooks (`addFilter` / `applyFilters`)** | `filter_post_title`, `filter_post_content`, `filter_post_excerpt`, `filter_seo_meta`, `filter_admin_navigation` |
| **Shortcodes (`addShortcode`)** | `[callout type="info"]...[/callout]`, `[youtube id="..."]`, `[gallery folder="2"]`, `[code lang="php"]...[/code]` |

### 5.3 Alur Siklus Hidup Plugin (`/admin/plugins`)
1. **Discovery:** Memindai `plugins/*/plugin.json` dan menyinkronkannya ke tabel `plugins`.
2. **Upload ZIP Plugin:** Menggunakan validator ZIP aman (`SafePluginZipExtractor`) yang memvalidasi `plugin.json` wajib ada dan bebas *path traversal*.
3. **Activate / Deactivate:** Hanya plugin berstatus `is_active = true` yang di-`boot()` oleh `PluginServiceProvider` saat Laravel booting (sehingga plugin nonaktif = 0 overhead).
4. **Plugin Settings (`plugin_options`):** Helper global `plugin_option($slug, $key, $default)` untuk menyimpan konfigurasi masing-masing plugin.

### 5.4 Plugin Bawaan (Bundled Starter Plugins)
1. **`seo-meta-sitemap`:** Injeksi OpenGraph & JSON-LD `BlogPosting`, plus endpoint `/sitemap.xml` dan `/robots.txt`.
2. **`reading-progress-toc`:** Bar progres baca di atas layar & Daftar Isi otomatis dari tag `<h2>`/`<h3>`.
3. **`shortcodes-pack`:** Parser shortcode gaya WordPress di dalam artikel.
4. **`ai-writer-gemini`:** Adaptasi `AiBlogService` dari `website` untuk membuat draf artikel, ringkasan, kata kunci SEO, dan gambar sampul saran memakai Gemini API Key yang tersimpan di `config` / `plugin_options`.

---

## 6. Struktur Proyek Target (`D:\www\proyek\larapress`)

```text
larapress/
├── .agents/rules/                     # Salinan aturan wajib (FontAwesome, SweetAlert2, Change Logs)
├── app/
│   ├── Http/Controllers/
│   │   ├── BlogController.php         # Publik: beranda blog, arsip, kategori, tag, komentar, lampiran
│   │   ├── PageController.php         # Halaman statis (Tentang, Privasi, Ketentuan)
│   │   ├── AuthController.php         # Login, register kontributor, profil penulis
│   │   └── Admin/
│   │       ├── DashboardController.php
│   │       ├── BlogAdminController.php
│   │       ├── CategoryTagController.php
│   │       ├── CommentController.php
│   │       ├── FileManagerController.php
│   │       ├── ThemeController.php
│   │       ├── PluginController.php
│   │       ├── MenuController.php
│   │       ├── PageController.php
│   │       ├── UserController.php
│   │       └── ConfigController.php
│   ├── Models/                        # Blog, BlogCategory, BlogTag, BlogComment, BlogFile, FileItem, FileFolder, Plugin, PluginOption, Page, User
│   ├── Providers/
│   │   └── PluginServiceProvider.php  # Loader & booter seluruh plugin aktif
│   └── Support/
│       ├── HookManager.php            # Action & Filter system ala WordPress
│       ├── ShortcodeParser.php
│       └── ThemeManager.php
├── database/
│   ├── migrations/                    # 9 file migrasi skema proyek_larapress
│   └── seeders/                       # 7 seeder siap pakai
├── docs/
│   ├── PERENCANAAN-LARAPRESS-BLOG-CMS.md
│   └── changes/                       # Dokumentasi HTML setiap perubahan sistem
├── plugins/                           # Direktori modul plugin modular (ala wp-content/plugins)
└── resources/
    └── views/
        ├── admin/                     # Panel Admin modern (Tailwind + FontAwesome lokal + SweetAlert2)
        └── Themes/                    # larapress-editorial, midnight-ink, paper-minimal
```

---

## 7. Peta Jalan Implementasi (Roadmap Bertahap)

| Fase | Ruang Lingkup Pekerjaan | Deliverable Utama |
| :--- | :--- | :--- |
| **Fase 1: Inisialisasi Laravel & DB `proyek_larapress`** | Install kerangka Laravel 12/13 di `D:\www\proyek\larapress`, pasang `spatie/laravel-permission` & `@fortawesome/fontawesome-free` + `sweetalert2`, jalankan 9 migrasi & 7 seeder ke DB `proyek_larapress`. | Proyek Laravel berjalan lokal, tabel & seed artikel/plugin/file tersedia. |
| **Fase 2: Core Models, Helpers & Hook/Plugin Engine** | Implementasi Model Eloquent blog, `App\Support\HookManager`, `ShortcodeParser`, `PluginServiceProvider`, dan kontrak `PluginInterface`. | Sistem hook WordPress-style & 4 plugin bawaan aktif. |
| **Fase 3: Desain Tema Editorial Baru & Rute Publik** | Bangun 3 tema baru (`larapress-editorial`, `midnight-ink`, `paper-minimal`), `BlogController`, pencarian, komentar berjenjang, dan arsip kategori/tag. | Halaman depan blog modern responsif dengan FontAwesome lokal. |
| **Fase 4: Admin CMS, File Manager & Plugin Manager** | Bangun panel `/admin` (CRUD artikel editor kaya + modal sisipkan media, File Manager hierarkis + chunk upload, `/admin/themes` ZIP installer, `/admin/plugins` aktivasi/upload ZIP, `/admin/menus`, `/admin/config`). | Dashboard redaksi & manajemen ekstensi lengkap dengan SweetAlert2. |
| **Fase 5: Pengujian Feature/Integration & Dokumentasi** | Feature test PHPUnit/Pest (publikasi blog, moderasi komentar, isolasi upload File Manager, aktivasi/nonaktivasi plugin, switching tema) dan catatan rilis di `docs/changes/`. | Aplikasi teruji siap deploy ke produksi. |

---

## 8. Panduan Cepat Menjalankan di Lokal (Ketika Memulai Fase 1)

```bash
cd /d D:\www\proyek\larapress
# 1. Buat database MySQL lokal bernama: proyek_larapress
# 2. Pasang dependensi Laravel + packages saat internet & composer siap
# 3. Salin .env.example ke .env (DB_DATABASE=proyek_larapress)
php artisan key:generate
php artisan migrate --seed
npm install && npm run build
php artisan serve
```
