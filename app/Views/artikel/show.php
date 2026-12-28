<?= $this->extend('artikel/layout') ?>

<?= $this->section('head') ?>
<script type="application/ld+json">
<?php
  $schema = [
      '@context'         => 'https://schema.org',
      '@type'            => 'BlogPosting',
      'headline'         => $item['title'],
      'description'      => $description,
      'image'            => [$ogImage],
      'datePublished'    => date('c', strtotime($item['published_at'] ?? $item['created_at'])),
      'dateModified'     => date('c', strtotime($item['updated_at'] ?? $item['published_at'] ?? $item['created_at'])),
      'author'           => ['@type' => 'Organization', 'name' => 'MELAJU ADV', 'url' => 'https://melajuadv.com/'],
      'publisher'        => [
          '@type' => 'Organization',
          'name'  => 'MELAJU ADV',
          'logo'  => ['@type' => 'ImageObject', 'url' => 'https://melajuadv.com/assets/img/logo.png'],
      ],
      'mainEntityOfPage' => ['@type' => 'WebPage', '@id' => $canonical],
      'inLanguage'       => 'id-ID',
  ];
  echo json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG);
?>
</script>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<?php
  $bulan = [1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
  $ts = strtotime($item['published_at'] ?? $item['created_at'] ?? 'now');
  $tgl = date('j', $ts) . ' ' . $bulan[(int) date('n', $ts)] . ' ' . date('Y', $ts);
  $content = preg_replace('#<script\b[^>]*>.*?</script>#is', '', (string) $item['content']) ?? '';
?>
<article class="wrap article-single">
  <nav class="breadcrumb" aria-label="Breadcrumb">
    <a href="<?= base_url('/') ?>">Beranda</a>
    <span>/</span>
    <a href="<?= base_url('artikel') ?>">Artikel</a>
  </nav>

  <header class="article-header">
    <time datetime="<?= esc(date('c', $ts)) ?>"><?= $tgl ?></time>
    <h1><?= esc($item['title']) ?></h1>
    <?php if (! empty($item['excerpt'])): ?>
      <p class="article-lead"><?= esc($item['excerpt']) ?></p>
    <?php endif; ?>
  </header>

  <?php if (! empty($item['image'])): ?>
    <figure class="article-cover">
      <img src="<?= base_url($item['image']) ?>" alt="<?= esc($item['title']) ?>" width="1200" height="630" decoding="async">
    </figure>
  <?php endif; ?>

  <div class="article-body">
    <?= $content ?>
  </div>

  <aside class="article-cta">
    <strong>Butuh unit untuk perjalananmu?</strong>
    <p>Sewa Honda CRF 150L dari Lawang, Malang. Cek ketersediaan dan tarif lewat WhatsApp resmi MELAJU ADV.</p>
    <div class="cta-actions">
      <a class="btn btn-cyan" href="https://wa.me/6287846292000?text=Halo%20MELAJU%20ADV%2C%20saya%20ingin%20menanyakan%20ketersediaan%20dan%20tarif%20sewa.">Tanya via WhatsApp</a>
      <a class="btn" href="<?= base_url('/#tarif') ?>">Lihat tarif</a>
    </div>
  </aside>

  <div class="back-link">
    <a href="<?= base_url('artikel') ?>">&larr; Kembali ke daftar artikel</a>
  </div>
</article>
<?= $this->endSection() ?>
