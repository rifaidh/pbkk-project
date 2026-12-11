<?= $this->extend('shop/layout') ?>
<?= $this->section('content') ?>

<div class="store-container">
    <section class="promo">
        <div class="promo-copy">
            <h1>Perlengkapan outdoor</h1>
            <a class="btn btn-olive" href="#katalog">Lihat produk</a>
        </div>
        <div class="promo-visual">
            <img src="<?= base_url('assets/hero.webp') ?>" alt="Ransel hijau zaitun di atas batu dengan latar pegunungan">
        </div>
    </section>

    <section class="catalog-section" id="katalog" aria-labelledby="catalog-title">
        <div class="catalog-heading">
            <h2 id="catalog-title">Katalog produk</h2>
            <form class="search-field" method="get" action="<?= site_url('/') ?>#katalog" role="search">
                <?php if ($category !== ''): ?><input type="hidden" name="kategori" value="<?= esc($category, 'attr') ?>"><?php endif ?>
                <input type="search" name="q" value="<?= esc($keyword, 'attr') ?>" maxlength="150" placeholder="Cari produk" aria-label="Cari produk">
                <button class="bare-button" type="submit" aria-label="Cari"><?= view('shared/icon', ['icon'=>'search']) ?></button>
            </form>
        </div>
        <div class="catalog-filters">
            <nav class="filter-links" aria-label="Kategori produk">
                <?php
                $links = array_merge([['name' => 'Semua produk', 'slug' => '']], $categories);
                foreach ($links as $link):
                    $params = array_filter(['kategori' => $link['slug'], 'q' => $keyword], static fn ($value) => $value !== '');
                    $href = site_url('/') . ($params ? '?' . http_build_query($params) : '') . '#katalog';
                ?>
                    <a class="filter-pill <?= $category === $link['slug'] ? 'is-current' : '' ?>" href="<?= esc($href, 'attr') ?>" <?= $category === $link['slug'] ? 'aria-current="true"' : '' ?>><?= esc($link['name']) ?></a>
                <?php endforeach ?>
            </nav>
            <span class="catalog-count"><?= $pager->getTotal() ?> produk</span>
        </div>

        <?php if ($products === []): ?>
            <div class="surface empty-state"><h3>Produk belum ditemukan</h3><p>Coba kata kunci atau kategori lain.</p><a class="btn btn-olive" href="<?= site_url('/') ?>#katalog">Lihat semua produk</a></div>
        <?php else: ?>
            <div class="product-grid">
                <?php foreach ($products as $product): ?>
                    <article class="product-card">
                        <div class="product-visual">
                            <a href="<?= site_url('produk/' . $product['slug']) ?>" aria-label="<?= esc($product['name'], 'attr') ?>"><img src="<?= esc(product_image($product['image']), 'attr') ?>" alt="<?= esc($product['name'], 'attr') ?>" loading="lazy"></a>
                            <?php if (!(int) $product['stock']): ?><span class="sold-out">Stok habis</span><?php endif ?>
                        </div>
                        <div class="product-info">
                            <span class="product-category"><?= esc($product['category_name']) ?></span>
                            <h3><a href="<?= site_url('produk/' . $product['slug']) ?>"><?= esc($product['name']) ?></a></h3>
                            <div class="product-bottom">
                                <strong><?= rupiah($product['price']) ?></strong>
                                <form method="post" action="<?= site_url('keranjang/tambah/' . $product['id']) ?>" data-add-to-cart>
                                    <?= csrf_field() ?><input type="hidden" name="quantity" value="1">
                                    <button class="quick-add" aria-label="Tambah <?= esc($product['name'], 'attr') ?> ke keranjang" <?= (int) $product['stock'] ? '' : 'disabled' ?>>Tambah</button>
                                </form>
                            </div>
                        </div>
                    </article>
                <?php endforeach ?>
            </div>
            <?= $pager->only(['q', 'kategori'])->links() ?>
        <?php endif ?>
    </section>
</div>

<?= $this->endSection() ?>

