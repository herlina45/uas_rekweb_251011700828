# PIXELAB — Creative Digital Skills Academy

> **"Make Your Ideas Take Shape."**

PIXELAB adalah aplikasi web manajemen dan katalog **Data Pelatihan Online** yang berfokus pada pengembangan keterampilan visual dan industri kreatif digital. Proyek ini dikembangkan untuk memenuhi Ujian Akhir Semester (UAS) mata kuliah **Rekayasa Web**.

- **Nama Mahasiswa:** Herlina Triansah
- **NIM:** 251011700828
- **Program Studi:** S1 Sistem Informasi — Universitas Pamulang
- **Nama Proyek Laravel:** `crud_uas_251011700828`
- **Database:** `db_uas_251011700828`
- **Repository GitHub:** `https://github.com/herlina45/uas_rekweb_251011700828`

---

## Fitur Utama

### Halaman Publik
- **Homepage (`/`):** Hero section editorial brutalist, kategori pelatihan kreatif digital, dan daftar pelatihan pilihan.
- **Katalog Pelatihan (`/katalog`):** Pencarian berdasarkan tema, mentor, atau platform serta filter berdasarkan kategori.
- **Detail Pelatihan (`/pelatihan/{id}`):** Informasi lengkap pelatihan meliputi gambar, tema, mentor (*Fictional Guest Mentor*), platform, waktu, kategori, deskripsi, durasi, biaya, dan level.
- **About PIXELAB (`/about`):** Profil akademi keterampilan kreatif digital serta disclaimer mengenai penggunaan karakter fiktif (*Fictional Guest Mentor*) untuk demonstrasi akademik.

### Halaman Admin (Terlindungi Autentikasi & Middleware)
- **Login & Logout Admin (`/login`, `/logout`):** Autentikasi berbasis session menggunakan `username` dan `password` yang di-hash.
- **Dashboard Admin (`/admin/dashboard`):** Ringkasan statistik jumlah pelatihan, kategori aktif, mentor terdaftar, sesi gratis, serta daftar pelatihan terbaru.
- **CRUD Data Pelatihan (`/admin/pelatihans`):** Tambah, lihat detail, edit, dan hapus data pelatihan lengkap dengan validasi input, konfirmasi penghapusan, serta pengelolaan upload gambar.
- **DataTables:** Pencarian, pengurutan kolom (sorting), dan paginasi interaktif pada daftar pelatihan admin.
- **Export PDF (`/admin/pelatihans/export/pdf`):** Unduh laporan data pelatihan online dalam format PDF.

---

## Teknologi yang Digunakan
- **Backend:** PHP 8.3+, Laravel 12+
- **Frontend:** Blade Template Engine, HTML5, CSS3, Bootstrap 5 (lokal), JavaScript & jQuery, DataTables
- **Database:** MySQL (XAMPP / phpMyAdmin)
- **Export PDF:** `barryvdh/laravel-dompdf`
