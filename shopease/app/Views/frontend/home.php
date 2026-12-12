<?= $this->extend('layouts/shop') ?>
<?= $this->section('content') ?>
<section class="hero mb-5">
    <div class="row g-0">
        <div class="col-md-6 d-flex align-items-center">
            <div class="hero-copy">
                <h1>Belanja online<br class="d-none d-lg-inline"> di <span>ShopEase</span></h1>
                <p class="mt-3 mb-4">Temukan elektronik, fashion, dan aksesori. Pesan dari web dan pantau pengirimannya dari akunmu.</p>
                <form action="<?= site_url('catalog') ?>" method="get" class="hero-search d-flex gap-2" role="search">
                    <input type="search" name="q" class="form-control" placeholder="Cari produk" aria-label="Cari produk" maxlength="100">
                    <button class="btn btn-primary px-3">Cari</button>
                </form>
                <a class="mt-3 d-inline-block fw-semibold" href="<?= site_url('catalog') ?>">Lihat semua produk <span aria-hidden="true">&rarr;</span></a>
            </div>
        </div>
        <div class="col-md-6 hero-image">
            <img class="hero-visual" src="<?= base_url('assets/shopease-shopping.webp') ?>" width="1200" height="900" alt="Ponsel dengan katalog belanja, keranjang mini, dan paket pesanan" fetchpriority="high">
        </div>
    </div>
</section>
<section class="mb-5" aria-labelledby="category-heading">
    <h2 class="h4 h-title mb-3" id="category-heading">Belanja per kategori</h2>
    <div class="row g-3">
        <?php foreach ($categories as $category): ?>
            <div class="col-12 col-sm-6 col-md-4">
                <a class="category-link" href="<?= site_url('catalog') . '?category=' . (int) $category['id'] ?>">
                    <?= esc($category['name']) ?><span aria-hidden="true">&rarr;</span>
                </a>
            </div>
        <?php endforeach ?>
    </div>
</section>
<section aria-labelledby="featured-heading">
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
        <h2 class="h4 h-title mb-0" id="featured-heading">Produk pilihan</h2>
        <a href="<?= site_url('catalog') ?>">Lihat katalog</a>
    </div>
    <?= view('frontend/product_grid', ['products' => $products]) ?>
</section>
<?= $this->endSection() ?>
