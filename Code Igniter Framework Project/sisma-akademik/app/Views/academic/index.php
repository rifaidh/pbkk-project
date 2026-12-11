<?= $this->extend('layouts/sb_admin') ?>
<?= $this->section('content') ?>
<?php $total = $pager->getTotal(); ?>
<header class="page-head">
    <div>
        <h1>Data <?= esc($title) ?></h1>
        <p><?= esc($description) ?></p>
    </div>
    <?php if ($isAdmin): ?>
        <a class="btn btn-primary" href="<?= esc(site_url($active . '/tambah'), 'attr') ?>">
            <?= academic_icon('plus') ?> Tambah <?= esc($title) ?>
        </a>
    <?php endif ?>
</header>

<section class="app-card" aria-label="Daftar <?= esc($title, 'attr') ?>">
    <div class="card-heading list-tools">
        <strong><?= esc(number_format($total, 0, ',', '.')) ?> <?= $query !== '' ? 'hasil pencarian' : 'data terdaftar' ?></strong>
        <form role="search" class="search-form" method="get" action="<?= esc(site_url($active), 'attr') ?>">
            <label class="visually-hidden" for="q">Cari <?= esc($title) ?></label>
            <div class="search-input">
                <?= academic_icon('search') ?>
                <input class="form-control" type="search" id="q" name="q" maxlength="100"
                       value="<?= esc($query, 'attr') ?>" placeholder="Cari <?= esc(strtolower($title), 'attr') ?>">
            </div>
            <button type="submit" class="btn btn-outline-secondary">Cari</button>
            <?php if ($query !== ''): ?>
                <a class="btn btn-link" href="<?= esc(site_url($active), 'attr') ?>">Reset</a>
            <?php endif ?>
        </form>
    </div>

    <?php if ($records === []): ?>
        <div class="empty-state">
            <span class="login-lock"><?= academic_icon($query === '' ? 'book' : 'search') ?></span>
            <h2><?= $query === '' ? 'Belum ada data' : 'Data tidak ditemukan' ?></h2>
            <?php if ($query !== ''): ?>
                <p>Coba kata kunci lain atau tampilkan semua data.</p>
            <?php elseif ($isAdmin): ?>
                <p>Gunakan tombol tambah untuk membuat data pertama.</p>
            <?php endif ?>
        </div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table app-table align-middle mb-0">
                <thead>
                    <tr>
                        <th scope="col"><?= esc($fields[$identifier]['label']) ?></th>
                        <?php foreach ($fields as $name => $field): ?>
                            <?php if ($name !== $identifier): ?><th scope="col"><?= esc($field['label']) ?></th><?php endif ?>
                        <?php endforeach ?>
                        <?php if ($isAdmin): ?><th scope="col" class="text-end">Aksi</th><?php endif ?>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($records as $record): ?>
                    <tr>
                        <td><span class="record-code"><?= esc($record[$identifier]) ?></span></td>
                        <?php foreach ($fields as $name => $field): ?>
                            <?php if ($name === $identifier) {
                                continue;
                            } ?>
                            <td>
                                <?php if ($name === 'nama'): ?>
                                    <div class="row-person">
                                        <?php if ($hasPhoto): ?>
                                            <?php if (! empty($record['foto'])): ?>
                                                <img class="row-avatar" alt="" width="36" height="36" loading="lazy"
                                                     src="<?= esc(site_url($active . '/' . $record['id'] . '/foto'), 'attr') ?>">
                                            <?php else: ?>
                                                <span class="row-avatar" aria-hidden="true"><?= esc(academic_initials($record['nama'])) ?></span>
                                            <?php endif ?>
                                        <?php endif ?>
                                        <strong><?= esc($record['nama']) ?></strong>
                                    </div>
                                <?php elseif ($name === 'dosen_id'): ?>
                                    <?= esc($record['dosen_nama'] ?? 'Belum ditetapkan') ?>
                                <?php elseif (in_array($name, ['angkatan', 'sks', 'semester'], true)): ?>
                                    <span class="value-pill"><?= esc($record[$name]) ?></span>
                                <?php else: ?>
                                    <?= esc($record[$name]) ?>
                                <?php endif ?>
                            </td>
                        <?php endforeach ?>
                        <?php if ($isAdmin): ?>
                            <td>
                                <div class="row-actions">
                                    <a class="btn icon-button" href="<?= esc(site_url($active . '/' . $record['id'] . '/edit'), 'attr') ?>"
                                       aria-label="Edit <?= esc($record['nama'], 'attr') ?>" title="Edit">
                                        <?= academic_icon('edit') ?>
                                    </a>
                                    <form method="post" action="<?= esc(site_url($active . '/' . $record['id'] . '/hapus'), 'attr') ?>"
                                          data-confirm="Hapus data <?= esc($record['nama'], 'attr') ?>?">
                                        <?= csrf_field() ?>
                                        <button class="btn icon-button delete-button" type="submit"
                                                aria-label="Hapus <?= esc($record['nama'], 'attr') ?>" title="Hapus">
                                            <?= academic_icon('delete') ?>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        <?php endif ?>
                    </tr>
                <?php endforeach ?>
                </tbody>
            </table>
        </div>
    <?php endif ?>

    <?php if ($pager->getPageCount() > 1): ?>
        <div class="table-footer"><?= $pager->only(['q'])->links('default', 'academic') ?></div>
    <?php endif ?>
</section>
<?= $this->endSection() ?>
