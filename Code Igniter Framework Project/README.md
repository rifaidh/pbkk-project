# Laporan Proyek PBKK

## Bab I. Penerapan CodeIgniter pada Sisma Akademik


Sisma Akademik digunakan sebagai proyek latihan CodeIgniter 4. Hasilnya berupa aplikasi pengelolaan data mahasiswa, dosen, dan mata kuliah dengan unggah foto serta akses Admin dan Staf.

### 1.1 Instalasi dan Konfigurasi CodeIgniter

Sisma Akademik memakai CodeIgniter **4.7.7** dan PHP **8.2 atau lebih baru**. Composer memasang dependensi proyek. Dari PowerShell di folder `sisma-akademik`, jalankan langkah berikut untuk menyiapkan instalasi lokal.

```powershell
composer install
if (-not (Test-Path .env)) { Copy-Item env .env }
```

File `.env` mengatur mode `development`, URL `http://localhost:8080/`, dan koneksi ke database MariaDB `sisma_akademik` melalui driver `MySQLi`. Langkah migrasi, pengisian data demo, dan cara menjalankan server dijelaskan pada Bab II.

### 1.2 Router dan Controller

Route `GET /` memanggil `Dashboard::index()`. Route tersebut memakai filter `auth` sehingga pengguna perlu login sebelum membuka dashboard.

```php
// app/Config/Routes.php
$routes->get('/', 'Dashboard::index', ['filter' => 'auth']);
```

`Dashboard::index()` menggunakan model mahasiswa, dosen, dan mata kuliah untuk menyiapkan data ringkasan, lalu meneruskannya ke view `dashboard/index`. Untuk halaman daftar seperti `GET /mahasiswa`, controller modul menggunakan method `index()` dari `AcademicCrud` untuk menampilkan hasil pencarian dan paginasi.

### 1.3 Bootstrap pada View

View `app/Views/academic/index.php` dipakai bersama oleh modul mahasiswa, dosen, dan mata kuliah. Kelas Bootstrap `table` memberi gaya dasar tabel, `align-middle` meratakan isi sel secara vertikal, dan `table-responsive` membuat tabel dapat digeser saat ruang layar sempit.

```html
<div class="table-responsive">
    <table class="table app-table align-middle mb-0">
        <!-- Kepala dan baris tabel dirender oleh view. -->
    </table>
</div>
```

Baris tabel diisi dari `$records` yang dikirim controller. Formulir tambah dan edit juga menggunakan komponen Bootstrap di `app/Views/academic/form.php`.

### 1.4 Template Bootstrap SB Admin

Top bar dan sidebar diletakkan di `app/Views/layouts/sb_admin.php`. Layout tersebut memuat `styles.css` dan `scripts.js` dari `public/assets/sb-admin/`. Setiap view memasukkan isi halamannya ke bagian `content`.

```php
<?= $this->extend('layouts/sb_admin') ?>
<?= $this->section('content') ?>
<!-- Konten halaman akademik -->
<?= $this->endSection() ?>
```

Layout memanggil `$this->renderSection('content')` untuk menampilkan isi halaman. JavaScript SB Admin menangani tombol buka dan tutup sidebar.

### 1.5 Model dan CRUD Data Akademik

`MahasiswaModel`, `DosenModel`, dan `MataKuliahModel` mengakses tabel masing-masing. Sebagai contoh, `MahasiswaModel` mendefinisikan tabel dan kolom yang boleh ditulis.

```php
// app/Models/MahasiswaModel.php
protected $table = 'mahasiswa';
protected $allowedFields = ['nim', 'nama', 'email', 'prodi', 'angkatan', 'foto'];
```

Ketiga modul berbagi alur CRUD melalui `AcademicCrud`. Controller masing-masing menentukan field dan aturan validasinya, termasuk keunikan NIM, NIDN, atau kode mata kuliah.

| Operasi | Ringkasan kode |
| --- | --- |
| Create | `create()` meneruskan data ke `saveRecord()`, lalu model menyimpannya dengan `insert($data)`. |
| Read | `index()` mencari dan mengurutkan data, lalu memanggil `paginate(10)` untuk menampilkan daftar. |
| Update | `edit($id)` memuat data lama ke formulir. `update($id)` meneruskan perubahan ke `saveRecord($id)` untuk disimpan. |
| Delete | `delete($id)` memeriksa aturan penghapusan, lalu memanggil `$model->delete($id)`. |

### 1.6 Penanganan File Upload

Foto mahasiswa dan dosen bersifat opsional. Formulir memakai `multipart/form-data` untuk kedua modul tersebut. `AcademicCrud` mengambil file dari field `foto` dan memvalidasi gambar JPG, PNG, atau WebP hingga 2 MB dengan dimensi maksimal 4000 × 4000 piksel.

```php
// app/Libraries/AcademicPhoto.php, di dalam method store()
$extension = self::EXTENSIONS[$file->getMimeType()];
$name = bin2hex(random_bytes(16)) . '.' . $extension;

return $file->store('akademik', $name);
```

File disimpan di `writable/uploads/akademik/`. Aplikasi menyimpan path relatifnya di kolom `foto` dan menampilkannya lewat route seperti `GET /mahasiswa/{id}/foto`. Saat edit tanpa file baru, foto lama tetap dipakai. Jika penggantian berhasil disimpan, file lama dihapus.

### 1.7 Pengaturan Akses User

`DemoSeeder` membuat akun Admin dan Staf dengan kata sandi berbentuk hash. Controller `Auth` memverifikasi kata sandi dan menyimpan identitas serta peran di sesi. `AuthFilter` memeriksa sesi untuk halaman data dan mewajibkan peran Admin pada route tambah, edit, dan hapus.

```php
// app/Config/Routes.php, di dalam perulangan route modul
$routes->get($path, $controller . '::index', ['filter' => 'auth']);
$routes->post($path . '/(:num)/hapus', $controller . '::delete/$1', ['filter' => 'auth:admin']);
```

`AcademicCrud` mengirim nilai `$isAdmin` ke view untuk mengatur tombol **Tambah** dan kolom **Aksi**. Staf tetap dapat membuka daftar dan melihat foto. Jika staf mengakses halaman edit secara langsung, filter mengembalikan status **403**. Formulir POST dilindungi token CSRF.

## Bab II. Proyek Sisma Akademik

[Direktori `sisma-akademik`](./sisma-akademik)

### 2.1 Gambaran proyek

Sisma Akademik adalah aplikasi web untuk mengelola data mahasiswa, dosen, dan mata kuliah. Dashboard menampilkan jumlah data tiap modul, mahasiswa yang baru ditambahkan, dan ringkasan jumlah mahasiswa per program studi. Ketiga modul menyediakan daftar, pencarian, dan paginasi. Admin dapat menambah, mengubah, dan menghapus data, sedangkan staf memiliki akses baca.
  
<img width="800" alt="Screenshot 2026-12-11 201616" src="https://github.com/user-attachments/assets/2cd117e1-5d5c-4c8f-9196-4506d2939660" />
  
Aplikasi dibangun dengan **CodeIgniter 4.7**, **PHP 8.2+**, dan **Bootstrap 5** melalui template **SB Admin 7**. Data disimpan di **MariaDB** melalui driver **MySQLi**. Database lokal dijalankan oleh XAMPP dan dapat dikelola melalui phpMyAdmin.

### 2.2 Struktur kode dan basis data

| Lokasi | Isi utama |
| --- | --- |
| `env`, `.env`, `app/Config/` | Contoh konfigurasi, pengaturan lokal, serta konfigurasi router dan database di `Routes.php` dan `Database.php`. |
| `app/Controllers/` | `Dashboard.php` dan `Auth.php` mengatur dashboard dan autentikasi. `Mahasiswa.php`, `Dosen.php`, dan `MataKuliah.php` menentukan field dan validasi modul. Logika bersama ada di `AcademicCrud.php`. |
| `app/Models/` | Model untuk pengguna, mahasiswa, dosen, dan mata kuliah. Daftar data dapat dicari dan dipaginasi. NIM, NIDN, dan kode mata kuliah dijaga tetap unik. |
| `app/Views/` dan `public/assets/sb-admin/` | View dashboard dan login, view daftar dan formulir yang dipakai bersama, layout utama, serta aset CSS dan JavaScript SB Admin. |
| `app/Filters/AuthFilter.php` | Alias `auth` memeriksa sesi dan `auth:admin` melindungi route perubahan. Formulir POST menggunakan token CSRF. |
| `app/Libraries/AcademicPhoto.php` dan `writable/uploads/akademik/` | Foto opsional berformat JPG, PNG, atau WebP, maksimal 2 MB dan 4000 × 4000 piksel. Berkas disimpan di luar folder publik. |
| `app/Database/Migrations/`, `app/Database/Seeds/`, dan `sisma_akademik.sql` | Migrasi mendefinisikan tabel dan relasi. `DemoSeeder` menyiapkan data contoh dan akun demo. File SQL memuat skema dan data awal proyek. |

Database `sisma_akademik` memiliki empat tabel utama, yaitu `users`, `mahasiswa`, `dosen`, dan `mata_kuliah`. Relasi `mata_kuliah.dosen_id` menunjuk ke dosen pengampu. Dosen yang masih mengampu mata kuliah perlu dilepas atau diganti sebelum datanya dapat dihapus. Tabel `migrations` mencatat migrasi yang sudah diterapkan.

### 2.3 Panduan instalasi ulang di Windows

**Prasyarat**  
Siapkan folder proyek `sisma-akademik`, XAMPP dengan PHP 8.2 atau lebih baru, dan Composer. Pastikan perintah `php` dan `composer` tersedia di PowerShell. Aktifkan ekstensi `intl`, `mbstring`, `fileinfo`, dan `mysqli`.

1. **Siapkan dependensi dan konfigurasi.** Buka PowerShell di folder `sisma-akademik`. Jika folder `vendor` belum ada, jalankan `composer install`. Buat `.env` dari template bila belum tersedia.

   ```powershell
   if (-not (Test-Path .env)) { Copy-Item env .env }
   ```

2. **Siapkan database kosong.** Jalankan **Apache** dan **MySQL** di XAMPP. Untuk instalasi baru, buat database `sisma_akademik` di [phpMyAdmin](http://localhost/phpmyadmin/). Database kosong juga bisa dibuat dari terminal dengan `php spark db:create sisma_akademik`.
3. **Periksa `.env`.** Pastikan `database.default.database` berisi `sisma_akademik` dan `CI_ENVIRONMENT` bernilai `development` untuk menjalankan `DemoSeeder`. Konfigurasi bawaan memakai MariaDB di `127.0.0.1:3306`, driver `MySQLi`, serta akun lokal `root` dengan kata sandi kosong. Sesuaikan pengaturan tersebut dengan instalasi XAMPP setempat.
4. **Jalankan migrasi dan seeder.** Perintah pertama membuat tabel dan relasi. Perintah kedua mengisi akun Admin dan Staf serta data contoh mahasiswa, dosen, dan mata kuliah.

   ```powershell
   php spark migrate
   php spark db:seed DemoSeeder
   ```

5. **Jalankan aplikasi.** Dari folder proyek, jalankan perintah berikut dan buka [http://localhost:8080/](http://localhost:8080/).

   ```powershell
   php spark serve
   ```

Untuk mempertahankan data lama saat pindah instalasi, ekspor database yang sedang dipakai lewat phpMyAdmin dan cadangkan folder `writable/uploads/akademik`. Pulihkan keduanya menggunakan hasil cadangan tersebut.

### 2.4 Akun demo dan cek instalasi

| Peran | Email | Kata sandi demo | Hak akses |
| --- | --- | --- | --- |
| Admin | `admin@sisma.test` | `AdminSisma!2026` | Melihat, mencari, menambah, mengubah, dan menghapus data. |
| Staf | `staf@sisma.test` | `StafSisma!2026` | Melihat dashboard, daftar, dan foto serta mencari data. |

Cek instalasi dengan login sebagai Admin dan buka ketiga modul data. Tambahkan satu data contoh, lalu coba ubah dan hapus. Setelah itu, login sebagai Staf untuk memastikan daftar dapat dibuka, tombol perubahan disembunyikan, dan halaman edit menampilkan **403 Akses ditolak** saat diakses langsung.

Pengujian proyek pada MariaDB 10.4.32 mencakup impor data, login, CRUD, unggah dan penggantian foto, relasi dosen pengampu, serta pembatasan akses pengguna.

## Bab III. Proyek NOMAD

[Direktori `toko-online`](./toko-online)

### 3.1 Gambaran proyek

NOMAD adalah aplikasi toko online perlengkapan outdoor di folder `toko-online`. Aplikasi memiliki dua area. Pembeli memakai storefront untuk melihat katalog, memfilter kategori, mencari produk, mengatur keranjang, dan melakukan checkout. Admin memakai panel terpisah untuk mengelola produk, mengunggah foto, melihat rincian pesanan, dan memperbarui statusnya.

<img width="800" alt="image" src="https://github.com/user-attachments/assets/8844c217-f880-4aba-88c3-efb353c26eb0" />
  
Checkout dapat dilakukan sebagai tamu atau dengan akun pembeli. Setiap pesanan memiliki invoice yang dapat dicetak dengan format `INV-YYYYMMDD-XXXXX`. Pesanan yang dibuat saat pembeli masuk tersimpan di riwayat akunnya.

### 3.2 Framework dan teknologi

| Teknologi | Penggunaan |
| --- | --- |
| PHP 8.2+ dan CodeIgniter 4.7.7 | Backend dengan pola MVC. Controller menangani permintaan, model mengakses data, dan view menghasilkan halaman. Versi framework tercatat di `composer.lock`. |
| Bootstrap 5.2.3 dan SB Admin 7.0.7 | Dasar tampilan storefront dan panel admin, dengan penyesuaian di `shop.css`. |
| JavaScript | Menambah produk ke keranjang dan memperbarui badge tanpa memuat ulang halaman. |
| MariaDB dan MySQLi | Menyimpan akun, produk, kategori, pesanan, rincian pesanan, dan sesi pengguna. |
| Composer, XAMPP, dan phpMyAdmin | Composer memasang dependensi. XAMPP menjalankan MariaDB dan Apache. phpMyAdmin dipakai untuk membuat dan memeriksa database lokal. |

### 3.3 Fitur aplikasi

#### Storefront pembeli

- **Katalog dan detail produk.** Pembeli bisa mencari produk, memfilter kategori, serta melihat harga dalam Rupiah dan stok yang tersedia.
- **Keranjang belanja.** Pembeli bisa menambah produk, mengubah jumlah, menghapus item, atau mengosongkan keranjang. Jumlah item pada navbar diperbarui saat produk ditambahkan.
- **Checkout dan invoice.** Pembeli bisa checkout sebagai tamu atau melalui akun. Aplikasi memvalidasi data penerima, harga, dan stok sebelum menyimpan pesanan. Invoice berformat `INV-YYYYMMDD-XXXXX` bisa dicetak.
- **Akun dan riwayat pesanan.** Pembeli dapat mendaftar, masuk, dan melihat riwayat pesanan yang dibuat setelah masuk ke akun.

#### Panel admin

- **Pengelolaan produk.** Admin dapat menambah, mengedit, dan mengarsipkan produk serta mengunggah foto. Produk yang diarsipkan hilang dari katalog, sementara rincian pesanan lama tetap tersedia.
- **Pengelolaan pesanan dan stok.** Admin dapat melihat rincian pesanan dan mengubah status `Pending`, `Processing`, `Completed`, atau `Cancelled`. Checkout mengurangi stok, dan pembatalan mengembalikannya.
- **Dashboard penjualan.** Admin dapat melihat jumlah pesanan masuk, jumlah produk aktif, dan omzet dari pesanan berstatus `Completed`.
  
<img width="800" alt="image" src="https://github.com/user-attachments/assets/815e86d0-09a2-4d9b-bc43-9b0883853274" />
  
### 3.4 Struktur kode

| Lokasi | Isi |
| --- | --- |
| `app/Config/Routes.php` dan `.env.example` | Pemetaan URL dan contoh konfigurasi aplikasi serta database. |
| `app/Controllers/` | Controller katalog, keranjang, checkout, dan akun pembeli. |
| `app/Controllers/Admin/` | Dashboard, pengelolaan produk, dan pengelolaan pesanan. |
| `app/Models/` dan `app/Filters/` | Akses data dan pembatasan halaman berdasarkan peran. |
| `app/Libraries/` | `ShopCart.php` untuk keranjang dan `OrderService.php` untuk transaksi serta stok. |
| `app/Views/shop/` dan `app/Views/admin/` | Template halaman pembeli dan admin. |
| `app/Commands/CreateAdmin.php` | Perintah Spark untuk membuat akun admin. |
| `app/Database/Migrations/` | Skema tabel NOMAD untuk `php spark migrate`. |
| `app/Database/Seeds/NomadCatalogSeeder.php` | Kategori dan empat produk contoh. |
| `database/toko_online.sql` | File SQL berisi skema database `toko_online` dan data katalog contoh. |
| `public/assets/` dan `public/uploads/products/` | CSS, JavaScript, aset visual, dan foto produk. |

#### Cuplikan kode

`app/Config/Routes.php` mengarahkan homepage ke katalog dan membedakan halaman checkout dari pengiriman formulir checkout.

```php
$routes->get('/', 'Catalog::index');
$routes->get('checkout', 'Checkout::index');
$routes->post('checkout', 'Checkout::place');
```

`app/Controllers/Checkout.php` meneruskan data penerima, kuantitas, harga saat checkout dibuka, ID pembeli jika ada, dan kunci checkout ke `OrderService`.

```php
$order = (new OrderService())->place($data, $cart->quantities(), $checkout['prices'], $userId, $key);
```

`OrderService` mengunci baris produk saat memproses pesanan, lalu membatalkan seluruh transaksi jika stok tidak cukup atau harga berubah. Kunci checkout mencegah pengiriman ulang formulir membuat pesanan ganda.

### 3.5 Cara menjalankan di desktop Windows

1. **Siapkan lingkungan.** Gunakan XAMPP dengan PHP 8.2 atau lebih baru dan Composer. Pastikan `php -v` dan `composer --version` bisa dijalankan di PowerShell. Aktifkan ekstensi `intl`, `mbstring`, `mysqli`, dan `fileinfo`.
2. **Siapkan aplikasi.** Buka PowerShell di folder `toko-online`, pasang dependensi, lalu salin konfigurasi contoh jika `.env` belum ada.

   ```powershell
   composer install --no-dev
   if (-not (Test-Path .env)) { Copy-Item .env.example .env }
   ```

3. **Siapkan database kosong.** Jalankan **Apache** dan **MySQL** di XAMPP. Untuk instalasi baru, buat database `toko_online` di [phpMyAdmin](http://localhost/phpmyadmin/) atau jalankan `php spark db:create toko_online`. Pastikan `database.default.database` di `.env` menunjuk ke nama yang sama. Konfigurasi contoh memakai MariaDB di `127.0.0.1:3306` dan akun lokal `root` dengan kata sandi kosong. Sesuaikan pengaturan jika instalasi XAMPP berbeda.
4. **Jalankan migrasi dan seeder.** Migrasi membuat tabel NOMAD. `NomadCatalogSeeder` mengisi kategori dan empat produk contoh.

   ```powershell
   php spark migrate
   php spark db:seed NomadCatalogSeeder
   ```

5. **Buat akun admin.** Ganti `admin@example.test` dengan email admin yang ingin dipakai. Gunakan kata sandi sepanjang 12 hingga 72 byte.

   ```powershell
   $password = Read-Host 'Kata sandi admin' -AsSecureString
   $env:SHOP_ADMIN_PASSWORD = [System.Net.NetworkCredential]::new('', $password).Password
   php spark toko:admin admin@example.test
   Remove-Item Env:SHOP_ADMIN_PASSWORD
   ```

6. **Jalankan server aplikasi.** Biarkan terminal terbuka selama aplikasi digunakan.

   ```powershell
   php spark serve --port 8092
   ```

   | Halaman | Alamat |
   | --- | --- |
   | Storefront pembeli | [http://localhost:8092/](http://localhost:8092/) |
   | Login admin | [http://localhost:8092/admin/masuk](http://localhost:8092/admin/masuk) |

   Jika port `8092` sedang dipakai, ganti port pada perintah Spark dan samakan `app.baseURL` di `.env`. Akun pembeli bisa dibuat lewat menu **Masuk**, lalu **Daftar akun**.
