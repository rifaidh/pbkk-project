<?= $this->extend('layouts/shop') ?>
<?= $this->section('content') ?>
<h1 class="h-title mb-4">Pelanggan</h1>
<div class="panel table-responsive">
    <table class="table mb-0"><thead><tr><th>Nama</th><th>Email</th><th>Tanggal daftar</th></tr></thead>
    <tbody>
        <?php if (!$customers): ?><tr><td colspan="3">Belum ada pelanggan.</td></tr><?php endif ?>
        <?php foreach ($customers as $customer): ?><tr><td><?= esc($customer['name']) ?></td><td><?= esc($customer['email']) ?></td><td><?= esc($customer['created_at']) ?></td></tr><?php endforeach ?>
    </tbody></table>
</div>
<div class="mt-4"><?= $pager->links('default', 'bootstrap') ?></div>
<?= $this->endSection() ?>
