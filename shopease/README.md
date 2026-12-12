# ShopEase

ShopEase adalah toko online berbasis CodeIgniter 4, MariaDB, dan Bootstrap 5.2. Storefront digunakan pelanggan untuk berbelanja. Panel toko digunakan admin dan operator sesuai hak akses masing-masing.

## Menjalankan di Windows dengan XAMPP

1. Jalankan **MySQL** di XAMPP Control Panel. Jalankan **Apache** jika ingin membuka [phpMyAdmin](http://localhost/phpmyadmin/).
2. Buka phpMyAdmin dan pilih `db_shopease`. Untuk instalasi baru, buat database kosong dengan nama tersebut. Simpan ekspor cadangan sebelum menerapkan perubahan pada database yang sudah digunakan.
3. Buka terminal di folder `shopease`. Pastikan PHP dan Composer dapat dipanggil, lalu jalankan:

   ```powershell
   composer install
   ```

4. Jika `.env` belum ada, salin file `env` menjadi `.env`. Untuk konfigurasi bawaan XAMPP, gunakan pengaturan berikut. Sesuaikan username, password, atau port jika berbeda.

   ```dotenv
   CI_ENVIRONMENT = development
   app.baseURL = 'http://localhost:8080/'
   database.default.hostname = 127.0.0.1
   database.default.database = db_shopease
   database.default.username = root
   database.default.password =
   database.default.DBDriver = MySQLi
   database.default.port = 3306
   ```

5. Lengkapi skema, isi data demo, dan jalankan server:

   ```powershell
   php spark migrate
   php spark db:seed ShopEaseSeeder
   php spark serve
   ```

6. Buka [http://localhost:8080/](http://localhost:8080/). Untuk memeriksa tabel dan relasi, buka `db_shopease` melalui phpMyAdmin.

Migrasi memakai [schema.sql](app/Database/schema.sql). Skrip yang sama bisa dijalankan dari tab **SQL** di phpMyAdmin setelah memilih `db_shopease`. Gunakan struktur awal sesuai Hands-on Lab. Migrasi mempertahankan tabel inti dan menambahkan relasi alamat serta modul keranjang, pembayaran, dan pengiriman. Seeder mengisi 3 kategori dan 15 produk beserta akun demo. Menjalankan seeder kembali mempertahankan harga, stok, dan akun yang sudah ada.

### Akun demo lokal

Password untuk seluruh akun demo adalah `ShopEaseDemo2026!`.

| Role | Email | Akses |
| --- | --- | --- |
| Admin | `admin@shopease.test` | Dashboard, kategori, produk, pelanggan, pesanan, verifikasi, pengiriman, laporan |
| Operator | `operator@shopease.test` | Kategori, produk, daftar/detail pesanan, dan pengiriman |
| Customer 1 | `customer1@shopease.test` | Keranjang, checkout, pembayaran, riwayat |
| Customer 2 | `customer2@shopease.test` | Uji pemisahan data antar akun |

### Praktikum autentikasi

Untuk instalasi ShopEase yang sudah berjalan, jalankan `php spark migrate` sebelum mencoba `/register`. Migrasi menambahkan `phone`, `address`, dan `updated_at` pada tabel `users`. ShopEase memakai `users.id` sebagai primary key karena kolom itu sudah direferensikan oleh keranjang, pesanan, dan tabel terkait.

Pendaftaran publik membuat akun customer. Nomor telepon dan alamat opsional. Setelah login, customer masuk ke `/`, admin ke `/admin`, dan operator ke `/operator`. Logout menggunakan `POST /logout` melalui tombol **Keluar**.

Untuk menguji admin atau operator dengan akun sendiri, daftarkan dua akun uji melalui `/register`, lalu ubah role melalui tab **SQL** pada database `db_shopease` di phpMyAdmin. Ganti alamat contoh berikut dengan email yang terdaftar, lalu login ulang.

```sql
UPDATE users SET role = 'admin' WHERE email = 'admin@shopease.example';
UPDATE users SET role = 'operator' WHERE email = 'operator@shopease.example';
```

## Urutan Hands-on Lab

| Praktikum | Hasil di aplikasi |
| --- | --- |
| 1–2 | Setup CI4, koneksi MariaDB, migrasi tabel, data demo |
| 3 | Homepage, navigasi, Tentang, Kontak |
| 4–5 | CRUD kategori dan produk, stok, unggah foto |
| 6 | Registrasi, login, logout, perlindungan CSRF dan role |
| 7–8 | Katalog, pencarian, filter, urutan harga, pagination, detail, keranjang |
| 9 | Alamat baru/tersimpan, checkout, snapshot item dan harga, riwayat |
| 10 | Bukti pembayaran, verifikasi/tolak, kurir, resi, status pengiriman |
| 11 | Dashboard, laporan per periode/status, grafik penjualan, produk terlaris |
| 12 | Skenario pengujian dan konfigurasi deployment |

## Praktikum Product Management

Jalankan `php spark migrate`, lalu login sebagai admin atau operator dan buka **Produk** (`/admin/products`) atau **Kategori** (`/admin/categories`). Migrasi menambahkan slug produk, tanggal pembaruan, dan tabel `product_images`. Foto produk lama masuk ke galeri sebagai gambar utama.

- Daftar produk memuat ringkasan katalog, pencarian nama, filter kategori dan stok, serta pagination. Stok rendah berarti 1–5 unit. Produk dengan stok 0 tetap bisa disimpan.
- Form tambah dan edit menerima hingga 10 gambar per produk dalam format JPG, PNG, atau WebP, maksimal 2 MB per gambar. Form edit dapat mengubah gambar utama atau menghapus gambar tertentu.
- Status **Nonaktif** menyembunyikan produk dari katalog. Tombol **Hapus** menghapus produk dan galerinya jika belum dirujuk oleh keranjang atau pesanan.

## Aturan transaksi

- Stok dikurangi saat checkout berhasil. Pesanan yang belum dibayar atau bukti pembayarannya ditolak dapat dibatalkan untuk mengembalikan stok.
- Ongkos kirim versi praktikum Rp0. Pembayaran memakai transfer manual dan unggah JPG, PNG, atau WebP maksimal 2 MB. Atur instruksi transfer nyata dengan `shop.paymentInstructions` di `.env` jika diperlukan.
- Admin menyetujui atau menolak bukti pembayaran. Bukti yang ditolak dapat diunggah ulang. Admin atau operator mengisi kurir dan resi, lalu menandai pesanan diterima.
- Kategori dapat dihapus setelah seluruh produk di dalamnya dipindahkan atau dihapus.

## Struktur

- `app/Config/Routes.php` mendefinisikan URL storefront dan panel toko.
- `app/Controllers/` dan `app/Controllers/Admin/` menangani request serta validasi.
- `app/Models/` mengakses tabel. `app/Libraries/` menangani transaksi, perubahan status, dan upload.
- `app/Views/` berisi template Bootstrap. Foto produk berada di `public/uploads/products/`. Bukti transfer tersimpan di `writable/payments/` dan dilayani melalui rute yang memeriksa akses.

## Skenario pengujian

| Alur | Hasil yang diharapkan |
| --- | --- |
| Daftar → masuk → keluar | Akun baru memiliki role customer dan email duplikat ditolak |
| Akses admin sebagai tamu/customer | Tamu diarahkan ke login, customer menerima HTTP 403 |
| Buat/edit kategori dan produk | Foto valid masuk ke galeri. Kategori yang punya produk tidak bisa dihapus |
| Pilih lalu hapus gambar utama | Gambar tersisa berikutnya menjadi gambar utama |
| Cari, filter, urutkan, buka detail | Hanya produk aktif muncul. Filter tetap aktif saat pindah halaman |
| Ubah jumlah keranjang melebihi stok | Perubahan ditolak |
| Checkout dengan harga yang dikirim dari browser | Total mengikuti data database. Pengiriman ulang form tidak menggandakan pesanan |
| Unggah HTML sebagai bukti bayar | File ditolak. Bukti valid dapat disetujui/ditolak admin |
| Customer 2 membuka order milik Customer 1 | HTTP 404 |
| Operator mengelola produk atau kategori | Akses diizinkan |
| Operator membuka verifikasi pembayaran | HTTP 403 |
| Admin verifikasi → operator isi resi → tandai diterima | Pesanan berubah ke Diproses, Dikirim, lalu Selesai |
| Batalkan pesanan sebelum pembayaran diverifikasi | Status dibatalkan dan stok kembali |
| Buka laporan pada tanggal transaksi | Nilai transaksi dan produk terlaris tampil |

Pada pengujian lokal dengan salinan MariaDB 10.4.32, migrasi berhasil melengkapi lima tabel awal dan seeder menghasilkan 15 produk. Skema SQL juga berhasil diimpor dua kali ke database kosong. Uji HTTP mencakup alur dari pendaftaran sampai laporan, termasuk otorisasi, validasi upload, penolakan checkout saat stok berubah, dan pengembalian stok saat pembatalan.

## Deployment

Gunakan document root `public/`, PHP yang memenuhi persyaratan `composer.json`, dan MariaDB. Set `CI_ENVIRONMENT = production`, `app.baseURL` HTTPS, `app.forceGlobalSecureRequests = true`, dan `cookie.secure = true`. Gunakan akun database khusus. Siapkan izin tulis untuk `writable/` dan `public/uploads/products/`. Jalankan migrasi dengan akun yang memiliki izin skema, buat akun admin lokal dengan password unik, dan pastikan akun demo tidak ikut dipindahkan ke production.
