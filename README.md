# SoalKu - Platform Ujian Online

Aplikasi web berbasis PHP Native untuk manajemen ujian online (Bank Soal, Paket Ujian, Kategori) dengan antarmuka yang bersih dan interaktif. Dibuat untuk memenuhi kriteria Ujian Akhir Semester Praktikum Pemrograman Web 1.

## Fitur Utama (Sesuai Spesifikasi UAS)

1. **Autentikasi Aman**: Login dengan session dan password terenkripsi (`password_hash` & `password_verify`).
2. **Dashboard Spesifik**: Tampilan Sidebar khusus untuk Admin dan Siswa.
3. **Manajemen Kategori & Paket Ujian**: Create, Read, Update, Delete (CRUD) penuh.
4. **Bank Soal**: Mendukung soal Pilihan Ganda (A, B, C, D) dan True/False.
5. **Mode Ujian**: Halaman khusus saat siswa mengerjakan ujian dengan timer dan progress bar (menggunakan Vanilla JavaScript).
6. **Search & Pagination**: Live search menggunakan JavaScript dan paginasi data pada tabel (contoh: di halaman Manajemen Paket Ujian).
7. **Responsif**: Dapat diakses dengan baik melalui perangkat *mobile* maupun desktop.

## Persyaratan Sistem
- Web Server lokal: **Laragon** atau **XAMPP**
- PHP versi 8.0 atau lebih baru
- MySQL / MariaDB

## Cara Menginstal dan Menjalankan

1. Clone repositori ini atau salin folder proyek ke dalam direktori `C:\laragon\www\` (untuk Laragon) atau `C:\xampp\htdocs\` (untuk XAMPP).
   ```bash
   git clone https://github.com/username/soalku.git
   ```
2. Buka **phpMyAdmin** atau *Database Manager* lainnya.
3. Buat database baru bernama `quizz_uas`.
4. Import file `database.sql` yang tersedia di *root* direktori proyek ke dalam database tersebut. File ini sudah berisi kerangka tabel dan contoh data *record*.
5. Sesuaikan file konfigurasi database jika diperlukan (lokasi: `includes/config.php`). Secara *default*, kredensialnya adalah `root` dan tanpa password (`""`).
6. Akses proyek melalui browser di alamat:
   ```text
   http://localhost/soalKu
   ```

## Akun Uji Coba Terdaftar
- **Admin**
  - Username/Email: `admin@gmail.com`
  - Password: `password` (jika tidak bisa, daftarkan ulang melalui register.php lalu ubah role menjadi 'admin' di database).
- **User / Siswa**
  - Username/Email: `user@gmail.com`
  - Password: `password`

## Screenshot
*(Harap lengkapi tautan gambar ini sebelum dikumpulkan / push)*

### Halaman Beranda (Landing Page)
![Halaman Beranda](assets/img/ss-beranda.png)

### Dashboard Admin & Daftar Data (Dengan Paginasi)
![Daftar Data](assets/img/ss-daftar.png)

### Form Tambah & Edit Data
![Form CRUD](assets/img/ss-form.png)

### Tampilan Ujian & Fitur JS
![Mengerjakan Ujian](assets/img/ss-ujian.png)

### Tampilan Responsif (Mobile)
![Tampilan Mobile](assets/img/ss-mobile.png)

---
*Dibuat untuk Praktikum Pemrograman Web 1*
