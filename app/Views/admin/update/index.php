<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>
<div class="page-head">
  <div>
    <div class="eyebrow">Admin · Update Aplikasi</div>
    <h1>Pull &amp; Migrate</h1>
    <p class="sub">Ambil kode terbaru dari Git (<code>git pull --ff-only</code>) lalu jalankan migrasi database (<code>php spark migrate</code>).</p>
  </div>
  <form method="post" action="<?= base_url('admin/update/run') ?>" onsubmit="return confirm('Jalankan git pull dan migrate sekarang?')">
    <?= csrf_field() ?>
    <button class="btn btn-cyan" type="submit">Pull &amp; Migrate</button>
  </form>
</div>

<?php $result = session()->getFlashdata('update_result'); ?>
<?php if (is_array($result)): ?>
  <div class="panel" style="padding:22px;margin-bottom:20px">
    <div class="step-head" style="margin-bottom:14px">
      <div>
        <div class="eyebrow">Hasil Update</div>
        <strong style="font-size:16px;display:block;margin-top:6px">
          <?= ! empty($result['success']) ? 'Update berhasil dijalankan.' : 'Update gagal atau belum selesai.' ?>
        </strong>
        <span class="sub">Waktu: <?= esc($result['time'] ?? '') ?></span>
      </div>
      <?php if (! empty($result['success'])): ?>
        <span class="badge ok">Berhasil</span>
      <?php else: ?>
        <span class="badge off">Perlu Dicek</span>
      <?php endif; ?>
    </div>

    <?php foreach (($result['steps'] ?? []) as $step): ?>
      <div class="step">
        <div class="step-head">
          <strong><?= esc($step['label']) ?> <span class="muted small" style="font-weight:400">— <?= esc($step['command']) ?></span></strong>
          <?php if ($step['exit_code'] === 0): ?>
            <span class="badge ok">Exit 0 · Sukses</span>
          <?php elseif ($step['exit_code'] === null): ?>
            <span class="badge off">Dilewati</span>
          <?php else: ?>
            <span class="badge off">Exit <?= (int) $step['exit_code'] ?> · Gagal</span>
          <?php endif; ?>
        </div>
        <div class="logbox"><?= esc($step['output'] !== '' ? $step['output'] : '(tidak ada output)') ?></div>
      </div>
    <?php endforeach; ?>
  </div>
<?php endif; ?>

<div class="panel" style="padding:22px;margin-bottom:20px">
  <div class="eyebrow" style="margin-bottom:12px">Status Repository</div>
  <div class="info-grid">
    <div class="info-item">
      <small>Branch</small>
      <strong><?= esc($branch !== '' ? $branch : '—') ?></strong>
    </div>
    <div class="info-item">
      <small>Commit Terakhir</small>
      <strong>
        <?php if ($commit !== ''): ?>
          <?php $parts = explode('|', $commit, 3); ?>
          <code><?= esc($parts[0] ?? '') ?></code> — <?= esc($parts[1] ?? '') ?>
          <span class="muted small" style="display:block;margin-top:4px"><?= esc($parts[2] ?? '') ?></span>
        <?php else: ?>
          Belum ada commit
        <?php endif; ?>
      </strong>
    </div>
    <div class="info-item">
      <small>Perubahan Lokal</small>
      <strong>
        <?php if (trim($status) === ''): ?>
          Bersih
        <?php else: ?>
          Ada <?= count(array_filter(preg_split('/\r\n|\r|\n/', trim($status)))) ?> file berubah
        <?php endif; ?>
      </strong>
    </div>
  </div>
</div>

<div class="panel" style="padding:22px">
  <div class="eyebrow" style="margin-bottom:10px">Cara Kerja</div>
  <ol class="sub" style="margin:0;padding-left:20px;line-height:1.9">
    <li>Menjalankan <code>git pull --ff-only</code> di folder project.</li>
    <li>Jika pull berhasil, menjalankan <code>php spark migrate</code> untuk migration baru.</li>
    <li>Jika pull gagal (misalnya ada konflik lokal / koneksi), migrasi dilewati dan output error ditampilkan di atas.</li>
  </ol>
  <p class="sub" style="margin-top:14px">Path Git dapat diatur lewat <code>GIT_BINARY</code> di file <code>.env</code> bila perintah <code>git</code> tidak terbaca oleh server.</p>
</div>
<?= $this->endSection() ?>
