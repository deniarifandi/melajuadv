<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>
<div class="page-head">
  <div>
    <div class="eyebrow">Halaman Utama · Ulasan</div>
    <h1><?= esc($title) ?></h1>
    <p class="sub">Isi nama customer, teks ulasan, dan rating bintang.</p>
  </div>
  <a class="btn" href="<?= base_url('admin/ulasan') ?>">&larr; Kembali</a>
</div>

<div class="form-card">
  <form method="post" action="<?= $ulasan ? base_url('admin/ulasan/' . $ulasan['id']) : base_url('admin/ulasan') ?>">
    <?= csrf_field() ?>
    <div class="grid">
      <div class="field">
        <label for="name">Nama Customer</label>
        <input type="text" id="name" name="name" value="<?= esc(old('name', $ulasan['name'] ?? '')) ?>" placeholder="Nama customer" required>
      </div>
      <div class="field">
        <label for="rating">Rating</label>
        <select id="rating" name="rating">
          <?php $rating = (int) old('rating', $ulasan['rating'] ?? 5); ?>
          <?php for ($i = 1; $i <= 5; $i++): ?>
            <option value="<?= $i ?>" <?= $rating === $i ? 'selected' : '' ?>><?= $i ?> Bintang</option>
          <?php endfor; ?>
        </select>
      </div>
      <div class="field full">
        <label for="text">Teks Ulasan</label>
        <textarea id="text" name="text" required placeholder="Tulis kutipan ulasan customer..."><?= esc(old('text', $ulasan['text'] ?? '')) ?></textarea>
      </div>
      <div class="field">
        <label for="sort_order">Urutan</label>
        <input type="number" id="sort_order" name="sort_order" min="0" step="1" value="<?= esc(old('sort_order', $ulasan['sort_order'] ?? 0)) ?>">
        <span class="hint">Angka kecil tampil lebih dulu.</span>
      </div>
      <div class="field">
        <label>Status</label>
        <label class="check" for="is_active" style="padding-top:8px">
          <input type="checkbox" id="is_active" name="is_active" value="1" <?= (int) old('is_active', $ulasan['is_active'] ?? 1) === 1 ? 'checked' : '' ?>>
          Tampilkan di halaman utama
        </label>
      </div>
    </div>

    <div class="form-actions">
      <button class="btn btn-cyan" type="submit">Simpan</button>
      <a class="btn" href="<?= base_url('admin/ulasan') ?>">Batal</a>
    </div>
  </form>
</div>
<?= $this->endSection() ?>
