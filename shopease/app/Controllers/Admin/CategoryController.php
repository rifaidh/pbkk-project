<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\CategoryModel;
use App\Models\ProductModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class CategoryController extends BaseController
{
    public function index()
    {
        $model = new CategoryModel();
        return view('admin/categories/index', [
            'staff' => true, 'title' => 'Kategori', 'categories' => $model->orderBy('name')->paginate(15), 'pager' => $model->pager,
        ]);
    }

    public function create()
    {
        return $this->form();
    }

    public function edit(int $id)
    {
        return $this->form($this->findCategory($id));
    }

    public function store()
    {
        return $this->save();
    }

    public function update(int $id)
    {
        $this->findCategory($id);
        return $this->save($id);
    }

    public function remove(int $id)
    {
        $this->findCategory($id);
        if ((new ProductModel())->where('category_id', $id)->countAllResults() > 0) {
            return redirect()->to(site_url('admin/categories'))->with('error', 'Kategori masih digunakan oleh produk.');
        }
        try {
            (new CategoryModel())->delete($id);
        } catch (\CodeIgniter\Database\Exceptions\DatabaseException $error) {
            if ($error->getCode() !== 1451) {
                throw $error;
            }
            return redirect()->to(site_url('admin/categories'))->with('error', 'Kategori masih digunakan oleh produk.');
        }
        return redirect()->to(site_url('admin/categories'))->with('success', 'Kategori dihapus.');
    }

    private function findCategory(int $id): array
    {
        return (new CategoryModel())->find($id) ?? throw PageNotFoundException::forPageNotFound();
    }

    private function form(array $category = [])
    {
        return view('admin/categories/form', ['staff' => true, 'title' => $category ? 'Edit kategori' : 'Tambah kategori', 'category' => $category]);
    }

    private function save(?int $id = null)
    {
        $data = $this->request->getPost(['name', 'description']);
        $data['name'] = is_string($data['name']) ? trim($data['name']) : '';
        $data['slug'] = mb_url_title($data['name'], '-', true);
        $uniqueSlug = $id ? "is_unique[categories.slug,id,$id]" : 'is_unique[categories.slug]';
        if (!$this->validateData($data, [
            'name' => 'required|min_length[3]|max_length[100]',
            'slug' => "required|max_length[120]|$uniqueSlug",
            'description' => 'permit_empty|max_length[3000]',
        ])) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }
        try {
            (new CategoryModel())->save($id ? $data + ['id' => $id] : $data);
        } catch (\CodeIgniter\Database\Exceptions\DatabaseException $error) {
            if ($error->getCode() !== 1062) {
                throw $error;
            }
            return redirect()->back()->withInput()->with('error', 'Nama kategori sudah digunakan.');
        }
        return redirect()->to(site_url('admin/categories'))->with('success', 'Kategori disimpan.');
    }
}
