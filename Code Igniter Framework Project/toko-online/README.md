# NOMAD

Aplikasi CodeIgniter 4 dengan storefront pembeli, panel admin, dan database MariaDB. Tampilan memakai Bootstrap 5 dari template SB Admin. Katalog awal berisi empat produk contoh.

## Menjalankan di Windows dengan XAMPP

1. Jalankan **Apache** dan **MySQL** dari XAMPP Control Panel. Label MySQL di XAMPP menjalankan MariaDB.
2. Buka [phpMyAdmin](http://localhost/phpmyadmin/). Di tab **Import** pada halaman utama, pilih `database/toko_online.sql`, lalu jalankan impor. Skrip membuat database `toko_online`, skema termasuk tabel sesi, dan produk contoh.
3. Buka PowerShell di folder `toko-online`. Jalankan perintah ini jika dependensi belum terpasang dan file `.env` belum ada.

   ```powershell
   composer install
   Copy-Item .env.example .env
   ```

   Pastikan PHP CLI 8.2 atau lebih baru dan ekstensi `intl`, `mbstring`, `mysqli`, serta `fileinfo` aktif. Sesuaikan kredensial dan port MariaDB di `.env` jika berbeda dari konfigurasi bawaan `root`, kata sandi kosong, dan port 3306.

4. Buat akun admin. Ganti alamat email dan contoh kata sandi dengan nilai pilihanmu.

   ```powershell
   $env:SHOP_ADMIN_PASSWORD = 'ganti-dengan-kata-sandimu'
   php spark toko:admin admin@example.test
   Remove-Item Env:SHOP_ADMIN_PASSWORD
   ```

5. Jalankan aplikasi dan buka [storefront](http://localhost:8092/) atau [halaman masuk admin](http://localhost:8092/admin/masuk).

   ```powershell
   php spark serve --port 8092
   ```

Apache XAMPP digunakan untuk membuka phpMyAdmin. Jika aplikasi juga disajikan melalui Apache, arahkan `DocumentRoot` atau virtual host ke folder `public`, aktifkan `mod_rewrite`, dan sesuaikan `app.baseURL`.

## Alur penggunaan

- Pembeli dapat mencari produk, memfilter kategori, mengatur kuantitas di keranjang, dan checkout sebagai tamu atau dengan akun. Buka menu **Masuk**, lalu pilih **Daftar akun** agar pesanan berikutnya tampil di riwayat.
- Invoice menampilkan rincian pembelian dan dapat dicetak atau disimpan ke PDF dari dialog cetak browser. Pembeli tamu dapat membukanya selama sesi yang sama.
- Admin dapat menambah, mengedit, dan mengarsipkan produk. Foto JPG, PNG, atau WebP hingga 2 MB disimpan di `public/uploads/products`. Pengarsipan menghapus produk dari katalog dan mempertahankan rincian pembelian lama.
- Pesanan baru berstatus `Pending` dan langsung mengurangi stok. Admin dapat mengubah status ke `Processing`, `Completed`, atau `Cancelled`. Pembatalan mengembalikan stok. Membuka pesanan yang dibatalkan memakai stok lagi dan hanya bisa dilakukan jika stok mencukupi.
- Dashboard menampilkan omzet dari pesanan `Completed`, jumlah seluruh pesanan masuk, dan jumlah produk aktif.

## Struktur

| Lokasi | Isi |
| --- | --- |
| `app/Config/Routes.php` | Route storefront, autentikasi, dan panel admin |
| `app/Controllers` | Katalog, keranjang, checkout dan akun pembeli |
| `app/Controllers/Admin` | Dashboard, pengelolaan produk, dan pengelolaan pesanan |
| `app/Filters` | Pembatas akses akun pembeli dan admin |
| `app/Models` | Model pengguna, produk, kategori, dan pesanan |
| `app/Libraries` | Keranjang berbasis sesi dan transaksi pesanan |
| `app/Views` | Tampilan Bootstrap storefront dan admin |
| `database/toko_online.sql` | Skema MariaDB serta katalog contoh |
| `public/assets` dan `public/uploads/products` | Aset tampilan dan foto produk |

