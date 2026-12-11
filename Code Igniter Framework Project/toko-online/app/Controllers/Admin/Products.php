<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\CategoryModel;
use App\Models\ProductModel;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\HTTP\ResponseInterface;
use DomainException;
use Throwable;

class Products extends BaseController
{
    private const MIME_EXTENSIONS = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];

    public function index(): string
    {
        $products = (new ProductModel())->catalog($this->queryText('q'))->orderBy('products.id', 'DESC');
        return view('admin/products', [
            'title' => 'Produk', 'keyword' => $this->queryText('q'), 'products' => $products->paginate(12), 'pager' => $products->pager,
        ]);
    }

    public function create(): string
    {
        return $this->form(null);
    }

    public function store(): ResponseInterface
    {
        return $this->save(null);
    }

    public function edit(int $id): string
    {
        return $this->form($this->activeProduct($id));
    }

    public function update(int $id): ResponseInterface
    {
        return $this->save($this->activeProduct($id));
    }

    public function delete(int $id): ResponseInterface
    {
        $this->activeProduct($id);
        (new ProductModel())->update($id, ['is_active' => 0]);
        return redirect()->to(site_url('admin/produk'))->with('success', 'Produk diarsipkan dan dihapus dari katalog.');
    }

    private function activeProduct(int $id): array
    {
        $product = (new ProductModel())->where('is_active', 1)->find($id);
        if (!$product) {
            throw PageNotFoundException::forPageNotFound();
        }
        return $product;
    }

    private function form(?array $product): string
    {
        return view('admin/product_form', [
            'title' => $product ? 'Edit produk' : 'Tambah produk',
            'product' => $product, 'categories' => (new CategoryModel())->orderBy('name')->findAll(),
        ]);
    }

    private function save(?array $product): ResponseInterface
    {
        $data = [];
        foreach (['name', 'category_id', 'price', 'stock', 'description'] as $field) {
            $data[$field] = $this->postText($field);
        }
        $path = $product ? 'admin/produk/' . $product['id'] . '/edit' : 'admin/produk/tambah';
        $destination = $product ? site_url($path) : site_url('admin/produk');
        if (!$this->validateData($data, [
            'name' => 'required|max_length[150]', 'category_id' => 'required|is_natural_no_zero',
            'price' => 'required|is_natural_no_zero|less_than_equal_to[1000000000]',
            'stock' => 'required|is_natural|less_than_equal_to[1000000]', 'description' => 'required|max_length[4000]',
        ]) || !(new CategoryModel())->find($data['category_id'])) {
            return redirect()->to(site_url($path))->withInput()->with('error', 'Lengkapi data produk. Harga harus positif dan stok berupa bilangan bulat.');
        }

        $image = null;
        try {
            $image = $this->upload();
            if ($image !== null) {
                $data['image'] = $image;
            }

            if ($product === null) {
                $slug = substr(url_title(convert_accented_characters($data['name']), '-', true), 0, 135);
                $data['slug'] = ($slug ?: 'produk') . '-' . bin2hex(random_bytes(5));
                if (!(new ProductModel())->insert($data)) {
                    throw new DomainException('Produk belum dapat disimpan.');
                }
            } else {
                $db = db_connect();
                $version = $this->postText('version');
                $builder = $db->table('products')->where('id', $product['id'])->where('is_active', 1)->where('version', $version);
                if (!ctype_digit($version) || !$builder->set('version', 'version + 1', false)->update($data) || $db->affectedRows() !== 1) {
                    throw new DomainException('Produk atau stok baru saja berubah. Periksa data terbaru sebelum menyimpan kembali.');
                }
            }
        } catch (DomainException $error) {
            $this->removeUpload($image);
            return redirect()->to(site_url($path))->with('error', $error->getMessage());
        } catch (Throwable $error) {
            $this->removeUpload($image);
            log_message('error', 'Product save error: {message}', ['message' => $error->getMessage()]);
            return redirect()->to(site_url($path))->withInput()->with('error', 'Produk belum dapat disimpan. Coba lagi.');
        }

        if ($image !== null) {
            $this->removeUpload($product['image'] ?? null);
        }
        return redirect()->to($destination)->with('success', 'Produk berhasil disimpan.');
    }

    private function upload(): ?string
    {
        $file = $this->request->getFile('image');
        if ($file === null || $file->getError() === UPLOAD_ERR_NO_FILE) {
            return null;
        }
        if (!$file->isValid() || $file->getSize() > 2 * 1024 * 1024) {
            throw new DomainException('Pilih foto yang valid dengan ukuran maksimal 2 MB.');
        }
        $extension = self::MIME_EXTENSIONS[$file->getMimeType()] ?? null;
        if ($extension === null || !@getimagesize($file->getTempName())) {
            throw new DomainException('Foto harus berupa JPG, PNG, atau WebP.');
        }
        $name = 'product-' . bin2hex(random_bytes(16)) . '.' . $extension;
        $file->move(FCPATH . 'uploads/products', $name);
        return $name;
    }

    private function removeUpload(?string $name): void
    {
        if ($name !== null && preg_match('/^product-[a-f0-9]{32}\.(jpg|png|webp)$/D', $name)) {
            $path = FCPATH . 'uploads/products/' . $name;
            if (is_file($path) && !@unlink($path)) {
                log_message('warning', 'Unable to delete old product photo: {file}', ['file' => $name]);
            }
        }
    }
}

