<?= $this->extend('layouts/shop') ?>
<?= $this->section('content') ?>
<h1 class="h-title mb-4">Katalog</h1>
<form method="get" action="<?= site_url('catalog') ?>" class="panel p-3 mb-4 row g-2 mx-0 align-items-end">
    <div class="col-12 col-md">
        <label class="form-label" for="q">Cari produk</label>
        <input class="form-control" type="search" name="q" id="q" value="<?= esc($search, 'attr') ?>">
    </div>
    <div class="col-6 col-md-3">
        <label class="form-label" for="category">Kategori</label>
        <select class="form-select" name="category" id="category">
            <option value="">Semua kategori</option>
            <?php foreach ($categories as $row): ?>
                <option value="<?= (int) $row['id'] ?>" <?= $category === (int) $row['id'] ? 'selected' : '' ?>><?= esc($row['name']) ?></option>
            <?php endforeach ?>
        </select>
    </div>
    <div class="col-6 col-md-3">
        <label class="form-label" for="sort">Urutkan</label>
        <select class="form-select" name="sort" id="sort">
        <?php foreach (['' => 'Terbaru', 'price_low' => 'Harga terendah', 'price_high' => 'Harga tertinggi'] as $value => $label): ?>
            <option value="<?= $value ?>" <?= $sort === $value ? 'selected' : '' ?>><?= $label ?></option>
        <?php endforeach ?>
        </select>
    </div>
    <div class="col-12 col-md-auto"><button class="btn btn-primary w-100">Terapkan</button></div>
</form>
<?= view('frontend/product_grid', ['products' => $products]) ?>
<div class="mt-4"><?= $pager->only(['q', 'category', 'sort'])->links('default', 'bootstrap') ?></div>
<?= $this->endSection() ?>
