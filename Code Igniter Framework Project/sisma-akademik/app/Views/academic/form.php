<?= $this->extend('layouts/sb_admin') ?>
<?= $this->section('content') ?>
<?php
$isEdit = $record !== null;
$action = $isEdit ? 'Edit' : 'Tambah';
$errors = session()->getFlashdata('errors') ?? [];
$formUrl = site_url($active . ($isEdit ? '/' . $record['id'] . '/edit' : ''));
?>
<header class="page-head">
    <div>
        <a class="subtle-link form-back" href="<?= esc(site_url($active), 'attr') ?>"><?= academic_icon('back') ?> Data <?= esc($title) ?></a>
        <h1><?= $action ?> <?= esc($title) ?></h1>
        <p>Isi data yang diperlukan pada formulir berikut.</p>
    </div>
</header>
<div class="app-card form-panel">
    <form method="post" action="<?= esc($formUrl, 'attr') ?>" <?= $hasPhoto ? 'enctype="multipart/form-data"' : '' ?>>
        <?= csrf_field() ?>
        <?php if ($errors !== []): ?>
            <div class="alert alert-danger" role="alert">Periksa kembali isian yang ditandai di bawah.</div>
        <?php endif ?>
        <div class="row g-4">
            <?php foreach ($fields as $name => $field): ?>
                <?php
                $value = old($name, $record[$name] ?? '', false);
                $value = is_scalar($value) ? (string) $value : '';
                $type = $field['type'] ?? 'text';
                $invalid = isset($errors[$name]);
                ?>
                <div class="col-12 col-md-6">
                    <label class="form-label" for="<?= esc($name, 'attr') ?>"><?= esc($field['label']) ?></label>
                    <?php if ($type === 'select'): ?>
                        <select id="<?= esc($name, 'attr') ?>" name="<?= esc($name, 'attr') ?>" class="form-select <?= $invalid ? 'is-invalid' : '' ?>"
                                <?= $invalid ? 'aria-invalid="true" aria-describedby="' . esc($name, 'attr') . '-error"' : '' ?>>
                            <option value="">Belum ditetapkan</option>
                            <?php foreach (($options[$name] ?? []) as $key => $label): ?>
                                <option value="<?= esc($key, 'attr') ?>" <?= $value === (string) $key ? 'selected' : '' ?>><?= esc($label) ?></option>
                            <?php endforeach ?>
                        </select>
                    <?php else: ?>
                        <input id="<?= esc($name, 'attr') ?>" name="<?= esc($name, 'attr') ?>" type="<?= esc($type, 'attr') ?>"
                               class="form-control <?= $invalid ? 'is-invalid' : '' ?>" value="<?= esc($value, 'attr') ?>"
                               <?= empty($field['optional']) ? 'required' : '' ?>
                               <?= $invalid ? 'aria-invalid="true" aria-describedby="' . esc($name, 'attr') . '-error"' : '' ?>
                               <?php foreach (['maxlength', 'inputmode', 'min', 'max'] as $attr): ?>
                                   <?= isset($field[$attr]) ? $attr . '="' . esc($field[$attr], 'attr') . '"' : '' ?>
                               <?php endforeach ?>>
                    <?php endif ?>
                    <?php if ($invalid): ?>
                        <div class="invalid-feedback" id="<?= esc($name, 'attr') ?>-error"><?= esc($errors[$name]) ?></div>
                    <?php endif ?>
                </div>
            <?php endforeach ?>
            <?php if ($hasPhoto): ?>
                <div class="col-12">
                    <div class="photo-field">
                        <?php if (! empty($record['foto'])): ?>
                            <img class="photo-preview" alt="Foto saat ini" width="58" height="58"
                                 src="<?= esc(site_url($active . '/' . $record['id'] . '/foto'), 'attr') ?>">
                        <?php else: ?>
                            <span class="photo-preview photo-placeholder"><?= academic_icon('image') ?></span>
                        <?php endif ?>
                        <div class="photo-input">
                            <label class="form-label" for="foto">Foto <span class="optional-label">(opsional)</span></label>
                            <input id="foto" name="foto" type="file" accept="image/jpeg,image/png,image/webp"
                                   class="form-control <?= isset($errors['foto']) ? 'is-invalid' : '' ?>"
                                   aria-describedby="photo-help<?= isset($errors['foto']) ? ' photo-error' : '' ?>"
                                   <?= isset($errors['foto']) ? 'aria-invalid="true"' : '' ?>>
                            <?php if (isset($errors['foto'])): ?><div class="invalid-feedback" id="photo-error"><?= esc($errors['foto']) ?></div><?php endif ?>
                            <div class="form-text" id="photo-help">JPG, PNG, atau WebP. Maksimal 2 MB dan 4000 × 4000 piksel.</div>
                        </div>
                    </div>
                </div>
            <?php endif ?>
        </div>
        <div class="form-actions">
            <a class="btn btn-outline-secondary" href="<?= esc(site_url($active), 'attr') ?>">Batal</a>
            <button class="btn btn-primary" type="submit">Simpan data</button>
        </div>
    </form>
</div>
<?= $this->endSection() ?>
