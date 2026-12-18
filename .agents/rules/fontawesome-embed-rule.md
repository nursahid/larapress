# Aturan Wajib Embed FontAwesome Lokal di Seluruh Tema Frontpage

Dalam seluruh pengembangan tampilan antarmuka (`website-rust` dan modul terkait), penggunaan ikon **FontAwesome** tunduk pada standar wajib berikut:

## 1. Wajib Unduh & Bundle FontAwesome Secara Lokal
- **DILARANG** bergantung hanya pada CDN eksternal untuk merender ikon FontAwesome di halaman publik maupun halaman admin.
- Paket `@fortawesome/fontawesome-free` wajib terpasang di `website-rust/package.json` dan diimpor pada entrypoint aplikasi utama (`resources/js/app.tsx` melalui `@fortawesome/fontawesome-free/css/all.min.css`), sehingga seluruh CSS dan font `.woff2` terkompilasi ke dalam aset lokal Vite (`public/build/assets/`).

## 2. Wajib Ter-embed di Frontpage Apapun Temanya
- Seluruh tema frontpage (`default`, `dark`, `emerald`, `nordic`, `rose`, serta tema kustom unggahan ZIP apa pun yang diaktifkan pada `/admin/themes`) **WAJIB** memuat aset FontAwesome lokal secara otomatis melalui template shell utama (`resources/views/app.html` + `resources/js/app.tsx`) agar ikon pada navbar, dropdown menu, kartu hero, produk, blog, footer, dan bottom bar mobile selalu tampil konsisten.

## 3. Pemilihan Ikon Menu Melalui Dropdown Terstandar
- Input `Icon Class (FontAwesome)` pada form Tambah/Edit Menu di `/admin/menus` wajib menyediakan komponen dropdown visual pemilih ikon (`IconPickerDropdown`) dengan pratinjau ikon langsung dari FontAwesome lokal.
