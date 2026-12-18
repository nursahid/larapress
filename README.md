<p align="center">
  <img src="public/favicon.svg" alt="LaraPress Logo" width="72" height="72">
</p>

<h1 align="center">LaraPress — Blog &amp; Editorial CMS Modern Berbasis Laravel</h1>

<p align="center">
  Sistem manajemen konten blog &amp; editorial ringan berbasis <strong>Laravel 13</strong>, dilengkapi <strong>3 Tema Editorial</strong>, <strong>File Manager Terpusat</strong>, serta <strong>Arsitektur Plugins ala WordPress</strong> (Action/Filter Hooks &amp; Shortcodes).
</p>

<p align="center">
  <img src="https://img.shields.io/badge/Laravel-13.x-FF2D20?style=flat-square&logo=laravel&logoColor=white" alt="Laravel 13">
  <img src="https://img.shields.io/badge/PHP-8.3%2B-777BB4?style=flat-square&logo=php&logoColor=white" alt="PHP 8.3+">
  <img src="https://img.shields.io/badge/Tailwind_CSS-4.x-06B6D4?style=flat-square&logo=tailwindcss&logoColor=white" alt="Tailwind CSS 4">
  <img src="https://img.shields.io/badge/License-MIT-10B981?style=flat-square" alt="MIT License">
</p>

---

## Tentang Proyek

**LaraPress** dirancang sebagai CMS publikasi blog dan editorial murni yang bersih, cepat, dan modular tanpa beban modul non-blog (e-commerce, MLM, donasi, atau lisensi). Setiap komponen dapat diperluas melalui tema kustom ZIP dan plugin modular tanpa mengubah kode inti (*Core CMS*).

### Fitur Utama

- **Publikasi Editorial Lengkap:** Artikel dengan jadwal tayang (`published_at`), estimasi waktu baca otomatis (`read_time`), tingkat kesulitan (`beginner` / `intermediate` / `advanced`), kategori & tag berbasis tabel pivot berindeks, lampiran unduhan aman, serta komentar berjenjang (*nested comments*) dengan moderasi.
- **Multi-Theme Engine (3 Tema Baru):**
  - `larapress-editorial` *(Default)* — Majalah editorial modern berlatar putih kertas (`#FAFAFA`), Hero Bento *Featured Story*, dan lebar kolom baca optimal `68ch`.
  - `midnight-ink` — Tema gelap (`#0B1120`) dengan aksen emerald (`#10B981`) khusus pembaca artikel teknis & developer.
  - `paper-minimal` — Tema esai/jurnal satu kolom bebas distraksi dengan fokus tipografi serif.
  - Mendukung unggah tema kustom `.zip` via `/admin/themes` dengan proteksi `safe_extract_theme_zip()` (anti *path traversal* & pemblokiran file PHP non-Blade).
- **File Manager Terpusat (`/admin/files`):**
  - Folder hierarkis (`file_folders` & `files`), filter tipe berkas, tampilan Grid & List, Lightbox pratinjau gambar, salin URL/Markdown 1-klik, dan fitur **Sinkron File Tak Terdaftar**.
  - Keamanan unggah ketat: validasi Magic Bytes MIME asli (`finfo::buffer`), dukungan *chunked upload*, serta pemblokiran ekstensi eksekutabel (`.php`, `.phar`, `.sh`, `.exe`).
  - Terintegrasi langsung sebagai *Media Picker Modal* di editor artikel.
- **Sistem Plugins ala WordPress (`plugins/` & `/admin/plugins`):**
  - Mendukung `add_action`, `do_action`, `render_action`, `add_filter`, `apply_filters`, `add_shortcode`, dan `plugin_option()`.
  - Dilengkapi **4 plugin bawaan**: `seo-meta-sitemap` (OpenGraph, JSON-LD `BlogPosting`, `/sitemap.xml`, `/robots.txt`), `reading-progress-toc` (Auto TOC `H2`/`H3` & reading progress bar), `shortcodes-pack` (`[callout]`, `[youtube]`, `[gallery]`, `[code]`), dan `ai-writer-gemini` (pembuat draf artikel berbasis Google Gemini).
- **RBAC Modular & Standar UI Modern:**
  - Manajemen peran (`superadmin`, `admin`, `editor`, `author`, `subscriber`) menggunakan `spatie/laravel-permission`.
  - Seluruh ikon menggunakan **FontAwesome 6 Lokal** (dibundel Vite, tanpa CDN eksternal) dengan *IconPickerDropdown* di `/admin/menus`.
  - Seluruh notifikasi dan dialog konfirmasi menggunakan **SweetAlert2** (tanpa `alert`/`confirm`/`prompt` bawaan browser).

---

## Tumpukan Teknologi (Tech Stack)

| Lapisan | Teknologi |
| :--- | :--- |
| **Backend Framework** | Laravel 13 (`laravel/framework ^13.17`), PHP 8.3 / 8.4 |
| **Basis Data** | MySQL / MariaDB (`proyek_larapress`) & SQLite `:memory:` (Testing) |
| **Otorisasi (RBAC)** | `spatie/laravel-permission ^8.6` |
| **Frontend & Styling** | Blade, Tailwind CSS 4 (`@tailwindcss/vite`), `@tailwindcss/typography`, Vite 8 |
| **Ikon & Notifikasi** | `@fortawesome/fontawesome-free` (lokal), `sweetalert2` |
| **Pengujian** | PHPUnit 12 (Feature & Unit Tests) |

---

## Screenshot Aplikasi

### 1. Halaman Depan (Frontend — Tema `larapress-editorial`)
![Frontend LaraPress](docs/screenshots/frontend.png)

### 2. Halaman Detail Artikel (Auto TOC, Shortcode, SEO & Komentar Berjenjang)
![Detail Artikel Blog LaraPress](docs/screenshots/blog-post.png)

### 3. Dashboard Admin Redaksi (Backend)
![Dashboard Admin LaraPress](docs/screenshots/backend-admin.png)

### 4. File Manager Terpusat (`/admin/files`)
![File Manager LaraPress](docs/screenshots/file-manager.png)

### 5. Plugins Manager ala WordPress (`/admin/plugins`)
![Plugins Manager LaraPress](docs/screenshots/plugins-manager.png)

---

## Instalasi & Menjalankan Secara Lokal

### Prasyarat
- PHP `>= 8.3` dengan ekstensi `pdo_mysql`, `fileinfo`, `gd`, `zip`, `mbstring`, `openssl`
- Composer `>= 2.x`
- Node.js `>= 20.x` & npm
- MySQL / MariaDB

### Langkah Instalasi

```bash
# 1. Masuk ke direktori proyek
cd D:\www\proyek\larapress

# 2. Pasang dependensi PHP & Node.js
composer install
npm install

# 3. Salin konfigurasi lingkungan & sesuaikan kredensial DB (proyek_larapress)
cp .env.example .env
php artisan key:generate

# 4. Jalankan migrasi, seeder data awal, dan symlink storage
php artisan migrate --seed
php artisan storage:link

# 5. Kompilasi aset produksi (CSS, JS, FontAwesome lokal, SweetAlert2)
npm run build

# 6. Jalankan server pengembangan lokal
php artisan serve
```

Aplikasi dapat diakses di `http://127.0.0.1:8000` dan panel admin di `http://127.0.0.1:8000/admin`.

---

## Akun Bawaan (Seeder)

| Peran | Email | Password |
| :--- | :--- | :--- |
| **Superadmin** | `admin@larapress.test` | `AdminLaraPress123!` |
| **Editor** | `editor@larapress.test` | `EditorLaraPress123!` |
| **Author** | `penulis@larapress.test` | `AuthorLaraPress123!` |

---

## Struktur Direktori Ringkas

```text
larapress/
├── app/
│   ├── Contracts/PluginInterface.php
│   ├── Http/Controllers/           # BlogController, PageController, AuthController & Admin/*
│   ├── Models/                     # 16 Model Eloquent (Blog, FileItem, Plugin, Page, dll.)
│   ├── Providers/PluginServiceProvider.php
│   └── Support/                    # HookManager, ShortcodeParser, ThemeManager, PluginManager
├── database/
│   ├── migrations/                 # 9 migrasi skema proyek_larapress
│   └── seeders/                    # 7 seeder data awal
├── docs/
│   ├── PERENCANAAN-LARAPRESS-BLOG-CMS.md
│   ├── changes/                    # Riwayat dokumentasi perubahan HTML
│   └── screenshots/                # Galeri screenshot aplikasi
├── plugins/                        # Direktori plugin modular ala WordPress
├── public/                         # favicon.svg, favicon.ico, build/assets (Vite)
└── resources/views/
    ├── admin/                      # Panel Admin CMS modern
    ├── auth/                       # Login, Register & Profil Penulis
    └── Themes/                     # larapress-editorial, midnight-ink, paper-minimal
```

---

## Pengujian (Testing)

Jalankan seluruh suite Feature & Unit Test PHPUnit dengan perintah:

```bash
php artisan test
```

Cakupan pengujian meliputi rute publik & arsip, pemrosesan plugin (TOC, shortcode, sitemap XML), CRUD artikel & moderasi komentar, pemblokiran unggahan PHP pada File Manager, pergantian 3 tema, serta validator keamanan arsip ZIP tema/plugin.

---

## Lisensi

Proyek **LaraPress** dirilis di bawah lisensi [MIT License](https://opensource.org/licenses/MIT). Anda bebas menggunakan, memodifikasi, dan mendistribusikan ulang kode ini sesuai ketentuan lisensi MIT.
