<?php
session_start();
include 'config/db.php';

// Cek apakah sudah login
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

// Ambil data statistik
$jml_karyawan = $conn->query("SELECT COUNT(*) AS total FROM karyawan")->fetch_assoc()['total'];
$jml_kriteria = $conn->query("SELECT COUNT(*) AS total FROM kriteria")->fetch_assoc()['total'];
$jml_penilaian = $conn->query("SELECT COUNT(DISTINCT id_karyawan) AS total FROM penilaian")->fetch_assoc()['total'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - SPK Karyawan</title>
    <!-- Bootstrap 5.3 CDN & Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body { background: #f5f7fa; }
        .navbar { box-shadow: 0 2px 8px rgba(44,62,80,.07);}
        .nav-link.active, .nav-link.fw-bold { color: #fff !important; background: #212529; border-radius: .7rem; }
        .section-header { border-bottom: 2px solid #e9ecef; background: #fff; box-shadow: 0 2px 8px rgba(44,62,80,.04);}
        .info-card { border-radius: 1.1rem; color: #fff; box-shadow: 0 4px 16px rgba(44,62,80,.08); position: relative; overflow: hidden;}
        .info-card .icon-bg { position: absolute; right: 1rem; top: 1rem; font-size: 3.4rem; opacity: .18; }
        .info-card .icon-front { font-size: 2.1rem; }
        .quick-link-card { border-radius: 1rem; transition: all 0.18s; cursor: pointer; box-shadow: 0 2px 8px rgba(44,62,80,.07);}
        .quick-link-card:hover { transform: translateY(-6px) scale(1.03); box-shadow: 0 8px 28px rgba(44,62,80,.11);}
        .quick-link-icon { font-size: 2.2rem; margin-bottom: .5rem; color: #1976d2; }
        @media (max-width: 575px) {
          .info-card .icon-bg { font-size: 2.5rem; }
        }
    </style>
</head>
<body>
<!-- ========== NAVBAR DASHBOARD MODERN ========== -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark py-2 shadow-sm">
  <div class="container-fluid">
    <a class="navbar-brand fw-bold d-flex align-items-center" href="#">
      <i class="bi bi-sliders me-2"></i> SPK Karyawan
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse ms-3" id="navbarNav">
      <ul class="navbar-nav me-auto">
        <li class="nav-item">
          <a class="nav-link active fw-bold" href="dashboard.php">
            <i class="bi bi-house me-1"></i> Dashboard
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="karyawan.php">
            <i class="bi bi-people me-1"></i> Data Karyawan
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="kriteria.php">
            <i class="bi bi-sliders me-1"></i> Data Kriteria
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="proses_saw.php">
            <i class="bi bi-gear me-1"></i> Proses SAW
          </a>
        </li>
      </ul>
      <ul class="navbar-nav">
        <li class="nav-item">
          <a class="nav-link" href="logout.php">
            <i class="bi bi-box-arrow-right me-1"></i> Logout
          </a>
        </li>
      </ul>
    </div>
  </div>
</nav>

<!-- ========== HEADER SELAMAT DATANG ========== -->
<div class="container section-header rounded-3 px-4 py-3 mt-4 mb-4">
  <div class="d-flex align-items-center">
    <i class="bi bi-person-circle fs-1 me-3 text-primary"></i>
    <div>
      <h2 class="fw-bold display-6 mb-0">Selamat datang, <span class="text-primary"><?= htmlspecialchars($_SESSION['admin']) ?></span>!</h2>
      <div class="text-muted mt-1" style="font-size:1.08rem">Ini adalah dashboard utama Sistem Pendukung Keputusan Karyawan</div>
    </div>
  </div>
</div>

<!-- ========== STATISTIK / INFO BOXES ========== -->
<div class="container mb-4">
  <div class="row g-3">
    <!-- JUMLAH KARYAWAN -->
    <div class="col-lg-4 col-md-6">
      <div class="card info-card bg-primary position-relative p-4 animate__animated animate__fadeInUp">
        <div class="icon-bg"><i class="bi bi-bar-chart"></i></div>
        <div class="d-flex align-items-center mb-2">
          <div class="icon-front me-2"><i class="bi bi-bar-chart"></i></div>
          <div class="fw-semibold fs-5">Karyawan</div>
        </div>
        <div class="fs-2 fw-bold"><?= $jml_karyawan ?></div>
        <div class="small text-light">Total Karyawan</div>
      </div>
    </div>
    <!-- JUMLAH KRITERIA -->
    <div class="col-lg-4 col-md-6">
      <div class="card info-card bg-success position-relative p-4 animate__animated animate__fadeInUp">
        <div class="icon-bg"><i class="bi bi-tags"></i></div>
        <div class="d-flex align-items-center mb-2">
          <div class="icon-front me-2"><i class="bi bi-tags"></i></div>
          <div class="fw-semibold fs-5">Kriteria</div>
        </div>
        <div class="fs-2 fw-bold"><?= $jml_kriteria ?></div>
        <div class="small text-light">Total Kriteria</div>
      </div>
    </div>
    <!-- SUDAH DINILAI -->
    <div class="col-lg-4 col-md-12">
      <div class="card info-card bg-warning position-relative p-4 animate__animated animate__fadeInUp">
        <div class="icon-bg"><i class="bi bi-check2-circle"></i></div>
        <div class="d-flex align-items-center mb-2">
          <div class="icon-front me-2"><i class="bi bi-check2-circle"></i></div>
          <div class="fw-semibold fs-5">Sudah Dinilai</div>
        </div>
        <div class="fs-2 fw-bold"><?= $jml_penilaian ?></div>
        <div class="small text-dark fw-semibold">Karyawan Dinilai</div>
      </div>
    </div>
  </div>
</div>

<!-- ========== NAVIGASI CEPAT ========== -->
<div class="container mb-5">
  <div class="row g-3">
    <div class="col-md-4 col-12">
      <a href="karyawan.php" class="text-decoration-none">
        <div class="card quick-link-card p-3 text-center bg-white shadow-sm rounded-3 h-100" data-bs-toggle="tooltip" title="Lihat Data Karyawan">
          <div class="quick-link-icon"><i class="bi bi-person-lines-fill"></i></div>
          <h6 class="fw-bold mb-0">Data Karyawan</h6>
        </div>
      </a>
    </div>
    <div class="col-md-4 col-12">
      <a href="kriteria.php" class="text-decoration-none">
        <div class="card quick-link-card p-3 text-center bg-white shadow-sm rounded-3 h-100" data-bs-toggle="tooltip" title="Lihat Data Kriteria">
          <div class="quick-link-icon"><i class="bi bi-sliders"></i></div>
          <h6 class="fw-bold mb-0">Data Kriteria</h6>
        </div>
      </a>
    </div>
    <div class="col-md-4 col-12">
      <a href="proses_saw.php" class="text-decoration-none">
        <div class="card quick-link-card p-3 text-center bg-white shadow-sm rounded-3 h-100" data-bs-toggle="tooltip" title="Proses SAW">
          <div class="quick-link-icon"><i class="bi bi-diagram-3"></i></div>
          <h6 class="fw-bold mb-0">Proses SAW</h6>
        </div>
      </a>
    </div>
  </div>
</div>

<!-- Bootstrap & (optional) Animate.css -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<!-- Tooltip Enable -->
<script>
  var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
  tooltipTriggerList.forEach(function(el) {
    new bootstrap.Tooltip(el)
  });
</script>
</body>
</html>
