
<!DOCTYPE html>
<html lang="id">

  <head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="Temukan acara, pesan tiket, dan nikmati pengalaman terbaik bersama Tiketin.">
    <meta name="author" content="Tiketin">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@100;300;400;500;700;900&display=swap" rel="stylesheet">

    <title>Tiketin - Temukan Acara Favoritmu</title>

    <!-- Bootstrap core CSS -->
    <link href="<?= base_url('templates/vendor/bootstrap/css/bootstrap.min.css') ?>" rel="stylesheet">

<!--

TemplateMo 570 Chain App Dev

https://templatemo.com/tm-570-chain-app-dev

-->

    <!-- Additional CSS Files -->
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.8.1/css/all.css" integrity="sha384-50oBUHEmvpQ+1lW4y57PTFmhCaXp0ML5d60M1M7uH2+nqUivzIebhndOJK28anvf" crossorigin="anonymous">
    <link rel="stylesheet" href="<?= base_url('templates/assets/css/templatemo-chain-app-dev.css') ?>">
    <link rel="stylesheet" href="<?= base_url('templates/assets/css/animated.css') ?>">
    <link rel="stylesheet" href="<?= base_url('templates/assets/css/owl.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/home-events.css') ?>">

  </head>

<body>

  <!-- ***** Preloader Start ***** -->
  <div id="js-preloader" class="js-preloader">
    <div class="preloader-inner">
      <span class="dot"></span>
      <div class="dots">
        <span></span>
        <span></span>
        <span></span>
      </div>
    </div>
  </div>
  <!-- ***** Preloader End ***** -->

  <!-- ***** Header Area Start ***** -->
  <header class="header-area header-sticky wow slideInDown" data-wow-duration="0.75s" data-wow-delay="0s">
    <div class="container">
      <div class="row">
        <div class="col-12">
          <nav class="main-nav">
            <!-- ***** Logo Start ***** -->
            <a href="#top" class="logo">
              <h4>Tiketin</h4>
            </a>
            <!-- ***** Logo End ***** -->
            <!-- ***** Menu Start ***** -->
            <ul class="nav">
              <li class="scroll-to-section"><a href="#top" class="active">Beranda</a></li>
              <li class="scroll-to-section"><a href="#pricing">Event</a></li>
              <li class="scroll-to-section"><a href="#about">Cara Pesan</a></li>
              <li class="scroll-to-section"><a href="#services">Fitur</a></li>
              <li><div class="gradient-button"><a id="modal_trigger" href="#modal"><i class="fa fa-sign-in-alt"></i> Masuk / Daftar</a></div></li> 
            </ul>        
            <a class='menu-trigger'>
                <span>Menu</span>
            </a>
            <!-- ***** Menu End ***** -->
          </nav>
        </div>
      </div>
    </div>
  </header>
  <!-- ***** Header Area End ***** -->
  
  <div id="modal" class="popupContainer" style="display:none;">
    <div class="popupHeader">
        <span class="header_title">Masuk ke Tiketin</span>
        <span class="modal_close"><i class="fa fa-times"></i></span>
    </div>

    <section class="popupBody">
        <!-- Login and registration entry points -->
        <div class="social_login">
            <div class="">
                <a href="#login_form" class="social_box fb">
                    <span class="icon"><i class="fa fa-ticket-alt"></i></span>
                    <span class="icon_title">Masuk untuk pesan tiket</span>

                </a>

                <a href="#register_form" class="social_box google">
                    <span class="icon"><i class="fa fa-user-plus"></i></span>
                    <span class="icon_title">Buat akun Tiketin</span>
                </a>
            </div>

            <div class="centeredText">
                <span>Akses akun pelanggan atau pengelola</span>
            </div>

            <div class="action_btns">
                <div class="one_half"><a href="#" id="login_form" class="btn">Masuk</a></div>
                <div class="one_half last"><a href="#" id="register_form" class="btn">Daftar</a></div>
            </div>
        </div>

        <!-- Username & Password Login form -->
        <div class="user_login">
            <form>
                <label>Email</label>
                <input type="email" />
                <br />

                <label>Kata sandi</label>
                <input type="password" />
                <br />

                <div class="checkbox">
                    <input id="remember" type="checkbox" />
                    <label for="remember">Ingat saya</label>
                </div>

                <div class="action_btns">
                    <div class="one_half"><a href="#" class="btn back_btn"><i class="fa fa-angle-double-left"></i> Kembali</a></div>
                    <div class="one_half last"><a href="#" class="btn btn_red">Masuk</a></div>
                </div>
            </form>

            <a href="#" class="forgot_password">Lupa kata sandi?</a>
        </div>

        <!-- Register Form -->
        <div class="user_register">
            <form>
                <label>Nama lengkap</label>
                <input type="text" />
                <br />

                <label>Alamat email</label>
                <input type="email" />
                <br />

                <label>Kata sandi</label>
                <input type="password" />
                <br />

                <div class="checkbox">
                    <input id="send_updates" type="checkbox" />
                    <label for="send_updates">Kirimkan informasi acara terbaru</label>
                </div>

                <div class="action_btns">
                    <div class="one_half"><a href="#" class="btn back_btn"><i class="fa fa-angle-double-left"></i> Kembali</a></div>
                    <div class="one_half last"><a href="#" class="btn btn_red">Daftar</a></div>
                </div>
            </form>
        </div>
    </section>
</div>

  <div class="main-banner wow fadeIn" id="top" data-wow-duration="1s" data-wow-delay="0.5s">
    <div class="container">
      <div class="row">
        <div class="col-lg-12">
          <div class="row">
            <div class="col-lg-6 align-self-center">
              <div class="left-content show-up header-text wow fadeInLeft" data-wow-duration="1s" data-wow-delay="1s">
                <div class="row">
                  <div class="col-lg-12">
                    <h2>Temukan event seru, pesan tiketnya di Tiketin.</h2>
                    <p>Cari event populer, temukan kategori favoritmu, dan pesan tiket dengan mudah. E-ticket dengan QR Code tersedia setelah pembayaran terverifikasi.</p>
                  </div>
                  <div class="col-lg-12">
                    <div class="white-button first-button scroll-to-section">
                      <a href="#pricing">Jelajahi Event <i class="fa fa-search"></i></a>
                    </div>
                    <div class="white-button scroll-to-section">
                      <a href="#about">Cara Pesan <i class="fa fa-ticket-alt"></i></a>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="col-lg-6">
              <div class="right-image wow fadeInRight" data-wow-duration="1s" data-wow-delay="0.5s">
                <img src="<?= base_url('templates/assets/images/ticket-book.jpg') ?>" alt="">
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <section id="pricing" class="home-events">
    <div class="container">
      <div class="row">
        <div class="col-lg-8 offset-lg-2">
          <div class="section-heading">
            <h4>Event</h4>
            <img src="<?= base_url('templates/assets/images/heading-line-dec.png') ?>" alt="">
            <p>Temukan acara menarik, lalu saring berdasarkan kategori atau cari berdasarkan nama dan lokasi.</p>
          </div>
        </div>
        <div class="col-lg-10 offset-lg-1">
          <div class="events-demo-note">
            <i class="fa fa-info-circle" aria-hidden="true"></i>
            Data acara, jadwal, dan harga berikut merupakan contoh untuk preview.
          </div>
          <form class="event-search" action="<?= base_url('/') ?>#pricing" method="GET" role="search">
            <label for="event-search">Cari acara</label>
            <div class="event-search-control">
              <i class="fa fa-search" aria-hidden="true"></i>
              <input id="event-search" data-event-search type="search" name="q" value="<?= esc($query) ?>" placeholder="Nama acara, kategori, atau kota..." autocomplete="off">
              <button type="submit">Cari</button>
            </div>
          </form>

          <div class="event-filters" role="group" aria-label="Filter kategori acara">
            <button type="button" class="event-filter is-active" data-event-filter="all" aria-pressed="true">Semua</button>
            <button type="button" class="event-filter" data-event-filter="seminar-workshop" aria-pressed="false">Seminar dan Workshop</button>
            <button type="button" class="event-filter" data-event-filter="konser-pertunjukan" aria-pressed="false">Konser dan Pertunjukan</button>
            <button type="button" class="event-filter" data-event-filter="pendidikan" aria-pressed="false">Kegiatan Pendidikan</button>
            <button type="button" class="event-filter" data-event-filter="festival-pameran" aria-pressed="false">Festival dan Pameran</button>
            <button type="button" class="event-filter" data-event-filter="komunitas" aria-pressed="false">Kegiatan Komunitas</button>
          </div>

          <p class="event-results" id="event-results" aria-live="polite"></p>
          <div class="row event-grid">
            <?php foreach ($events as $event): ?>
            <div class="col-lg-4 col-md-6 event-grid-item"
                 data-event-card
                 data-category="<?= esc($event['category_key'], 'attr') ?>"
                 data-search="<?= esc(strtolower($event['name'] . ' ' . $event['category'] . ' ' . $event['date'] . ' ' . $event['location']), 'attr') ?>">
              <article class="event-card">
                <div class="event-cover event-cover--<?= esc($event['cover'], 'attr') ?>">
                  <?php if ($event['popular']): ?>
                  <span class="event-popular"><i class="fa fa-fire" aria-hidden="true"></i> Populer</span>
                  <?php endif; ?>
                  <span class="event-cover-icon"><i class="fa <?= esc($event['icon'], 'attr') ?>" aria-hidden="true"></i></span>
                  <span class="event-cover-brand">TIKETIN</span>
                </div>
                <div class="event-card-body">
                  <span class="event-category"><?= esc($event['category']) ?></span>
                  <h3><?= esc($event['name']) ?></h3>
                  <p class="event-detail"><i class="fa fa-calendar-alt" aria-hidden="true"></i> <?= esc($event['date']) ?></p>
                  <p class="event-detail"><i class="fa fa-map-marker-alt" aria-hidden="true"></i> <?= esc($event['location']) ?></p>
                  <div class="event-card-footer">
                    <span>Mulai dari</span>
                    <strong>Rp<?= number_format($event['price'], 0, ',', '.') ?></strong>
                  </div>
                </div>
              </article>
            </div>
            <?php endforeach; ?>
          </div>
          <p class="event-empty" id="event-empty" <?= $events === [] ? '' : 'hidden' ?>>Tidak ada acara yang cocok. Coba kata kunci atau kategori lain.</p>
        </div>
      </div>
    </div>
  </section>

  <div id="about" class="about-us section">
    <div class="container">
      <div class="row">
        <div class="col-lg-6 align-self-center">
          <div class="section-heading">
            <h4>Pesan tiket dengan <em>alur yang sederhana</em></h4>
            <img src="<?= base_url('templates/assets/images/heading-line-dec.png') ?>" alt="">
            <p>Dari memilih acara hingga check-in, setiap tahap dirancang agar mudah diikuti oleh pelanggan dan penyelenggara.</p>
          </div>
          <div class="row">
            <div class="col-lg-6">
              <div class="box-item">
                <h4><a href="#pricing">Cari Acara</a></h4>
                <p>Jelajahi jenis acara sesuai minat.</p>
              </div>
            </div>
            <div class="col-lg-6">
              <div class="box-item">
                <h4><a href="#pricing">Pilih Tiket</a></h4>
                <p>Pilih kategori dan jumlah tiket.</p>
              </div>
            </div>
            <div class="col-lg-6">
              <div class="box-item">
                <h4><a href="#pricing">Buat Pesanan</a></h4>
                <p>Lengkapi data pemesan dan peserta.</p>
              </div>
            </div>
            <div class="col-lg-6">
              <div class="box-item">
                <h4><a href="#pricing">Bayar &amp; Check-in</a></h4>
                <p>Terima e-ticket dan gunakan QR saat masuk.</p>
              </div>
            </div>
            <div class="col-lg-12">
              <p>Pembayaran yang telah terverifikasi akan menerbitkan e-ticket dengan QR Code unik.</p>
              <div class="gradient-button">
                <a href="#pricing">Jelajahi Event</a>
              </div>
              <span>*Tiket tersedia sesuai kuota dan periode penjualan acara.</span>
            </div>
          </div>
        </div>
        <div class="col-lg-6">
          <div class="right-image">
            <img src="<?= base_url('templates/assets/images/about-right-dec.png') ?>" alt="">
          </div>
        </div>
      </div>
    </div>
  </div>

  <div id="services" class="services section">
    <div class="container">
      <div class="row">
        <div class="col-lg-8 offset-lg-2">
          <div class="section-heading  wow fadeInDown" data-wow-duration="1s" data-wow-delay="0.5s">
            <h4>Semua kebutuhan tiket <em>dalam satu platform</em></h4>
            <img src="<?= base_url('templates/assets/images/heading-line-dec.png') ?>" alt="">
            <p>Tiketin menghubungkan pelanggan dengan acara pilihan dan membantu penyelenggara mengelola penjualan tiket secara terpusat.</p>
          </div>
        </div>
      </div>
    </div>
    <div class="container">
      <div class="row">
        <div class="col-lg-3">
          <div class="service-item first-service">
            <div class="icon"></div>
            <h4>Jelajahi Acara</h4>
            <p>Temukan acara berdasarkan kategori dan informasi yang relevan untukmu.</p>
            <div class="text-button">
              <a href="#pricing">Jelajahi Event <i class="fa fa-arrow-right"></i></a>
            </div>
          </div>
        </div>
        <div class="col-lg-3">
          <div class="service-item second-service">
            <div class="icon"></div>
            <h4>Kelola Event &amp; Tiket</h4>
            <p>Penyelenggara mengatur acara, kategori tiket, harga, kuota, dan periode penjualan.</p>
            <div class="text-button">
              <a href="#about">Cara Pesan <i class="fa fa-arrow-right"></i></a>
            </div>
          </div>
        </div>
        <div class="col-lg-3">
          <div class="service-item third-service">
            <div class="icon"></div>
            <h4>Pemesanan Praktis</h4>
            <p>Pilih tiket, isi data peserta, dan selesaikan pembayaran dengan alur yang mudah.</p>
            <div class="text-button">
              <a href="#about">Lihat Alur <i class="fa fa-arrow-right"></i></a>
            </div>
          </div>
        </div>
        <div class="col-lg-3">
          <div class="service-item fourth-service">
            <div class="icon"></div>
            <h4>E-Ticket &amp; QR</h4>
            <p>Akses tiket elektronik setelah pembayaran terverifikasi dan tunjukkan QR saat check-in.</p>
            <div class="text-button">
              <a href="#about">Cara Pesan <i class="fa fa-arrow-right"></i></a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <footer id="newsletter">
    <div class="container">
      <div class="row">
        <div class="col-lg-8 offset-lg-2">
          <div class="section-heading">
            <h4>Cari acara yang sesuai <em>dengan minatmu</em></h4>
          </div>
        </div>
        <div class="col-lg-6 offset-lg-3">
          <form id="search" action="<?= base_url('/') ?>#pricing" method="GET">
            <div class="row">
              <div class="col-lg-6 col-sm-6">
                <fieldset>
                  <input type="search" name="q" class="email" value="<?= esc($query) ?>" data-event-search placeholder="Cari nama acara atau kategori..." aria-label="Cari acara" autocomplete="off">
                </fieldset>
              </div>
              <div class="col-lg-6 col-sm-6">
                <fieldset>
                  <button type="submit" class="main-button">Cari Acara <i class="fa fa-angle-right"></i></button>
                </fieldset>
              </div>
            </div>
          </form>
        </div>
      </div>
      <div class="row">
        <div class="col-lg-3">
          <div class="footer-widget">
            <h4>Tentang Tiketin</h4>
            <p>Platform pemesanan dan pengelolaan tiket acara.</p>
            <p><a href="#top">Kembali ke atas</a></p>
            <p><a href="#services">Jelajahi fitur</a></p>
          </div>
        </div>
        <div class="col-lg-3">
          <div class="footer-widget">
            <h4>Jelajahi</h4>
            <ul>
              <li><a href="#top">Beranda</a></li>
              <li><a href="#pricing">Event</a></li>
              <li><a href="#about">Cara Pesan</a></li>
              <li><a href="#services">Fitur</a></li>
              <li><a href="#about">Alur Pemesanan</a></li>
            </ul>
            <ul>
              <li><a href="#pricing">Info Tiket</a></li>
              <li><a href="#pricing">Acara Pilihan</a></li>
            </ul>
          </div>
        </div>
        <div class="col-lg-3">
          <div class="footer-widget">
            <h4>Fitur Utama</h4>
            <ul>
              <li><a href="#services">Pencarian Acara</a></li>
              <li><a href="#services">Pemesanan Tiket</a></li>
              <li><a href="#services">Pembayaran</a></li>
              <li><a href="#services">E-Ticket &amp; QR</a></li>
              <li><a href="#services">Manajemen Acara</a></li>
            </ul>
            <ul>
              <li><a href="#pricing">Validasi Tiket</a></li>
              <li><a href="#pricing">Laporan Penjualan</a></li>
              <li><a href="#pricing">Manajemen Pengguna</a></li>
            </ul>
          </div>
        </div>
        <div class="col-lg-3">
          <div class="footer-widget">
            <h4>Tiketin</h4>
            <div class="logo">
              <h4>Tiketin</h4>
            </div>
            <p>Temukan acara, pesan tiket, dan nikmati pengalaman terbaik bersama Tiketin.</p>
          </div>
        </div>
        <div class="col-lg-12">
          <div class="copyright-text">
            <p>© 2026 Tiketin. Seluruh hak dilindungi. 
          <br>Platform pemesanan dan pengelolaan tiket acara.</p>
          </div>
        </div>
      </div>
    </div>
  </footer>


  <!-- Scripts -->
  <script src="<?= base_url('templates/vendor/jquery/jquery.min.js') ?>"></script>
  <script src="<?= base_url('templates/vendor/bootstrap/js/bootstrap.bundle.min.js') ?>"></script>
  <script src="<?= base_url('templates/assets/js/owl-carousel.js') ?>"></script>
  <script src="<?= base_url('templates/assets/js/animation.js') ?>"></script>
  <script src="<?= base_url('templates/assets/js/imagesloaded.js') ?>"></script>
  <script src="<?= base_url('templates/assets/js/popup.js') ?>"></script>
  <script src="<?= base_url('templates/assets/js/custom.js') ?>"></script>
  <script src="<?= base_url('assets/js/home-events.js') ?>"></script>
</body>
</html>