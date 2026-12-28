<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>
<div class="page-head">
  <div>
    <div class="eyebrow">Dashboard Admin</div>
    <h1>Selamat datang, <?= esc($username) ?>!</h1>
    <p class="sub">Kelola item-item yang tampil di halaman utama MELAJU ADV.</p>
  </div>
</div>

<div class="cards">
  <section class="stat">
    <h2>Paket Tarif</h2>
    <p>Kartu paket sewa di bagian Tarif.</p>
    <div class="big"><?= (int) $stats['tarif_active'] ?> <small>/ <?= (int) $stats['tarif_total'] ?> aktif</small></div>
    <div class="form-actions">
      <a class="btn btn-cyan btn-sm" href="<?= base_url('admin/tarif') ?>">Kelola Tarif</a>
      <a class="btn btn-sm" href="<?= base_url('admin/tarif/new') ?>">Tambah</a>
    </div>
  </section>

  <section class="stat">
    <h2>Galeri Foto</h2>
    <p>Foto perjalanan customer di carousel Galeri.</p>
    <div class="big"><?= (int) $stats['galeri_active'] ?> <small>/ <?= (int) $stats['galeri_total'] ?> aktif</small></div>
    <div class="form-actions">
      <a class="btn btn-cyan btn-sm" href="<?= base_url('admin/galeri') ?>">Kelola Galeri</a>
      <a class="btn btn-sm" href="<?= base_url('admin/galeri/new') ?>">Tambah</a>
    </div>
  </section>

  <section class="stat">
    <h2>Ulasan Customer</h2>
    <p>Kutipan ulasan Google Maps di carousel Ulasan.</p>
    <div class="big"><?= (int) $stats['ulasan_active'] ?> <small>/ <?= (int) $stats['ulasan_total'] ?> aktif</small></div>
    <div class="form-actions">
      <a class="btn btn-cyan btn-sm" href="<?= base_url('admin/ulasan') ?>">Kelola Ulasan</a>
      <a class="btn btn-sm" href="<?= base_url('admin/ulasan/new') ?>">Tambah</a>
    </div>
  </section>

  <section class="stat">
    <h2>Artikel</h2>
    <p>Artikel dan panduan di halaman <code>/artikel</code>.</p>
    <div class="big"><?= (int) $stats['artikel_publish'] ?> <small>/ <?= (int) $stats['artikel_total'] ?> terbit</small></div>
    <div class="form-actions">
      <a class="btn btn-cyan btn-sm" href="<?= base_url('admin/artikel') ?>">Kelola Artikel</a>
      <a class="btn btn-sm" href="<?= base_url('admin/artikel/new') ?>">Tulis</a>
    </div>
  </section>
</div>

<div class="panel" style="padding:24px;margin-top:20px">
  <div style="display:flex;align-items:center;justify-content:space-between;gap:18px;flex-wrap:wrap">
    <div>
      <div class="eyebrow">Update Aplikasi</div>
      <h2 style="font-family:'Space Grotesk',sans-serif;font-size:22px;margin:8px 0 4px">Pull &amp; Migrate</h2>
      <p class="sub">Ambil update terbaru dari Git lalu jalankan migrasi database, langsung dari sini.</p>
    </div>
    <div style="display:flex;gap:8px;flex-wrap:wrap">
      <a class="btn" href="<?= base_url('admin/update') ?>">Halaman Update</a>
      <form method="post" action="<?= base_url('admin/update/run') ?>" onsubmit="return confirm('Jalankan git pull dan migrate sekarang?')">
        <?= csrf_field() ?>
        <button class="btn btn-cyan" type="submit">Pull &amp; Migrate</button>
      </form>
    </div>
  </div>
</div>
<?= $this->endSection() ?>
