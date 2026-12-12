<?= $this->extend('layouts/shop') ?>
<?= $this->section('content') ?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <h1 class="h-title mb-0">Produk</h1><a class="btn btn-primary" href="<?= site_url('admin/products/create') ?>">Tambah produk</a>
</div>
<dl class="row row-cols-2 row-cols-md-4 g-2 mb-4">
    <?php foreach (['Total produk' => $counts['total'], 'Kategori' => count($categories), 'Aktif' => $counts['active'], 'Nonaktif' => $counts['inactive']] as $label => $count): ?>
        <div class="col"><div class="panel p-3 h-100">
            <dt class="text-muted small"><?= esc($label) ?></dt>
            <dd class="h4 mb-0"><?= (int) $count ?></dd>
        </div></div>
    <?php endforeach ?>
</dl>
<form class="panel p-3 mb-4 row g-2 mx-0 align-items-end" method="get" action="<?= site_url('admin/products') ?>">
    <div class="col-md"><label class="form-label" for="q">Cari produk</label><input class="form-control" type="search" name="q" id="q" maxlength="100" value="<?= esc($search, 'attr') ?>"></div>
    <div class="col-md-3"><label class="form-label" for="category">Kategori</label><select class="form-select" name="category" id="category">
        <option value="">Semua kategori</option>
        <?php foreach ($categories as $row): ?><option value="<?= (int) $row['id'] ?>" <?= $category === (int) $row['id'] ? 'selected' : '' ?>><?= esc($row['name']) ?></option><?php endforeach ?>
    </select></div>
    <div class="col-md-3"><label class="form-label" for="stock">Stok</label><select class="form-select" name="stock" id="stock">
        <option value="">Semua stok</option>
        <option value="low" <?= $stockFilter === 'low' ? 'selected' : '' ?>>Stok rendah (1–<?= $lowStock ?>)</option>
        <option value="out" <?= $stockFilter === 'out' ? 'selected' : '' ?>>Stok habis</option>
    </select></div>
    <div class="col-md-auto"><button class="btn btn-primary">Terapkan</button></div>
</form>
<div class="panel table-responsive">
<table class="table align-middle mb-0">
    <thead><tr><th>Produk</th><th>Kategori</th><th>Harga</th><th>Stok</th><th>Status</th><th>Aksi</th></tr></thead>
    <tbody>
        <?php if (!$products): ?><tr><td colspan="6">Produk tidak ditemukan.</td></tr><?php endif ?>
        <?php foreach ($products as $product): ?>
            <tr>
                <td><div class="d-flex align-items-center gap-2">
                    <?php if ($image = product_image($product['image'])): ?><img class="thumb" src="<?= esc($image, 'attr') ?>" alt=""><?php endif ?>
                    <span><?= esc($product['name']) ?></span>
                </div></td>
                <td><?= esc($product['category_name']) ?></td><td><?= rupiah($product['price']) ?></td>
                <td>
                    <?= (int) $product['stock'] ?>
                    <?php if ((int) $product['stock'] < 1): ?><small class="d-block text-muted">Habis</small>
                    <?php elseif ((int) $product['stock'] <= $lowStock): ?><small class="d-block text-muted">Stok rendah</small><?php endif ?>
                </td>
                <td><?= $product['status'] === 'active' ? 'Aktif' : 'Nonaktif' ?></td>
                <td><div class="d-flex gap-2">
                    <a class="btn btn-sm btn-outline-secondary" href="<?= site_url('admin/products/' . $product['id'] . '/edit') ?>">Edit</a>
                    <form method="post" action="<?= site_url('admin/products/' . $product['id'] . '/delete') ?>" data-confirm="Hapus produk ini beserta gambarnya?">
                        <?= csrf_field() ?><button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                    </form>
                </div></td>
            </tr>
        <?php endforeach ?>
    </tbody>
</table>
</div>
<div class="mt-4"><?= $pager->only(['q', 'category', 'stock'])->links('default', 'bootstrap') ?></div>
<script src="<?= esc(base_url('assets/product-management.js'), 'attr') ?>" defer></script>
<?= $this->endSection() ?>
