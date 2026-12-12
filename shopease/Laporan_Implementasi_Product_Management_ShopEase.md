# Laporan Implementasi Product Management ShopEase

 Modul dikembangkan pada ShopEase menggunakan CodeIgniter 4, MariaDB melalui MySQLi, dan Bootstrap 5.

## 1. Tujuan dan hasil pekerjaan

Modul Product Management memungkinkan admin dan operator menambah, melihat, mengubah, dan menghapus kategori serta produk. Staf dapat mengatur harga, jumlah stok, status produk, dan beberapa gambar per produk. Daftar produk menyediakan ringkasan katalog, pencarian nama, filter kategori dan stok, serta pembagian halaman. Customer dapat melihat foto produk lewat katalog dan halaman detail sesuai status produk.
  
<img width="800" alt="image" src="https://github.com/user-attachments/assets/e1fd4f7a-fb2c-4e83-985e-e9f32066a7d0" />
  
## 2. Database dan relasi

Implementasi memakai database `db_shopease` dan primary key `id` dari skema ShopEase yang sudah digunakan oleh keranjang dan pesanan. Hubungan kategori dan produk memakai `products.category_id`. Hubungan produk dan galeri memakai `product_images.product_id`.

| Relasi | Kardinalitas | Aturan |
| --- | --- | --- |
| `categories.id` → `products.category_id` | 1 ke banyak | Kategori dapat dihapus setelah seluruh produk di dalamnya dipindahkan atau dihapus. |
| `products.id` → `product_images.product_id` | 1 ke banyak | Penghapusan produk yang diizinkan ikut menghapus baris galerinya melalui `ON DELETE CASCADE`. |
| `products.id` → `cart_items.product_id` dan `order_items.product_id` | 1 ke banyak | Referensi keranjang atau pesanan mencegah penghapusan produk. |

Migrasi `2026-12-12-000004_CompleteProductManagement.php` menambahkan `updated_at` pada kategori dan produk serta mengisi `slug` unik pada produk lama. Migrasi juga membuat tabel `product_images` dan menyalin rujukan foto lama ke galeri sebagai gambar utama. Berkas foto tetap di lokasi semula.

~~~sql
INSERT INTO product_images (product_id, image, is_primary, created_at)
SELECT p.id, p.image, 1, p.created_at
FROM products p
WHERE p.image IS NOT NULL AND p.image <> ''
  AND NOT EXISTS (
      SELECT 1 FROM product_images i WHERE i.product_id = p.id
  );
~~~

Kolom `products.image` menyimpan nama file gambar utama untuk tampilan yang sudah memakainya, seperti kartu katalog dan keranjang. Perubahan gambar utama memperbarui kolom ini bersama data galeri.

## 3. Model

| Model | Tanggung jawab |
| --- | --- |
| `CategoryModel` | Mengelola nama, slug, deskripsi, dan timestamp kategori. |
| `ProductModel` | Mengelola data produk dan timestamp, membuat slug saat produk baru disimpan, serta mengambil nama kategori melalui `withCategory()`. |
| `ProductImageModel` | Mengelola gambar per produk dan menampilkan gambar utama terlebih dahulu melalui `forProduct()`. |

Potongan `ProductImageModel` berikut mengambil seluruh gambar milik satu produk.

~~~php
public function forProduct(int $id): array
{
    return $this->where('product_id', $id)->orderBy('is_primary', 'DESC')
        ->orderBy('id', 'ASC')->findAll();
}
~~~

## 4. Controller dan aturan pengelolaan

**Kategori.** `CategoryController` menggunakan form yang sama untuk tambah dan edit. Slug dibentuk dari nama kategori dan diperiksa keunikannya. Saat pengguna meminta penghapusan, controller memeriksa apakah kategori masih dipakai oleh produk.

**Produk.** `ProductController` memvalidasi bahwa kategori benar-benar ada, harga bernilai nol atau lebih dengan maksimal dua angka desimal, dan stok merupakan bilangan bulat nonnegatif. Status memakai nilai `active` dan `inactive`, yang tampil sebagai **Aktif** dan **Nonaktif**.

~~~php
'category_id' => 'required|is_natural_no_zero|is_not_unique[categories.id]',
'name' => 'required|min_length[3]|max_length[150]',
'price' => 'required|regex_match[/^\d{1,10}(\.\d{1,2})?$/D]',
'stock' => 'required|is_natural|less_than_equal_to[2147483647]',
'status' => 'required|in_list[active,inactive]',
~~~

Saat edit disimpan, controller mengunci baris produk dalam transaksi dan membandingkan stok terkini dengan stok saat form dibuka. Perubahan stok dari proses lain, seperti checkout, memicu pesan untuk membuka ulang form. Produk yang dirujuk keranjang atau pesanan dapat disembunyikan dengan memilih **Nonaktif**. Produk tanpa referensi dapat dihapus bersama data galerinya.

## 5. Routing dan hak akses

Group `admin` untuk kategori, produk, dan aksi galeri memakai filter `auth:admin,operator`. Tamu diarahkan ke login, customer yang sudah login menerima HTTP 403, dan admin serta operator mendapat akses CRUD. Aksi yang mengubah data memakai `POST` dengan token CSRF. Controller galeri memeriksa bahwa gambar yang dipilih benar-benar milik produk pada rute.

~~~php
$routes->post('products/(:num)/images/(:num)/primary', 'ProductController::primaryImage/$1/$2');
$routes->post('products/(:num)/images/(:num)/delete', 'ProductController::removeImage/$1/$2');
~~~

| Halaman | Rute | File tampilan |
| --- | --- | --- |
| Daftar kategori | `/admin/categories` | `app/Views/admin/categories/index.php` |
| Tambah dan edit kategori | `/admin/categories/create`, `/admin/categories/{id}/edit` | `app/Views/admin/categories/form.php` |
| Daftar produk | `/admin/products` | `app/Views/admin/products/index.php` |
| Tambah dan edit produk | `/admin/products/create`, `/admin/products/{id}/edit` | `app/Views/admin/products/form.php` |
| Detail produk di storefront | `/product/{id}` | `app/Views/frontend/product.php` |

Rute edit dalam contoh HOL, seperti `/admin/products/edit/{id}`, juga tersedia.

<img width="800" alt="image" src="https://github.com/user-attachments/assets/bdf00983-5947-470d-8adc-ea1f5988ff6f" />
<img width="800" alt="image" src="https://github.com/user-attachments/assets/d0f74cf2-056c-44ac-add0-5ba4e82d4400" />
  
## 6. Pencarian, stok, dan galeri gambar

Daftar produk memuat 15 baris per halaman. Parameter `q` mencari nama produk, `category` menyaring kategori, dan `stock` menyaring stok. Filter tetap terbawa saat berpindah halaman. Stok 1–5 unit ditandai rendah, sedangkan stok 0 ditandai habis. Ringkasan katalog menampilkan jumlah kategori, total produk, produk aktif, dan produk nonaktif.

Form tambah dan edit menerima hingga **10 gambar per produk**, masing-masing **maksimal 2 MB**, dalam format JPG, PNG, atau WebP. JavaScript menampilkan pratinjau sebelum unggah. `ImageUpload` memeriksa keberhasilan upload, ukuran file, tipe MIME, kecocokan ekstensi, dan apakah file dapat dibaca sebagai gambar. File yang lolos memakai nama acak di `public/uploads/products/`.

Potongan dari form produk berikut mengaktifkan pemilihan beberapa gambar sekaligus.

~~~html
<input class="form-control" type="file" name="images[]" id="images"
       accept="image/jpeg,image/png,image/webp" multiple aria-describedby="image-help">
~~~

Gambar pertama menjadi gambar utama untuk galeri baru. Staf dapat mengganti gambar utama atau menghapus satu gambar dari halaman edit. Jika gambar utama dihapus, sistem memilih gambar tersisa dengan ID terkecil. Jika galeri kosong, rujukan gambar utama dikosongkan. Penyimpanan produk dan data galeri berjalan dalam transaksi. Saat penyimpanan gagal, file unggahan baru dibersihkan. Setelah penghapusan berhasil, file unggahan yang dikelola aplikasi dibersihkan dari direktori.

## 7. Struktur file utama

| File atau direktori | Tanggung jawab |
| --- | --- |
| `app/Database/schema.sql` dan `app/Database/Migrations/2026-12-12-000004_CompleteProductManagement.php` | Skema baru dan migrasi database lama. |
| `app/Models/CategoryModel.php`, `ProductModel.php`, dan `ProductImageModel.php` | Akses data kategori, produk, dan gambar. |
| `app/Controllers/Admin/CategoryController.php` dan `ProductController.php` | CRUD kategori dan produk, validasi stok, dan pengelolaan galeri. |
| `app/Config/Routes.php` dan `app/Filters/AuthFilter.php` | Routing dan pembatasan akses staf. |
| `app/Views/admin/categories/` dan `app/Views/admin/products/` | Halaman daftar dan formulir pengelolaan. |
| `app/Libraries/ImageUpload.php` | Validasi, penyimpanan, dan pembersihan file gambar. |
| `public/assets/product-management.js` | Pratinjau gambar dan konfirmasi penghapusan. |

## 8. Menjalankan modul

1. Nyalakan **MySQL** di XAMPP. Pastikan `.env` ShopEase menunjuk ke `db_shopease`.
2. Dari folder `shopease`, jalankan migrasi dan server pengembangan.

   ~~~powershell
   php spark migrate
   php spark serve
   ~~~

3. Login sebagai admin atau operator. Buka [halaman kategori](http://localhost:8080/admin/categories) atau [halaman produk](http://localhost:8080/admin/products).
4. Jika memerlukan data dan akun demo pada instalasi pengembangan, jalankan `php spark db:seed ShopEaseSeeder` setelah migrasi dan sebelum menjalankan server, atau dari terminal terpisah. Akun demo tercantum di README proyek.

## 9. Hasil pengujian

Migrasi diuji pada salinan database MariaDB lama dan pada instalasi baru. Alur HTTP diuji menggunakan database uji. PHPUnit bawaan proyek lulus dengan **5 tes dan 7 assertion**. Migrasi untuk database XAMPP utama masih perlu dijalankan pada instalasi lokal.

| Skenario | Hasil aktual |
| --- | --- |
| Tambah dan edit kategori | Nama, deskripsi, dan slug kategori tersimpan. |
| Tambah produk dengan kategori valid | Data produk dan harga tersimpan. |
| Tambah produk tanpa kategori | Penyimpanan ditolak. |
| Tambah produk dengan stok 0 | Produk tersimpan dan tampil sebagai stok habis. |
| Edit produk dan stok | Perubahan tersimpan. Form dengan stok yang sudah berubah ditolak. |
| Cari dan filter produk | Pencarian nama, filter kategori dan stok, serta pagination bekerja dengan parameter yang sama saat pindah halaman. |
| Unggah beberapa gambar | Gambar valid tampil di galeri. File tidak valid, melebihi 2 MB, atau membuat jumlah gambar melampaui batas ditolak. |
| Ganti dan hapus gambar utama | Gambar utama pada daftar dan detail diperbarui. Saat gambar utama dihapus, gambar yang masih tersisa dipilih. |
| Hapus produk tanpa referensi | Produk, baris galeri, dan file unggahan yang diuji terhapus. |
| Hapus produk yang dirujuk keranjang atau pesanan | Penghapusan ditolak dan data produk serta foto tetap tersedia. |
| Hapus kategori yang masih dipakai | Penghapusan ditolak. |
| Akses oleh tamu, customer, admin, dan operator | Tamu diarahkan ke login. Customer mendapat HTTP 403. Admin dan operator dapat mengelola katalog. |
| Migrasi data lama dan pemasangan baru | Migrasi dan seeder berhasil dijalankan ulang. ID, harga, stok, status, dan rujukan foto lama tetap tersedia. |
