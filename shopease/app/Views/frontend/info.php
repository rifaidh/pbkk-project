<?= $this->extend('layouts/shop') ?>
<?= $this->section('content') ?>
<div class="panel fit-form p-4">
    <h1 class="h-title"><?= esc($title) ?></h1>
    <p class="mb-0"><?= esc($content) ?></p>
</div>
<?= $this->endSection() ?>
