<?= $this->extend('shop/layout') ?>
<?= $this->section('content') ?>
<div class="store-container inner-page">
    <a class="back-link" href="<?= site_url('keranjang') ?>"><?= view('shared/icon', ['icon'=>'back']) ?> Kembali ke keranjang</a>
    <h1>Checkout</h1>
    <form method="post" action="<?= site_url('checkout') ?>" class="commerce-grid">
        <?= csrf_field() ?><input type="hidden" name="checkout_key" value="<?= esc($key, 'attr') ?>">
        <section class="surface">
            <h2>Informasi penerima</h2>
            <?php if (session('role') !== 'customer'): ?>
                <div class="notice mb-3">Kamu bisa checkout sebagai tamu. Untuk menyimpan pesanan di riwayat, <a href="<?= site_url('masuk') ?>">masuk</a> terlebih dulu.</div>
            <?php endif ?>
            <label class="form-label" for="recipient">Nama lengkap</label>
            <input id="recipient" class="form-control mb-3" name="recipient" maxlength="100" value="<?= old_text('recipient', session('role') === 'customer' ? session('user_name') : '') ?>" autocomplete="name" required>
            <label class="form-label" for="whatsapp">Nomor WhatsApp</label>
            <input id="whatsapp" class="form-control mb-3" name="whatsapp" type="tel" maxlength="20" value="<?= old_text('whatsapp') ?>" autocomplete="tel" placeholder="Contoh 081234567890" required>
            <label class="form-label" for="address">Alamat lengkap</label>
            <textarea id="address" class="form-control" name="address" rows="4" minlength="8" maxlength="1000" autocomplete="street-address" required><?= old_text('address') ?></textarea>
        </section>
        <aside class="surface summary-panel">
            <h2>Pesananmu</h2>
            <?php foreach ($items as $item): ?>
                <div class="summary-item"><span><?= esc($item['name']) ?> <small>(<?= $item['quantity'] ?> unit)</small></span><strong><?= rupiah($item['subtotal']) ?></strong></div>
            <?php endforeach ?>
            <div class="total-line"><span>Total</span><strong><?= rupiah($total) ?></strong></div>
            <button class="btn btn-olive w-100 justify-content-center">Buat pesanan</button>
        </aside>
    </form>
</div>
<?= $this->endSection() ?>

