<?= $this->extend('layouts/shop') ?>
<?= $this->section('content') ?>
<div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
    <h1 class="h-title mb-0">Kategori</h1><a class="btn btn-primary" href="<?= site_url('admin/categories/create') ?>">Tambah kategori</a>
</div>
<div class="panel table-responsive">
<table class="table align-middle mb-0">
    <thead><tr><th>Nama</th><th>Slug</th><th>Deskripsi</th><th>Aksi</th></tr></thead>
    <tbody>
        <?php if (!$categories): ?><tr><td colspan="4">Belum ada kategori.</td></tr><?php endif ?>
        <?php foreach ($categories as $category): ?>
        <tr>
            <td><?= esc($category['name']) ?></td><td><?= esc($category['slug']) ?></td><td><?= esc($category['description'] ?? '') ?></td>
            <td><div class="d-flex gap-2">
                <a class="btn btn-sm btn-outline-secondary" href="<?= site_url('admin/categories/' . $category['id'] . '/edit') ?>">Edit</a>
                <form method="post" action="<?= site_url('admin/categories/' . $category['id'] . '/delete') ?>">
                    <?= csrf_field() ?><button class="btn btn-sm btn-outline-danger">Hapus</button>
                </form>
            </div></td>
        </tr>
        <?php endforeach ?>
    </tbody>
</table>
</div>
<div class="mt-4"><?= $pager->links('default', 'bootstrap') ?></div>
<?= $this->endSection() ?>
