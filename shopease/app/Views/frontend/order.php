<?= $this->extend('layouts/shop') ?>
<?= $this->section('content') ?>
<?php
    $status = $order['order_status'];
    $paymentStatus = $payment['payment_status'] ?? 'unpaid';
    $canUpload = !$staff && $status === 'pending_payment' && in_array($paymentStatus, ['unpaid', 'rejected'], true);
    $staffCanVerify = $staff && session('role') === 'admin';
    $id = (int) $order['id'];
?>
<a class="d-inline-block mb-2" href="<?= site_url($staff ? 'admin/orders' : 'orders') ?>">Kembali ke daftar pesanan</a>
<h1 class="h-title h2"><?= esc($order['order_number']) ?></h1>
<p class="text-muted mb-4"><?= esc($order['created_at']) ?><?= $staff ? ' · ' . esc($order['customer_name']) : '' ?></p>
<div class="row g-4">
    <div class="col-lg-7">
        <section class="panel overflow-hidden mb-4">
            <h2 class="h5 px-3 pt-3">Isi pesanan</h2>
            <div class="table-responsive"><table class="table mb-0">
                <thead><tr><th>Produk</th><th>Harga</th><th>Jumlah</th><th>Subtotal</th></tr></thead>
                <tbody><?php foreach ($items as $item): ?><tr>
                    <td><?= esc($item['product_name']) ?></td><td><?= rupiah($item['price']) ?></td>
                    <td><?= (int) $item['quantity'] ?></td><td><?= rupiah($item['subtotal']) ?></td>
                </tr><?php endforeach ?></tbody>
            </table></div>
            <div class="border-top p-3">
                <div class="d-flex justify-content-between"><span>Subtotal</span><span><?= rupiah($order['subtotal']) ?></span></div>
                <div class="d-flex justify-content-between"><span>Ongkos kirim</span><span><?= rupiah($order['shipping_cost']) ?></span></div>
                <div class="d-flex justify-content-between fw-bold mt-2"><span>Total</span><span><?= rupiah($order['total']) ?></span></div>
            </div>
        </section>
        <section class="panel p-3">
            <h2 class="h5">Alamat pengiriman</h2>
            <?php if ($address): ?>
                <div class="fw-semibold"><?= esc($address['recipient_name']) ?></div>
                <div><?= esc($address['phone']) ?></div>
                <div><?= esc($address['address']) ?></div>
                <div><?= esc($address['city'] . ', ' . $address['province'] . ' ' . $address['postal_code']) ?></div>
            <?php else: ?><p class="mb-0">Alamat belum tercatat.</p><?php endif ?>
            <?php if ($order['notes']): ?><p class="mb-0 mt-3"><strong>Catatan</strong><br><?= nl2br(esc($order['notes'])) ?></p><?php endif ?>
        </section>
    </div>
    <div class="col-lg-5">
        <section class="panel p-3 mb-4">
            <h2 class="h5">Pembayaran</h2>
            <div class="mb-2"><?= esc(payment_label($paymentStatus)) ?></div>
            <?php if (!empty($payment['proof_file']) && (!$staff || $staffCanVerify)): ?>
                <a href="<?= site_url("payment/proof/$id") ?>">Unduh bukti pembayaran</a>
            <?php endif ?>
            <?php if ($canUpload): ?>
                <p class="small mt-2"><?= esc(env('shop.paymentInstructions', 'Transfer sesuai total melalui rekening demo yang diinformasikan pengelola toko, lalu unggah bukti. Untuk simulasi, gunakan gambar bukti contoh.')) ?></p>
                <?php if ($paymentStatus === 'rejected'): ?><p class="text-danger">Bukti ditolak. Unggah bukti yang benar untuk diperiksa kembali.</p><?php endif ?>
                <form method="post" enctype="multipart/form-data" action="<?= site_url("orders/$id/payment") ?>">
                    <?= csrf_field() ?>
                    <label class="form-label" for="proof">Bukti transfer</label>
                    <input class="form-control" type="file" name="proof" id="proof" accept="image/jpeg,image/png,image/webp" required>
                    <div class="form-text">JPG, PNG, atau WebP, maksimum 2 MB.</div>
                    <button class="btn btn-primary mt-3">Unggah bukti</button>
                </form>
                <form method="post" action="<?= site_url("orders/$id/cancel") ?>" class="mt-3">
                    <?= csrf_field() ?><button class="btn btn-outline-danger btn-sm">Batalkan pesanan</button>
                </form>
            <?php endif ?>
            <?php if ($staffCanVerify && $status === 'waiting_verification' && $paymentStatus === 'submitted'): ?>
                <form method="post" action="<?= site_url("admin/orders/$id/verify") ?>" class="d-flex flex-wrap gap-2 mt-3">
                    <?= csrf_field() ?><button name="decision" value="approve" class="btn btn-primary">Setujui</button>
                    <button name="decision" value="reject" class="btn btn-outline-danger">Tolak</button>
                </form>
            <?php endif ?>
        </section>
        <section class="panel p-3">
            <h2 class="h5">Pengiriman</h2>
            <p class="mb-2"><?= esc(order_label($status)) ?></p>
            <?php if ($shipment): ?>
                <p class="mb-1"><strong>Kurir</strong> <?= esc($shipment['courier']) ?></p>
                <p class="mb-1"><strong>Nomor resi</strong> <?= esc($shipment['tracking_number']) ?></p>
                <p class="mb-1"><strong>Dikirim</strong> <?= esc($shipment['shipped_at']) ?></p>
                <?php if ($shipment['delivered_at']): ?><p class="mb-0"><strong>Diterima</strong> <?= esc($shipment['delivered_at']) ?></p><?php endif ?>
            <?php endif ?>
            <?php if ($staff && $status === 'processing'): ?>
                <form method="post" action="<?= site_url("admin/orders/$id/shipment") ?>" class="mt-3">
                    <?= csrf_field() ?><input type="hidden" name="action" value="ship">
                    <label class="form-label" for="courier">Kurir</label>
                    <input class="form-control mb-2" name="courier" id="courier" maxlength="100" value="<?= old('courier', '', 'attr') ?>" required>
                    <label class="form-label" for="tracking_number">Nomor resi</label>
                    <input class="form-control mb-3" name="tracking_number" id="tracking_number" maxlength="100" value="<?= old('tracking_number', '', 'attr') ?>" required>
                    <button class="btn btn-primary">Tandai dikirim</button>
                </form>
            <?php elseif ($staff && $status === 'shipped'): ?>
                <form method="post" action="<?= site_url("admin/orders/$id/shipment") ?>" class="mt-3">
                    <?= csrf_field() ?><button name="action" value="deliver" class="btn btn-primary">Tandai diterima</button>
                </form>
            <?php endif ?>
        </section>
    </div>
</div>
<?= $this->endSection() ?>
