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
  <title><?= esc($title ?? 'Admin') ?> — MELAJU ADV</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Space+Grotesk:wght@500;600;700&display=swap" rel="stylesheet">
  <style>
    :root{--bg:#080c0e;--panel:#101619;--panel2:#0d1316;--line:rgba(255,255,255,.11);--muted:#a6b1b5;--white:#f4f7f8;--cyan:#00c9ff;--danger:#ff6b6b;--ok:#43d98b}
    *{box-sizing:border-box}
    body{margin:0;min-height:100vh;background:var(--bg);color:var(--white);font-family:"DM Sans",ui-sans-serif,system-ui,sans-serif;line-height:1.5}
    a{color:inherit;text-decoration:none}
    .top{position:sticky;top:0;z-index:20;display:flex;align-items:center;gap:20px;flex-wrap:wrap;padding:14px 24px;border-bottom:1px solid var(--line);background:rgba(6,9,10,.96);backdrop-filter:blur(10px)}
    .brand{display:flex;align-items:center;gap:12px;flex:none}
    .brand img{width:42px;height:42px;object-fit:contain}
    .brand strong{font-family:"Space Grotesk",sans-serif;font-size:20px}
    .brand strong em{font-style:normal;color:var(--cyan)}
    .nav{display:flex;align-items:center;gap:6px;flex-wrap:wrap;margin-left:10px}
    .nav a{padding:9px 12px;font-size:12px;font-weight:600;color:#c5d0d3;border:1px solid transparent;border-radius:4px}
    .nav a:hover{color:var(--cyan)}
    .nav a.active{color:var(--cyan);border-color:rgba(0,201,255,.35);background:rgba(0,201,255,.08)}
    .top-actions{margin-left:auto;display:flex;align-items:center;gap:8px;flex-wrap:wrap}
    .btn{display:inline-flex;align-items:center;justify-content:center;gap:6px;min-height:40px;padding:0 16px;border:1px solid rgba(255,255,255,.24);background:transparent;color:var(--white);font:inherit;font-size:12px;font-weight:700;cursor:pointer;border-radius:4px;transition:border-color .2s,color .2s,background .2s}
    .btn:hover{border-color:var(--cyan);color:var(--cyan)}
    .btn-cyan{background:var(--cyan);border-color:var(--cyan);color:#021116}
    .btn-cyan:hover{background:#67ddff;color:#021116}
    .btn-danger{border-color:rgba(255,107,107,.45);color:#ffb3b3}
    .btn-danger:hover{border-color:var(--danger);color:var(--danger)}
    .btn-sm{min-height:32px;padding:0 11px;font-size:11px}
    .wrap{width:min(1120px,calc(100% - 40px));margin:34px auto 60px}
    .eyebrow{color:var(--cyan);font-size:10px;font-weight:800;letter-spacing:.16em;text-transform:uppercase}
    h1{font-family:"Space Grotesk",sans-serif;font-size:32px;margin:9px 0 6px;letter-spacing:-.03em}
    .sub{color:var(--muted);font-size:13px;margin:0}
    .page-head{display:flex;align-items:flex-end;justify-content:space-between;gap:16px;flex-wrap:wrap;margin-bottom:22px}
    .flash{margin-bottom:16px;padding:12px 15px;font-size:13px;border:1px solid transparent;border-radius:4px}
    .flash.ok{border-color:rgba(67,217,139,.45);background:rgba(67,217,139,.1);color:#c2f3d8}
    .flash.err{border-color:rgba(255,107,107,.45);background:rgba(255,107,107,.1);color:#ffd0d0}
    .cards{display:grid;grid-template-columns:repeat(auto-fit,minmax(230px,1fr));gap:14px}
    .stat{padding:24px;border:1px solid rgba(0,201,255,.24);background:linear-gradient(145deg,rgba(0,201,255,.08),var(--panel) 60%);position:relative;overflow:hidden}
    .stat:before{content:"";position:absolute;left:0;top:0;width:34px;height:2px;background:var(--cyan);box-shadow:0 0 14px var(--cyan)}
    .stat h2{font-family:"Space Grotesk",sans-serif;font-size:22px;margin:0 0 4px}
    .stat p{color:var(--muted);font-size:12px;margin:0 0 16px}
    .stat .big{font-family:"Space Grotesk",sans-serif;font-size:38px;font-weight:700;line-height:1;margin-bottom:4px}
    .stat .big small{font-size:13px;color:var(--muted);font-weight:500}
    .panel{margin-top:20px;border:1px solid var(--line);background:var(--panel2);overflow:hidden}
    .table-wrap{overflow-x:auto}
    table{width:100%;border-collapse:collapse;font-size:13px}
    th{text-align:left;padding:12px 14px;background:rgba(255,255,255,.035);color:#b9c6c9;font-size:10px;letter-spacing:.1em;text-transform:uppercase;white-space:nowrap;border-bottom:1px solid var(--line)}
    td{padding:12px 14px;border-bottom:1px solid rgba(255,255,255,.07);vertical-align:middle}
    tr:last-child td{border-bottom:0}
    td.actions{white-space:nowrap}
    td.actions form{display:inline}
    .thumb{width:74px;height:58px;object-fit:cover;border:1px solid var(--line);background:#0a0f11}
    .muted{color:var(--muted)}
    .small{font-size:11px}
    .badge{display:inline-block;padding:3px 8px;font-size:10px;font-weight:700;letter-spacing:.04em;border:1px solid var(--line);color:#b8c5c8;white-space:nowrap}
    .badge.ok{color:#bdf3d6;border-color:rgba(67,217,139,.45);background:rgba(67,217,139,.08)}
    .badge.off{color:#ffc7c7;border-color:rgba(255,107,107,.4);background:rgba(255,107,107,.07)}
    .badge.cyan{color:#b9f1ff;border-color:rgba(0,201,255,.45);background:rgba(0,201,255,.08)}
    .price-strong{font-weight:800;white-space:nowrap}
    .copy-action{display:grid;gap:6px;min-width:128px}
    .copy-feedback{min-height:1em}
    .copy-feedback.success{color:#bdf3d6}
    .copy-feedback.error{color:#ffc7c7}
    .order-list{display:grid;gap:14px}
    .order-submission{min-width:0;padding:20px;border:1px solid rgba(0,201,255,.2);background:linear-gradient(145deg,rgba(0,201,255,.035),var(--panel2) 55%)}
    .order-submission-head{display:flex;align-items:flex-start;justify-content:space-between;gap:18px;padding-bottom:16px;margin-bottom:16px;border-bottom:1px solid var(--line)}
    .order-customer h2{margin:6px 0;font-family:"Space Grotesk",sans-serif;font-size:20px;line-height:1.25}
    .order-contact{display:flex;flex-wrap:wrap;gap:6px 16px;color:#c5d0d3;font-size:12px}
    .order-contact span{overflow-wrap:anywhere}
    .order-details{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:10px}
    .order-detail{min-width:0;padding:11px 12px;border:1px solid rgba(255,255,255,.08);background:rgba(255,255,255,.025)}
    .order-detail-wide{grid-column:span 2}
    .order-detail>span{display:block;margin-bottom:5px;color:var(--muted);font-size:10px;font-weight:700;letter-spacing:.08em;text-transform:uppercase}
    .order-detail>strong{display:block;color:#e9eff0;font-size:13px;font-weight:600;line-height:1.5;overflow-wrap:anywhere}
    .table-wrap{max-width:100%;overflow-x:auto;overscroll-behavior-x:contain;-webkit-overflow-scrolling:touch}
    .table-wrap table{min-width:640px}
    .empty{padding:28px;text-align:center;color:var(--muted);font-size:13px}
    .form-card{max-width:760px;border:1px solid var(--line);background:var(--panel2);padding:24px}
    .grid{display:grid;grid-template-columns:1fr 1fr;gap:16px}
    .field{min-width:0;display:flex;flex-direction:column;gap:6px}
    .field.full{grid-column:1/-1}
    label{font-size:11px;font-weight:700;letter-spacing:.07em;text-transform:uppercase;color:#cbd6d9}
    input[type=text],input[type=number],input[type=url],textarea,select{width:100%;padding:11px 12px;background:rgba(0,0,0,.28);border:1px solid var(--line);color:var(--white);font:inherit;font-size:13px;outline:none;border-radius:3px}
    input[type=text]:focus,input[type=number]:focus,input[type=url]:focus,textarea:focus,select:focus{border-color:var(--cyan)}
    textarea{min-height:120px;resize:vertical}
    input[type=file]{max-width:100%;min-width:0;font:inherit;font-size:12px;color:#cbd6d9}
    .hint{color:var(--muted);font-size:11px}
    .check{display:flex;align-items:center;gap:9px;font-size:13px;color:#e2eaec;padding-top:22px}
    .check input{width:17px;height:17px;accent-color:var(--cyan)}
    .form-actions{display:flex;gap:10px;flex-wrap:wrap;margin-top:22px}
    .preview{max-width:260px;border:1px solid var(--line);display:block;margin-top:8px}
    .stars{color:var(--cyan);letter-spacing:2px;white-space:nowrap}
    .logbox{margin-top:14px;border:1px solid var(--line);background:#050809;padding:13px 15px;font-family:Consolas,Menlo,monospace;font-size:12px;line-height:1.55;color:#d6e0e2;white-space:pre-wrap;overflow-wrap:anywhere;max-height:320px;overflow-y:auto}
    .step{margin-top:16px;padding-top:16px;border-top:1px solid var(--line)}
    .step:first-child{margin-top:0;padding-top:0;border-top:0}
    .step-head{display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap}
    .step-head strong{font-size:13px}
    .info-grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:12px}
    .info-item{padding:16px;border:1px solid var(--line);background:rgba(255,255,255,.025)}
    .info-item small{display:block;color:var(--muted);font-size:10px;text-transform:uppercase;letter-spacing:.1em;margin-bottom:6px}
    .info-item strong{font-size:13px;overflow-wrap:anywhere}
    @media(max-width:860px){.info-grid{grid-template-columns:1fr}.cards{grid-template-columns:1fr}.grid{grid-template-columns:1fr}.order-details{grid-template-columns:repeat(2,minmax(0,1fr))}.top{padding:12px 16px}.nav{margin-left:0;order:3;width:100%}.nav a{display:inline-flex;align-items:center;min-height:44px}.top-actions{margin-left:auto}.top-actions .btn{min-height:42px}.wrap{width:calc(100% - 28px)}}
    @media(max-width:560px){.wrap{width:calc(100% - 24px)}.page-head{align-items:stretch}.page-head> .btn,.page-head>form .btn{min-height:44px}.btn-sm{min-height:40px}.form-card{padding:18px}.field input:not([type=checkbox]):not([type=radio]),.field select{min-height:44px}.form-actions .btn{min-height:44px}.order-submission{padding:15px}.order-submission-head{display:grid;gap:14px}.order-details{grid-template-columns:1fr}.order-detail-wide{grid-column:auto}.copy-action{min-width:0}.copy-action .btn{width:100%}}
  </style>
</head>
<body>
  <?php $currentPath = trim(uri_string(), '/'); ?>
  <header class="top">
    <a class="brand" href="<?= base_url('admin') ?>">
      <img src="<?= base_url('assets/img/logo.png') ?>" alt="Logo MELAJU ADV">
      <strong>MELAJU <em>ADV</em></strong>
    </a>
    <nav class="nav">
      <a class="<?= $currentPath === 'admin' ? 'active' : '' ?>" href="<?= base_url('admin') ?>">Dashboard</a>
      <a class="<?= str_starts_with($currentPath, 'admin/tarif') ? 'active' : '' ?>" href="<?= base_url('admin/tarif') ?>">Tarif</a>
      <a class="<?= str_starts_with($currentPath, 'admin/galeri') ? 'active' : '' ?>" href="<?= base_url('admin/galeri') ?>">Galeri</a>
      <a class="<?= str_starts_with($currentPath, 'admin/ulasan') ? 'active' : '' ?>" href="<?= base_url('admin/ulasan') ?>">Ulasan</a>
      <a class="<?= str_starts_with($currentPath, 'admin/pemesanan') ? 'active' : '' ?>" href="<?= base_url('admin/pemesanan') ?>">Pemesanan</a>
      <a class="<?= str_starts_with($currentPath, 'admin/artikel') ? 'active' : '' ?>" href="<?= base_url('admin/artikel') ?>">Artikel</a>
      <a class="<?= str_starts_with($currentPath, 'admin/update') ? 'active' : '' ?>" href="<?= base_url('admin/update') ?>">Update</a>
    </nav>
    <div class="top-actions">
      <a class="btn btn-sm" href="<?= base_url('/') ?>" target="_blank" rel="noopener">Lihat situs</a>
      <a class="btn btn-sm" href="<?= base_url('logout') ?>">Logout</a>
    </div>
  </header>

  <main class="wrap">
    <?php if (session()->getFlashdata('success')): ?>
      <div class="flash ok"><?= esc(session()->getFlashdata('success')) ?></div>
    <?php endif; ?>
    <?php if (session()->getFlashdata('error')): ?>
      <div class="flash err"><?= esc(session()->getFlashdata('error')) ?></div>
    <?php endif; ?>
    <?php $errors = session()->getFlashdata('errors'); ?>
    <?php if (is_array($errors) && $errors !== []): ?>
      <div class="flash err"><?= esc(implode(' ', $errors)) ?></div>
    <?php endif; ?>

    <?= $this->renderSection('content') ?>
  </main>
</body>
</html>
