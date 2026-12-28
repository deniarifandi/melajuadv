<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>
<div class="page-head">
  <div>
    <div class="eyebrow">Halaman Utama · Tarif</div>
    <h1><?= esc($title) ?></h1>
    <p class="sub">Isi detail paket yang akan tampil di kartu tarif halaman utama.</p>
  </div>
  <a class="btn" href="<?= base_url('admin/tarif') ?>">&larr; Kembali</a>
</div>

<div class="form-card">
  <form method="post" action="<?= $paket ? base_url('admin/tarif/' . $paket['id']) : base_url('admin/tarif') ?>">
    <?= csrf_field() ?>
    <div class="grid">
      <div class="field">
        <label for="tag">Tag / Label</label>
        <input type="text" id="tag" name="tag" value="<?= esc(old('tag', $paket['tag'] ?? '')) ?>" placeholder="Weekday · 24 jam" required>
      </div>
      <div class="field">
        <label for="title">Nama Paket</label>
        <input type="text" id="title" name="title" value="<?= esc(old('title', $paket['title'] ?? '')) ?>" placeholder="Hari kerja" required>
      </div>
      <div class="field full">
        <label for="description">Deskripsi</label>
        <input type="text" id="description" name="description" value="<?= esc(old('description', $paket['description'] ?? '')) ?>" placeholder="Minggu 21.00 – Jumat 18.00 WIB">
      </div>
      <div class="field">
        <label for="price">Harga (angka)</label>
        <input type="number" id="price" name="price" min="0" step="1" value="<?= esc(old('price', $paket['price'] ?? 0)) ?>" placeholder="200000" required>
        <span class="hint">Ditampilkan otomatis sebagai Rp200.000.</span>
      </div>
      <div class="field">
        <label for="unit">Satuan (opsional)</label>
        <input type="text" id="unit" name="unit" value="<?= esc(old('unit', $paket['unit'] ?? '')) ?>" placeholder="/ 24 jam">
      </div>
      <div class="field">
        <label for="sort_order">Urutan</label>
        <input type="number" id="sort_order" name="sort_order" min="0" step="1" value="<?= esc(old('sort_order', $paket['sort_order'] ?? 0)) ?>">
        <span class="hint">Angka kecil tampil lebih dulu.</span>
      </div>
      <div class="field">
        <label>Status</label>
        <label class="check" for="is_active" style="padding-top:8px">
          <input type="checkbox" id="is_active" name="is_active" value="1" <?= (int) old('is_active', $paket['is_active'] ?? 1) === 1 ? 'checked' : '' ?>>
          Tampilkan di halaman utama
        </label>
        <label class="check" for="is_featured" style="padding-top:2px">
          <input type="checkbox" id="is_featured" name="is_featured" value="1" <?= (int) old('is_featured', $paket['is_featured'] ?? 0) === 1 ? 'checked' : '' ?>>
          Tandai sebagai paket unggulan
        </label>
      </div>
    </div>

    <div class="form-actions">
      <button class="btn btn-cyan" type="submit">Simpan</button>
      <a class="btn" href="<?= base_url('admin/tarif') ?>">Batal</a>
    </div>
  </form>
</div>
<?= $this->endSection() ?>
