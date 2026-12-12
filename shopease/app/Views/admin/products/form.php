<?= $this->extend('layouts/shop') ?>
<?= $this->section('content') ?>
<a class="d-inline-block mb-2" href="<?= site_url('admin/products') ?>">Kembali ke produk</a>
<h1 class="h-title mb-4"><?= esc($title) ?></h1>
<form method="post" enctype="multipart/form-data" class="panel fit-form p-4" action="<?= site_url('admin/products' . (isset($product['id']) ? '/' . $product['id'] : '')) ?>">
    <?= csrf_field() ?>
    <?php if ($product): ?><input type="hidden" name="original_stock" value="<?= old('original_stock', (string) $product['stock'], 'attr') ?>"><?php endif ?>
    <div class="row g-3">
        <div class="col-12"><label class="form-label" for="name">Nama produk</label><input class="form-control" name="name" id="name" minlength="3" maxlength="150" value="<?= old('name', $product['name'] ?? '', 'attr') ?>" required></div>
        <div class="col-sm-6"><label class="form-label" for="category_id">Kategori</label>
        <select class="form-select" id="category_id" name="category_id" required>
            <option value="">Pilih kategori</option>
            <?php foreach ($categories as $row): ?><option value="<?= (int) $row['id'] ?>" <?= (int) old('category_id', $product['category_id'] ?? 0) === (int) $row['id'] ? 'selected' : '' ?>><?= esc($row['name']) ?></option><?php endforeach ?>
        </select></div>
        <div class="col-sm-6"><label class="form-label" for="status">Status</label>
            <select class="form-select" id="status" name="status">
                <option value="active">Aktif</option><option value="inactive" <?= old('status', $product['status'] ?? '') === 'inactive' ? 'selected' : '' ?>>Nonaktif</option>
            </select>
        </div>
        <div class="col-sm-6"><label class="form-label" for="price">Harga (Rp)</label><input class="form-control" type="number" name="price" id="price" min="0" max="9999999999.99" step="0.01" value="<?= old('price', $product['price'] ?? '', 'attr') ?>" required></div>
        <div class="col-sm-6"><label class="form-label" for="stock">Stok</label><input class="form-control" type="number" name="stock" id="stock" min="0" max="2147483647" value="<?= old('stock', $product['stock'] ?? '0', 'attr') ?>" required></div>
        <div class="col-12"><label class="form-label" for="description">Deskripsi</label><textarea class="form-control" name="description" id="description" maxlength="5000" rows="4"><?= old('description', $product['description'] ?? '') ?></textarea></div>
        <div class="col-12">
            <label class="form-label" for="images">Tambah gambar (opsional)</label>
            <input class="form-control" type="file" name="images[]" id="images" accept="image/jpeg,image/png,image/webp" multiple aria-describedby="image-help">
            <p id="image-help" class="form-text mb-0">JPG, PNG, atau WebP, maksimal 2 MB per file dan <?= $maxImages ?> gambar per produk.</p>
            <div id="image-preview" class="d-flex flex-wrap gap-2 mt-2"></div>
        </div>
    </div>
    <button class="btn btn-primary mt-4">Simpan produk</button>
</form>
<?php if ($images): ?>
    <section class="panel fit-form p-4 mt-4" aria-labelledby="product-gallery">
        <h2 class="h5 mb-3" id="product-gallery">Galeri produk</h2>
        <ul class="list-unstyled d-grid gap-2 mb-0">
        <?php foreach ($images as $index => $image): ?>
            <?php $action = 'admin/products/' . (int) $product['id'] . '/images/' . (int) $image['id']; ?>
            <li class="d-flex flex-wrap align-items-center justify-content-between gap-2 border rounded p-2">
                <div class="d-flex align-items-center gap-2">
                    <img class="thumb" src="<?= esc(product_image($image['image']), 'attr') ?>" alt="" loading="lazy">
                    <span>Gambar <?= $index + 1 ?><?= $image['is_primary'] ? ' (utama)' : '' ?></span>
                </div>
                <div class="d-flex flex-wrap gap-2">
                    <?php if (!$image['is_primary']): ?>
                        <form method="post" action="<?= site_url($action . '/primary') ?>">
                            <?= csrf_field() ?>
                            <button type="submit" class="btn btn-sm btn-outline-secondary">Jadikan utama</button>
                        </form>
                    <?php endif ?>
                    <form method="post" action="<?= site_url($action . '/delete') ?>" data-confirm="Hapus gambar ini?">
                        <?= csrf_field() ?>
                        <button type="submit" class="btn btn-sm btn-outline-danger">Hapus gambar</button>
                    </form>
                </div>
            </li>
        <?php endforeach ?>
        </ul>
    </section>
<?php endif ?>
<script src="<?= esc(base_url('assets/product-management.js'), 'attr') ?>" defer></script>
<?= $this->endSection() ?>
