# Laporan Implementasi Sistem Autentikasi ShopEase

Implementasi menggunakan CodeIgniter 4, MariaDB melalui MySQLi, dan Bootstrap 5 pada proyek ShopEase.

## 1. Tujuan dan hasil pekerjaan

Modul autentikasi mencakup registrasi customer, login, pengelolaan sesi, pembatasan akses berdasarkan role, dan logout. Pengguna publik dapat mendaftar dan masuk dari storefront. Admin dan operator menggunakan halaman kerja yang sudah tersedia di ShopEase sesuai izin masing-masing.
  
<img width="800" alt="image" src="https://github.com/user-attachments/assets/f8697857-dd9a-4eed-a8f7-e869d17a2348" />
  
## 2. Database dan konfigurasi koneksi

Aplikasi memakai database `db_shopease` serta tabel `users` yang sudah tersedia. Panduan memakai primary key `id_user`. Implementasi memakai `users.id` karena kolom ini sudah menjadi rujukan foreign key pada keranjang, pesanan, dan tabel terkait. Email memiliki indeks unik dan password disimpan dalam kolom `VARCHAR(255)`.

Migrasi `2026-12-12-000003_AddUserRegistrationFields.php` menambah `phone`, `address`, dan `updated_at` dengan mengecek kolom yang sudah ada.

~~~php
$missing = array_diff_key($fields, array_flip($this->db->getFieldNames('users')));
if ($missing !== []) {
    $this->forge->addColumn('users', $missing);
}
~~~

Pengaturan berikut adalah contoh `.env` untuk pengembangan lokal dengan XAMPP. Sesuaikan username, password, atau port dengan konfigurasi MariaDB yang digunakan.

~~~dotenv
CI_ENVIRONMENT = development
app.baseURL = 'http://localhost:8080/'
database.default.hostname = 127.0.0.1
database.default.database = db_shopease
database.default.username = root
database.default.password =
database.default.DBDriver = MySQLi
database.default.port = 3306
~~~

## 3. UserModel

`UserModel` mengatur akses ke tabel `users`. `allowedFields` menentukan kolom yang boleh diisi melalui model. `useTimestamps` mengaktifkan pengisian `created_at` dan `updated_at`.

~~~php
protected $table = 'users';
protected $primaryKey = 'id';
protected $returnType = 'array';
protected $allowedFields = ['name', 'email', 'password', 'role', 'phone', 'address'];
protected $useTimestamps = true;
~~~

## 4. AuthController

### Registrasi

`register()` menampilkan formulir dan `store()` memproses kiriman. Nama minimal tiga karakter, email harus valid dan unik, password minimal delapan karakter, serta konfirmasi harus sama. Nomor telepon dan alamat bersifat opsional. Email dinormalisasi dengan menghapus spasi di kedua ujung dan mengubahnya menjadi huruf kecil. Saat validasi gagal, isian non-password dikembalikan ke formulir.
  
<img width="800" alt="image" src="https://github.com/user-attachments/assets/07d09ee8-db45-4712-8861-39ca3e337557" />
  
Setelah validasi, controller menyimpan hash password dan menetapkan role `customer` langsung dari server. Registrasi yang berhasil mengarahkan pengguna ke `/login`.
    
~~~php
$id = (new UserModel($db))->insert([
    'name' => $data['name'],
    'email' => $data['email'],
    'phone' => $data['phone'] === '' ? null : $data['phone'],
    'address' => $data['address'] === '' ? null : $data['address'],
    'password' => password_hash($data['password'], PASSWORD_DEFAULT),
    'role' => 'customer',
]);
~~~

### Login dan sesi

`login()` menampilkan formulir. `authenticate()` memvalidasi input, mencari akun berdasarkan email, dan memeriksa password dengan `password_verify()`. Throttler membatasi percobaan masuk per alamat IP. Setelah verifikasi berhasil, aplikasi mengganti ID sesi, menghapus token checkout sebelumnya, dan menyimpan identitas pengguna.

~~~php
$session = session();
$session->regenerate(true);
$session->remove('checkout_token');
$session->set([
    'isLoggedIn' => true,
    'user_id' => $user['id'],
    'name' => $user['name'],
    'email' => $user['email'],
    'role' => $user['role'],
]);
~~~

| Role | Tujuan setelah login | Fungsi utama |
| --- | --- | --- |
| Customer | `/` | Storefront, keranjang, checkout, dan pesanan sendiri |
| Admin | `/admin` | Dashboard dan pengelolaan toko |
| Operator | `/operator` | Daftar pesanan dan pengelolaan pengiriman |

### Logout

Tombol **Keluar** mengirim `POST /logout`. Controller mengosongkan data sesi, mengganti ID sesi, lalu kembali ke `/login`. Sesi tamu yang baru membawa pesan bahwa pengguna berhasil keluar.

~~~php
$session = session();
session_unset();
$session->regenerate(true);

return redirect()->to(site_url('login'))->with('success', 'Kamu berhasil keluar.');
~~~

## 5. Routing, halaman, dan helper

Rute `GET` menampilkan halaman. Rute `POST` memproses formulir registrasi, login, dan logout.

~~~php
$routes->get('login', 'AuthController::login');
$routes->post('login', 'AuthController::authenticate');
$routes->get('register', 'AuthController::register');
$routes->post('register', 'AuthController::store');
$routes->post('logout', 'AuthController::logout');
~~~

| Halaman | File | Isi utama |
| --- | --- | --- |
| `/register` | `app/Views/auth/register.php` | Nama, email, telepon, alamat, password, dan konfirmasi |
| `/login` | `app/Views/auth/login.php` | Email, password, dan tautan pendaftaran |
| Navigasi ShopEase | `app/Views/layouts/shop.php` | Tombol Keluar dan pesan hasil proses |

`BaseController` memuat helper `url`, `form`, dan `shop`. Form menggunakan `site_url()` untuk tujuan pengiriman dan `csrf_field()` untuk menyertakan token CSRF berbasis sesi.

~~~php
<form action="<?= site_url('register') ?>" method="post">
    <?= csrf_field() ?>
    <!-- Kolom formulir registrasi -->
</form>
~~~

## 6. AuthFilter dan pembagian akses

Alias `auth` terdaftar di `app/Config/Filters.php`. Pada rute terlindungi, filter membaca `user_id` dari sesi, memuat akun dari database, dan mencocokkan role terkini dengan izin rute. Tamu diarahkan ke `/login`. Pengguna yang sudah masuk dengan role di luar daftar izin menerima HTTP 403.

| Contoh rute | Role yang diizinkan |
| --- | --- |
| `/cart`, `/checkout`, `/orders` | Customer |
| `/admin`, `/admin/products` | Admin |
| `/operator` | Operator |
| `/admin/orders` | Admin dan operator |

## 7. Struktur file utama

| File | Tanggung jawab |
| --- | --- |
| `app/Database/schema.sql` | Skema awal database ShopEase |
| `app/Database/Migrations/2026-12-12-000003_AddUserRegistrationFields.php` | Penambahan kolom autentikasi pada database yang sudah ada |
| `app/Models/UserModel.php` | Akses data pengguna dan timestamp |
| `app/Controllers/AuthController.php` | Registrasi, login, sesi, dan logout |
| `app/Controllers/BaseController.php` | Pemuatan helper |
| `app/Config/Routes.php` dan `app/Config/Filters.php` | Routing dan alias filter |
| `app/Filters/AuthFilter.php` | Pemeriksaan sesi dan role |
| `app/Views/auth/` | Formulir registrasi dan login |

## 8. Menjalankan dan menyiapkan akun uji

Nyalakan MySQL di XAMPP. Untuk instalasi baru, buat database kosong `db_shopease`, salin file `env` menjadi `.env` jika belum ada, lalu isi konfigurasi koneksi. Jalankan `composer install` dari folder `shopease` jika dependensi proyek belum terpasang. Setelah itu, jalankan perintah berikut.

~~~powershell
php spark migrate
php spark serve
~~~

Buka [halaman registrasi](http://localhost:8080/register) atau [halaman login](http://localhost:8080/login). Untuk menguji role admin dan operator, daftarkan dua akun uji terlebih dahulu. Pilih database `db_shopease` di phpMyAdmin, lalu jalankan SQL berikut dengan email yang sesuai. Login ulang dengan masing-masing akun.

~~~sql
UPDATE users SET role = 'admin' WHERE email = 'admin@shopease.example';
UPDATE users SET role = 'operator' WHERE email = 'operator@shopease.example';
~~~

## 9. Hasil pengujian dan checklist

Pengujian aplikasi dilakukan pada salinan MariaDB. PHPUnit bawaan proyek juga lulus dengan **5 tes dan 7 assertion**. Penerapan migrasi ke database XAMPP utama masih perlu dijalankan pada instalasi lokal.

| Skenario | Hasil aktual |
| --- | --- |
| Registrasi data valid | Akun disimpan sebagai customer. Password tersimpan sebagai hash dan timestamp terisi. |
| Registrasi dengan email yang sama, termasuk variasi huruf kapital | Ditolak dengan pesan email sudah terdaftar. |
| Password kurang dari delapan karakter atau konfirmasi berbeda | Ditolak dan formulir menampilkan pesan validasi. |
| Login customer, admin, dan operator | Semua role mencapai halaman tujuan sesuai hak akses. ID sesi diperbarui saat login. |
| Login dengan password salah atau format email tidak valid | Ditolak dengan pesan yang sesuai. |
| Logout | Sesi pengguna berakhir. Akses berikutnya ke halaman terlindungi dialihkan ke login. |
| Tamu membuka halaman terlindungi | Dialihkan ke `/login`. |
| Pengguna masuk membuka rute untuk role lain | Mendapat HTTP 403. Perubahan role di database diterapkan saat filter memeriksa ulang akun. |
| Form registrasi tanpa token CSRF dan percobaan login berulang | Kiriman tanpa token ditolak. Percobaan masuk berulang dibatasi. |
| Migrasi database lama, pengulangan migrasi, dan instalasi baru | Berhasil. Jumlah akun dan foreign key yang merujuk ke `users.id` pada salinan database lama tetap sama. |
