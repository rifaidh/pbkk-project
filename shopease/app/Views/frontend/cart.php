<?= $this->extend('layouts/shop') ?>
<?= $this->section('content') ?>
<h1 class="h-title mb-4">Keranjang</h1>
<?php if (!$items): ?>
    <div class="panel p-4"><p>Keranjangmu masih kosong.</p><a class="btn btn-primary" href="<?= site_url('catalog') ?>">Lihat katalog</a></div>
<?php else: ?>
    <?php $total = 0; $canCheckout = true; ?>
    <div class="panel overflow-hidden">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead><tr><th>Produk</th><th>Harga</th><th>Jumlah</th><th>Subtotal</th><th>Aksi</th></tr></thead>
                <tbody>
                <?php foreach ($items as $item): ?>
                    <?php
                        $subtotal = $item['price'] * $item['quantity'];
                        $total += $subtotal;
                        $available = $item['status'] === 'active' && (int) $item['stock'] > 0;
                        $valid = $available && $item['quantity'] <= $item['stock'];
                        $canCheckout = $canCheckout && $valid;
                    ?>
                    <tr>
                        <td>
                            <?= esc($item['name']) ?>
                            <?php if (!$valid): ?><div class="small text-danger"><?= $available ? 'Stok tersisa ' . (int) $item['stock'] : 'Produk tidak tersedia' ?></div><?php endif ?>
                        </td>
                        <td><?= rupiah($item['price']) ?></td>
                        <td>
                            <?php if ($available): ?>
                                <form method="post" action="<?= site_url('cart/items/' . $item['id']) ?>" class="d-flex gap-2">
                                    <?= csrf_field() ?>
                                    <input class="form-control form-control-sm" style="width: 5rem" type="number" name="quantity" min="1" max="<?= (int) $item['stock'] ?>" value="<?= (int) $item['quantity'] ?>" aria-label="<?= esc('Jumlah ' . $item['name'], 'attr') ?>" required>
                                    <button class="btn btn-sm btn-outline-secondary">Ubah</button>
                                </form>
                            <?php else: ?><?= (int) $item['quantity'] ?><?php endif ?>
                        </td>
                        <td><?= rupiah($subtotal) ?></td>
                        <td><form method="post" action="<?= site_url('cart/items/' . $item['id'] . '/delete') ?>">
                            <?= csrf_field() ?><button class="btn btn-sm btn-outline-danger">Hapus</button>
                        </form></td>
                    </tr>
                <?php endforeach ?>
                </tbody>
            </table>
        </div>
        <div class="p-4 d-flex flex-wrap justify-content-between align-items-center gap-3">
            <a href="<?= site_url('catalog') ?>">Lanjut belanja</a>
            <div class="d-flex flex-wrap gap-3 align-items-center">
                <strong>Total <?= rupiah($total) ?></strong>
                <?php if ($canCheckout): ?><a class="btn btn-primary" href="<?= site_url('checkout') ?>">Checkout</a>
                <?php else: ?><span class="text-danger">Sesuaikan jumlah atau hapus item yang tidak tersedia.</span><?php endif ?>
            </div>
        </div>
    </div>
<?php endif ?>
<?= $this->endSection() ?>
