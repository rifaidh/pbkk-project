# Laporan Pembuatan Web ShopEase

ShopEase adalah aplikasi toko online untuk menelusuri produk, membuat pesanan, mengunggah bukti transfer, dan melihat status pengiriman. Pelanggan menggunakan storefront, sementara admin dan operator mengelola operasional toko sesuai hak aksesnya.
  
<img width="800" alt="image" src="https://github.com/user-attachments/assets/4c6573dc-1d80-45b0-958d-7e4fef29aff4" />
  
**Teknologi.** PHP 8.2+, CodeIgniter 4.7, MariaDB, Composer, Bootstrap 5.2, CSS, dan JavaScript. Implementasi menggunakan pola MVC.

## 1. Tahapan pembuatan

| Praktikum | Pengerjaan dan hasil |
| --- | --- |
| 1. Setup CodeIgniter 4 | Memasang dependensi dengan Composer, mengatur URL lokal dan koneksi MariaDB melalui `.env`, lalu menjalankan server pengembangan dengan Spark. |
| 2. Database dan tabel | Melengkapi skema `db_shopease` dengan migrasi dan menyiapkan `ShopEaseSeeder` untuk 3 kategori, 15 produk, 1 admin, 1 operator, dan 2 pelanggan demo. Migrasi memakai struktur awal yang sesuai HOL untuk database yang sudah terisi. |
| 3. Routing, controller, dan view | Mendefinisikan rute storefront dan panel toko di `Routes.php`. Membuat Beranda, Tentang, dan Kontak dengan layout Bootstrap yang dipakai bersama. Kartu dan latar memakai warna netral dengan ungu sebagai aksen tema. |
| 4. CRUD kategori | Admin dapat melihat, menambah, dan mengedit kategori. Kategori dapat dihapus jika belum digunakan oleh produk. |
| 5. CRUD produk dan gambar | Admin mengelola kategori, nama, harga, stok, dan gambar produk. Produk bisa dinonaktifkan agar keluar dari katalog tanpa menghilangkan riwayat transaksi. |
| 6. Autentikasi dan otorisasi | Menambahkan registrasi pelanggan, login, dan logout berbasis sesi. Password disimpan sebagai hash. Filter role membatasi akses pelanggan, admin, dan operator. |
| 7. Katalog | Menampilkan produk aktif, harga Rupiah, dan stok. Katalog mendukung pencarian nama, filter kategori, urutan harga, paginasi, serta halaman detail produk. |
| 8. Keranjang | Pelanggan dapat menambah produk, mengubah jumlah, dan menghapus item. Server memeriksa status produk dan ketersediaan stok. |
| 9. Checkout dan pesanan | Pelanggan memilih alamat tersimpan atau memasukkan alamat baru. Server menghitung ulang total, menyimpan salinan nama dan harga item saat checkout, serta mengurangi stok dalam transaksi database. Pesanan yang dapat dibatalkan mengembalikan stok yang sudah dikurangi. |
| 10. Pembayaran dan pengiriman | Pelanggan mengunggah bukti transfer manual. Admin dapat menyetujui atau menolak bukti. Admin atau operator mencatat kurir dan resi serta menandai pesanan diterima. Pelanggan melihat perkembangannya di detail pesanan. |
| 11. Dashboard dan laporan | Admin melihat statistik toko, transaksi terbaru, distribusi status, ringkasan penjualan harian, dan produk terlaris. Laporan dapat difilter berdasarkan periode dan status. Nilai penjualan divisualisasikan dengan batang CSS. |
| 12. Pengujian dan deployment | Menyiapkan skenario uji alur belanja, otorisasi, validasi file, stok, dan laporan. Konfigurasi deployment dijelaskan pada bagian akhir. |

## 2. Halaman dan hak akses
  
<img width="800" alt="image" src="https://github.com/user-attachments/assets/a1907ab0-fa52-4a27-904f-b0abb30ecbe5" />
<img width="800" alt="image" src="https://github.com/user-attachments/assets/703266b8-0dce-4a23-be59-bff19760f4b4" />
  
| Akses | Halaman | Fungsi |
| --- | --- | --- |
| Publik | Beranda `/` dan Tentang `/about` | Pencarian produk, kategori, produk pilihan, panduan belanja, dan FAQ. |
| Publik | Katalog `/catalog` dan Detail Produk `/product/{id}` | Menelusuri produk dan melihat foto, harga, deskripsi, serta stok. |
| Publik | Kontak `/contact` | Menampilkan nomor WhatsApp dan email contoh. Form menyimpan pesan ke kotak masuk admin. |
| Publik | Masuk `/login` dan Daftar `/register` | Login pengguna yang sudah memiliki akun dan registrasi akun pelanggan baru. |
| Pelanggan | Keranjang `/cart` dan Checkout `/checkout` | Mengubah isi keranjang dan membuat pesanan dengan alamat pengiriman. |
| Pelanggan | Pesanan Saya `/orders` dan Detail `/orders/{id}` | Melihat riwayat, mengunggah bukti pembayaran, membatalkan pesanan yang memenuhi syarat, dan melihat kurir serta nomor resi. |
| Admin | Dashboard `/admin/dashboard`, Pelanggan `/admin/customers`, dan Laporan `/admin/reports` | Memantau statistik, melihat data pelanggan, dan memeriksa penjualan. |
| Admin | Kategori `/admin/categories` dan Produk `/admin/products` | Mengelola kategori, data produk, harga, stok, dan gambar. |
| Admin | Pesan Masuk `/admin/messages` | Membaca pesan yang dikirim dari halaman Kontak. |
| Admin dan operator | Pesanan `/admin/orders` dan Detail `/admin/orders/{id}` | Memproses pengiriman. Persetujuan dan penolakan bukti pembayaran berada di bawah akses admin. |

## 3. Struktur dan alur aplikasi

- `app/Config/Routes.php` memetakan URL ke controller. `app/Filters/AuthFilter.php` memeriksa sesi dan role.
- `app/Controllers/`, `app/Models/`, dan `app/Views/` menangani permintaan, akses data, dan tampilan. Controller panel toko berada di `app/Controllers/Admin/`.
- `app/Libraries/` memuat `ShopCart` untuk keranjang dan checkout, `ShopOrders` untuk perubahan status pesanan, dan `ImageUpload` untuk validasi gambar.
- `app/Database/` memuat skema SQL, migrasi, dan seeder. Relasi utama menghubungkan kategori ke produk, pengguna ke alamat, keranjang dan pesanan, serta pesanan ke item, pembayaran, dan pengiriman. Pesan kontak disimpan di `contact_messages` melalui migrasi tersendiri.
- Foto produk disimpan di `public/uploads/products/`. Bukti transfer ada di `writable/payments/` dan dibuka lewat rute yang memeriksa hak akses. Kedua jenis unggahan mendukung JPG, PNG, atau WebP hingga 2 MB. Form yang mengubah data memakai proteksi CSRF.

Alur transaksi dimulai dari katalog, keranjang, dan checkout. Setelah checkout, pelanggan mengunggah bukti transfer. Jika admin menyetujui bukti, pesanan masuk tahap **Diproses**, lalu **Dikirim** setelah resi dicatat, dan **Selesai** saat ditandai diterima. Jika bukti ditolak, pelanggan dapat mengunggah bukti baru. Ongkos kirim pada versi praktikum adalah Rp0.

## 4. Setup lokal di Windows

1. Siapkan **PHP 8.2 atau lebih baru**, Composer, dan XAMPP dengan MariaDB. Jalankan **MySQL** di XAMPP Control Panel. Jalankan **Apache** jika ingin memakai phpMyAdmin.
2. Buka [phpMyAdmin](http://localhost/phpmyadmin/) dan buat database kosong bernama `db_shopease` jika belum ada. Jika database sudah berisi data, pilih database tersebut dan buat backup sebelum migrasi. Migrasi melengkapi tabel dalam database yang sudah dibuat.
3. Buka PowerShell dari folder proyek `shopease`, lalu pasang dependensi dan siapkan file konfigurasi.

   ```powershell
   composer install
   if (-not (Test-Path .env)) { Copy-Item env .env }
   ```

4. Atur bagian berikut pada `.env`. Sesuaikan akun database dan port dengan konfigurasi lokal.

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

5. Jalankan migrasi, isi data demo, dan mulai server.

   ```powershell
   php spark migrate
   php spark db:seed ShopEaseSeeder
   php spark serve
   ```

6. Buka [ShopEase di localhost](http://localhost:8080/). Jika rute gagal memulai sesi, pastikan direktori `writable/session/` tersedia dan bisa ditulis oleh PHP.

**Migrasi dan impor SQL.** Migrasi pertama membaca `app/Database/schema.sql` untuk skema toko. Migrasi kedua membuat `contact_messages`. Jika skema inti sudah diimpor lewat phpMyAdmin, tetap jalankan `php spark migrate` agar tabel Kontak tersedia. Seeder hanya diperlukan saat menginginkan data dan akun demo.

| Role | Email demo |
| --- | --- |
| Admin | `admin@shopease.test` |
| Operator | `operator@shopease.test` |
| Pelanggan 1 | `customer1@shopease.test` |
| Pelanggan 2 | `customer2@shopease.test` |

Password awal keempat akun demo adalah `ShopEaseDemo2026!`.

## 5. Routing, Controller, dan Validasi

Cuplikan diambil dari kode ShopEase. Beberapa blok menampilkan bagian yang relevan dari sebuah method atau grup rute.

### 5.1 Routing dan pembagian akses

Sumber: `app/Config/Routes.php`.

Rute GET membuka halaman, sementara POST menerima perubahan data. Grup rute membatasi checkout ke pelanggan, verifikasi pembayaran ke admin, serta pengiriman ke admin dan operator.

```php
$routes->setAutoRoute(false);
$routes->get('/', 'HomeController::index');
$routes->get('contact', 'ContactController::index');
$routes->post('contact', 'ContactController::send');
$routes->get('catalog', 'ProductController::catalog');


$routes->group('', ['filter' => 'auth:customer'], static function ($routes) {
    $routes->get('cart', 'CartController::index');
    $routes->get('checkout', 'CheckoutController::index');
    $routes->post('checkout', 'CheckoutController::store');
});


$routes->group('admin', ['filter' => 'auth:admin', 'namespace' => 'App\Controllers\Admin'], static function ($routes) {
    $routes->get('dashboard', 'DashboardController::index');
    $routes->post('orders/(:num)/verify', 'OrderController::verify/$1');
});


$routes->group('admin', ['filter' => 'auth:admin,operator', 'namespace' => 'App\Controllers\Admin'], static function ($routes) {
    $routes->get('orders', 'OrderController::index');
    $routes->get('orders/(:num)', 'OrderController::detail/$1');
    $routes->post('orders/(:num)/shipment', 'OrderController::shipment/$1');
});
```

### 5.2 Migrasi skema toko

Sumber: `app/Database/Migrations/2026-12-12-000001_CompleteShopEaseSchema.php`.

Saat `php spark migrate` dijalankan, migrasi inti membaca `schema.sql` dan mengeksekusi setiap pernyataan SQL. Migrasi berikutnya membuat tabel pesan kontak.

```php
public function up()
{
    $schema = file_get_contents(APPPATH . 'Database/schema.sql');
    foreach (explode(';', $schema) as $statement) {
        if (trim($statement) !== '') {
            $this->db->query(trim($statement));
        }
    }
}
```

### 5.3 Validasi penghapusan kategori dan unggah gambar

Sumber: `app/Controllers/Admin/CategoryController.php`.

Admin hanya dapat menghapus kategori yang belum terhubung ke produk.

```php
$this->findCategory($id);
if ((new ProductModel())->where('category_id', $id)->countAllResults() > 0) {
    return redirect()->to(site_url('admin/categories'))->with('error', 'Kategori masih digunakan oleh produk.');
}
```

Sumber: `app/Libraries/ImageUpload.php`.

Pemeriksaan mencakup ukuran file, MIME, ekstensi, dan apakah isi file bisa dikenali sebagai gambar. Server menyimpan gambar dengan nama acak.

```php
$formats = [
    'image/jpeg' => ['jpg', 'jpeg'],
    'image/png' => ['png'],
    'image/webp' => ['webp'],
];
if (!$file->isValid() || $file->getSize() > self::MAX_BYTES) {
    throw new DomainException('Upload gagal atau ukuran file melebihi 2 MB.');
}
$extensions = $formats[$file->getMimeType()] ?? [];
if (!in_array(strtolower($file->getClientExtension()), $extensions, true)
    || @getimagesize($file->getTempName()) === false) {
    throw new DomainException('Gunakan gambar JPG, PNG, atau WebP yang valid.');
}

$name = bin2hex(random_bytes(16)) . '.' . $extensions[0];
$file->move($directory, $name);
return $name;
```

### 5.4 Autentikasi dan filter role

Sumber: `app/Controllers/AuthController.php` dan `app/Filters/AuthFilter.php`.

Registrasi memakai `password_hash()`, sedangkan login memakai `password_verify()` dan memperbarui ID sesi. Untuk rute yang dilindungi, filter membaca pengguna dari database, mengarahkan pengunjung tanpa sesi ke halaman masuk, dan mengembalikan HTTP 403 jika role tidak sesuai.

```php
public function before(RequestInterface $request, $arguments = null)
{
    $id = session()->get('user_id');
    $user = $id ? (new UserModel())->find($id) : null;
    if (!$user) {
        session()->remove(['user_id', 'name', 'role']);
        return redirect()->to(site_url('login'))->with('error', 'Silakan masuk terlebih dahulu.');
    }

    session()->set(['name' => $user['name'], 'role' => $user['role']]);
    if ($arguments && !in_array($user['role'], $arguments, true)) {
        return service('response')->setStatusCode(403)->setBody('Kamu tidak memiliki akses ke halaman ini.');
    }

    return null;
}
```

### 5.5 Pencarian dan filter katalog

Sumber: `app/Controllers/ProductController.php`.

Controller menyusun kueri dari kata kunci, kategori, dan urutan harga. Produk aktif ditampilkan delapan item per halaman.

```php
$query = $this->request->getGet(['q', 'category', 'sort']);
$search = trim(mb_substr((string) ($query['q'] ?? ''), 0, 100));
$category = (int) ($query['category'] ?? 0);
$sort = $query['sort'] ?? '';
$product = (new ProductModel())->withCategory()->where('products.status', 'active');
if ($search !== '') {
    $product->like('products.name', $search);
}
if ($category > 0) {
    $product->where('products.category_id', $category);
}
$sort === 'price_low' || $sort === 'price_high'
    ? $product->orderBy('products.price', $sort === 'price_low' ? 'ASC' : 'DESC')
    : $product->orderBy('products.created_at', 'DESC');
$products = $product->orderBy('products.id', 'DESC')->paginate(8);
```

### 5.6 Validasi harga dan stok saat checkout

Sumber: `app/Libraries/ShopCart.php`.

Cuplikan berikut berjalan di dalam transaksi database. Server mengunci baris produk saat memeriksa harga dan stok, menghitung subtotal, menyimpan salinan harga setiap item, dan mengurangi stok. Jika transaksi gagal, perubahan checkout dibatalkan.

```php
$lines = [];
$subtotal = 0;
foreach ($items as $item) {
    $product = $this->db->query('SELECT id, name, stock, status, price FROM products WHERE id = ? FOR UPDATE',
        [$item['product_id']])->getRowArray();
    $quantity = (int) $item['quantity'];
    if (!$product || $product['status'] !== 'active' || $quantity < 1 || $quantity > (int) $product['stock']) {
        throw new DomainException('Periksa ketersediaan dan stok produk di keranjang.');
    }
    [$whole, $fraction] = array_pad(explode('.', $product['price'], 2), 2, '');
    $price = (int) $whole * 100 + (int) str_pad($fraction, 2, '0');
    if ($price > intdiv(999999999999 - $subtotal, $quantity)) {
        throw new DomainException('Nilai pesanan melebihi batas transaksi.');
    }
    $lineTotal = $price * $quantity;
    $subtotal += $lineTotal;
    $lines[] = [
        'product_id' => $product['id'], 'product_name' => $product['name'], 'price' => $product['price'],
        'quantity' => $quantity, 'subtotal' => $this->decimal($lineTotal),
    ];
    $this->db->table('products')->set('stock', 'stock - ' . $quantity, false)
        ->where('id', $product['id'])->update();
}
```

### 5.7 Verifikasi pembayaran

Sumber: `app/Libraries/ShopOrders.php`.

Bukti diproses hanya saat pembayaran berstatus `submitted` dan pesanan menunggu verifikasi. Persetujuan memindahkan pesanan ke tahap diproses. Penolakan mengembalikannya ke tahap menunggu pembayaran.

```php
public function verify(int $id, int $adminId, bool $approved): void
{
    $this->transition($id, function (array $order) use ($id, $adminId, $approved) {
        $payment = $this->payment($id);
        if ($order['order_status'] !== 'waiting_verification' || ($payment['payment_status'] ?? null) !== 'submitted') {
            throw new DomainException('Bukti pembayaran sudah ditangani atau belum diunggah.');
        }
        $this->db->table('payments')->where('id', $payment['id'])->update([
            'payment_status' => $approved ? 'verified' : 'rejected', 'verified_by' => $adminId, 'verified_at' => date('Y-m-d H:i:s'),
        ]);
        $this->updateStatus($id, $approved ? 'processing' : 'pending_payment');
    });
}
```

### 5.8 Penyimpanan pesan kontak

Sumber: `app/Controllers/ContactController.php`.

Form memakai token CSRF melalui `csrf_field()`. Setelah memvalidasi masukan, controller membatasi frekuensi kiriman dan menyimpan pesan melalui model yang digunakan oleh kotak masuk admin.

```php
$key = 'contact-' . hash('sha256', $this->request->getIPAddress());
if (!service('throttler')->check($key, 5, 600)) {
    return redirect()->to($contact)->with('contact_input', $data)
        ->with('error', 'Terlalu banyak pesan dalam waktu singkat. Coba lagi beberapa menit lagi.');
}

if ($data['order_number'] === '') {
    $data['order_number'] = null;
}
try {
    $saved = (new ContactMessageModel())->insert($data);
} catch (DatabaseException $error) {
    log_message('error', 'Gagal menyimpan pesan kontak. Kode database {code}.', ['code' => $error->getCode()]);
    $saved = false;
}
```

### 5.9 Agregasi laporan penjualan

Sumber: `app/Controllers/Admin/DashboardController.php`.

Query Builder mengelompokkan pesanan per tanggal untuk menghitung jumlah transaksi dan total penjualan. Periode dan status yang dipilih juga dipakai untuk menghitung produk terlaris.

```php
$db = db_connect();
$statuses = isset(OrderModel::STATUSES[$status]) ? [$status] : OrderModel::SALES;
$after = date('Y-m-d', strtotime($end . ' +1 day'));
$daily = $db->table('orders')->select('DATE(created_at) AS day, COUNT(*) AS count, SUM(total) AS total', false)
    ->whereIn('order_status', $statuses)->where('created_at >=', $start)->where('created_at <', $after)
    ->groupBy('DATE(created_at)', false)->orderBy('day')->get()->getResultArray();
```
