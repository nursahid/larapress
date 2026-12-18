---
trigger: always_on
---

# Dokumentasi Perubahan Sistem & Fitur (System Changes Logging)

Setiap kali melakukan perubahan pada sistem atau penambahan fitur baru, WAJIB membuat file dokumentasi berformat HTML yang disimpan ke dalam direktori `docs/changes/`.

## 1. Format Penamaan Berkas
Format nama file harus mengikuti pola:
```text
[nomor urut]-[nama perubahan]-[tahuntanggalbulan dan waktu].html
```
- **Nomor Urut**: 3 digit angka berurutan (contoh: `001`, `002`, `003`, dst.) berdasarkan riwayat file di `docs/changes/`.
- **Nama Perubahan**: Deskripsi singkat perubahan menggunakan huruf kecil dan tanda hubung / kebab-case (contoh: `tambah-fitur-login-google`, `update-skema-database-user`).
- **Waktu**: Format tahun, tanggal/bulan, dan waktu (contoh: `YYYYDDMM-HHMMSS` atau `YYYYMMDD-HHMMSS`, seperti `20263008-071500`).

**Contoh:**
`docs/changes/001-pembuatan-login-page-20263008-071500.html`

---

## 2. Standar Struktur dan Desain Konten HTML
Dokumen HTML harus dirancang rapi, modern, dan mandiri (*self-contained* dengan embedded CSS/styling yang elegan dan mudah dibaca). Struktur wajib mencakup:

1. **Header & Metadata:**
   - Judul Perubahan / Fitur
   - Nomor Urut & Tanggal/Waktu
   - Status (Contoh: Selesai / Terverifikasi)
2. **Ringkasan (Executive Summary):**
   - Latar belakang atau alasan perubahan
   - Dampak terhadap fungsionalitas sistem
3. **Daftar Berkas yang Terpengaruh:**
   - File baru (Added)
   - File yang dimodifikasi (Modified)
   - File yang dihapus (Deleted)
4. **Detail Teknis Implementasi:**
   - Rincian logika bisnis, arsitektur, atau endpoint/fitur baru
   - Potongan kode penting (*code snippets*) jika relevan
5. **Verifikasi & Pengujian:**
   - Langkah-langkah pengujian yang telah dilakukan
   - Hasil pengujian
6. **Catatan Tambahan & Dependensi:**
   - Dependensi / library baru jika ada
   - Breaking changes atau migrasi yang perlu diperhatikan
