<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>
<div class="page-head">
  <div>
    <div class="eyebrow">Halaman Utama · Tarif</div>
    <h1>Kelola Paket Tarif</h1>
    <p class="sub">Paket aktif tampil di bagian Tarif pada halaman utama, diurutkan berdasarkan urutan.</p>
  </div>
  <a class="btn btn-cyan" href="<?= base_url('admin/tarif/new') ?>">+ Tambah Paket</a>
</div>

<div class="panel">
  <div class="table-wrap">
    <table>
      <thead>
        <tr>
          <th>Urutan</th>
          <th>Paket</th>
          <th>Deskripsi</th>
          <th>Harga</th>
          <th>Status</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php if ($paket === []): ?>
          <tr><td colspan="6" class="empty">Belum ada paket tarif.</td></tr>
        <?php endif; ?>
        <?php foreach ($paket as $item): ?>
          <tr>
            <td><?= (int) $item['sort_order'] ?></td>
            <td>
              <div class="badge cyan"><?= esc($item['tag']) ?></div>
              <div style="margin-top:6px;font-weight:700"><?= esc($item['title']) ?></div>
              <?php if ((int) $item['is_featured'] === 1): ?>
                <span class="badge ok" style="margin-top:5px">Unggulan</span>
              <?php endif; ?>
            </td>
            <td class="muted"><?= esc($item['description'] ?? '') ?></td>
            <td class="price-strong">Rp<?= number_format((int) $item['price'], 0, ',', '.') ?><?php if (! empty($item['unit'])): ?> <span class="muted small"><?= esc($item['unit']) ?></span><?php endif; ?></td>
            <td>
              <?php if ((int) $item['is_active'] === 1): ?>
                <span class="badge ok">Aktif</span>
              <?php else: ?>
                <span class="badge off">Nonaktif</span>
              <?php endif; ?>
            </td>
            <td class="actions">
              <a class="btn btn-sm" href="<?= base_url('admin/tarif/' . $item['id'] . '/edit') ?>">Edit</a>
              <form method="post" action="<?= base_url('admin/tarif/' . $item['id'] . '/delete') ?>" onsubmit="return confirm('Hapus paket ini?')">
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
