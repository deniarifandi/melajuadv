<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="theme-color" content="#080c0e">
  <meta name="robots" content="noindex, follow">
  <link rel="icon" type="image/png" sizes="48x48" href="<?= base_url('favicon-48x48.png') ?>">
  <link rel="icon" type="image/png" sizes="96x96" href="<?= base_url('favicon-96x96.png') ?>">
  <link rel="icon" type="image/png" sizes="192x192" href="<?= base_url('favicon-192x192.png') ?>">
  <link rel="shortcut icon" href="<?= base_url('favicon.ico') ?>">
  <link rel="apple-touch-icon" sizes="180x180" href="<?= base_url('assets/img/apple-touch-icon.png') ?>">
  <title>Formulir Pemesanan — MELAJU ADV</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Space+Grotesk:wght@300;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= base_url('assets/css/app.css') . '?v=' . filemtime(FCPATH . 'assets/css/app.css') ?>">
  <style>
    body{min-height:100vh;background:radial-gradient(ellipse at 82% 0,rgba(0,201,255,.12),transparent 42%),var(--bg)}
    .order-page{padding:32px 0 64px}
    .order-shell{width:min(780px,calc(100% - 32px));margin:auto}
    .order-brand{display:inline-flex;align-items:center;gap:12px;margin:0 0 22px}
    .order-brand img{width:48px;height:48px;object-fit:contain}
    .order-brand strong{display:block;font-family:"Space Grotesk",sans-serif;font-size:20px;line-height:1.1}
    .order-brand em{color:var(--cyan);font-style:normal}
    .order-brand small{display:block;margin-top:4px;color:var(--muted);font-size:10px}
    .order-card{position:relative;padding:clamp(20px,4vw,36px);border:1px solid rgba(0,201,255,.25);background:linear-gradient(145deg,rgba(0,201,255,.055),#101619 50%,#0b1012);box-shadow:0 24px 70px rgba(0,0,0,.35)}
    .order-card:before{position:absolute;top:-1px;left:28px;width:76px;height:2px;background:var(--cyan);box-shadow:0 0 16px var(--cyan);content:""}
    .order-card h1{margin:8px 0;font:600 clamp(28px,5vw,40px)/1.08 "Space Grotesk",sans-serif;letter-spacing:-.035em;text-transform:none}
    .order-lead{max-width:65ch;margin:0 0 24px;color:#bdc9cc;font-size:14px}
    .order-alert{margin:0 0 20px;padding:13px 15px;border:1px solid;font-size:14px}
    .order-alert.success{border-color:rgba(107,226,255,.4);background:rgba(0,201,255,.08);color:#c8f4ff}
    .order-alert.error{border-color:rgba(255,99,99,.45);background:rgba(255,60,60,.1);color:#ffc9c9}
    .order-alert ul{margin:6px 0 0;padding-left:20px}
    .order-fields{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:16px}
    .order-field{min-width:0}
    .order-field.full{grid-column:1/-1}
    .order-field label,.order-field legend{display:block;margin:0 0 7px;color:#d4dfe2;font-size:12px;font-weight:800;letter-spacing:.07em}
    .order-field input:not([type=radio]):not([type=checkbox]),.order-field textarea{width:100%;min-height:46px;padding:11px 13px;border:1px solid var(--line);border-radius:0;background:rgba(0,0,0,.25);color:var(--white);font:inherit;font-size:15px}
    .order-field textarea{min-height:82px;resize:vertical}
    .order-field input:focus,.order-field textarea:focus{border-color:var(--cyan);outline:2px solid rgba(0,201,255,.18);outline-offset:1px}
    .order-hint{margin:5px 0 0;color:var(--muted);font-size:12px}
    fieldset.order-field{min-width:0;margin:0;padding:0;border:0}
    .choice-list{display:grid;gap:8px}
    .choice{display:flex;align-items:flex-start;gap:10px;padding:10px 12px;border:1px solid rgba(255,255,255,.1);background:rgba(255,255,255,.025);color:#e4ebed;font-size:14px;line-height:1.4;cursor:pointer}
    .choice input{flex:none;margin:2px 0 0;accent-color:var(--cyan)}
    .choice:has(input:checked){border-color:rgba(0,201,255,.55);background:rgba(0,201,255,.07)}
    .order-consent{margin:22px 0;padding:16px;border:1px solid rgba(255,255,255,.12);background:rgba(255,255,255,.025)}
    .order-consent p{margin:0 0 12px;color:#d5dfe2;font-size:13px;line-height:1.6}
    .order-consent a,.order-back{color:var(--cyan);text-decoration:underline;text-underline-offset:3px}
    .order-consent .choice{padding:0;border:0;background:transparent;font-weight:800}
    .order-actions{display:flex;flex-wrap:wrap;gap:12px;align-items:center}
    .order-actions .button{min-width:160px;cursor:pointer}
    .order-back{display:inline-block;margin-top:22px;font-size:12px}
    @media(max-width:600px){.order-page{padding:22px 0 42px}.order-fields{grid-template-columns:1fr;gap:14px}.order-field.full{grid-column:auto}.order-field input:not([type=radio]):not([type=checkbox]),.order-field textarea{font-size:16px}.order-actions{display:flex;gap:10px}.order-actions .button{width:auto;min-width:0;min-height:44px;padding:0 14px;font-size:12px}}
    @media(max-width:380px){.order-shell{width:calc(100% - 24px)}.order-card{padding:18px}.order-consent{padding:13px}.order-field label,.order-field legend{letter-spacing:.04em}}
  </style>
</head>
<body>
  <?php
    $success = session()->getFlashdata('success');
    $error = session()->getFlashdata('error');
    $errors = session()->getFlashdata('errors') ?? [];
  ?>
  <main class="order-page">
    <div class="order-shell">
      <a class="order-brand" href="<?= base_url('/') ?>">
        <img src="<?= base_url('assets/img/logo.png') ?>" width="48" height="48" alt="Logo MELAJU ADV">
        <span><strong>MELAJU <em>ADV</em></strong><small>Rental Trail Bromo</small></span>
      </a>
      <section class="order-card" aria-labelledby="orderTitle">
        <div class="eyebrow">MELAJU ADV</div>
        <h1 id="orderTitle">Formulir Booking</h1>
        <p class="order-lead">Pastikan seluruh kolom terisi lengkap dan benar. Data yang tidak sesuai identitas dapat menghambat proses verifikasi booking.</p>

        <?php if ($success): ?>
          <div class="order-alert success" role="status"><?= esc($success) ?></div>
        <?php endif; ?>
        <?php if ($error): ?>
          <div class="order-alert error" role="alert"><?= esc($error) ?></div>
        <?php endif; ?>
        <?php if (is_array($errors) && $errors !== []): ?>
          <div class="order-alert error" role="alert">
            <strong>Periksa kembali formulir:</strong>
            <ul>
              <?php foreach ($errors as $message): ?>
                <li><?= esc($message) ?></li>
              <?php endforeach; ?>
            </ul>
          </div>
        <?php endif; ?>

        <form action="<?= base_url('pemesanan') ?>" method="post">
          <?= csrf_field() ?>
          <div class="order-fields">
            <div class="order-field full">
              <label for="nama_lengkap">NAMA LENGKAP *</label>
              <input id="nama_lengkap" name="nama_lengkap" type="text" maxlength="200" autocomplete="name" value="<?= esc(old('nama_lengkap')) ?>" required>
            </div>
            <div class="order-field full">
              <label for="alamat_lengkap">ALAMAT LENGKAP *</label>
              <input id="alamat_lengkap" name="alamat_lengkap" type="text" autocomplete="street-address" value="<?= esc(old('alamat_lengkap')) ?>" required>
            </div>
            <div class="order-field">
              <label for="nomor_telepon">NOMOR TELEPON *</label>
              <input id="nomor_telepon" name="nomor_telepon" type="tel" maxlength="40" autocomplete="tel" value="<?= esc(old('nomor_telepon')) ?>" required>
            </div>
            <div class="order-field">
              <label for="email">EMAIL *</label>
              <input id="email" name="email" type="email" maxlength="254" autocomplete="email" value="<?= esc(old('email')) ?>" required>
            </div>
            <div class="order-field">
              <label for="tanggal">TANGGAL *</label>
              <input id="tanggal" name="tanggal" type="date" value="<?= esc(old('tanggal')) ?>" required>
            </div>
            <div class="order-field">
              <label for="pukul_pengambilan">PUKUL PENGAMBILAN *</label>
              <input id="pukul_pengambilan" name="pukul_pengambilan" type="time" step="60" value="<?= esc(old('pukul_pengambilan')) ?>" required>
              <p class="order-hint">Contoh: 23.00</p>
            </div>
            <div class="order-field full">
              <label for="tujuan_destinasi">TUJUAN / DESTINASI *</label>
              <input id="tujuan_destinasi" name="tujuan_destinasi" type="text" maxlength="255" value="<?= esc(old('tujuan_destinasi')) ?>" required>
            </div>
            <fieldset class="order-field full">
              <legend>JAMINAN * <span class="order-hint">Pilih salah satu.</span></legend>
              <div class="choice-list">
                <?php foreach ($jaminanOptions as $option): ?>
                  <label class="choice">
                    <input type="radio" name="jaminan" value="<?= esc($option, 'attr') ?>" <?= old('jaminan') === $option ? 'checked' : '' ?> required>
                    <span><?= esc($option) ?></span>
                  </label>
                <?php endforeach; ?>
              </div>
            </fieldset>
            <fieldset class="order-field full">
              <legend>DURASI SEWA *</legend>
              <div class="choice-list">
                <?php foreach ($durasiOptions as $option): ?>
                  <label class="choice">
                    <input type="radio" name="durasi_sewa" value="<?= esc($option, 'attr') ?>" <?= old('durasi_sewa') === $option ? 'checked' : '' ?> required>
                    <span><?= esc($option) ?></span>
                  </label>
                <?php endforeach; ?>
              </div>
            </fieldset>
            <fieldset class="order-field full">
              <legend>JUMLAH UNIT *</legend>
              <div class="choice-list">
                <?php foreach ($jumlahUnitOptions as $option): ?>
                  <label class="choice">
                    <input type="radio" name="jumlah_unit" value="<?= esc($option, 'attr') ?>" <?= old('jumlah_unit') === $option ? 'checked' : '' ?> required>
                    <span><?= esc($option) ?></span>
                  </label>
                <?php endforeach; ?>
              </div>
            </fieldset>
          </div>
          <div class="order-consent">
            <p>Dengan pengisian formulir ini Anda dinyatakan: <strong>MENYETUJUI SYARAT &amp; KETENTUAN YANG BERLAKU</strong>. Ketersediaan dan status booking akan dikonfirmasi oleh tim.</p>
            <p><a href="<?= base_url('/#ketentuan') ?>">Baca syarat dan ketentuan</a></p>
            <label class="choice">
              <input type="checkbox" name="setuju_syarat" value="SETUJU" <?= old('setuju_syarat') === 'SETUJU' ? 'checked' : '' ?> required>
              <span>SETUJU</span>
            </label>
          </div>
          <div class="order-actions">
            <button class="button button-cyan" type="submit">Kirim</button>
            <a class="button button-outline" href="<?= base_url('/') ?>">Kembali ke beranda</a>
          </div>
        </form>
      </section>
      <a class="order-back" href="<?= base_url('/') ?>">&larr; Kembali ke MELAJU ADV</a>
    </div>
  </main>
</body>
</html>
