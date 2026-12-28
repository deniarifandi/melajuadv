<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>
<div class="page-head">
  <div>
    <div class="eyebrow">Halaman Utama · Galeri</div>
    <h1><?= esc($title) ?></h1>
    <p class="sub">Unggah foto (JPG, PNG, atau WebP, maksimal 5 MB) dan isi caption-nya.</p>
  </div>
  <a class="btn" href="<?= base_url('admin/galeri') ?>">&larr; Kembali</a>
</div>

<div class="form-card">
  <form method="post" enctype="multipart/form-data" action="<?= $galeri ? base_url('admin/galeri/' . $galeri['id']) : base_url('admin/galeri') ?>">
    <?= csrf_field() ?>
    <div class="grid">
      <div class="field full">
        <label for="caption">Caption</label>
        <input type="text" id="caption" name="caption" value="<?= esc(old('caption', $galeri['caption'] ?? '')) ?>" placeholder="Harmoni dengan alam" required>
      </div>
      <div class="field full">
        <label for="link_url">Link Tujuan (opsional)</label>
        <input type="url" id="link_url" name="link_url" value="<?= esc(old('link_url', $galeri['link_url'] ?? '')) ?>" placeholder="https://www.instagram.com/p/...">
        <span class="hint">Link saat foto diklik, misalnya postingan Instagram.</span>
      </div>
      <div class="field full">
        <label for="image">Gambar <?= $galeri ? '(biarkan kosong jika tidak diganti)' : '' ?></label>
        <input type="file" id="image" name="image" accept="image/jpeg,image/png,image/webp" <?= $galeri ? '' : 'required' ?>>
        <?php if ($galeri): ?>
          <span class="hint">Gambar saat ini:</span>
          <img class="preview" src="<?= base_url($galeri['image']) ?>" alt="<?= esc($galeri['caption']) ?>">
        <?php endif; ?>
      </div>
      <div class="field">
        <label for="sort_order">Urutan</label>
        <input type="number" id="sort_order" name="sort_order" min="0" step="1" value="<?= esc(old('sort_order', $galeri['sort_order'] ?? 0)) ?>">
        <span class="hint">Angka kecil tampil lebih dulu.</span>
      </div>
      <div class="field">
        <label>Status</label>
        <label class="check" for="is_active" style="padding-top:8px">
          <input type="checkbox" id="is_active" name="is_active" value="1" <?= (int) old('is_active', $galeri['is_active'] ?? 1) === 1 ? 'checked' : '' ?>>
          Tampilkan di halaman utama
        </label>
      </div>
    </div>

    <div class="form-actions">
      <button class="btn btn-cyan" type="submit">Simpan</button>
      <a class="btn" href="<?= base_url('admin/galeri') ?>">Batal</a>
    </div>
  </form>
</div>
<?= $this->endSection() ?>
