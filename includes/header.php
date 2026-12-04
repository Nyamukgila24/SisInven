<?php
$base = urlDasar();
$halamanAktif = basename($_SERVER['SCRIPT_NAME']);
$folderAktif = basename(dirname($_SERVER['SCRIPT_NAME']));
$flash = ambilFlash();
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= amankan($judulHalaman ?? 'SisInven') ?> - SisInven</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<link rel="stylesheet" href="<?= $base ?>/assets/css/style.css">
</head>
<body>

<?php if ($flash): ?>
<div class="toast-container position-fixed top-0 end-0 p-3" style="z-index: 1080; margin-top: 60px;">
    <div class="toast shadow-lg border-0" role="alert" aria-live="assertive" aria-atomic="true" data-bs-delay="4000" data-bs-autohide="true">
        <div class="toast-header border-bottom-0 pb-0">
            <?php if ($flash['tipe'] === 'sukses'): ?>
                <i class="bi bi-check-circle-fill text-success me-2 fs-5"></i>
                <strong class="me-auto text-dark">Berhasil</strong>
            <?php else: ?>
                <i class="bi bi-exclamation-triangle-fill text-danger me-2 fs-5"></i>
                <strong class="me-auto text-dark">Gagal</strong>
            <?php endif; ?>
            <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button>
        </div>
        <div class="toast-body pt-1 text-dark">
            <?= amankan($flash['pesan']) ?>
        </div>
    </div>
</div>
<?php endif; ?>

<nav class="navbar navbar-expand-lg navbar-dark app-navbar sticky-top">
  <div class="container-fluid">
    <a class="navbar-brand fw-semibold" href="<?= $base ?>/index.php">
      <i class="bi bi-box-seam-fill me-1"></i> SisInven
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navMenu">
      <ul class="navbar-nav me-auto">
        <li class="nav-item">
          <a class="nav-link <?= $halamanAktif === 'index.php' && $folderAktif !== 'laporan' && $folderAktif !== 'master' && $folderAktif !== 'barang' && $folderAktif !== 'user' ? 'active' : '' ?>" href="<?= $base ?>/index.php">
            <i class="bi bi-speedometer2"></i> Dasbor
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?= $folderAktif === 'barang' ? 'active' : '' ?>" href="<?= $base ?>/barang/index.php">
            <i class="bi bi-boxes"></i> Data Barang
          </a>
        </li>
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle <?= $folderAktif === 'master' ? 'active' : '' ?>" href="#" data-bs-toggle="dropdown">
            <i class="bi bi-diagram-3"></i> Data Master
          </a>
          <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="<?= $base ?>/master/kategori.php">Kategori</a></li>
            <li><a class="dropdown-item" href="<?= $base ?>/master/subkategori.php">Subkategori</a></li>
            <li><a class="dropdown-item" href="<?= $base ?>/master/merek.php">Merek</a></li>
            <li><a class="dropdown-item" href="<?= $base ?>/master/lokasi.php">Lokasi / Ruangan</a></li>
            <li><a class="dropdown-item" href="<?= $base ?>/master/kondisi.php">Kondisi</a></li>
          </ul>
        </li>
        <li class="nav-item">
          <a class="nav-link <?= $folderAktif === 'laporan' ? 'active' : '' ?>" href="<?= $base ?>/laporan/index.php">
            <i class="bi bi-file-earmark-bar-graph"></i> Laporan
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?= $folderAktif === 'user' ? 'active' : '' ?>" href="<?= $base ?>/user/index.php">
            <i class="bi bi-people"></i> Pengguna
          </a>
        </li>
      </ul>
      <ul class="navbar-nav">
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">
            <i class="bi bi-person-circle"></i> <?= amankan($_SESSION['nama_lengkap'] ?? '') ?>
          </a>
          <ul class="dropdown-menu dropdown-menu-end">
            <li><a class="dropdown-item text-danger" href="#" onclick="konfirmasiLogout(event)"><i class="bi bi-box-arrow-right"></i> Keluar</a></li>
          </ul>
        </li>
      </ul>
    </div>
  </div>
</nav>

<div class="container py-4">