# Aturan Notifikasi & Alert: Wajib SweetAlert2 (Larangan Alert Tradisional)

Dalam seluruh pengembangan antarmuka pengguna (frontend, dashboard admin, maupun modul klien) di dalam repositori ini, diberlakukan standar ketat mengenai dialog dan notifikasi pengguna:

## 1. Larangan Keras (Prohibited)
- **DILARANG KERAS** menggunakan dialog bawaan browser / JavaScript tradisional:
  - `window.alert(...)` atau `alert(...)`
  - `window.confirm(...)` atau `confirm(...)`
  - `window.prompt(...)` atau `prompt(...)`
- Penggunaan dialog tradisional dinilai merusak pengalaman pengguna (UX) dan tidak konsisten dengan estetika modern sistem.

## 2. Standar Wajib: SweetAlert2 (`Swal.fire`)
Semua bentuk dialog konfirmasi, pemberitahuan sukses, pesan kesalahan, peringatan, maupun prompt input WAJIB menggunakan **SweetAlert2** (`Swal` / `sweetalert2`).

### Standar Pola Implementasi:

#### A. Notifikasi Sukses / Informasi
```javascript
Swal.fire({
    icon: 'success',
    title: 'Berhasil!',
    text: 'Data berhasil disimpan.',
    timer: 2000,
    showConfirmButton: false
});
```

#### B. Notifikasi Kesalahan (Error)
```javascript
Swal.fire({
    icon: 'error',
    title: 'Terjadi Kesalahan',
    text: errorResponse?.data?.message || 'Gagal memproses permintaan.',
    confirmButtonColor: '#ef4444'
});
```

#### C. Dialog Konfirmasi Aksi Kritis (Hapus / Batal / Ubah Status)
```javascript
const result = await Swal.fire({
    title: 'Apakah Anda Yakin?',
    text: 'Tindakan ini tidak dapat dibatalkan!',
    icon: 'warning',
    showCancelButton: true,
    confirmButtonColor: '#ef4444',
    cancelButtonColor: '#6b7280',
    confirmButtonText: 'Ya, Lanjutkan!',
    cancelButtonText: 'Batal'
});

if (result.isConfirmed) {
    // Jalankan aksi API
}
```

#### D. Loading State / Processing Feedback
```javascript
Swal.fire({
    title: 'Memproses Permintaan...',
    text: 'Mohon tunggu sebentar',
    allowOutsideClick: false,
    didOpen: () => {
        Swal.showLoading();
    }
});
// Swal.close() dipanggil setelah request selesai
```

## 3. Integrasi dengan Vue.js & Axios
- Gunakan wrapper / utility terpusat (contoh: `@/utils/sweetalert.js` atau inject global `$swal`).
- Axios response interceptor otomatis menampilkan SweetAlert ketika menerima HTTP status >= 400 (kecuali request yang menangani error kustom secara lokal).
