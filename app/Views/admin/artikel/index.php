<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>
<div class="page-head">
  <div>
    <div class="eyebrow">Konten · Artikel</div>
    <h1>Kelola Artikel</h1>
    <p class="sub">Tulis artikel, panduan, dan tips yang tampil di halaman <code>/artikel</code>.</p>
  </div>
  <a class="btn btn-cyan" href="<?= base_url('admin/artikel/new') ?>">+ Tulis Artikel</a>
</div>

<div class="panel">
  <div class="table-wrap">
    <table>
      <thead>
        <tr>
          <th>Gambar</th>
          <th>Judul</th>
          <th>Tanggal Publikasi</th>
          <th>Status</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php if ($artikel === []): ?>
          <tr><td colspan="5" class="empty">Belum ada artikel. Klik "Tulis Artikel" untuk membuat yang pertama.</td></tr>
        <?php endif; ?>
        <?php foreach ($artikel as $item): ?>
          <tr>
            <td>
              <?php if (! empty($item['image'])): ?>
                <img class="thumb" src="<?= base_url($item['image']) ?>" alt="<?= esc($item['title']) ?>">
              <?php else: ?>
                <div class="thumb" style="display:grid;place-items:center;font-size:10px;color:#7c8a8e">Tanpa gambar</div>
              <?php endif; ?>
            </td>
            <td>
              <strong><?= esc($item['title']) ?></strong>
              <div class="muted small" style="margin-top:4px">/artikel/<?= esc($item['slug']) ?></div>
            </td>
            <td class="muted small"><?= $item['published_at'] ? esc(date('d/m/Y H:i', strtotime($item['published_at']))) : '—' ?></td>
            <td>
              <?php if ((int) $item['is_published'] === 1): ?>
                <span class="badge ok">Terbit</span>
              <?php else: ?>
                <span class="badge off">Draf</span>
              <?php endif; ?>
            </td>
            <td class="actions">
              <?php if ((int) $item['is_published'] === 1): ?>
                <a class="btn btn-sm" href="<?= base_url('artikel/' . $item['slug']) ?>" target="_blank" rel="noopener">Lihat</a>
              <?php endif; ?>
              <a class="btn btn-sm" href="<?= base_url('admin/artikel/' . $item['id'] . '/edit') ?>">Edit</a>
              <form method="post" action="<?= base_url('admin/artikel/' . $item['id'] . '/delete') ?>" onsubmit="return confirm('Hapus artikel ini?')">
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
