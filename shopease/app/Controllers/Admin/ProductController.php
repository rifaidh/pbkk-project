<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Libraries\ImageUpload;
use App\Models\CategoryModel;
use App\Models\ProductImageModel;
use App\Models\ProductModel;
use CodeIgniter\Database\BaseConnection;
use CodeIgniter\Database\Exceptions\DatabaseException;
use CodeIgniter\Exceptions\PageNotFoundException;
use DomainException;
use RuntimeException;
use Throwable;

class ProductController extends BaseController
{
    private const MAX_IMAGES = 10;
    private const LOW_STOCK = 5;
    private const UPLOAD_DIRECTORY = FCPATH . 'uploads/products/';

    public function index()
    {
        $query = $this->request->getGet(['q', 'category', 'stock']);
        $search = is_string($query['q']) ? trim(mb_substr($query['q'], 0, 100)) : '';
        $category = is_string($query['category']) ? (int) $query['category'] : 0;
        $stock = $query['stock'];
        $model = (new ProductModel())->withCategory();
        if ($search !== '') {
            $model->like('products.name', $search);
        }
        if ($category > 0) {
            $model->where('products.category_id', $category);
        }
        if ($stock === 'low') {
            $model->where('products.stock >', 0)->where('products.stock <=', self::LOW_STOCK);
        } elseif ($stock === 'out') {
            $model->where('products.stock', 0);
        }
        $categories = (new CategoryModel())->orderBy('name')->findAll();
        $counts = (new ProductModel())->select("COUNT(*) AS total,
            COUNT(CASE WHEN status = 'active' THEN 1 END) AS active,
            COUNT(CASE WHEN status = 'inactive' THEN 1 END) AS inactive", false)->first();

        return view('admin/products/index', [
            'staff' => true, 'title' => 'Produk', 'products' => $model->orderBy('products.id', 'DESC')->paginate(15),
            'pager' => $model->pager, 'categories' => $categories, 'counts' => $counts,
            'search' => $search, 'category' => $category, 'stockFilter' => $stock, 'lowStock' => self::LOW_STOCK,
        ]);
    }

    public function create()
    {
        return $this->form();
    }

    public function edit(int $id)
    {
        return $this->form($this->findProduct($id));
    }

    public function store()
    {
        return $this->save();
    }

    public function update(int $id)
    {
        return $this->save($this->findProduct($id));
    }

    public function remove(int $id)
    {
        $destination = redirect()->to(site_url('admin/products'));
        try {
            $images = $this->transaction(function (BaseConnection $db) use ($id): array {
                $this->lockProduct($db, $id);
                $images = (new ProductImageModel($db))->forProduct($id);
                if (!(new ProductModel($db))->delete($id)) {
                    throw new DatabaseException('Produk gagal dihapus.', (int) $db->error()['code']);
                }
                return $images;
            });
        } catch (DatabaseException $error) {
            if ((int) $error->getCode() !== 1451) {
                throw $error;
            }
            return $destination->with('error', 'Produk masih dipakai dalam keranjang atau pesanan. Ubah statusnya menjadi Nonaktif jika ingin menyembunyikannya.');
        }

        $upload = new ImageUpload();
        foreach ($images as $image) {
            $upload->remove(self::UPLOAD_DIRECTORY, $image['image']);
        }
        return $destination->with('success', 'Produk dihapus.');
    }

    public function primaryImage(int $id, int $imageId)
    {
        $this->changeImage($id, $imageId, false);
        return redirect()->to(site_url("admin/products/$id/edit"))->with('success', 'Gambar utama diperbarui.');
    }

    public function removeImage(int $id, int $imageId)
    {
        $this->changeImage($id, $imageId, true);
        return redirect()->to(site_url("admin/products/$id/edit"))->with('success', 'Gambar dihapus.');
    }

    private function findProduct(int $id): array
    {
        return (new ProductModel())->find($id) ?? throw PageNotFoundException::forPageNotFound();
    }

    private function form(array $product = [])
    {
        return view('admin/products/form', [
            'staff' => true, 'title' => $product ? 'Edit produk' : 'Tambah produk',
            'product' => $product, 'categories' => (new CategoryModel())->orderBy('name')->findAll(),
            'images' => $product ? (new ProductImageModel())->forProduct($product['id']) : [],
            'maxImages' => self::MAX_IMAGES,
        ]);
    }

    private function save(array $product = [])
    {
        $form = $product ? "admin/products/{$product['id']}/edit" : 'admin/products/create';
        $data = $this->request->getPost(['category_id', 'name', 'description', 'price', 'stock', 'status']);
        if (is_string($data['name'])) {
            $data['name'] = trim($data['name']);
        }
        if (!$this->validateData($data, [
            'category_id' => 'required|is_natural_no_zero|is_not_unique[categories.id]',
            'name' => 'required|min_length[3]|max_length[150]',
            'description' => 'permit_empty|max_length[5000]',
            'price' => 'required|regex_match[/^\d{1,10}(\.\d{1,2})?$/D]',
            'stock' => 'required|is_natural|less_than_equal_to[2147483647]',
            'status' => 'required|in_list[active,inactive]',
        ])) {
            return redirect()->to(site_url($form))->withInput()->with('errors', $this->validator->getErrors());
        }

        $upload = new ImageUpload();
        $names = [];
        try {
            $files = $this->request->getFileMultiple('images') ?? [];
            if (!$files && ($previousInput = $this->request->getFile('image'))) {
                $files = [$previousInput];
            }
            $files = array_filter($files,
                static fn ($file) => $file->getError() !== UPLOAD_ERR_NO_FILE);
            if (count($files) > self::MAX_IMAGES) {
                throw new DomainException('Maksimal ' . self::MAX_IMAGES . ' gambar per produk.');
            }
            foreach ($files as $file) {
                $names[] = $upload->store($file, self::UPLOAD_DIRECTORY);
            }

            $this->transaction(function (BaseConnection $db) use ($product, $data, $names): void {
                $model = new ProductModel($db);
                $gallery = new ProductImageModel($db);
                $existing = 0;
                if ($product) {
                    $id = (int) $product['id'];
                    $current = $this->lockProduct($db, $id);
                    $expected = $this->request->getPost('original_stock');
                    if (!is_string($expected) || !ctype_digit($expected) || (int) $current['stock'] !== (int) $expected) {
                        throw new DomainException('Stok berubah sejak form dibuka. Buka ulang form sebelum menyimpan.');
                    }
                    $existing = $gallery->where('product_id', $id)->countAllResults();
                    if (!$model->update($id, $data)) {
                        throw new RuntimeException('Produk gagal disimpan.');
                    }
                } else {
                    $id = $model->insert($data);
                    if (!$id) {
                        throw new RuntimeException('Produk gagal disimpan.');
                    }
                }

                if ($existing + count($names) > self::MAX_IMAGES) {
                    throw new DomainException('Maksimal ' . self::MAX_IMAGES . ' gambar per produk.');
                }
                foreach ($names as $index => $name) {
                    if (!$gallery->insert([
                        'product_id' => $id, 'image' => $name, 'is_primary' => (int) ($existing === 0 && $index === 0),
                    ])) {
                        throw new RuntimeException('Gambar gagal disimpan.');
                    }
                }
                if ($existing === 0 && $names !== [] && !$model->update($id, ['image' => $names[0]])) {
                    throw new RuntimeException('Gambar utama gagal disimpan.');
                }
            });
        } catch (Throwable $error) {
            foreach ($names as $name) {
                $upload->remove(self::UPLOAD_DIRECTORY, $name);
            }
            if ($error instanceof DomainException) {
                return redirect()->to(site_url($form))->with('error', $error->getMessage());
            }
            if ($error instanceof PageNotFoundException) {
                throw $error;
            }
            log_message('error', '{exception}', ['exception' => $error]);
            return redirect()->to(site_url($form))->withInput()->with('error', 'Produk gagal disimpan atau gambar gagal diunggah.');
        }
        return redirect()->to(site_url('admin/products'))->with('success', 'Produk disimpan.');
    }

    private function changeImage(int $id, int $imageId, bool $remove): void
    {
        $filename = $this->transaction(function (BaseConnection $db) use ($id, $imageId, $remove): ?string {
            $this->lockProduct($db, $id);
            $gallery = new ProductImageModel($db);
            $image = $gallery->where('product_id', $id)->find($imageId);
            if (!$image) {
                throw PageNotFoundException::forPageNotFound();
            }

            if ($remove) {
                if (!$gallery->delete($imageId)) {
                    throw new RuntimeException('Gambar gagal dihapus.');
                }
                if (!(int) $image['is_primary']) {
                    return $image['image'];
                }
                $primary = $gallery->where('product_id', $id)->orderBy('id', 'ASC')->first();
            } else {
                $primary = $image;
                if (!$gallery->builder()->where('product_id', $id)->where('is_primary', 1)->update(['is_primary' => 0])) {
                    throw new RuntimeException('Gambar utama gagal diperbarui.');
                }
            }

            if (($primary && !$gallery->update($primary['id'], ['is_primary' => 1]))
                || !(new ProductModel($db))->update($id, ['image' => $primary['image'] ?? null])) {
                throw new RuntimeException('Gambar utama gagal diperbarui.');
            }
            return $remove ? $image['image'] : null;
        });
        (new ImageUpload())->remove(self::UPLOAD_DIRECTORY, $filename);
    }

    private function lockProduct(BaseConnection $db, int $id): array
    {
        return $db->query('SELECT stock FROM products WHERE id = ? FOR UPDATE', [$id])->getRowArray()
            ?? throw PageNotFoundException::forPageNotFound();
    }

    private function transaction(callable $operation): mixed
    {
        $db = db_connect();
        if (!$db->transException(true)->transBegin()) {
            throw new RuntimeException('Transaksi produk gagal dimulai.');
        }
        try {
            $result = $operation($db);
            if (!$db->transStatus() || !$db->transCommit()) {
                throw new RuntimeException('Transaksi produk gagal disimpan.');
            }
            return $result;
        } catch (Throwable $error) {
            $db->transRollback();
            throw $error;
        }
    }
}
