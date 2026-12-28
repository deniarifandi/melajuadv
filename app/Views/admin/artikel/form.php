<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>
<div class="page-head">
  <div>
    <div class="eyebrow">Konten · Artikel</div>
    <h1><?= esc($title) ?></h1>
    <p class="sub">Isi judul, konten, dan pengaturan SEO artikel.</p>
  </div>
  <a class="btn" href="<?= base_url('admin/artikel') ?>">&larr; Kembali</a>
</div>

<?php
  $publishedValue = old(
      'published_at',
      $artikel && ! empty($artikel['published_at'])
          ? date('Y-m-d\TH:i', strtotime($artikel['published_at']))
          : date('Y-m-d\TH:i')
  );
?>

<div class="form-card" style="max-width:900px">
  <form method="post" enctype="multipart/form-data" action="<?= $artikel ? base_url('admin/artikel/' . $artikel['id']) : base_url('admin/artikel') ?>">
    <?= csrf_field() ?>
    <div class="grid">
      <div class="field full">
        <label for="title">Judul Artikel</label>
        <input type="text" id="title" name="title" value="<?= esc(old('title', $artikel['title'] ?? '')) ?>" placeholder="Panduan Rental Trail ke Bromo dari Lawang" required>
      </div>
      <div class="field full">
        <label for="slug">Slug URL (opsional)</label>
        <input type="text" id="slug" name="slug" value="<?= esc(old('slug', $artikel['slug'] ?? '')) ?>" placeholder="otomatis-dari-judul">
        <span class="hint">Kosongkan untuk membuat otomatis dari judul. Contoh URL: /artikel/panduan-rental-trail-bromo</span>
      </div>
      <div class="field full">
        <label for="excerpt">Ringkasan (opsional)</label>
        <textarea id="excerpt" name="excerpt" style="min-height:80px" placeholder="Ringkasan singkat yang tampil di daftar artikel..."><?= esc(old('excerpt', $artikel['excerpt'] ?? '')) ?></textarea>
      </div>
      <div class="field full">
        <label for="content">Konten Artikel (HTML diperbolehkan)</label>
        <textarea id="content" name="content" style="min-height:320px;font-family:Consolas,Menlo,monospace;font-size:12.5px" required placeholder="<p>Tulis paragraf pertama...</p>"><?= esc(old('content', $artikel['content'] ?? '')) ?></textarea>
        <span class="hint">Boleh memakai tag dasar: &lt;p&gt;, &lt;h2&gt;, &lt;h3&gt;, &lt;ul&gt;, &lt;ol&gt;, &lt;li&gt;, &lt;strong&gt;, &lt;em&gt;, &lt;a&gt;, &lt;img&gt;, &lt;blockquote&gt;.</span>
      </div>
      <div class="field full">
        <label for="image">Gambar Utama <?= $artikel ? '(biarkan kosong jika tidak diganti)' : '(opsional)' ?></label>
        <input type="file" id="image" name="image" accept="image/jpeg,image/png,image/webp">
        <span class="hint">JPG, PNG, atau WebP, maksimal 5 MB.</span>
        <?php if ($artikel && ! empty($artikel['image'])): ?>
          <img class="preview" src="<?= base_url($artikel['image']) ?>" alt="<?= esc($artikel['title']) ?>">
        <?php endif; ?>
      </div>
      <div class="field">
        <label for="meta_title">Meta Title SEO (opsional)</label>
        <input type="text" id="meta_title" name="meta_title" value="<?= esc(old('meta_title', $artikel['meta_title'] ?? '')) ?>" placeholder="Default: judul artikel — MELAJU ADV">
        <span class="hint">Idealnya 50–60 karakter.</span>
      </div>
      <div class="field">
        <label for="meta_description">Meta Description SEO (opsional)</label>
        <input type="text" id="meta_description" name="meta_description" value="<?= esc(old('meta_description', $artikel['meta_description'] ?? '')) ?>" placeholder="Default: ringkasan artikel">
        <span class="hint">Idealnya 140–160 karakter.</span>
      </div>
      <div class="field">
        <label for="published_at">Tanggal Publikasi</label>
        <input type="datetime-local" id="published_at" name="published_at" value="<?= esc($publishedValue) ?>" style="width:100%;padding:11px 12px;background:rgba(0,0,0,.28);border:1px solid var(--line);color:var(--white);font:inherit;font-size:13px;border-radius:3px">
        <span class="hint">Artikel hanya tampil di situs jika status Terbit dan tanggal sudah lewat.</span>
      </div>
      <div class="field">
        <label>Status</label>
        <label class="check" for="is_published" style="padding-top:8px">
          <input type="checkbox" id="is_published" name="is_published" value="1" <?= (int) old('is_published', $artikel['is_published'] ?? 1) === 1 ? 'checked' : '' ?>>
          Terbitkan artikel
        </label>
      </div>
    </div>

    <div class="form-actions">
      <button class="btn btn-cyan" type="submit">Simpan</button>
      <a class="btn" href="<?= base_url('admin/artikel') ?>">Batal</a>
    </div>
  </form>
</div>
<?= $this->endSection() ?>
