# Project UAS Pemrograman Web: Data Barang

Nama: ... | NIM: ... | Kelas: ...

## Deskripsi
Aplikasi pengelolaan data barang dengan PHP OOP, struktur modular, routing `.htaccess`, dan Tailwind CSS (mobile first).

## Fitur
| Fitur | Admin | User |
|---|---|---|
| Login dan logout | Ya | Ya |
| Lihat, cari, filter kategori, pagination | Ya | Ya |
| Tambah, ubah, hapus, upload gambar | Ya | Tidak |

## Struktur direktori
    index.php       front controller dan routing
    .htaccess       URL rewrite dan proteksi folder
    config.php      konfigurasi database
    database.sql    tabel dan data awal
    class/          Database, Auth, Barang (OOP)
    module/auth/    login, logout
    module/barang/  daftar, form, hapus
    assets/products/ ilustrasi katalog untuk barang tanpa gambar unggahan
    template/       header, footer
    uploads/        gambar barang
    screenshots/    tangkapan layar

## Routing
`/login`, `/` (daftar), `/tambah`, `/ubah/{id}`, `/hapus/{id}`, `/logout`

## Penjelasan program
1. `.htaccess` mengarahkan semua URL ke `index.php`.
2. `index.php` mencocokkan URL dengan daftar route, memeriksa login dan role, lalu memuat modul.
3. `Database` memakai PDO prepared statement (mencegah SQL injection).
4. `Auth` memverifikasi password dengan `password_verify`.
5. `Barang` menangani CRUD, pencarian, dan pagination (6 data per halaman).
6. Keamanan tambahan: token CSRF, escape output, validasi upload.

## Instalasi (XAMPP, PHP 8.0+)
1. Salin folder ke `htdocs/uas-web`.
2. Jalankan Apache dan MySQL.
3. Import `database.sql` lewat phpMyAdmin.
4. Sesuaikan `config.php` termasuk `NOMOR_WHATSAPP_TOKO` (angka saja dengan kode negara, misalnya `62812...`), lalu buka `http://localhost/uas-web/`.

Internet dibutuhkan untuk memuat Tailwind CDN.

## Akun
- admin / admin123
- user / user123

## Screenshot
Simpan gambar di `screenshots/` dengan nama berikut.

![Login](screenshots/login.png)
![Daftar (admin)](screenshots/admin.png)
![Tambah](screenshots/tambah.png)
![Ubah](screenshots/ubah.png)
![Hapus](screenshots/hapus.png)
![Pencarian](screenshots/filter.png)
![Pagination](screenshots/pagination.png)
![Daftar (user)](screenshots/user.png)
![Tampilan HP](screenshots/mobile.png)

## Link
- Video (maks. 10 menit): ...
- Demo: ...
- Dokumentasi PDF: ...
