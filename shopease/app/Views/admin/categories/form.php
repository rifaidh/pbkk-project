<?= $this->extend('layouts/shop') ?>
<?= $this->section('content') ?>
<a class="d-inline-block mb-2" href="<?= site_url('admin/categories') ?>">Kembali ke kategori</a>
<h1 class="h-title mb-4"><?= esc($title) ?></h1>
<form class="panel fit-form p-4" method="post" action="<?= site_url('admin/categories' . (isset($category['id']) ? '/' . $category['id'] : '')) ?>">
    <?= csrf_field() ?>
    <div class="mb-3">
        <label class="form-label" for="name">Nama kategori</label>
        <input class="form-control" name="name" id="name" maxlength="100" minlength="3" value="<?= old('name', $category['name'] ?? '', 'attr') ?>" required>
    </div>
    <div class="mb-3">
        <label class="form-label" for="description">Deskripsi</label>
        <textarea class="form-control" name="description" id="description" rows="4" maxlength="3000"><?= old('description', $category['description'] ?? '') ?></textarea>
    </div>
    <button class="btn btn-primary">Simpan kategori</button>
</form>
<?= $this->endSection() ?>
