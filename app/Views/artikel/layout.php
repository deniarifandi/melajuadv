<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="theme-color" content="#080c0e">
  <link rel="icon" type="image/png" sizes="48x48" href="<?= base_url('favicon-48x48.png') ?>">
  <link rel="icon" type="image/png" sizes="96x96" href="<?= base_url('favicon-96x96.png') ?>">
  <link rel="icon" type="image/png" sizes="192x192" href="<?= base_url('favicon-192x192.png') ?>">
  <link rel="shortcut icon" href="<?= base_url('favicon.ico') ?>">
  <link rel="apple-touch-icon" sizes="180x180" href="<?= base_url('assets/img/apple-touch-icon.png') ?>">
  <title><?= esc($title ?? 'Artikel — MELAJU ADV') ?></title>
  <meta name="description" content="<?= esc($description ?? 'Artikel dan tips rental trail Malang Bromo bersama MELAJU ADV.') ?>">
  <meta name="robots" content="index, follow, max-image-preview:large">
  <link rel="canonical" href="<?= esc($canonical ?? base_url('artikel')) ?>">
  <meta property="og:type" content="<?= esc($ogType ?? 'website') ?>">
  <meta property="og:locale" content="id_ID">
  <meta property="og:site_name" content="MELAJU ADV">
  <meta property="og:title" content="<?= esc($title ?? 'Artikel — MELAJU ADV') ?>">
  <meta property="og:description" content="<?= esc($description ?? 'Artikel dan tips rental trail Malang Bromo bersama MELAJU ADV.') ?>">
  <meta property="og:url" content="<?= esc($canonical ?? base_url('artikel')) ?>">
  <meta property="og:image" content="<?= esc($ogImage ?? base_url('assets/img/og-image.jpg')) ?>">
  <meta name="twitter:card" content="summary_large_image">
  <meta name="twitter:title" content="<?= esc($title ?? 'Artikel — MELAJU ADV') ?>">
  <meta name="twitter:description" content="<?= esc($description ?? 'Artikel dan tips rental trail Malang Bromo bersama MELAJU ADV.') ?>">
  <meta name="twitter:image" content="<?= esc($ogImage ?? base_url('assets/img/og-image.jpg')) ?>">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Space+Grotesk:wght@500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= base_url('assets/css/artikel.css') . '?v=' . filemtime(FCPATH . 'assets/css/artikel.css') ?>">
  <?= $this->renderSection('head') ?>
</head>
<body>
  <header class="site-head">
    <div class="wrap head-inner">
      <a class="brand" href="<?= base_url('/') ?>">
        <img src="<?= base_url('assets/img/logo.png') ?>" width="44" height="44" alt="Logo MELAJU ADV">
        <span><strong>MELAJU <em>ADV</em></strong><small>Rental Trail Malang Bromo</small></span>
      </a>
      <nav class="site-nav" aria-label="Navigasi artikel">
        <a href="<?= base_url('/') ?>">Beranda</a>
        <a href="<?= base_url('/#tarif') ?>">Tarif</a>
        <a href="<?= base_url('artikel') ?>">Artikel</a>
        <a class="nav-wa" href="https://wa.me/6287846292000?text=Halo%20MELAJU%20ADV%2C%20saya%20ingin%20bertanya%20sewa%20Honda%20CRF%20150L.">WhatsApp</a>
      </nav>
    </div>
  </header>

  <main>
    <?= $this->renderSection('content') ?>
  </main>

  <footer class="site-foot">
    <div class="wrap foot-inner">
      <span>© <?= date('Y') ?> MELAJU ADV · PT. MELAJU WIRAJASA PERKASA</span>
      <span><a href="<?= base_url('/') ?>">Beranda</a> · <a href="<?= base_url('artikel') ?>">Artikel</a> · <a href="https://wa.me/6287846292000">0878-4629-2000</a></span>
    </div>
  </footer>
</body>
</html>
