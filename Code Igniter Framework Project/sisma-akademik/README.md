# Sisma Akademik

Sisma Akademik adalah aplikasi web untuk mengelola data mahasiswa, dosen, dan mata kuliah. Aplikasi menggunakan CodeIgniter 4.7, MariaDB, serta Bootstrap 5 melalui templat SB Admin 7.

## Menjalankan dengan XAMPP dan phpMyAdmin

1. Buka XAMPP Control Panel dan klik **Start** pada **Apache** dan **MySQL**. Label **MySQL** di panel XAMPP menjalankan MariaDB.
2. Buka [phpMyAdmin](http://localhost/phpmyadmin/). Dari halaman utama, pilih **Import** dan unggah `sisma_akademik.sql` dari folder proyek. File ini membuat database `sisma_akademik`, tabel, dan akun demo dari data awal aplikasi. Impor cukup sekali.
3. Masuk ke folder `sisma-akademik` di PowerShell. Jika file `.env` belum ada, jalankan `Copy-Item env .env`. Konfigurasi awal memakai host `127.0.0.1`, port `3306`, akun lokal `root`, dan kata sandi kosong seperti konfigurasi phpMyAdmin XAMPP di mesin ini. Sesuaikan nilai tersebut di `.env` jika instalasi XAMPP-mu berbeda.
4. Jalankan server aplikasi, lalu buka [http://localhost:8080](http://localhost:8080).

```powershell
& C:/xampp/php/php.exe spark serve
```

Jika folder `vendor` belum ada, jalankan `composer install` terlebih dahulu. Gunakan PHP 8.2 atau lebih baru dengan ekstensi `intl`, `mbstring`, `fileinfo`, dan `mysqli`. Bila port aplikasi berubah, sesuaikan `app.baseURL` di `.env`.

### Instalasi dari migrasi CodeIgniter

Untuk membuat database dari awal, buat database kosong bernama `sisma_akademik` dengan collation `utf8mb4_unicode_ci` di phpMyAdmin, kemudian jalankan perintah berikut. Gunakan jalur ini sebagai alternatif impor SQL.

```powershell
& C:/xampp/php/php.exe spark migrate
& C:/xampp/php/php.exe spark db:seed DemoSeeder
```

## Akun demo

| Role | Email | Kata sandi | Hak akses |
| --- | --- | --- | --- |
| Administrator | `admin@sisma.test` | `AdminSisma!2026` | Melihat, mencari, menambah, mengubah, dan menghapus data |
| Staf | `staf@sisma.test` | `StafSisma!2026` | Melihat dashboard, mencari data, dan melihat foto |

`DemoSeeder` mengisi data contoh dan akun pada lingkungan `development`. Jika dijalankan ulang, seeder menambahkan kembali data contoh yang hilang dan mempertahankan isian pada data contoh yang masih ada.

## Fitur dan kode

| Poin | Implementasi |
| --- | --- |
| Konfigurasi | `env` berisi contoh konfigurasi aplikasi. `.env` menyimpan konfigurasi lokal. `app/Config/Database.php` mengatur koneksi MariaDB melalui driver MySQLi. |
| Routing dan controller | `app/Config/Routes.php` mendaftarkan route dengan metode HTTP yang eksplisit. Controller Dashboard, Mahasiswa, Dosen, dan MataKuliah menangani halaman masing-masing. |
| Bootstrap dan SB Admin | `app/Views/layouts/sb_admin.php` memakai sidebar dan topbar SB Admin. View menggunakan komponen Bootstrap untuk tabel, formulir, tombol, dan pesan. |
| Model dan CRUD | Model di `app/Models` menangani akses database. `AcademicCrud` dipakai bersama oleh tiga modul untuk daftar, pencarian, paginasi, tambah, edit, dan hapus. |
| Upload | Foto mahasiswa dan dosen bersifat opsional dan disimpan di `writable/uploads/akademik`. Foto dibatasi ke JPG, PNG, atau WebP, maksimal 2 MB dan 4000 × 4000 piksel. |
| Akses user | `Auth` menangani login dan logout dengan sesi. `AuthFilter` melindungi route baca dan membatasi route perubahan ke admin. Semua formulir POST memakai token CSRF. |

Dashboard menampilkan jumlah mahasiswa, dosen, dan mata kuliah, beserta mahasiswa yang paling baru didaftarkan dan jumlah mahasiswa per program studi. Mata kuliah dapat memiliki satu dosen pengampu. Dosen yang masih mengampu harus diganti atau dilepas dari mata kuliahnya sebelum bisa dihapus.
