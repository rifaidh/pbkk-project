<?= $this->extend('layouts/shop') ?>
<?= $this->section('content') ?>
<?php
$contactErrors = session()->getFlashdata('contact_errors') ?? [];
$contactInput = session()->getFlashdata('contact_input') ?? [];
?>
<header class="mb-4 contact-intro">
    <h1 class="display-title mb-2">Hubungi ShopEase</h1>
    <p class="lead mb-0">Tanyakan stok produk, pembayaran, atau pengiriman langsung ke pengelola toko.</p>
</header>
<div class="row g-4 align-items-start">
    <aside class="col-lg-4">
        <section class="panel contact-channels" aria-labelledby="channel-heading">
            <h2 class="h4 h-title mb-3" id="channel-heading">Informasi kontak</h2>
            <dl class="mb-3">
                <div class="contact-channel">
                    <dt>WhatsApp</dt>
                    <dd class="mb-0">+62 800 0000 0000</dd>
                </div>
                <div class="contact-channel">
                    <dt>Email</dt>
                    <dd class="mb-0">bantuan@shopease.test</dd>
                </div>
            </dl>
            <p class="mb-0 small">Nomor dan email di atas adalah contoh. Gunakan formulir untuk mengirim pesan ke kotak masuk admin.</p>
        </section>
    </aside>
    <div class="col-lg-8">
        <section class="panel contact-form" id="contact-form" aria-labelledby="form-heading">
            <h2 class="h4 h-title mb-2" id="form-heading">Kirim pesan</h2>
            <p class="text-muted mb-4">Gunakan alamat email yang bisa dihubungi. Sertakan nomor pesanan jika pertanyaanmu terkait pembelian.</p>
            <form method="post" action="<?= site_url('contact') ?>">
                <?= csrf_field() ?>
                <div class="row g-3">
                    <?php foreach ([
                        'name' => ['Nama', 'text', 100, 'name', true],
                        'email' => ['Email balasan', 'email', 254, 'email', true],
                        'order_number' => ['Nomor pesanan (opsional)', 'text', 50, 'off', false],
                    ] as $field => [$label, $type, $length, $autocomplete, $required]): ?>
                        <div class="<?= $field === 'order_number' ? 'col-12' : 'col-md-6' ?>">
                            <label class="form-label" for="<?= $field ?>"><?= $label ?></label>
                            <input class="form-control<?= isset($contactErrors[$field]) ? ' is-invalid' : '' ?>" type="<?= $type ?>"
                                id="<?= $field ?>" name="<?= $field ?>" maxlength="<?= $length ?>" value="<?= esc($contactInput[$field] ?? '', 'attr') ?>"
                                autocomplete="<?= $autocomplete ?>" <?= $required ? 'required' : '' ?>
                                <?= isset($contactErrors[$field]) ? 'aria-invalid="true" aria-describedby="' . $field . '-error"' : '' ?>>
                            <?php if (isset($contactErrors[$field])): ?>
                                <div id="<?= $field ?>-error" class="invalid-feedback"><?= esc($contactErrors[$field]) ?></div>
                            <?php endif ?>
                        </div>
                    <?php endforeach ?>
                    <div class="col-12">
                        <label class="form-label" for="topic">Topik</label>
                        <select class="form-select<?= isset($contactErrors['topic']) ? ' is-invalid' : '' ?>" id="topic" name="topic" required
                            <?= isset($contactErrors['topic']) ? 'aria-invalid="true" aria-describedby="topic-error"' : '' ?>>
                            <option value="">Pilih topik</option>
                            <?php foreach ($topics as $value => $label): ?>
                                <option value="<?= esc($value, 'attr') ?>" <?= ($contactInput['topic'] ?? '') === $value ? 'selected' : '' ?>><?= esc($label) ?></option>
                            <?php endforeach ?>
                        </select>
                        <?php if (isset($contactErrors['topic'])): ?>
                            <div id="topic-error" class="invalid-feedback"><?= esc($contactErrors['topic']) ?></div>
                        <?php endif ?>
                    </div>
                    <div class="col-12">
                        <label class="form-label" for="message">Pesan</label>
                        <textarea class="form-control<?= isset($contactErrors['message']) ? ' is-invalid' : '' ?>" id="message" name="message"
                            rows="5" minlength="10" maxlength="2000" required
                            <?= isset($contactErrors['message']) ? 'aria-invalid="true" aria-describedby="message-error"' : '' ?>><?= esc($contactInput['message'] ?? '') ?></textarea>
                        <?php if (isset($contactErrors['message'])): ?>
                            <div id="message-error" class="invalid-feedback"><?= esc($contactErrors['message']) ?></div>
                        <?php endif ?>
                    </div>
                    <div class="col-12"><button class="btn btn-primary px-4">Kirim pesan</button></div>
                </div>
            </form>
        </section>
    </div>
</div>
<?= $this->endSection() ?>
