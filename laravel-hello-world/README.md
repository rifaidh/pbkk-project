# Laporan Pembuatan Proyek Laravel Hello World

Proyek ini mengenalkan dua cara menampilkan respons di Laravel. Halaman `/halo` mengembalikan teks langsung dari route, sedangkan halaman `/halo-juga` menampilkan HTML dari Blade melalui controller.

## 1. Membuat proyek Laravel

Proyek `laravel-hello-world` dibuat menggunakan Composer dari folder PBKK. Lingkungan yang digunakan adalah Windows dengan PHP 8.2.12 dari XAMPP. Versi framework yang terpasang adalah Laravel 12.77.0.

```powershell
composer create-project "laravel/laravel:12.*" laravel-hello-world
cd laravel-hello-world
```

Pada percobaan awal, Composer sudah membuat folder proyek, tetapi pemasangan dependensi berhenti karena versi Laravel Pint yang dipilih membutuhkan PHP 8.3. Untuk latihan ini, Pint sebagai alat pemformat kode dilepas dari dependensi pengembangan, lalu pemasangan dilanjutkan dari folder proyek. Kamu bisa skip tahap ini jika pemasangan depedensi semua tanpa mengirimkan pesan error

```powershell
composer remove laravel/pint --dev --no-update
composer install
php artisan --version
```

## 2. Mengatur file `.env`

File `.env` menyimpan konfigurasi lokal. Jika file tersebut belum ada, salin `.env.example` terlebih dahulu.

```powershell
Copy-Item .env.example .env
```

Setelah pemasangan dependensi, Laravel sempat menampilkan `MissingAppKeyException` karena `APP_KEY` kosong. Perintah berikut mengisi kunci yang digunakan Laravel untuk enkripsi.

```powershell
php artisan key:generate
```

Konfigurasi sesi awal menggunakan database. Ketika halaman dibuka, Laravel mencoba membaca tabel `sessions`, sementara file SQLite belum tersedia. Pengaturan berikut membuat Laravel menyimpan sesi di `storage/framework/sessions` sehingga kedua halaman latihan dapat dibuka tanpa menyiapkan database.

```dotenv
SESSION_DRIVER=file
```

Simpan `.env`, lalu jalankan `php artisan config:clear` untuk membersihkan cache konfigurasi.

## 3. Menampilkan “Halo, bro” langsung dari route

Di `routes/web.php`, route `GET /halo` menjalankan fungsi yang langsung mengembalikan teks.

```php
use Illuminate\Support\Facades\Route;

Route::get('/halo', function () {
    return 'Halo, bro';
});
```
  
<img width="400" alt="image" src="https://github.com/user-attachments/assets/d328c739-95c1-4037-b78d-f849859bf09b" />
  
Saat browser membuka `/halo`, Laravel menjalankan fungsi pada route tersebut dan mengirim teks **Halo, bro** sebagai respons.

## 4. Menampilkan “halo juga, bro” lewat controller dan view

Di `routes/web.php`, impor `SiteController` bersama import `Route`, lalu daftarkan halaman `/halo-juga`.

```php
use App\Http\Controllers\SiteController;

Route::get('/halo-juga', [SiteController::class, 'haloJuga']);
```

File `app/Http/Controllers/SiteController.php` mendefinisikan method `haloJuga()` yang mengembalikan view `halo_juga`.

```php
<?php

namespace App\Http\Controllers;

class SiteController extends Controller
{
    public function haloJuga()
    {
        return view('halo_juga');
    }
}
```

Laravel mencari view tersebut di `resources/views/halo_juga.blade.php`. Teks halaman ditulis langsung di dalam template Blade.

```html
<html>
    <head>
        <title></title>
    </head>
    <body>
        halo juga, bro
    </body>
</html>
```

Alurnya dimulai saat browser membuka `/halo-juga`. Laravel mencocokkan URL dengan route, memanggil `SiteController::haloJuga()`, lalu merender template dan mengirim HTML ke browser.
  
<img width="400" alt="image" src="https://github.com/user-attachments/assets/db2fa634-745a-4ca7-8e5e-b4cfa7075b7c" />
  
## 5. Menjalankan dan memeriksa hasil

Dari folder `laravel-hello-world`, jalankan server lokal.

```powershell
php artisan serve
```

Buka dua alamat berikut dan cocokkan tampilannya. Jika Artisan memakai port lain, ikuti alamat di terminal.

| Halaman | Hasil yang diharapkan | Sumber tampilan |
| --- | --- | --- |
| [`/halo`](http://127.0.0.1:8000/halo) | Halo, bro | Fungsi langsung di `routes/web.php` |
| [`/halo-juga`](http://127.0.0.1:8000/halo-juga) | halo juga, bro | `SiteController::haloJuga()` dan `halo_juga.blade.php` |

