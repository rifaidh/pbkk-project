<?= $this->extend('layouts/shop') ?>
<?= $this->section('content') ?>
<h1 class="h-title mb-4">Pesan masuk</h1>
<?php if (!$messages): ?>
    <p class="panel p-4">Belum ada pesan dari formulir Kontak.</p>
<?php else: ?>
    <div class="panel table-responsive">
        <table class="table align-middle mb-0">
            <thead><tr><th>Pengirim</th><th>Topik</th><th>Nomor pesanan</th><th>Diterima</th><th>Aksi</th></tr></thead>
            <tbody>
            <?php foreach ($messages as $message): ?>
                <tr>
                    <td><strong><?= esc($message['name']) ?></strong><br><small><?= esc($message['email']) ?></small></td>
                    <td><?= esc($topics[$message['topic']]) ?></td>
                    <td><?= esc($message['order_number'] ?? '—') ?></td>
                    <td><?= esc($message['created_at']) ?></td>
                    <td><a href="<?= site_url('admin/messages/' . $message['id']) ?>">Buka pesan</a></td>
                </tr>
            <?php endforeach ?>
            </tbody>
        </table>
    </div>
    <div class="mt-4"><?= $pager->links('default', 'bootstrap') ?></div>
<?php endif ?>
<?= $this->endSection() ?>
