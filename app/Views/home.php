<?php
$waBase    = 'https://wa.me/6287846292000?text=';
$waGeneral = $waBase . rawurlencode('Halo MELAJU ADV, saya ingin bertanya sewa Honda CRF 150L.');
$waBooking = $waBase . rawurlencode('Halo MELAJU ADV, saya ingin cek ketersediaan dan tarif sewa.');
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="theme-color" content="#080c0e">
  <script>
    (() => {
      const navigation = performance.getEntriesByType?.('navigation')?.[0];
      const isReload = navigation?.type === 'reload' || performance.navigation?.type === 1;
      const resetToTop = isReload && !location.hash;
      if ('scrollRestoration' in history) history.scrollRestoration = resetToTop ? 'manual' : 'auto';
      if (resetToTop) document.documentElement.dataset.scrollReset = 'top';
    })();
  </script>
  <meta name="description" content="Sewa Honda CRF 150L untuk rental trail Malang &amp; Bromo dari Lawang. Layanan 24 jam, tarif jelas mulai Rp200.000, pesan cepat via WhatsApp.">
  <meta name="keywords" content="rental trail Bromo, rental motor trail Malang, sewa Honda CRF 150L, sewa trail Lawang, MELAJU ADV">
  <link rel="canonical" href="https://melajuadv.com/">
  <meta name="robots" content="index, follow, max-image-preview:large">
  <link rel="preload" as="image" href="<?= base_url('assets/img/hero-bromo.jpg') ?>" fetchpriority="high">
  <link rel="icon" type="image/png" sizes="48x48" href="<?= base_url('favicon-48x48.png') ?>">
  <link rel="icon" type="image/png" sizes="96x96" href="<?= base_url('favicon-96x96.png') ?>">
  <link rel="icon" type="image/png" sizes="192x192" href="<?= base_url('favicon-192x192.png') ?>">
  <link rel="shortcut icon" href="<?= base_url('favicon.ico') ?>">
  <link rel="apple-touch-icon" sizes="180x180" href="<?= base_url('assets/img/apple-touch-icon.png') ?>">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Space+Grotesk:wght@500;600;700&display=swap" rel="stylesheet">
  <meta property="og:type" content="website">
  <meta property="og:locale" content="id_ID">
  <meta property="og:title" content="Rental Trail Malang Bromo &amp; Sewa CRF 150L — MELAJU ADV">
  <meta property="og:description" content="Sewa Honda CRF 150L untuk rental trail Malang &amp; Bromo dari Lawang. Layanan 24 jam, tarif jelas mulai Rp200.000.">
  <meta property="og:url" content="https://melajuadv.com/">
  <meta property="og:site_name" content="MELAJU ADV">
  <meta property="og:image" content="https://melajuadv.com/assets/img/og-image.jpg">
  <meta property="og:image:width" content="1200">
  <meta property="og:image:height" content="630">
  <meta property="og:image:alt" content="Customer MELAJU ADV menikmati perjalanan trail di Bromo">
  <meta name="twitter:card" content="summary_large_image">
  <meta name="twitter:title" content="Rental Trail Malang Bromo &amp; Sewa CRF 150L — MELAJU ADV">
  <meta name="twitter:description" content="Sewa Honda CRF 150L untuk rental trail Malang &amp; Bromo dari Lawang. Layanan 24 jam, tarif jelas mulai Rp200.000.">
  <meta name="twitter:image" content="https://melajuadv.com/assets/img/og-image.jpg">
  <title>Rental Trail Malang Bromo &amp; Sewa CRF 150L — MELAJU ADV</title>
  <link rel="stylesheet" href="<?= base_url('assets/css/home.css') . '?v=' . filemtime(FCPATH . 'assets/css/home.css') ?>">
  <script>document.documentElement.classList.add('js');</script>
  <script type="application/ld+json">
  <?php
    $schema = [
        '@context'    => 'https://schema.org',
        '@type'       => 'MotorcycleDealer',
        'name'        => 'MELAJU ADV',
        'alternateName' => 'Melaju Adventure',
        'url'         => 'https://melajuadv.com/',
        'logo'        => 'https://melajuadv.com/assets/img/logo.png',
        'image'       => 'https://melajuadv.com/assets/img/og-image.jpg',
        'description' => 'Rental trail Malang Bromo dan sewa Honda CRF 150L dari Lawang, Kabupaten Malang. Layanan 24 jam dengan tarif jelas.',
        'telephone'   => '+62-878-4629-2000',
        'email'       => 'melajuadv@gmail.com',
        'priceRange'  => 'Rp200.000 - Rp1.000.000',
        'currenciesAccepted' => 'IDR',
        'address'     => [
            '@type'           => 'PostalAddress',
            'streetAddress'   => 'Jl. Sumber Waras II No. 156A, RT 03/RW 08, Kalirejo',
            'addressLocality' => 'Lawang',
            'addressRegion'   => 'Jawa Timur',
            'postalCode'      => '65216',
            'addressCountry'  => 'ID',
        ],
        'areaServed' => ['Malang', 'Bromo', 'Lawang'],
        'openingHoursSpecification' => [[
            '@type'    => 'OpeningHoursSpecification',
            'dayOfWeek' => ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'],
            'opens'    => '00:00',
            'closes'   => '23:59',
        ]],
        'sameAs' => [
            'https://www.instagram.com/melaju.adv/',
            'https://maps.app.goo.gl/CmxNfCyEV7TCi7pH9?g_st=ic',
        ],
        'hasOfferCatalog' => [
            '@type' => 'OfferCatalog',
            'name'  => 'Paket Sewa Honda CRF 150L',
            'itemListElement' => array_map(static function (array $item): array {
                return [
                    '@type'         => 'Offer',
                    'name'          => $item['title'],
                    'description'   => $item['description'] ?? '',
                    'price'         => (int) $item['price'],
                    'priceCurrency' => 'IDR',
                    'availability'  => 'https://schema.org/InStock',
                    'url'           => 'https://melajuadv.com/#tarif',
                ];
            }, $paket),
        ],
    ];
    echo json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG);
  ?>
  </script>
</head>
<body>
  <a class="skip" href="#main">Lewati ke konten</a>

  <div class="topbar">
    <div class="container topbar-inner">
      <span class="topbar-text"><i class="top-dot"></i>Rental Trail Malang – Bromo · Lawang · Operasional 24 Jam</span>
      <a href="<?= esc($waGeneral, 'attr') ?>" target="_blank" rel="noopener">Chat WhatsApp <svg class="ic" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 17L17 7M9 7h8v8"/></svg></a>
    </div>
  </div>

  <header class="header">
    <div class="container nav-wrap">
      <a class="brand" href="#home" aria-label="MELAJU ADV - Rental Trail Bromo">
        <img id="brandLogo" src="<?= base_url('assets/img/logo.png') ?>" width="256" height="256" decoding="async" alt="Logo MELAJU ADV">
        <span class="brand-text">
          <span class="brand-name">MELAJU <em>ADV</em></span>
          <span class="brand-subtitle">Rental Trail Bromo</span>
        </span>
      </a>

      <button class="menu-toggle" id="menuToggle" aria-label="Buka menu" aria-expanded="false">
        <svg class="ic" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" aria-hidden="true"><path d="M4 7h16M4 12h16M4 17h16"/></svg>
      </button>

      <nav class="nav" id="nav" aria-label="Navigasi utama">
        <a href="#armada">Armada</a>
        <a href="#tarif">Tarif</a>
        <a href="#galeri">Galeri</a>
        <a href="#ulasan">Ulasan</a>
        <a href="<?= base_url('artikel') ?>">Artikel</a>
        <div class="nav-dropdown">
          <button class="nav-dropbtn" type="button" aria-expanded="false" aria-haspopup="true">Info <svg class="ic nav-caret" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 9l6 6 6-6"/></svg></button>
          <div class="nav-submenu" aria-label="Menu informasi">
            <a href="#cara-sewa">Cara sewa</a>
            <a href="#persyaratan">Persyaratan</a>
            <a href="#ketentuan">Ketentuan</a>
            <a href="#kemitraan">Kemitraan</a>
            <a href="#tentang">Tentang</a>
            <a href="#lokasi">Lokasi</a>
          </div>
        </div>
        <a class="nav-mobile-only" href="<?= base_url('login') ?>">Login Admin</a>
        <a class="nav-mobile-only button button-cyan" href="<?= base_url('pemesanan') ?>">Formulir Booking</a>
      </nav>

      <div class="header-actions">
        <a class="button button-ghost" href="<?= base_url('login') ?>">Login</a>
        <a class="button button-cyan" href="<?= base_url('pemesanan') ?>">Formulir Booking</a>
      </div>
    </div>
  </header>

  <main id="main">
    <!-- HERO -->
    <section class="hero" id="home">
      <div class="hero-backdrop" style="--hero-bg:url('<?= base_url('assets/img/hero-bromo.jpg') ?>')">
        <img id="heroImage" src="<?= base_url('assets/img/hero-bromo.jpg') ?>" width="1920" height="3413" fetchpriority="high" decoding="async" alt="Perjalanan customer MELAJU ADV di Bromo">
      </div>
      <div class="hero-overlay"></div>
      <div class="container hero-grid">
        <div class="hero-copy">
          <span class="eyebrow">Melaju ADV Official Website</span>
          <h1>MELAJU ADV</h1>
          <p class="hero-lede">Jelajahi Bromo, Malang, dan sekitarnya dengan motor trail yang terawat. Tarif transparan, proses cepat, unit siap berangkat dari Lawang.</p>
          <div class="hero-actions">
            <a class="button button-cyan button-lg" href="<?= base_url('pemesanan') ?>">Formulir Booking <svg class="ic" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg></a>
          </div>
          <ul class="hero-trust">
            <li><span class="stars" aria-hidden="true">★★★★★</span> 5.0 di Google Maps</li>
            <li>Operasional 24 jam</li>
            <li>Dekat jalan raya utama</li>
          </ul>
        </div>

        <aside class="unit-card" aria-label="Unit utama Honda CRF 150L">
          <div class="unit-meta">
            <span>Unit Utama</span>
            <span class="live"><i></i>Siap Berangkat</span>
          </div>
          <div class="bike-photo">
            <img id="bikeImage" src="<?= base_url('assets/img/bike.jpg') ?>" width="1024" height="683" decoding="async" alt="Honda CRF 150L Extreme Black, foto produk resmi Astra Honda Motor">
          </div>
          <div class="unit-info">
            <h2>Honda CRF 150L</h2>
            <p>Dual-purpose · adventure · 150 cc</p>
            <div class="price-start">
              <div>
                <small>Mulai dari</small>
                <strong><span>Rp</span>200.000</strong>
              </div>
              <em>/ 24 jam · weekday</em>
            </div>
            <a class="button button-cyan unit-book" href="<?= base_url('pemesanan') ?>">Pesan Unit Ini <svg class="ic" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg></a>
            <a class="unit-wa" href="<?= esc($waGeneral, 'attr') ?>" target="_blank" rel="noopener">atau tanya via WhatsApp</a>
          </div>
          <p class="photo-credit">Foto produk: <a href="https://www.astra-honda.com/article/perkuat-tampilan-tangguh-new-crf150l-punya-pilihan-warna-baru" target="_blank" rel="noopener">Astra Honda Motor</a></p>
        </aside>
      </div>
    </section>

    <!-- TRUST BAR -->
    <section class="trust-bar" aria-label="Keunggulan MELAJU ADV">
      <div class="container trust-grid">
        <div class="trust-item"><strong>5.0 ★</strong><span>Rating Google Maps</span></div>
        <div class="trust-item"><strong>50+</strong><span>Ulasan customer</span></div>
        <div class="trust-item"><strong>24 Jam</strong><span>Operasional harian</span></div>
        <div class="trust-item"><strong>Sejak 2024</strong><span>Melayani rider</span></div>
      </div>
    </section>

    <!-- ARMADA -->
    <section class="section" id="armada">
      <div class="container">
        <div class="section-head">
          <div>
            <span class="eyebrow">Unit kami</span>
            <h2>Dirancang untuk lebih dari <span class="accent">sekadar pergi.</span></h2>
          </div>
          <p>Honda CRF 150L untuk mobilitas harian maupun perjalanan wisata di Malang dan sekitarnya. Satu motor, ruang gerak yang lebih luas.</p>
        </div>

        <div class="fleet-grid">
          <div class="fleet-main">
            <span class="eyebrow">Honda CRF 150L</span>
            <h3>Satu motor. <span class="accent">Ruang gerak lebih luas.</span></h3>
            <p>Unit diserahkan dalam kondisi layak jalan. Kondisi dan kelengkapan standar dicatat bersama saat serah terima. Ketersediaan unit serta detail transaksi dikonfirmasi oleh tim melalui WhatsApp.</p>
            <div class="takepoint">
              <strong>Titik pengambilan</strong>
              <span>Garasi MELAJU ADV, Lawang, Kabupaten Malang — dekat jalan raya utama.</span>
            </div>
            <div class="fleet-actions">
              <a class="button button-cyan" href="<?= base_url('pemesanan') ?>">Pesan Unit <svg class="ic" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg></a>
              <a class="button button-outline" href="<?= $waBase . rawurlencode('Halo, saya ingin bertanya tentang armada Honda CRF 150L MELAJU ADV.') ?>" target="_blank" rel="noopener">Tanya Unit</a>
            </div>
          </div>

          <div class="fleet-specs">
            <div class="spec-grid">
              <div class="spec"><strong>149,15 cc</strong><span>4-langkah · SOHC 1 silinder · PGM-FI</span></div>
              <div class="spec"><strong>9,51 kW</strong><span>12,91 PS · 8.000 rpm</span></div>
              <div class="spec"><strong>12,43 Nm</strong><span>Torsi maksimum · 6.500 rpm</span></div>
              <div class="spec"><strong>21” / 18”</strong><span>Ban dual-purpose · depan / belakang</span></div>
            </div>
            <ul class="feature-list">
              <li><strong>Suspensi depan inverted</strong><span>Showa Ø37 mm · stroke 225 mm</span></li>
              <li><strong>Suspensi belakang Pro-Link</strong><span>Travel axle 207 mm</span></li>
              <li><strong>Wavy disc brake</strong><span>Cakram 240 mm depan · 220 mm belakang</span></li>
              <li><strong>Panel meter digital</strong><span>Tampilan ringkas informasi berkendara</span></li>
            </ul>
            <p class="source-note">Acuan spesifikasi: <a href="https://www.astra-honda.com/article/tampil-beda-new-honda-crf150l-siap-diajak-berpetualang" target="_blank" rel="noopener">sumber resmi Astra Honda Motor</a>.</p>
          </div>
        </div>
      </div>
    </section>

    <!-- TARIF -->
    <section class="section section-muted" id="tarif">
      <div class="container">
        <div class="section-head">
          <div>
            <span class="eyebrow">Tarif sewa</span>
            <h2>Harga jelas sejak awal. <span class="accent">Pilih paketmu.</span></h2>
          </div>
          <p>Tarif weekday, weekend, dan long time. Ketersediaan dan kesepakatan dikonfirmasi langsung bersama tim kami.</p>
        </div>

        <div class="pricing-grid">
          <?php if ($paket === []): ?>
            <p class="muted" style="grid-column:1/-1">Belum ada paket tarif aktif.</p>
          <?php endif; ?>
          <?php foreach ($paket as $item): ?>
            <?php
              $harga  = 'Rp' . number_format((int) $item['price'], 0, ',', '.');
              $waText = 'Halo MELAJU ADV, saya ingin cek ketersediaan paket ' . $item['title'] . ' seharga ' . $harga . '.';
              $waUrl  = $waBase . rawurlencode($waText);
            ?>
            <article class="price-card<?= (int) $item['is_featured'] === 1 ? ' featured' : '' ?>">
              <?php if ((int) $item['is_featured'] === 1): ?>
                <span class="price-badge">Paling Populer</span>
              <?php endif; ?>
              <span class="tag"><?= esc($item['tag']) ?></span>
              <h3><?= esc($item['title']) ?></h3>
              <p><?= esc($item['description'] ?? '') ?></p>
              <div class="price"><?= esc($harga) ?><?php if (! empty($item['unit'])): ?> <small><?= esc($item['unit']) ?></small><?php endif; ?></div>
              <div class="price-actions">
                <a class="button button-cyan" href="<?= base_url('pemesanan') ?>">Pesan Paket</a>
                <a class="price-wa" href="<?= esc($waUrl, 'attr') ?>" target="_blank" rel="noopener">Tanya via WhatsApp</a>
              </div>
            </article>
          <?php endforeach; ?>
        </div>

        <p class="price-foot">Tarif Long Time berlaku sama untuk weekday dan weekend. Hari libur nasional dan high season mengikuti tarif weekend. Detailnya dapat dikonfirmasi melalui WhatsApp.</p>

        <div class="cta-inline">
          <p><strong>Masih bingung memilih paket?</strong> Tim kami siap bantu cek ketersediaan dan rekomendasi durasi.</p>
          <a class="button button-wa" href="<?= esc($waBooking, 'attr') ?>" target="_blank" rel="noopener">Konsultasi via WhatsApp</a>
        </div>
      </div>
    </section>

    <!-- GALERI -->
    <section class="section" id="galeri">
      <div class="container">
        <div class="section-head">
          <div>
            <span class="eyebrow">Momen customer</span>
            <h2>Jejak perjalanan. <span class="accent">Cerita customer.</span></h2>
          </div>
          <div class="gallery-head-right">
            <p><?= count($galeri) ?> momen perjalanan pilihan dari akun resmi @melaju.adv.</p>
            <div class="gallery-controls">
              <button class="round-btn" id="galleryPrev" aria-label="Foto sebelumnya"><svg class="ic" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M19 12H5M11 6l-6 6 6 6"/></svg></button>
              <button class="round-btn" id="galleryPause" aria-label="Jeda galeri" aria-pressed="false"><svg class="ic" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" aria-hidden="true"><path d="M9 5v14M15 5v14"/></svg></button>
              <button class="round-btn" id="galleryNext" aria-label="Foto berikutnya"><svg class="ic" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg></button>
            </div>
          </div>
        </div>
        <div class="gallery-shell">
          <div class="gallery-track" id="galleryTrack" aria-label="Galeri foto perjalanan customer" aria-live="polite"></div>
        </div>
        <p class="gallery-tip"><span id="galleryCounter">Foto <?= count($galeri) > 0 ? '01' : '00' ?> dari <?= count($galeri) ?></span> · Geser galeri ke samping untuk melihat momen lainnya.</p>
      </div>
    </section>

    <!-- ULASAN -->
    <section class="section section-muted reviews-section" id="ulasan">
      <div class="container">
        <div class="section-head review-head">
          <div>
            <span class="eyebrow">Cerita dari Google Maps</span>
            <h2>Cerita nyata. <span class="accent">Kepercayaan mereka.</span></h2>
          </div>
          <a class="rating-card" href="https://maps.app.goo.gl/CmxNfCyEV7TCi7pH9?g_st=ic" target="_blank" rel="noopener" aria-label="Lihat rating dan ulasan MELAJU ADV di Google Maps">
            <strong>5,0</strong>
            <span><span class="stars">★★★★★</span><small>50 ulasan · diperiksa 26 Des 2026</small></span>
          </a>
        </div>

        <div class="review-toolbar">
          <span id="reviewCounter" aria-live="polite">Ulasan 1–2 dari 10</span>
          <div class="review-controls">
            <button class="round-btn" id="reviewPrev" aria-label="Ulasan sebelumnya"><svg class="ic" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M19 12H5M11 6l-6 6 6 6"/></svg></button>
            <button class="round-btn" id="reviewPause" aria-label="Jeda carousel ulasan" aria-pressed="false"><svg class="ic" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" aria-hidden="true"><path d="M9 5v14M15 5v14"/></svg></button>
            <button class="round-btn" id="reviewNext" aria-label="Ulasan berikutnya"><svg class="ic" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg></button>
          </div>
        </div>
        <div class="review-stage" id="reviewStage" aria-live="polite"></div>
        <p class="review-footnote">Rating dan jumlah ulasan merupakan tangkapan per 26 Desember 2026, bukan pembaruan langsung. Kutipan ditampilkan sesuai ulasan aslinya di Google Maps. <a href="https://maps.app.goo.gl/CmxNfCyEV7TCi7pH9?g_st=ic" target="_blank" rel="noopener">Buka listing Google Maps</a></p>
      </div>
    </section>

    <!-- CARA SEWA -->
    <section class="section" id="cara-sewa">
      <div class="container">
        <div class="section-head">
          <div>
            <span class="eyebrow">Proses booking</span>
            <h2>Lima langkah. <span class="accent">Lebih terarah.</span></h2>
          </div>
          <p>Tim akan membantu mengonfirmasi ketersediaan dan kesepakatan, hingga proses serah terima berlangsung.</p>
        </div>
        <div class="steps">
          <article class="step"><span class="n">01</span><h3>Kirim permintaan</h3><p>Isi formulir pemesanan atau kirim tanggal, durasi, dan jumlah unit melalui WhatsApp resmi.</p></article>
          <article class="step"><span class="n">02</span><h3>Cek ketersediaan</h3><p>Tim mengecek ketersediaan, tarif, jaminan, dan DP. Kesepakatan dikonfirmasi sebelum booking tercatat.</p></article>
          <article class="step"><span class="n">03</span><h3>Siapkan persyaratan</h3><p>Identitas dan jaminan diverifikasi sesuai jumlah unit yang disewa.</p></article>
          <article class="step"><span class="n">04</span><h3>Pembayaran &amp; pemeriksaan</h3><p>Lakukan pembayaran sesuai kesepakatan, terima kuitansi, dan periksa unit bersama tim.</p></article>
          <article class="step"><span class="n">05</span><h3>Pengembalian</h3><p>Kembalikan unit sesuai waktu yang tercatat. Kondisinya diperiksa bersama tim.</p></article>
        </div>
        <div class="booking-note">Permintaan melalui website atau chat belum berarti booking terkonfirmasi. Ketersediaan dan status booking hanya dipastikan oleh tim melalui WhatsApp.</div>
        <div class="section-cta">
          <a class="button button-cyan button-lg" href="<?= base_url('pemesanan') ?>">Mulai Isi Formulir Pemesanan <svg class="ic" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg></a>
          <a class="button button-outline button-lg" href="<?= esc($waBooking, 'attr') ?>" target="_blank" rel="noopener">Tanya via WhatsApp</a>
        </div>
      </div>
    </section>

    <!-- PERSYARATAN -->
    <section class="section section-muted" id="persyaratan">
      <div class="container">
        <div class="section-head">
          <div>
            <span class="eyebrow">Jaminan &amp; serah terima</span>
            <h2>Persyaratan <span class="accent">jelas di awal.</span></h2>
          </div>
          <p>Dokumen diserahkan hanya melalui proses resmi dan dikonfirmasi tim WhatsApp, bukan melalui formulir di situs.</p>
        </div>
        <div class="requirements-grid">
          <div class="requirement-panel">
            <h3>Jaminan utama</h3>
            <p>Jaminan utama berupa <strong>KTP + Motor + STNK</strong> sesuai jumlah unit yang disewa.</p>
            <ul>
              <li>Alternatif tanpa Motor dan STNK: SIM A/B1/B2/C.</li>
              <li>KTA/KTM atau kartu pelajar aktif dapat menjadi alternatif sesuai verifikasi tim.</li>
              <li>Verifikasi penyewa, jaminan, pembayaran, kuitansi, dan berita acara dilakukan oleh tim melalui proses resmi.</li>
            </ul>
          </div>
          <div class="requirement-panel">
            <h3>Serah terima &amp; pengembalian</h3>
            <p>Pembayaran mengikuti kesepakatan. Unit dan kelengkapan diperiksa bersama saat serah terima.</p>
            <ul>
              <li>Pengembalian sesuai waktu yang tercatat dalam kesepakatan.</li>
              <li>Kondisi unit diperiksa bersama sebelum jaminan diproses.</li>
              <li>Detail jaminan dan ketersediaan dikonfirmasi langsung oleh tim, bukan melalui situs ini.</li>
            </ul>
          </div>
        </div>
      </div>
    </section>

    <!-- KETENTUAN -->
    <section class="section" id="ketentuan">
      <div class="container">
        <div class="section-head">
          <div>
            <span class="eyebrow">Ketentuan layanan</span>
            <h2>Berangkat dengan <span class="accent">pemahaman yang sama.</span></h2>
          </div>
          <p>Buka tiap bagian untuk membaca ketentuan operasional MELAJU ADV.</p>
        </div>
        <div class="terms-grid">
          <details><summary>01 · Area &amp; rute</summary><p>Layanan mencakup area Malang dan sekitarnya. Untuk kenyamanan perjalanan, pelanggan diimbau menghindari jalan utama Kota Malang dan memilih rute yang sesuai dengan kemampuan berkendara serta kondisi kendaraan.</p></details>
          <details><summary>02 · Penggunaan unit</summary><p>Unit tidak boleh dipinjamkan, disewakan kembali, atau dipindahtangankan kepada pihak lain tanpa persetujuan tim.</p></details>
          <details><summary>03 · Parkir &amp; keselamatan</summary><p>Gunakan perlengkapan keselamatan, berkendara sesuai aturan, dan parkir di tempat aman. Pelanggan bertanggung jawab atas keselamatan selama penggunaan.</p></details>
          <details><summary>04 · Verifikasi &amp; pembatalan</summary><p>Verifikasi penyewa dan kesepakatan dilakukan sebelum transaksi. Pembatalan mengikuti kebijakan dan konfirmasi tim WhatsApp.</p></details>
          <details><summary>05 · Kerusakan &amp; kehilangan</summary><p>Pelanggan bertanggung jawab atas kerusakan, kehilangan, dan pelanggaran yang terjadi selama masa sewa sesuai hasil pemeriksaan dan kesepakatan.</p></details>
          <details><summary>06 · Pengembalian &amp; data</summary><p>Unit dikembalikan sesuai waktu yang disepakati dan diperiksa bersama. Data serta jaminan ditangani melalui proses resmi sesuai kebutuhan transaksi.</p></details>
          <details><summary>07 · Pembayaran &amp; perubahan</summary><p>Pembayaran, pembatalan, dan perubahan jadwal mengikuti kesepakatan yang dikonfirmasi tim. Pembayaran tidak dilakukan melalui website ini.</p></details>
          <details><summary>08 · Keterlambatan &amp; kendala</summary><p>Segera hubungi WhatsApp resmi bila terjadi keterlambatan atau kendala lapangan. Tim membantu koordinasi sesuai kondisi dan kesepakatan.</p></details>
        </div>
      </div>
    </section>

    <!-- KEMITRAAN -->
    <section class="section section-muted" id="kemitraan">
      <div class="container">
        <div class="section-head">
          <div>
            <span class="eyebrow">Kemitraan</span>
            <h2>Dengan mitra, <span class="accent">melaju bersama.</span></h2>
          </div>
          <p>Terbuka untuk kerja sama yang tertib, terjadwal, dan mudah dikonfirmasi.</p>
        </div>
        <div class="partner-grid">
          <div class="partner-card"><strong>Hotel &amp; vila</strong><p>Rujukan tamu yang ingin menjelajah Malang dan Bromo dengan proses sewa yang jelas.</p></div>
          <div class="partner-card"><strong>Travel &amp; event</strong><p>Alokasi unit terjadwal untuk liburan, event, atau lonjakan kunjungan.</p></div>
          <div class="partner-card"><strong>Sewa multi-unit</strong><p>Kebutuhan operasional multi-unit dibahas langsung agar jadwal dan serah terima jelas terukur.</p></div>
        </div>
        <div class="cta-inline">
          <p><strong>Tertarik menjadi mitra?</strong> Kirim kebutuhan dan konteks kerja sama melalui email resmi.</p>
          <a class="button button-outline" href="mailto:melajuadv@gmail.com">Email kemitraan</a>
        </div>
      </div>
    </section>

    <!-- TENTANG & LOKASI -->
    <section class="section" id="tentang">
      <div class="container">
        <div class="about-grid">
          <div class="about-copy">
            <span class="eyebrow">Tentang MELAJU</span>
            <h2>Melaju dengan <span class="accent">lebih pasti.</span></h2>
            <p>MELAJU ADV (Melaju Adventure) merupakan layanan sewa kendaraan roda dua di bawah naungan PT. Melaju Wirajasa Perkasa / MELAJU GROUP. Berbasis di Lawang, Kabupaten Malang, dan beroperasi sejak Januari 2024.</p>
            <p>Operasional menekankan kesiapan unit, kejelasan transaksi, pengarsipan serah terima, dan pengelolaan layanan yang konsisten. Kami berkomitmen menghadirkan layanan sewa yang tertib, transparan, dan dapat dipertanggungjawabkan di setiap transaksi.</p>
            <div class="legal-list">
              <div class="legal"><small>Badan usaha</small><strong>PT Melaju Wirajasa Perkasa</strong></div>
              <div class="legal"><small>Merek</small><strong>MELAJU ADV</strong></div>
              <div class="legal"><small>NIB</small><strong>1611240043219</strong></div>
              <div class="legal"><small>KBLI</small><strong>77311 · Sewa transportasi darat</strong></div>
              <div class="legal"><small>Status usaha</small><strong>Perseroan Perorangan · Usaha Mikro</strong></div>
              <div class="legal"><small>Profil risiko</small><strong>Risiko rendah · izin terbit</strong></div>
            </div>
          </div>

          <div class="mission-wrap">
            <h4>Visi &amp; Misi MELAJU ADV</h4>
            <p>Membangun standar operasional sewa kendaraan yang matang, terukur, dan berkelanjutan.</p>
            <div class="mission-grid">
              <div class="mission-card"><span class="mission-index">01</span><b>Armada</b><span>Kesiapan unit dan kondisi layak jalan.</span></div>
              <div class="mission-card"><span class="mission-index">02</span><b>Transaksi</b><span>Kejelasan tarif, kesepakatan, dan kuitansi.</span></div>
              <div class="mission-card"><span class="mission-index">03</span><b>Keamanan</b><span>Verifikasi, arsip, dan serah terima tertulis.</span></div>
              <div class="mission-card"><span class="mission-index">04</span><b>Tata kelola</b><span>Kepatuhan dan layanan berkelanjutan.</span></div>
            </div>

            <div id="lokasi" class="location-card">
              <div class="location-head">
                <div>
                  <span class="eyebrow">Lokasi garasi</span>
                  <h3>Mudah ditemukan dari jalan raya utama.</h3>
                </div>
                <a class="button button-outline button-sm" href="https://maps.app.goo.gl/F6zTTSAK46ML9B4g9?g_st=ic" target="_blank" rel="noopener">Petunjuk arah</a>
              </div>
              <div class="contact-grid">
                <a class="contact full" href="https://maps.app.goo.gl/F6zTTSAK46ML9B4g9?g_st=ic" target="_blank" rel="noopener">
                  <small>Alamat</small>
                  <strong>Jl. Sumber Waras II No. 156A, RT 03/RW 08, Kalirejo, Kec. Lawang, Kab. Malang, Jawa Timur 65216</strong>
                </a>
                <a class="contact" href="https://wa.me/6287846292000">
                  <small>WhatsApp · 24 jam</small>
                  <strong>0878-4629-2000</strong>
                </a>
                <a class="contact" href="tel:+6285850210753">
                  <small>Call Center</small>
                  <strong>0858-5021-0753</strong>
                </a>
                <a class="contact" href="mailto:melajuadv@gmail.com">
                  <small>Email / kemitraan</small>
                  <strong>melajuadv@gmail.com</strong>
                </a>
                <a class="contact" href="https://www.instagram.com/melaju.adv/" target="_blank" rel="noopener">
                  <small>Instagram</small>
                  <strong>@melaju.adv</strong>
                </a>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- FINAL CTA -->
    <section class="final-cta" aria-label="Ajakan memesan">
      <div class="container final-cta-inner">
        <div>
          <span class="eyebrow">Siap berangkat?</span>
          <h2>Pesan unit Anda sekarang, <span class="accent">kami bantu sisanya.</span></h2>
          <p>Isi formulir pemesanan untuk cek ketersediaan, atau konsultasi langsung via WhatsApp. Respon cepat, operasional 24 jam.</p>
        </div>
        <div class="final-cta-actions">
          <a class="button button-cyan button-lg" href="<?= base_url('pemesanan') ?>">Isi Formulir Pemesanan <svg class="ic" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg></a>
          <a class="button button-outline button-lg" href="<?= esc($waBooking, 'attr') ?>" target="_blank" rel="noopener">Konsultasi via WhatsApp</a>
        </div>
      </div>
    </section>
  </main>

  <footer class="footer">
    <div class="container">
      <div class="footer-top">
        <a class="footer-brand" href="#home">
          <img id="footerLogo" src="<?= base_url('assets/img/logo.png') ?>" width="256" height="256" loading="lazy" decoding="async" alt="Logo MELAJU ADV">
          <span><strong>MELAJU ADV</strong><small>Harmoni dengan Alam, Simfoni dalam Kebahagiaan</small></span>
        </a>
        <div class="footer-links">
          <a href="#armada">Armada</a>
          <a href="#tarif">Tarif</a>
          <a href="#galeri">Galeri</a>
          <a href="#ulasan">Ulasan</a>
          <a href="#lokasi">Lokasi</a>
          <a href="<?= base_url('artikel') ?>">Artikel</a>
        </div>
      </div>
      <div class="footer-bottom">
        <span>© <span id="year"><?= date('Y') ?></span> MELAJU ADV · PT Melaju Wirajasa Perkasa</span>
        <span>Situs ini dikelola oleh Manajemen MELAJU GROUP · Informasi terkait dikonfirmasi oleh tim.</span>
      </div>
    </div>
  </footer>

  <a class="floating-wa" href="<?= esc($waGeneral, 'attr') ?>" target="_blank" rel="noopener" aria-label="Hubungi MELAJU ADV di WhatsApp" title="WhatsApp">
    <svg viewBox="0 0 32 32" aria-hidden="true"><path fill="currentColor" d="M16 3.2A12.7 12.7 0 0 0 5.1 22.4L3.3 28.7l6.5-1.7A12.8 12.8 0 1 0 16 3.2Zm0 23.4c-2 0-4-.5-5.7-1.6l-.4-.2-3.8 1 1-3.7-.3-.4A10.5 10.5 0 1 1 16 26.6Zm5.8-7.8c-.3-.2-1.8-.9-2-1s-.5-.2-.7.2c-.2.3-.8 1-1 1.2-.2.2-.4.2-.7.1-1.9-1-3.1-1.8-4.3-4-.3-.5.3-.5.8-1.6.1-.2.1-.4 0-.6l-.9-2.1c-.2-.5-.4-.4-.7-.4h-.6c-.2 0-.6.1-.9.4-.3.3-1.1 1.1-1.1 2.6s1.1 3 1.3 3.2c.2.2 2.2 3.4 5.4 4.8 2 .9 2.8.9 3.8.8.6-.1 1.8-.7 2-1.4.3-.7.3-1.3.2-1.4-.1-.1-.3-.2-.6-.3Z"/></svg>
  </a>

  <div class="mobile-cta" aria-label="Aksi cepat pemesanan">
    <a class="button button-cyan" href="<?= base_url('pemesanan') ?>">Pesan Sekarang</a>
    <a class="button button-wa" href="<?= esc($waBooking, 'attr') ?>" target="_blank" rel="noopener">WhatsApp</a>
  </div>

  <script>
    window.MELAJU_ASSETS = <?= json_encode($assets, JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) ?>;
    window.MELAJU_GALLERY = <?= json_encode($galeri, JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) ?>;
    window.MELAJU_REVIEWS = <?= json_encode($ulasan, JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) ?>;
  </script>
  <script src="<?= base_url('assets/js/app.js') . '?v=' . filemtime(FCPATH . 'assets/js/app.js') ?>" defer></script>
</body>
</html>
