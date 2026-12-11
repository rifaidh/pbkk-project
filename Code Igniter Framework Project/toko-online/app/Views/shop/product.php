<?= $this->extend('shop/layout') ?>
<?= $this->section('content') ?>
<div class="store-container inner-page">
    <a class="back-link" href="<?= site_url('/') ?>#katalog"><?= view('shared/icon', ['icon'=>'back']) ?> Kembali ke katalog</a>
    <div class="product-detail">
        <div class="detail-photo"><img src="<?= esc(product_image($product['image']), 'attr') ?>" alt="<?= esc($product['name'], 'attr') ?>"></div>
        <section class="detail-copy">
            <span class="product-category"><?= esc($product['category_name']) ?></span>
            <h1><?= esc($product['name']) ?></h1>
            <p class="detail-price"><?= rupiah($product['price']) ?></p>
            <p><?= nl2br(esc($product['description'])) ?></p>
            <p class="stock-status"><?= (int) $product['stock'] ? 'Tersedia ' . (int) $product['stock'] . ' unit' : 'Stok habis' ?></p>
            <?php if ((int) $product['stock'] > 0): ?>
                <form method="post" action="<?= site_url('keranjang/tambah/' . $product['id']) ?>" data-add-to-cart>
                    <?= csrf_field() ?>
                    <label for="quantity" class="form-label">Kuantitas</label>
                    <div class="d-flex gap-2">
                        <input id="quantity" class="form-control qty-input" name="quantity" type="number" min="1" max="<?= min(999, (int) $product['stock']) ?>" value="1" required>
                        <button class="btn btn-olive">Tambah ke keranjang</button>
                    </div>
                </form>
            <?php endif ?>
        </section>
    </div>
</div>
<?= $this->endSection() ?>

