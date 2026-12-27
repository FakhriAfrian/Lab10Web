# Lab10Web - PHP OOP dan Framework Modular

**Nama:** Fakhri Afrian | **NIM:** 312410074 | **Program Studi:** Teknik Informatika
**Kampus:** Universitas Pelita Bangsa | **Mata Kuliah:** Pemrograman Web (Praktikum 10)

## Deskripsi
Aplikasi Toko Buku Kampus (lanjutan CRUD Lab9Web) yang dirombak memakai class library
`Form` dan `Database`, template bersama, front controller, routing whitelist, dan URL rewrite.
Modul: buku, artikel, kategori, dan login.

## Kebutuhan Perangkat
- PHP 8.1 atau lebih baru (ekstensi mysqli, mbstring)
- Apache dengan mod_rewrite (XAMPP/Laragon)
- MySQL/MariaDB, browser, Visual Studio Code

## Instalasi
1. Salin isi repository ke `htdocs/lab10_php_oop`.
2. Jalankan Apache dan MySQL.
3. Impor `database/latihan_oop.sql` melalui phpMyAdmin.
4. Buka http://localhost/lab10_php_oop/

Jika nama folder berbeda, ubah `RewriteBase` pada `.htaccess`. Pastikan `AllowOverride All`.

## Konfigurasi Database
Edit `config.php` (bawaan: host `localhost`, user `root`, password kosong, database `latihan_oop`).

Akun demo (hanya untuk latihan lokal): `siti@gmail.com` / `siti123`

## Struktur Folder
    lab10_php_oop/
    ├── .htaccess, config.php, index.php, README.md
    ├── class/     Form.php, Database.php
    ├── helpers/   functions.php
    ├── module/    home/ buku/ artikel/ kategori/ auth/
    ├── template/  header.php, sidebar.php, footer.php
    ├── assets/    css/ img/
    ├── database/  latihan_oop.sql
    └── latihan/   mobil, mahasiswa, pewarisan, form_input, simpan, koneksi, users, produk

## Daftar Route
| Route | Fungsi | Login |
|---|---|---|
| /home/index, /home/profil | Beranda, profil | Tidak |
| /buku/index, /artikel/index, /kategori/index | Daftar data | Tidak |
| /buku/tambah, /buku/ubah?id=N, /buku/hapus | CRUD buku | Ya |
| /artikel/tambah, /artikel/ubah?id=N, /artikel/hapus | CRUD artikel | Ya |
| /kategori/tambah, /kategori/ubah?id=N, /kategori/hapus | CRUD kategori | Ya |
| /auth/login, /auth/logout | Masuk, keluar | Tidak |

Route lain menghasilkan 404. Route hapus hanya memproses POST dengan token CSRF.

## Langkah Pengujian
1. Buka file di `latihan/` (contoh: `/lab10_php_oop/latihan/mobil.php`).
2. Buka `/artikel/tambah` tanpa login: harus dialihkan ke halaman masuk.
3. Login, lalu uji tambah, ubah, dan hapus pada buku, artikel, dan kategori.
4. Kirim form artikel kosong: pesan validasi tampil dan isian tidak hilang.
5. Buka `/admin/rahasia`: harus tampil 404.

> Folder `latihan/` hanya untuk praktikum lokal; hapus sebelum aplikasi dipublikasikan.
