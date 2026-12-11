<?= $this->extend('shop/layout') ?>
<?= $this->section('content') ?>
<div class="store-container inner-page">
    <a class="back-link" href="<?= site_url('/') ?>#katalog"><?= view('shared/icon', ['icon'=>'back']) ?> Lanjut belanja</a>
    <h1>Keranjang</h1>
    <?php if ($items === []): ?>
        <div class="surface empty-state"><h2>Keranjang masih kosong</h2><a class="btn btn-olive" href="<?= site_url('/') ?>#katalog">Lihat produk</a></div>
    <?php else: ?>
        <div class="commerce-grid">
            <section class="surface cart-items">
                <?php foreach ($items as $item): ?>
                    <div class="cart-item">
                        <img src="<?= esc(product_image($item['image']), 'attr') ?>" alt="">
                        <div class="cart-item-info">
                            <h2><?= esc($item['name']) ?></h2><p><?= rupiah($item['price']) ?> per unit</p>
                            <?php if (!$item['available']): ?><p class="text-danger"><?= $item['is_active'] ? 'Stok tersisa ' . (int) $item['stock'] : 'Produk sudah tidak tersedia' ?></p><?php endif ?>
                            <div class="d-flex flex-wrap gap-2 align-items-center">
                                <?php if ($item['is_active'] && (int) $item['stock']): ?>
                                    <form class="d-flex gap-2" method="post" action="<?= site_url('keranjang/ubah/' . $item['id']) ?>">
                                        <?= csrf_field() ?><input type="number" class="form-control form-control-sm qty-input" name="quantity" min="1" max="<?= min(999, (int) $item['stock']) ?>" value="<?= $item['quantity'] ?>" aria-label="Kuantitas <?= esc($item['name'], 'attr') ?>" required>
                                        <button class="btn btn-sm btn-border">Ubah</button>
                                    </form>
                                <?php endif ?>
                                <form method="post" action="<?= site_url('keranjang/hapus/' . $item['id']) ?>"><?= csrf_field() ?><button class="bare-button text-danger" type="submit">Hapus</button></form>
                            </div>
                        </div>
                        <strong><?= rupiah($item['subtotal']) ?></strong>
                    </div>
                <?php endforeach ?>
                <form method="post" action="<?= site_url('keranjang/kosongkan') ?>" data-confirm="Kosongkan keranjang?">
                    <?= csrf_field() ?><button class="btn btn-border">Kosongkan keranjang</button>
                </form>
            </section>
            <aside class="surface summary-panel">
                <h2>Ringkasan belanja</h2>
                <div class="total-line"><span>Total</span><strong><?= rupiah($total) ?></strong></div>
                <?php if ($ready): ?><a class="btn btn-olive w-100 justify-content-center" href="<?= site_url('checkout') ?>">Checkout</a>
                <?php else: ?><p class="mb-0">Sesuaikan kuantitas sebelum checkout.</p><?php endif ?>
            </aside>
        </div>
    <?php endif ?>
</div>
<?= $this->endSection() ?>

