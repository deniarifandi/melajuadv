<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>
<div class="page-head">
  <div>
    <div class="eyebrow">Halaman Utama · Galeri</div>
    <h1>Kelola Galeri Foto</h1>
    <p class="sub">Foto aktif tampil di carousel Galeri halaman utama, diurutkan berdasarkan urutan.</p>
  </div>
  <a class="btn btn-cyan" href="<?= base_url('admin/galeri/new') ?>">+ Tambah Foto</a>
</div>

<div class="panel">
  <div class="table-wrap">
    <table>
      <thead>
        <tr>
          <th>Urutan</th>
          <th>Foto</th>
          <th>Caption</th>
          <th>Link</th>
          <th>Status</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php if ($galeri === []): ?>
          <tr><td colspan="6" class="empty">Belum ada foto galeri.</td></tr>
        <?php endif; ?>
        <?php foreach ($galeri as $item): ?>
          <tr>
            <td><?= (int) $item['sort_order'] ?></td>
            <td><img class="thumb" src="<?= base_url($item['image']) ?>" alt="<?= esc($item['caption']) ?>"></td>
            <td><strong><?= esc($item['caption']) ?></strong></td>
            <td class="muted small" style="max-width:220px;overflow-wrap:anywhere"><?= esc($item['link_url'] ?? '') ?></td>
            <td>
              <?php if ((int) $item['is_active'] === 1): ?>
                <span class="badge ok">Aktif</span>
              <?php else: ?>
                <span class="badge off">Nonaktif</span>
              <?php endif; ?>
            </td>
            <td class="actions">
              <a class="btn btn-sm" href="<?= base_url('admin/galeri/' . $item['id'] . '/edit') ?>">Edit</a>
              <form method="post" action="<?= base_url('admin/galeri/' . $item['id'] . '/delete') ?>" onsubmit="return confirm('Hapus foto ini?')">
                <?= csrf_field() ?>
                <button class="btn btn-sm btn-danger" type="submit">Hapus</button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
<?= $this->endSection() ?>
