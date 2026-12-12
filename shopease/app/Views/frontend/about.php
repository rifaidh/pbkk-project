<?= $this->extend('layouts/shop') ?>
<?= $this->section('content') ?>
<section class="about-intro mb-5">
    <div class="row g-4 g-lg-5 align-items-center">
        <div class="col-lg-7">
            <h1 class="display-title mb-3">Tentang ShopEase</h1>
            <p class="lead mb-3">ShopEase adalah toko online untuk elektronik, fashion, dan aksesori sehari-hari.</p>
            <p class="mb-4">Cari kebutuhanmu berdasarkan kategori atau nama produk, lalu cek harga dan ketersediaannya. Akun pelanggan menyimpan alamat pengiriman dan riwayat pesanan agar mudah dibuka lagi saat dibutuhkan.</p>
            <a class="btn btn-primary" href="<?= site_url('catalog') ?>">Jelajahi katalog</a>
        </div>
        <div class="col-lg-5">
            <div class="about-order">
                <h2 class="h5 h-title mb-3">Dari pembayaran sampai pengiriman</h2>
                <ul class="list-unstyled mb-0">
                    <li><span class="status-dot" aria-hidden="true"></span><div><strong>Pembayaran</strong><p>Bukti transfer dan hasil verifikasi</p></div></li>
                    <li><span class="status-dot" aria-hidden="true"></span><div><strong>Persiapan pesanan</strong><p>Pesanan yang sedang diproses</p></div></li>
                    <li><span class="status-dot" aria-hidden="true"></span><div><strong>Pengiriman</strong><p>Kurir dan nomor resi saat paket dikirim</p></div></li>
                </ul>
            </div>
        </div>
    </div>
</section>

<section class="mb-5" aria-labelledby="about-categories">
    <h2 class="h-title h3 mb-3" id="about-categories">Apa yang ada di katalog?</h2>
    <div class="row g-3 row-cols-1 row-cols-md-3">
        <?php foreach ([
            ['Elektronik', 'Headphone, speaker mini, keyboard, dan perlengkapan untuk meja kerja atau perjalanan.'],
            ['Fashion', 'Pilihan pakaian kasual, sepatu, dan topi untuk aktivitas harian.'],
            ['Aksesori', 'Ransel, tempat menyimpan barang kecil, botol minum, dan aksesori lainnya.'],
        ] as [$name, $description]): ?>
            <div class="col">
                <article class="panel about-category h-100">
                    <h3 class="h5 h-title"><?= $name ?></h3>
                    <p class="mb-0"><?= $description ?></p>
                </article>
            </div>
        <?php endforeach ?>
    </div>
</section>

<section class="panel about-steps mb-5" aria-labelledby="about-how">
    <h2 class="h-title h3 mb-4" id="about-how">Cara belanja</h2>
    <ol class="row g-4 list-unstyled mb-0">
        <?php foreach ([
            ['Pilih produk', 'Cari nama produk atau pilih kategori, lalu periksa detail, harga, dan stok.'],
            ['Checkout', 'Masuk sebagai pelanggan, atur jumlah di keranjang, lalu pilih atau isi alamat pengiriman.'],
            ['Unggah bukti transfer', 'Ikuti petunjuk pembayaran di detail pesanan dan tunggu admin memeriksa bukti.'],
            ['Pantau pesanan', 'Buka Pesanan Saya untuk melihat perubahan status serta kurir dan nomor resi.'],
        ] as $index => [$step, $detail]): ?>
            <li class="col-sm-6 col-lg-3">
                <span class="step-number mb-3" aria-hidden="true"><?= $index + 1 ?></span>
                <h3 class="h6 fw-bold"><?= $step ?></h3>
                <p class="text-muted mb-0"><?= $detail ?></p>
            </li>
        <?php endforeach ?>
    </ol>
</section>

<section class="row g-4 g-lg-5 mb-5" aria-labelledby="about-faq">
    <div class="col-md-4">
        <h2 class="h-title h3" id="about-faq">Pertanyaan umum</h2>
        <p class="text-muted mb-0">Informasi tentang akun, pembayaran, dan pengiriman.</p>
    </div>
    <div class="col-md-8 about-faq">
        <details>
            <summary>Apakah saya perlu akun untuk melihat katalog?</summary>
            <p>Katalog dan detail produk bisa dibuka langsung. Buat akun pelanggan atau masuk saat ingin memasukkan produk ke keranjang dan melanjutkan checkout.</p>
        </details>
        <details>
            <summary>Di mana saya mengunggah bukti pembayaran?</summary>
            <p>Buka Pesanan Saya, pilih pesanan yang baru dibuat, lalu unggah bukti transfer dari halaman detail. Status pembayaran akan berubah setelah bukti diperiksa.</p>
        </details>
        <details>
            <summary>Di mana saya melihat nomor resi?</summary>
            <p>Pilih pesanan di menu Pesanan Saya. Nama kurir dan nomor resi akan muncul di detail pesanan setelah pengiriman dicatat oleh pengelola toko.</p>
        </details>
    </div>
</section>

<section class="support-strip d-flex flex-wrap align-items-center justify-content-between gap-3">
    <div>
        <h2 class="h4 h-title mb-1">Ada pertanyaan?</h2>
        <p class="mb-0">Tanyakan ketersediaan produk, pembayaran, atau status pesanan melalui formulir kontak.</p>
    </div>
    <a class="btn btn-primary" href="<?= site_url('contact') ?>">Hubungi ShopEase</a>
</section>
<?= $this->endSection() ?>
