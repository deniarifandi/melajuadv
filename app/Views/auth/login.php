<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="theme-color" content="#080c0e">
  <link rel="icon" type="image/png" sizes="48x48" href="<?= base_url('favicon-48x48.png') ?>">
  <link rel="icon" type="image/png" sizes="96x96" href="<?= base_url('favicon-96x96.png') ?>">
  <link rel="icon" type="image/png" sizes="192x192" href="<?= base_url('favicon-192x192.png') ?>">
  <link rel="shortcut icon" href="<?= base_url('favicon.ico') ?>">
  <link rel="apple-touch-icon" sizes="180x180" href="<?= base_url('assets/img/apple-touch-icon.png') ?>">
  <title>Login Admin — MELAJU ADV</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Space+Grotesk:wght@500;600;700&display=swap" rel="stylesheet">
  <style>
    :root{--bg:#080c0e;--panel:#101619;--line:rgba(255,255,255,.11);--muted:#a6b1b5;--white:#f4f7f8;--cyan:#00c9ff}
    *{box-sizing:border-box}
    body{margin:0;min-height:100vh;display:grid;place-items:center;padding:24px;background:radial-gradient(ellipse at 80% 10%,rgba(0,201,255,.12),transparent 45%),var(--bg);color:var(--white);font-family:"DM Sans",ui-sans-serif,system-ui,sans-serif}
    a{color:inherit;text-decoration:none}
    .card{width:min(100%,420px);padding:30px;background:linear-gradient(145deg,rgba(0,201,255,.07),var(--panel) 55%);border:1px solid rgba(0,201,255,.28);box-shadow:0 28px 80px rgba(0,0,0,.45);position:relative}
    .card:before{content:"";position:absolute;left:26px;top:-1px;width:70px;height:2px;background:var(--cyan);box-shadow:0 0 16px var(--cyan)}
    .brand{display:flex;align-items:center;gap:12px;margin-bottom:22px}
    .brand img{width:46px;height:46px;object-fit:contain}
    .brand strong{font-family:"Space Grotesk",sans-serif;font-size:22px;letter-spacing:.01em}
    .brand strong em{font-style:normal;color:var(--cyan)}
    h1{font-family:"Space Grotesk",sans-serif;font-size:26px;margin:0 0 6px;letter-spacing:-.02em}
    p.lead{margin:0 0 22px;color:var(--muted);font-size:13px}
    label{display:block;font-size:11px;font-weight:700;letter-spacing:.08em;text-transform:uppercase;color:#cfdadd;margin:0 0 6px}
    .field{margin-bottom:15px}
    input{width:100%;min-height:46px;padding:0 13px;background:rgba(0,0,0,.28);border:1px solid var(--line);color:var(--white);font:inherit;font-size:14px;outline:none;transition:border-color .2s}
    input:focus{border-color:var(--cyan)}
    .alert{margin:0 0 16px;padding:11px 13px;font-size:12px;border:1px solid rgba(255,99,99,.45);background:rgba(255,60,60,.1);color:#ffc9c9}
    .btn{width:100%;min-height:46px;display:inline-flex;align-items:center;justify-content:center;gap:8px;border:0;background:var(--cyan);color:#021116;font:inherit;font-weight:800;font-size:13px;cursor:pointer;transition:background .2s,transform .2s}
    .btn:hover{background:#67ddff;transform:translateY(-1px)}
    .back{display:inline-block;margin-top:18px;font-size:12px;color:var(--muted)}
    .back:hover{color:var(--cyan)}
    @media(max-width:380px){body{padding:16px}.card{padding:22px}.brand{gap:9px;margin-bottom:18px}.brand img{width:42px;height:42px}.brand strong{font-size:20px}h1{font-size:clamp(22px,7vw,26px)}.btn{min-height:48px}}
  </style>
</head>
<body>
  <main class="card">
    <div class="brand">
      <img src="<?= base_url('assets/img/logo.png') ?>" alt="Logo MELAJU ADV">
      <strong>MELAJU <em>ADV</em></strong>
    </div>
    <h1>Login KHUSUS ADMIN</h1>
    <p class="lead">Masuk untuk mengelola situs MELAJU ADV.</p>

    <?php if (session()->getFlashdata('error')): ?>
      <div class="alert"><?= esc(session()->getFlashdata('error')) ?></div>
    <?php endif; ?>

    <?php $errors = session()->getFlashdata('errors'); ?>
    <?php if (is_array($errors) && $errors !== []): ?>
      <div class="alert"><?= esc(implode(' ', $errors)) ?></div>
    <?php endif; ?>

    <form action="<?= base_url('login') ?>" method="post" autocomplete="off">
      <?= csrf_field() ?>
      <div class="field">
        <label for="username">Username</label>
        <input type="text" id="username" name="username" value="<?= esc(old('username')) ?>" required autofocus>
      </div>
      <div class="field">
        <label for="password">Password</label>
        <input type="password" id="password" name="password" required>
      </div>
      <button class="btn" type="submit">Masuk</button>
    </form>

    <a class="back" href="<?= base_url('/') ?>">&larr; Kembali ke beranda</a>
  </main>
</body>
</html>
