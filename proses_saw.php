<?php
session_start();
include 'config/db.php';

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

// Ambil data karyawan, kriteria, penilaian
$karyawan = [];
$res = mysqli_query($conn, "SELECT * FROM karyawan");
while ($row = mysqli_fetch_assoc($res)) {
    $karyawan[] = $row;
}

$kriteria = [];
$res = mysqli_query($conn, "SELECT * FROM kriteria");
while ($row = mysqli_fetch_assoc($res)) {
    $kriteria[] = $row;
}

// Ambil nilai penilaian (karyawan x kriteria)
$nilai = [];
$res = mysqli_query($conn, "SELECT * FROM penilaian");
while ($row = mysqli_fetch_assoc($res)) {
    $nilai[$row['id_karyawan']][$row['id_kriteria']] = $row['nilai'];
}

// Proses jika ada post untuk update/insert nilai penilaian
if (isset($_POST['save'])) {
    foreach ($_POST['nilai'] as $id_karyawan => $nilai_krit) {
        foreach ($nilai_krit as $id_kriteria => $nilai_input) {
            // Cek apakah ada data
            $cek = mysqli_query($conn, "SELECT * FROM penilaian WHERE id_karyawan=$id_karyawan AND id_kriteria=$id_kriteria");
            if (mysqli_num_rows($cek) > 0) {
                mysqli_query($conn, "UPDATE penilaian SET nilai=$nilai_input WHERE id_karyawan=$id_karyawan AND id_kriteria=$id_kriteria");
            } else {
                mysqli_query($conn, "INSERT INTO penilaian (id_karyawan, id_kriteria, nilai) VALUES ($id_karyawan, $id_kriteria, $nilai_input)");
            }
        }
    }
    // Reload nilai terbaru
    $nilai = [];
    $res = mysqli_query($conn, "SELECT * FROM penilaian");
    while ($row = mysqli_fetch_assoc($res)) {
        $nilai[$row['id_karyawan']][$row['id_kriteria']] = $row['nilai'];
    }
    echo "<script>window.location='proses_saw.php'</script>";
    exit;
}

// --------- PROSES SAW -----------
$normalisasi = [];
$maxKriteria = [];
foreach ($kriteria as $k) {
    $idk = $k['id'];
    $max = 0;
    foreach ($karyawan as $kar) {
        $val = $nilai[$kar['id']][$idk] ?? 0;
        if ($val > $max) $max = $val;
    }
    $maxKriteria[$idk] = $max;
}

foreach ($karyawan as $kar) {
    foreach ($kriteria as $k) {
        $idk = $k['id'];
        $val = $nilai[$kar['id']][$idk] ?? 0;
        $normalisasi[$kar['id']][$idk] = ($maxKriteria[$idk] != 0) ? $val / $maxKriteria[$idk] : 0;
    }
}

// Proses penentuan hasil (SAW)
$hasil = [];
foreach ($karyawan as $kar) {
    $jumlah = 0;
    foreach ($kriteria as $k) {
        $idk = $k['id'];
        $bobot = $k['bobot'];
        $jumlah += $normalisasi[$kar['id']][$idk] * $bobot;
    }
    $hasil[$kar['id']] = $jumlah;
}

// Buat data ranking
$ranking = [];
foreach ($karyawan as $kar) {
    $row = [
        'id' => $kar['id'],
        'nama' => $kar['nama'],
        'hasil' => $hasil[$kar['id']]
    ];
    // Simpan nilai normalisasi*bobot per kriteria
    foreach ($kriteria as $k) {
        $idk = $k['id'];
        $row['K'.$idk] = $normalisasi[$kar['id']][$idk] * $k['bobot'];
    }
    $ranking[] = $row;
}

// Urutkan ranking
usort($ranking, function($a, $b) {
    return $b['hasil'] <=> $a['hasil'];
});

// Tambahkan kolom urutan
foreach ($ranking as $i => &$row) {
    $row['rank'] = $i + 1;
}
unset($row);

?>
<!DOCTYPE html>
<html>
<head>
    <title>Proses SAW</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        .transition-all { transition: 0.2s all; }
        .btn:hover, .btn:focus { transform: translateY(-2px) scale(1.03); box-shadow: 0 4px 16px 0 rgba(50,50,50,0.1); }
        .badge.bg-orange { background-color: #ff9800 !important; color: #fff; }
        @media (max-width: 576px) {
            .table-responsive { font-size: 0.95rem; }
            .btn-lg { font-size: 1rem; }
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
          <a class="nav-link" href="dashboard.php">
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
          <a class="nav-link active fw-bold" href="proses_saw.php">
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
<div class="container py-4">
    <!-- Section: Form Penilaian -->
    <div class="card shadow-sm mb-4">
        <div class="card-header bg-success text-white d-flex align-items-center">
            <i class="bi bi-pencil-square me-2"></i>
            <span class="fs-5 fw-semibold">Tabel Penilaian Karyawan</span>
        </div>
        <div class="card-body">
            <form method="post">
                <div class="table-responsive">
                    <table class="table table-bordered table-striped align-middle mb-0">
                        <thead class="table-success">
                            <tr>
                                <th>Nama</th>
                                <?php foreach ($kriteria as $k): ?>
                                    <th><?= $k['nama_kriteria'] ?></th>
                                <?php endforeach; ?>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($karyawan as $kar): ?>
                                <tr>
                                    <td><?= $kar['nama'] ?></td>
                                    <?php foreach ($kriteria as $k): ?>
                                        <td>
                                            <input 
                                                type="number" step="any" 
                                                class="form-control text-center" 
                                                name="nilai[<?= $kar['id'] ?>][<?= $k['id'] ?>]"
                                                value="<?= $nilai[$kar['id']][$k['id']] ?? '' ?>"
                                                required 
                                            >
                                        </td>
                                    <?php endforeach; ?>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <button type="submit" name="save" class="btn btn-success mt-3 px-4 py-2 fw-semibold shadow-sm transition-all">
                    <i class="bi bi-check-circle-fill me-1"></i> Simpan Penilaian
                </button>
            </form>
            <form method="post" class="mt-2">
                <button type="submit" name="proses" value="1" class="btn btn-primary btn-lg fw-semibold w-100 shadow-sm transition-all">
                    <i class="bi bi-gear-fill me-1"></i> PROSES
                </button>
            </form>
        </div>
    </div>

    <?php if (isset($_POST['proses']) || isset($_POST['save'])): ?>
        <!-- Section: Normalisasi -->
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-info text-white d-flex align-items-center">
                <i class="bi bi-bar-chart-fill me-2"></i>
                <span class="fs-5 fw-semibold">Normalisasi Nilai</span>
            </div>
            <div class="card-body bg-light">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle mb-0">
                        <thead class="table-info">
                            <tr>
                                <th>Nama</th>
                                <?php foreach ($kriteria as $k): ?>
                                    <th><?= $k['nama_kriteria'] ?></th>
                                <?php endforeach; ?>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($karyawan as $kar): ?>
                                <tr>
                                    <td><?= $kar['nama'] ?></td>
                                    <?php foreach ($kriteria as $k): ?>
                                        <td>
                                            <span class="badge bg-secondary fs-6">
                                                <?= round($normalisasi[$kar['id']][$k['id']], 6) ?>
                                            </span>
                                        </td>
                                    <?php endforeach; ?>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Section: Hasil SAW -->
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-primary text-white d-flex align-items-center">
                <i class="bi bi-trophy-fill me-2"></i>
                <span class="fs-5 fw-semibold">Hasil SAW</span>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-striped align-middle mb-0">
                        <thead class="table-primary">
                            <tr>
                                <th>Nama</th>
                                <th>Nilai Akhir</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($karyawan as $kar): ?>
                                <tr>
                                    <td><?= $kar['nama'] ?></td>
                                    <td>
                                        <span class="badge bg-success fs-6">
                                            <?= round($hasil[$kar['id']], 6) ?>
                                        </span>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Section: Perangkingan -->
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-warning text-dark d-flex align-items-center">
                <i class="bi bi-list-ol me-2"></i>
                <span class="fs-5 fw-semibold">Perangkingan Karyawan</span>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle mb-0">
                        <thead class="table-warning">
                            <tr>
                                <th>Nama</th>
                                <?php foreach ($kriteria as $k): ?>
                                    <th><?= $k['nama_kriteria'] ?></th>
                                <?php endforeach; ?>
                                <th>Nilai Akhir</th>
                                <th>Ranking</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($ranking as $row): ?>
                                <tr>
                                    <td><?= $row['nama'] ?></td>
                                    <?php foreach ($kriteria as $k): ?>
                                        <td>
                                            <span class="badge bg-secondary">
                                                <?= round($row['K'.$k['id']], 6) ?>
                                            </span>
                                        </td>
                                    <?php endforeach; ?>
                                    <td>
                                        <span class="badge bg-info text-dark fs-6">
                                            <?= round($row['hasil'], 6) ?>
                                        </span>
                                    </td>
                                    <td>
                                        <?php
                                            $badge = "bg-secondary";
                                            $icon = "bi-award";
                                            if ($row['rank'] == 1) {
                                                $badge = "bg-warning text-dark";
                                                $icon = "bi-trophy-fill";
                                            } elseif ($row['rank'] == 2) {
                                                $badge = "bg-secondary";
                                                $icon = "bi-gem";
                                            } elseif ($row['rank'] == 3) {
                                                $badge = "bg-orange";
                                                $icon = "bi-star-fill";
                                            }
                                        ?>
                                        <span class="badge <?= $badge ?> fs-6">
                                            <i class="bi <?= $icon ?>"></i> <?= $row['rank'] ?>
                                        </span>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
