<?= $this->extend('layouts/shop') ?>
<?= $this->section('content') ?>
<a class="d-inline-block mb-2" href="<?= site_url('cart') ?>">Kembali ke keranjang</a>
<h1 class="h-title mb-4">Checkout</h1>
<form method="post" action="<?= site_url('checkout') ?>" class="row g-4">
    <?= csrf_field() ?>
    <input type="hidden" name="checkout_token" value="<?= esc($token, 'attr') ?>">
    <div class="col-lg-7">
        <section class="panel p-4">
            <h2 class="h5 mb-3">Alamat pengiriman</h2>
            <label class="form-label" for="address_id">Pilih alamat</label>
            <select class="form-select mb-3" name="address_id" id="address_id">
                <option value="0">Alamat baru</option>
                <?php foreach ($addresses as $address): ?><option value="<?= (int) $address['id'] ?>" <?= (int) old('address_id') === (int) $address['id'] ? 'selected' : '' ?>>
                    <?= esc($address['recipient_name'] . ' · ' . $address['address'] . ', ' . $address['city']) ?>
                </option><?php endforeach ?>
            </select>
            <div class="row g-3 checkout-address" id="new-address">
                <?php foreach ([
                    'recipient_name' => ['Nama penerima', 100, 'text'], 'phone' => ['Nomor telepon', 25, 'tel'],
                    'address' => ['Alamat lengkap', 500, 'text'], 'city' => ['Kota/kabupaten', 100, 'text'],
                    'province' => ['Provinsi', 100, 'text'], 'postal_code' => ['Kode pos', 5, 'text'],
                ] as $field => [$label, $length, $type]): ?>
                <div class="<?= $field === 'address' ? 'col-12' : 'col-sm-6' ?>">
                    <label class="form-label" for="<?= $field ?>"><?= $label ?></label>
                    <input class="form-control" name="<?= $field ?>" id="<?= $field ?>" type="<?= $type ?>" maxlength="<?= $length ?>" value="<?= old($field, '', 'attr') ?>" <?= $field === 'postal_code' ? 'inputmode="numeric"' : '' ?>>
                </div>
                <?php endforeach ?>
            </div>
            <label class="form-label mt-3" for="notes">Catatan pesanan (opsional)</label>
            <textarea class="form-control" id="notes" name="notes" maxlength="500" rows="2"><?= old('notes') ?></textarea>
        </section>
    </div>
    <div class="col-lg-5">
        <section class="panel p-4">
            <h2 class="h5 mb-3">Ringkasan belanja</h2>
            <?php $total = 0; ?>
            <?php foreach ($items as $item): ?>
                <?php $subtotal = $item['price'] * $item['quantity']; $total += $subtotal; ?>
                <div class="d-flex justify-content-between gap-3 py-2 border-bottom">
                    <span><?= esc($item['name']) ?> <small class="text-muted">× <?= (int) $item['quantity'] ?></small></span>
                    <span><?= rupiah($subtotal) ?></span>
                </div>
            <?php endforeach ?>
            <div class="d-flex justify-content-between py-2"><span>Ongkos kirim</span><span><?= rupiah(0) ?></span></div>
            <div class="d-flex justify-content-between border-top py-3"><strong>Total</strong><strong><?= rupiah($total) ?></strong></div>
            <p class="small text-muted">Pembayaran melalui transfer bank dengan unggah bukti.</p>
            <button class="btn btn-primary w-100">Buat pesanan</button>
        </section>
    </div>
</form>
<script src="<?= base_url('assets/checkout.js') ?>" defer></script>
<?= $this->endSection() ?>
