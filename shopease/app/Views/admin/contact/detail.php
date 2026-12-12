<?= $this->extend('layouts/shop') ?>
<?= $this->section('content') ?>
<a class="d-inline-block mb-3" href="<?= site_url('admin/messages') ?>">Kembali ke pesan masuk</a>
<article class="panel p-4 p-md-5 message-detail">
    <h1 class="h-title h2"><?= esc($topic) ?></h1>
    <p class="text-muted mb-4"><?= esc($message['created_at']) ?></p>
    <dl class="row mb-0">
        <dt class="col-sm-4">Pengirim</dt><dd class="col-sm-8"><?= esc($message['name']) ?></dd>
        <dt class="col-sm-4">Email balasan</dt><dd class="col-sm-8"><?= esc($message['email']) ?></dd>
        <?php if ($message['order_number']): ?>
            <dt class="col-sm-4">Nomor pesanan</dt><dd class="col-sm-8"><?= esc($message['order_number']) ?></dd>
        <?php endif ?>
    </dl>
    <p class="mt-3 mb-0 message-body"><?= esc($message['message']) ?></p>
</article>
<?= $this->endSection() ?>
