<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>
<div class="page-head">
  <div>
    <div class="eyebrow">Halaman Utama · Ulasan</div>
    <h1>Kelola Ulasan Customer</h1>
    <p class="sub">Ulasan aktif tampil di carousel Ulasan halaman utama (2 ulasan per halaman).</p>
  </div>
  <a class="btn btn-cyan" href="<?= base_url('admin/ulasan/new') ?>">+ Tambah Ulasan</a>
</div>

<div class="panel">
  <div class="table-wrap">
    <table>
      <thead>
        <tr>
          <th>Urutan</th>
          <th>Nama</th>
          <th>Ulasan</th>
          <th>Rating</th>
          <th>Status</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php if ($ulasan === []): ?>
          <tr><td colspan="6" class="empty">Belum ada ulasan.</td></tr>
        <?php endif; ?>
        <?php foreach ($ulasan as $item): ?>
          <tr>
            <td><?= (int) $item['sort_order'] ?></td>
            <td><strong><?= esc($item['name']) ?></strong></td>
            <td class="muted" style="max-width:340px"><?= esc(mb_strimwidth($item['text'], 0, 110, '…')) ?></td>
            <td><span class="stars"><?= str_repeat('★', (int) $item['rating']) ?><span class="muted"><?= str_repeat('★', 5 - (int) $item['rating']) ?></span></span></td>
            <td>
              <?php if ((int) $item['is_active'] === 1): ?>
                <span class="badge ok">Aktif</span>
              <?php else: ?>
                <span class="badge off">Nonaktif</span>
              <?php endif; ?>
            </td>
            <td class="actions">
              <a class="btn btn-sm" href="<?= base_url('admin/ulasan/' . $item['id'] . '/edit') ?>">Edit</a>
              <form method="post" action="<?= base_url('admin/ulasan/' . $item['id'] . '/delete') ?>" onsubmit="return confirm('Hapus ulasan ini?')">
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
