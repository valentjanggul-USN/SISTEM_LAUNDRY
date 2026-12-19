<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($pageTitle ?? 'Laundry Manager') ?> | Laundry Manager</title>
    <link rel="stylesheet" href="<?= base_url('assets/css/app.css?v=20261212-printfix') ?>">
</head>
<body class="app-body">
<div class="app-shell">
    <aside class="sidebar" id="sidebar">
        <div class="brand-block">
            <div class="brand-mark">L</div>
            <div><strong>Laundry<span>Care</span></strong><small>ADMINISTRATOR</small></div>
        </div>
        <div class="sidebar-caption">MENU UTAMA</div>
        <nav class="side-nav">
            <a class="nav-link <?= service('uri')->getSegment(1) === 'dashboard' || service('uri')->getSegment(1) === '' ? 'active' : '' ?>" href="<?= site_url('dashboard') ?>"><span class="nav-icon">▦</span><span>Dashboard</span></a>
            <div class="sidebar-caption nav-section-title">MASTER DATA</div>
            <a class="nav-link <?= service('uri')->getSegment(2) === 'pelanggan' ? 'active' : '' ?>" href="<?= site_url('master/pelanggan') ?>"><span class="nav-icon">♙</span><span>Data Pelanggan</span></a>
            <a class="nav-link <?= service('uri')->getSegment(2) === 'barang' ? 'active' : '' ?>" href="<?= site_url('master/barang') ?>"><span class="nav-icon">♧</span><span>Data Barang</span></a>
            <a class="nav-link <?= service('uri')->getSegment(2) === 'layanan' ? 'active' : '' ?>" href="<?= site_url('master/layanan') ?>"><span class="nav-icon">✧</span><span>Data Layanan</span></a>
            <a class="nav-link <?= service('uri')->getSegment(2) === 'parfum' ? 'active' : '' ?>" href="<?= site_url('master/parfum') ?>"><span class="nav-icon">❋</span><span>Data Parfum</span></a>
            <div class="sidebar-caption nav-section-title">TRANSAKSI</div>
            <a class="nav-link <?= service('uri')->getSegment(1) === 'transaksi' && service('uri')->getSegment(2) === 'tambah' ? 'active' : '' ?>" href="<?= site_url('transaksi/tambah') ?>"><span class="nav-icon">＋</span><span>Transaksi Baru</span></a>
            <a class="nav-link <?= service('uri')->getSegment(1) === 'transaksi' && service('uri')->getSegment(2) !== 'tambah' ? 'active' : '' ?>" href="<?= site_url('transaksi') ?>"><span class="nav-icon">▤</span><span>Riwayat Transaksi</span></a>
            <a class="nav-link <?= service('uri')->getSegment(1) === 'laporan' ? 'active' : '' ?>" href="<?= site_url('laporan') ?>"><span class="nav-icon">▥</span><span>Laporan</span></a>
        </nav>
        <div class="sidebar-bottom">
            <div class="sidebar-note"><div class="note-icon">✦</div><strong>Kelola laundry lebih mudah</strong><p>Catat transaksi dan pantau pendapatan dalam satu tempat.</p></div>
            <div class="sidebar-user"><div class="avatar"><?= strtoupper(substr((string) session()->get('username'), 0, 1)) ?></div><div class="user-info"><strong><?= esc(session()->get('username')) ?></strong><small>Administrator</small></div><form action="<?= site_url('logout') ?>" method="post" class="logout-form"><?= csrf_field() ?><button class="icon-button" title="Keluar" aria-label="Keluar">↪</button></form></div>
        </div>
    </aside>
    <div class="main-column">
        <header class="topbar">
            <button class="menu-toggle" id="menuToggle" aria-label="Buka menu">☰</button>
            <div class="breadcrumb"><span>Workspace</span><b>/</b><strong><?= esc($pageTitle ?? 'Dashboard') ?></strong></div>
            <div class="topbar-right"><span class="today-label"><?= esc(date('d M Y')) ?></span><div class="top-avatar"><?= strtoupper(substr((string) session()->get('username'), 0, 1)) ?></div><div class="top-user"><strong><?= esc(session()->get('username')) ?></strong><small>Administrator</small></div></div>
        </header>
        <main class="content-area">
            <?php if (session()->getFlashdata('success')): ?><div class="alert alert-success"><span>✓</span><?= esc(session()->getFlashdata('success')) ?><button type="button" class="alert-close" onclick="this.parentElement.remove()">×</button></div><?php endif; ?>
            <?php if (session()->getFlashdata('error')): ?><div class="alert alert-error"><span>!</span><?= esc(session()->getFlashdata('error')) ?><button type="button" class="alert-close" onclick="this.parentElement.remove()">×</button></div><?php endif; ?>
            <?= $this->renderSection('content') ?>
        </main>
        <footer class="app-footer">© <?= date('Y') ?> LaundryCare · Sistem Informasi Laundry</footer>
    </div>
</div>
<script src="<?= base_url('assets/js/app.js') ?>"></script>
<?= $this->renderSection('scripts') ?>
</body>
</html>
