<?= $this->extend('artikel/layout') ?>

<?= $this->section('content') ?>
<section class="page-hero">
  <div class="wrap">
    <div class="eyebrow">Artikel &amp; Panduan</div>
    <h1>Cerita &amp; panduan<br><em>perjalanan trail.</em></h1>
    <p>Tips, panduan, dan informasi seputar rental trail ke Malang &amp; Bromo bersama MELAJU ADV.</p>
  </div>
</section>

<section class="wrap section">
  <?php $bulan = [1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember']; ?>

  <?php if ($items === []): ?>
    <div class="empty-state">
      <h2>Belum ada artikel</h2>
      <p>Artikel dan panduan perjalanan akan segera hadir di sini.</p>
      <a class="btn btn-cyan" href="<?= base_url('/#tarif') ?>">Lihat paket sewa</a>
    </div>
  <?php else: ?>
    <div class="article-grid">
      <?php foreach ($items as $item): ?>
        <?php $ts = strtotime($item['published_at'] ?? $item['created_at'] ?? 'now'); ?>
        <a class="article-card" href="<?= base_url('artikel/' . $item['slug']) ?>">
          <?php if (! empty($item['image'])): ?>
            <div class="article-thumb"><img src="<?= base_url($item['image']) ?>" loading="lazy" decoding="async" alt="<?= esc($item['title']) ?>"></div>
          <?php else: ?>
            <div class="article-thumb placeholder"><span>MELAJU ADV</span></div>
          <?php endif; ?>
          <div class="article-card-body">
            <time datetime="<?= esc(date('c', $ts)) ?>"><?= date('j', $ts) . ' ' . $bulan[(int) date('n', $ts)] . ' ' . date('Y', $ts) ?></time>
            <h2><?= esc($item['title']) ?></h2>
            <p><?= esc(\App\Models\ArtikelModel::excerptOf($item, 140)) ?></p>
            <span class="read-more">Baca artikel <span aria-hidden="true">→</span></span>
          </div>
        </a>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>

  <div class="cta-band">
    <div>
      <strong>Siap merencanakan perjalanan trail?</strong>
      <p>Cek ketersediaan unit Honda CRF 150L dan tarif terbaru melalui WhatsApp.</p>
    </div>
    <a class="btn btn-cyan" href="https://wa.me/6287846292000?text=Halo%20MELAJU%20ADV%2C%20saya%20ingin%20menanyakan%20ketersediaan%20dan%20tarif%20sewa.">Tanya via WhatsApp</a>
  </div>
</section>
<?= $this->endSection() ?>
