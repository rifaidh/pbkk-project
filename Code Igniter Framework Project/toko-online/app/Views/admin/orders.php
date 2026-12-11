<?= $this->extend('admin/layout') ?>
<?= $this->section('content') ?>
<h1>Pesanan</h1>
<section class="surface">
    <form method="get" action="<?= site_url('admin/pesanan') ?>" class="d-flex align-items-end flex-wrap gap-2 mb-4">
        <div><label class="form-label" for="status">Status</label>
            <select class="form-select" id="status" name="status">
                <option value="">Semua status</option>
                <?php foreach ($statuses as $option): ?><option value="<?= esc($option, 'attr') ?>" <?= $status === $option ? 'selected' : '' ?>><?= esc($option) ?></option><?php endforeach ?>
            </select>
        </div>
        <button class="btn btn-olive">Terapkan</button>
    </form>
    <?= view('admin/order_table') ?>
    <?= $pager->only(['status'])->links() ?>
</section>
<?= $this->endSection() ?>

