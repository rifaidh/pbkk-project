<?php if (!$products): ?><p class="panel p-4">Produk tidak ditemukan.</p><?php endif ?>
<div class="row row-cols-2 row-cols-md-3 row-cols-lg-4 g-3 g-lg-4">
<?php foreach ($products as $product): ?>
    <div class="col">
        <article class="product-card h-100">
            <a class="product-media text-decoration-none" href="<?= site_url('product/' . $product['id']) ?>" aria-label="<?= esc($product['name'], 'attr') ?>">
                <?php if ($image = product_image($product['image'])): ?>
                    <img loading="lazy" src="<?= esc($image, 'attr') ?>" alt="">
                <?php else: ?><span class="small">Foto belum tersedia</span><?php endif ?>
            </a>
            <div class="p-3">
                <p class="small text-muted mb-1"><?= esc($product['category_name']) ?></p>
                <a class="card-title" href="<?= site_url('product/' . $product['id']) ?>"><?= esc($product['name']) ?></a>
                <p class="price mb-0 mt-2"><?= rupiah($product['price']) ?></p>
                <?php if ((int) $product['stock'] === 0): ?><small class="text-muted">Stok habis</small><?php endif ?>
            </div>
        </article>
    </div>
<?php endforeach ?>
</div>
