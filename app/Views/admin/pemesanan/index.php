<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>
<div class="page-head">
  <div>
    <div class="eyebrow">Booking · Pemesanan</div>
    <h1>Formulir Pemesanan</h1>
    <p class="sub"><?= count($pemesanan) ?> pengajuan, diurutkan dari yang terbaru.</p>
  </div>
</div>

<div class="panel">
  <div class="table-wrap">
    <table>
      <thead>
        <tr>
          <th>Waktu Masuk</th>
          <th>Pemesan &amp; Kontak</th>
          <th>Alamat</th>
          <th>Tanggal Sewa</th>
          <th>Tujuan</th>
          <th>Jaminan</th>
          <th>Durasi</th>
          <th>Unit</th>
          <th>Persetujuan</th>
        </tr>
      </thead>
      <tbody>
        <?php if ($pemesanan === []): ?>
          <tr><td colspan="9" class="empty">Belum ada formulir pemesanan yang masuk.</td></tr>
        <?php endif; ?>
        <?php foreach ($pemesanan as $item): ?>
          <?php $submittedAt = ! empty($item['created_at']) ? strtotime($item['created_at']) : false; ?>
          <tr>
            <td class="muted small" style="white-space:nowrap">
              <?= $submittedAt !== false ? esc(date('d/m/Y H:i', $submittedAt)) : '—' ?>
            </td>
            <td>
              <strong><?= esc($item['nama_lengkap']) ?></strong>
              <div class="muted small"><?= esc($item['nomor_telepon']) ?></div>
              <div class="muted small"><?= esc($item['email']) ?></div>
            </td>
            <td style="min-width:220px"><?= esc($item['alamat_lengkap']) ?></td>
            <td style="white-space:nowrap">
              <strong><?= esc($item['tanggal']) ?></strong>
              <div class="muted small"><?= esc(substr($item['pukul_pengambilan'], 0, 5)) ?></div>
            </td>
            <td><?= esc($item['tujuan_destinasi']) ?></td>
            <td><?= esc($item['jaminan']) ?></td>
            <td><?= esc($item['durasi_sewa']) ?></td>
            <td style="white-space:nowrap"><?= (int) $item['jumlah_unit'] ?> Unit</td>
            <td>
              <?php if ((int) $item['syarat_disetujui'] === 1): ?>
                <span class="badge ok">Setuju</span>
              <?php else: ?>
                <span class="badge off">Belum</span>
              <?php endif; ?>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
<?= $this->endSection() ?>
