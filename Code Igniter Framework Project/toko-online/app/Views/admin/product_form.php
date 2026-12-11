<?= $this->extend('admin/layout') ?>
<?= $this->section('content') ?>
<a class="back-link" href="<?= site_url('admin/produk') ?>"><?= view('shared/icon', ['icon'=>'back']) ?> Kembali ke produk</a>
<h1><?= esc($title) ?></h1>
<form class="surface admin-form" method="post" enctype="multipart/form-data" action="<?= site_url($product ? 'admin/produk/' . $product['id'] . '/edit' : 'admin/produk/tambah') ?>">
    <?= csrf_field() ?>
    <?php if ($product): ?><input type="hidden" name="version" value="<?= (int) $product['version'] ?>"><?php endif ?>
    <div class="row g-3">
        <div class="col-md-7"><label class="form-label" for="name">Nama produk</label><input id="name" class="form-control" name="name" maxlength="150" value="<?= old_text('name', $product['name'] ?? '') ?>" required></div>
        <div class="col-md-5"><label class="form-label" for="category">Kategori</label>
            <select class="form-select" id="category" name="category_id" required>
                <option value="">Pilih kategori</option>
                <?php foreach ($categories as $category): ?><option value="<?= (int) $category['id'] ?>" <?= old_text('category_id', $product['category_id'] ?? '') === (string) $category['id'] ? 'selected' : '' ?>><?= esc($category['name']) ?></option><?php endforeach ?>
            </select>
        </div>
        <div class="col-md-6"><label class="form-label" for="price">Harga (Rp)</label><input id="price" class="form-control" type="number" name="price" min="1" max="1000000000" value="<?= old_text('price', $product['price'] ?? '') ?>" required></div>
        <div class="col-md-6"><label class="form-label" for="stock">Stok</label><input id="stock" class="form-control" type="number" name="stock" min="0" max="1000000" value="<?= old_text('stock', $product['stock'] ?? '') ?>" required></div>
        <div class="col-12"><label class="form-label" for="description">Deskripsi</label><textarea id="description" class="form-control" name="description" rows="4" maxlength="4000" required><?= old_text('description', $product['description'] ?? '') ?></textarea></div>
        <div class="col-12">
            <label class="form-label" for="image">Foto produk</label>
            <?php if ($product && $product['image']): ?><img class="current-image" src="<?= esc(product_image($product['image']), 'attr') ?>" alt="Foto produk saat ini"><?php endif ?>
            <input id="image" class="form-control" type="file" name="image" accept="image/jpeg,image/png,image/webp" aria-describedby="photo-help">
            <div id="photo-help" class="form-text">JPG, PNG, atau WebP hingga 2 MB. <?= $product ? 'Kosongkan untuk mempertahankan foto saat ini.' : 'Opsional.' ?></div>
        </div>
    </div>
    <button class="btn btn-olive mt-4">Simpan produk</button>
</form>
<?= $this->endSection() ?>

