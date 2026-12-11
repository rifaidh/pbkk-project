<?= $this->extend('layouts/sb_admin') ?>
<?= $this->section('content') ?>
<?php
$user = session()->get('user');
$date = new IntlDateFormatter('id_ID', IntlDateFormatter::FULL, IntlDateFormatter::NONE, config('App')->appTimezone);
$largestProgram = (int) ($programs[0]['total'] ?? 1);
?>
<header class="page-head dashboard-head">
    <div>
        <h1>Dashboard</h1>
        <p>Ringkasan data akademik yang terdaftar di sistem.</p>
    </div>
    <div class="date-chip"><?= academic_icon('calendar') ?><span><?= esc($date->format(time())) ?></span></div>
</header>
<section class="dashboard-hero" aria-labelledby="welcome">
    <div class="hero-copy">
        <h2 id="welcome">Selamat datang, <?= esc($user['nama']) ?></h2>
        <p><?= $user['role'] === 'admin'
            ? 'Kelola data mahasiswa, dosen, dan mata kuliah dari satu tempat.'
            : 'Lihat dan cari data mahasiswa, dosen, dan mata kuliah.' ?></p>
        <a class="btn hero-button" href="<?= esc(site_url('mahasiswa'), 'attr') ?>">
            Lihat data mahasiswa <?= academic_icon('arrow') ?>
        </a>
    </div>
    <div class="hero-art" aria-hidden="true">
        <div class="hero-orbit orbit-outer"></div>
        <div class="hero-orbit orbit-inner"></div>
        <div class="hero-emblem"><?= academic_icon('brand') ?></div>
    </div>
</section>

<section class="row g-3 metrics" aria-label="Jumlah data akademik">
    <?php foreach ($metrics as $metric): ?>
        <div class="col-12 col-sm-6 col-xl-4">
            <a class="app-card metric-card" href="<?= esc(site_url($metric['url']), 'attr') ?>">
                <span class="metric-icon tone-<?= esc($metric['color'], 'attr') ?>"><?= academic_icon($metric['icon']) ?></span>
                <span class="metric-copy"><span class="metric-label"><?= esc($metric['label']) ?></span>
                <strong><?= esc(number_format($metric['count'], 0, ',', '.')) ?></strong></span>
                <?= academic_icon('arrow', 'metric-arrow') ?>
            </a>
        </div>
    <?php endforeach ?>
</section>

<div class="row g-3 dashboard-detail">
    <div class="col-12 col-xl-8">
        <section class="app-card h-100" aria-labelledby="recent-heading">
            <div class="card-heading">
                <h2 id="recent-heading">Mahasiswa terbaru</h2>
                <a class="subtle-link" href="<?= esc(site_url('mahasiswa'), 'attr') ?>">Lihat semua <?= academic_icon('arrow') ?></a>
            </div>
            <?php if ($recentStudents === []): ?>
                <p class="empty-small">Belum ada mahasiswa terdaftar.</p>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table app-table align-middle mb-0">
                        <thead><tr><th scope="col">Mahasiswa</th><th scope="col">Program studi</th><th scope="col">Angkatan</th></tr></thead>
                        <tbody>
                        <?php foreach ($recentStudents as $student): ?>
                            <tr>
                                <td>
                                    <div class="row-person">
                                        <span class="row-avatar" aria-hidden="true"><?= esc(academic_initials($student['nama'])) ?></span>
                                        <div><strong><?= esc($student['nama']) ?></strong><small><?= esc($student['nim']) ?></small></div>
                                    </div>
                                </td>
                                <td><?= esc($student['prodi']) ?></td>
                                <td><span class="value-pill"><?= esc($student['angkatan']) ?></span></td>
                            </tr>
                        <?php endforeach ?>
                        </tbody>
                    </table>
                </div>
            <?php endif ?>
        </section>
    </div>
    <div class="col-12 col-xl-4">
        <section class="app-card h-100" aria-labelledby="program-heading">
            <div class="card-heading chart-heading">
                <div><h2 id="program-heading">Program studi</h2><p>Hingga lima prodi dengan mahasiswa terbanyak</p></div>
            </div>
            <?php if ($programs === []): ?>
                <p class="empty-small">Belum ada data program studi.</p>
            <?php else: ?>
                <ul class="program-list list-unstyled">
                    <?php foreach ($programs as $index => $program): ?>
                        <li>
                            <div class="program-label"><span><?= esc($program['prodi']) ?></span><strong><?= esc($program['total']) ?></strong></div>
                            <div class="program-track" aria-hidden="true">
                                <span class="program-bar series-<?= $index + 1 ?>" style="width: <?= (int) round(100 * $program['total'] / $largestProgram) ?>%"></span>
                            </div>
                        </li>
                    <?php endforeach ?>
                </ul>
            <?php endif ?>
        </section>
    </div>
</div>
<?= $this->endSection() ?>
