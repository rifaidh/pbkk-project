<?= $this->extend('admin/layout') ?>
<?= $this->section('content') ?>
<div class="page-heading"><h1>Produk</h1><a class="btn btn-olive" href="<?= site_url('admin/produk/tambah') ?>"><?= view('shared/icon', ['icon'=>'plus']) ?> Tambah produk</a></div>
<section class="surface">
    <form class="search-field mb-4" action="<?= site_url('admin/produk') ?>" method="get" role="search">
        <input type="search" name="q" value="<?= esc($keyword, 'attr') ?>" maxlength="150" placeholder="Cari produk" aria-label="Cari produk">
        <button type="submit" class="bare-button" aria-label="Cari"><?= view('shared/icon', ['icon'=>'search']) ?></button>
    </form>
    <?php if ($products === []): ?>
        <p class="mb-0">Produk belum ditemukan.</p>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead><tr><th>Produk</th><th>Kategori</th><th class="text-end">Harga</th><th class="text-end">Stok</th><th class="text-end">Aksi</th></tr></thead>
                <tbody>
                <?php foreach ($products as $product): ?>
                    <tr>
                        <td><div class="admin-product"><img src="<?= esc(product_image($product['image']), 'attr') ?>" width="48" height="48" alt=""><strong><?= esc($product['name']) ?></strong></div></td>
                        <td><?= esc($product['category_name']) ?></td><td class="text-end"><?= rupiah($product['price']) ?></td><td class="text-end"><?= (int) $product['stock'] ?></td>
                        <td><div class="d-flex gap-2 justify-content-end">
                            <a class="btn btn-sm btn-border" href="<?= site_url('admin/produk/' . $product['id'] . '/edit') ?>">Edit</a>
                            <form method="post" action="<?= site_url('admin/produk/' . $product['id'] . '/hapus') ?>" data-confirm="Arsipkan produk dan hapus dari katalog?">
                                <?= csrf_field() ?><button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                            </form>
                        </div></td>
                    </tr>
                <?php endforeach ?>
                </tbody>
            </table>
        </div>
        <?= $pager->only(['q'])->links() ?>
    <?php endif ?>
</section>
<?= $this->endSection() ?>

