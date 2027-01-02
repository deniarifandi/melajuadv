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
          <th>Konfirmasi WA</th>
        </tr>
      </thead>
      <tbody>
        <?php if ($pemesanan === []): ?>
          <tr><td colspan="10" class="empty">Belum ada formulir pemesanan yang masuk.</td></tr>
        <?php endif; ?>
        <?php foreach ($pemesanan as $item): ?>
          <?php $submittedAt = ! empty($item['created_at']) ? strtotime($item['created_at']) : false; ?>
          <?php $copyMessage = implode("\n", [
              'Halo ' . $item['nama_lengkap'] . ', kami dari MELAJU ADV. Kami menerima formulir pemesanan Anda dengan detail berikut:',
              '',
              'Tanggal sewa: ' . $item['tanggal'],
              'Pukul pengambilan: ' . substr($item['pukul_pengambilan'], 0, 5),
              'Tujuan: ' . $item['tujuan_destinasi'],
              'Durasi: ' . $item['durasi_sewa'],
              'Jumlah unit: ' . $item['jumlah_unit'] . ' unit',
              'Jaminan: ' . $item['jaminan'],
              '',
              'Mohon konfirmasi apakah data tersebut sudah benar. Ketersediaan unit akan kami informasikan setelah pengecekan. Terima kasih.',
          ]); ?>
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
            <td>
              <div class="copy-action">
                <button class="btn btn-cyan btn-sm js-copy-order" type="button" data-copy-message="<?= base64_encode($copyMessage) ?>">Salin pesan</button>
                <span class="copy-feedback muted small" role="status" aria-live="polite"></span>
              </div>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
<script>
  document.querySelectorAll('.js-copy-order').forEach((button) => {
    button.addEventListener('click', async () => {
      const feedback = button.nextElementSibling;
      button.disabled = true;
      feedback.textContent = '';
      feedback.classList.remove('success', 'error');

      try {
        const bytes = Uint8Array.from(atob(button.dataset.copyMessage), (character) => character.charCodeAt(0));
        const message = new TextDecoder().decode(bytes);
        await navigator.clipboard.writeText(message);
        feedback.textContent = 'Pesan berhasil disalin.';
        feedback.classList.add('success');
      } catch (error) {
        feedback.textContent = 'Gagal menyalin. Izinkan akses clipboard lalu coba lagi.';
        feedback.classList.add('error');
      } finally {
        button.disabled = false;
      }
    });
  });
</script>
<?= $this->endSection() ?>
