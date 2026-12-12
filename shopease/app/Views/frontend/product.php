<?= $this->extend('layouts/shop') ?>
<?= $this->section('content') ?>
<a class="d-inline-block mb-3" href="<?= site_url('catalog') ?>">Kembali ke katalog</a>
<div class="row g-4">
    <div class="col-md-6">
        <div class="product-media panel">
            <?php if ($image = product_image($product['image'])): ?><img src="<?= esc($image, 'attr') ?>" alt="<?= esc($product['name'], 'attr') ?>">
            <?php else: ?><span>Foto belum tersedia</span><?php endif ?>
        </div>
        <?php if (count($images) > 1): ?>
            <ul class="list-unstyled d-flex flex-wrap gap-2 mt-3" aria-label="Galeri produk">
                <?php foreach ($images as $index => $photo): ?>
                    <li><a href="<?= esc(product_image($photo['image']), 'attr') ?>">
                        <img class="thumb" src="<?= esc(product_image($photo['image']), 'attr') ?>"
                             alt="<?= esc($product['name'], 'attr') ?>, gambar <?= $index + 1 ?>" loading="lazy">
                    </a></li>
                <?php endforeach ?>
            </ul>
        <?php endif ?>
    </div>
    <div class="col-md-6">
        <div class="panel p-4 h-100">
            <p class="text-muted mb-2"><?= esc($product['category_name']) ?></p>
            <h1 class="h-title"><?= esc($product['name']) ?></h1>
            <p class="price fs-4 mt-3"><?= rupiah($product['price']) ?></p>
            <p><?= nl2br(esc($product['description'] ?? '')) ?></p>
            <p class="mb-4"><?= $product['stock'] > 0 ? 'Stok tersedia: ' . (int) $product['stock'] : 'Stok habis' ?></p>
            <?php if ($product['stock'] > 0 && session('role') === 'customer'): ?>
                <form method="post" action="<?= site_url('cart/add') ?>" class="d-flex flex-wrap gap-2 align-items-end">
                    <?= csrf_field() ?>
                    <input type="hidden" name="product_id" value="<?= (int) $product['id'] ?>">
                    <div><label class="form-label" for="quantity">Jumlah</label>
                    <input class="form-control" style="width: 6.5rem" type="number" name="quantity" id="quantity" value="1" min="1" max="<?= (int) $product['stock'] ?>" required></div>
                    <button class="btn btn-primary">Tambah ke keranjang</button>
                </form>
            <?php elseif ($product['stock'] > 0 && !session('role')): ?>
                <a class="btn btn-primary" href="<?= site_url('login') ?>">Masuk untuk belanja</a>
            <?php endif ?>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
