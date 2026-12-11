<?= $this->extend('admin/layout') ?>
<?= $this->section('content') ?>
<a class="back-link" href="<?= site_url('admin/pesanan') ?>"><?= view('shared/icon', ['icon'=>'back']) ?> Kembali ke pesanan</a>
<h1>Rincian pesanan</h1>
<div class="commerce-grid">
    <section class="surface"><?= view('shared/order_details') ?></section>
    <form class="surface summary-panel" method="post" action="<?= site_url('admin/pesanan/' . $order['id'] . '/status') ?>">
        <?= csrf_field() ?><h2>Perbarui status</h2>
        <label class="form-label" for="status">Status pesanan</label>
        <select class="form-select mb-3" id="status" name="status" required>
            <?php foreach ($statuses as $option): ?><option value="<?= esc($option, 'attr') ?>" <?= $order['status'] === $option ? 'selected' : '' ?>><?= esc($option) ?></option><?php endforeach ?>
        </select>
        <button class="btn btn-olive">Simpan status</button>
    </form>
</div>
<?= $this->endSection() ?>

