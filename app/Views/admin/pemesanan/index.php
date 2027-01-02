<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>
<div class="page-head">
  <div>
    <div class="eyebrow">Booking · Pemesanan</div>
    <h1>Formulir Pemesanan</h1>
    <p class="sub"><?= count($pemesanan) ?> pengajuan, diurutkan dari yang terbaru.</p>
  </div>
</div>

<div class="order-list">
  <?php if ($pemesanan === []): ?>
    <div class="panel empty">Belum ada formulir pemesanan yang masuk.</div>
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
    <article class="order-submission">
      <header class="order-submission-head">
        <div class="order-customer">
          <div class="eyebrow">Pemesanan masuk<?= $submittedAt !== false ? ' · ' . esc(date('d/m/Y H:i', $submittedAt)) : '' ?></div>
          <h2><?= esc($item['nama_lengkap']) ?></h2>
          <div class="order-contact">
            <span><?= esc($item['nomor_telepon']) ?></span>
            <span><?= esc($item['email']) ?></span>
          </div>
        </div>
        <div class="copy-action">
          <button class="btn btn-cyan js-copy-order" type="button" data-copy-message="<?= base64_encode($copyMessage) ?>">Salin pesan WA</button>
          <span class="copy-feedback muted small" role="status" aria-live="polite"></span>
        </div>
      </header>
      <div class="order-details" aria-label="Detail pemesanan">
        <div class="order-detail order-detail-wide">
          <span>Alamat</span>
          <strong><?= esc($item['alamat_lengkap']) ?></strong>
        </div>
        <div class="order-detail order-detail-wide">
          <span>Tujuan / destinasi</span>
          <strong><?= esc($item['tujuan_destinasi']) ?></strong>
        </div>
        <div class="order-detail">
          <span>Tanggal sewa</span>
          <strong><?= esc($item['tanggal']) ?></strong>
        </div>
        <div class="order-detail">
          <span>Pukul pengambilan</span>
          <strong><?= esc(substr($item['pukul_pengambilan'], 0, 5)) ?></strong>
        </div>
        <div class="order-detail">
          <span>Jaminan</span>
          <strong><?= esc($item['jaminan']) ?></strong>
        </div>
        <div class="order-detail">
          <span>Durasi sewa</span>
          <strong><?= esc($item['durasi_sewa']) ?></strong>
        </div>
        <div class="order-detail">
          <span>Jumlah unit</span>
          <strong><?= (int) $item['jumlah_unit'] ?> Unit</strong>
        </div>
        <div class="order-detail">
          <span>Persetujuan syarat</span>
          <?php if ((int) $item['syarat_disetujui'] === 1): ?>
            <strong><span class="badge ok">Setuju</span></strong>
          <?php else: ?>
            <strong><span class="badge off">Belum</span></strong>
          <?php endif; ?>
        </div>
      </div>
    </article>
  <?php endforeach; ?>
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
