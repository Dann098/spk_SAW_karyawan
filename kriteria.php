<?php
session_start();
include 'config/db.php';

// Aktifkan error reporting saat debugging
// error_reporting(E_ALL); ini_set('display_errors', 1);

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

// ========== AMBIL TOTAL BOBOT KRITERIA ==========
$total_bobot = 0;
$hasil = mysqli_query($conn, "SELECT SUM(bobot) as total FROM kriteria");
if ($hasil) {
    $row_bobot = mysqli_fetch_assoc($hasil);
    $total_bobot = floatval($row_bobot['total']);
}

// ========== PROSES TAMBAH KRITERIA ==========
if (isset($_POST['tambah'])) {
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $bobot_baru = floatval($_POST['bobot']);
    $tipe = $_POST['tipe'];

    // Cek total bobot dengan bobot baru
    $total_setelah_tambah = $total_bobot + $bobot_baru;
    if ($total_setelah_tambah > 1.001) {
        $_SESSION['alert'] = "❌ Total bobot kriteria melebihi 1.00. Silakan sesuaikan bobot.";
        $_SESSION['alert_type'] = "danger";
    } else {
        $query = "INSERT INTO kriteria (nama_kriteria, bobot, tipe) VALUES ('$nama', '$bobot_baru', '$tipe')";
        if (mysqli_query($conn, $query)) {
            $_SESSION['alert'] = "✅ Kriteria berhasil ditambahkan!";
            $_SESSION['alert_type'] = "success";
        } else {
            $_SESSION['alert'] = "Gagal menambah kriteria.";
            $_SESSION['alert_type'] = "danger";
        }
    }
    header("Location: kriteria.php");
    exit;
}

// ========== PROSES EDIT KRITERIA ==========
if (isset($_POST['edit'])) {
    $id = intval($_POST['id']);
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $bobot_baru = floatval($_POST['bobot']);
    $tipe = $_POST['tipe'];

    // Hitung total bobot selain kriteria yang diedit
    $hasil = mysqli_query($conn, "SELECT SUM(bobot) as total FROM kriteria WHERE id != $id");
    $total_lain = 0;
    if ($hasil) {
        $row_bobot = mysqli_fetch_assoc($hasil);
        $total_lain = floatval($row_bobot['total']);
    }
    $total_setelah_edit = $total_lain + $bobot_baru;
    if ($total_setelah_edit > 1.001) {
        $_SESSION['alert'] = "❌ Total bobot kriteria melebihi 1.00. Silakan sesuaikan bobot.";
        $_SESSION['alert_type'] = "danger";
    } else {
        $query = "UPDATE kriteria SET nama_kriteria='$nama', bobot='$bobot_baru', tipe='$tipe' WHERE id=$id";
        if (mysqli_query($conn, $query)) {
            $_SESSION['alert'] = "✅ Kriteria berhasil diperbarui!";
            $_SESSION['alert_type'] = "success";
        } else {
            $_SESSION['alert'] = "Gagal memperbarui kriteria.";
            $_SESSION['alert_type'] = "danger";
        }
    }
    header("Location: kriteria.php");
    exit;
}

// ========== PROSES HAPUS KRITERIA ==========
if (isset($_GET['hapus'])) {
    $id = intval($_GET['hapus']);
    $query = "DELETE FROM kriteria WHERE id = $id";
    if (mysqli_query($conn, $query)) {
        $_SESSION['alert'] = "Kriteria berhasil dihapus!";
        $_SESSION['alert_type'] = "success";
    } else {
        $_SESSION['alert'] = "Gagal menghapus kriteria.";
        $_SESSION['alert_type'] = "danger";
    }
    header("Location: kriteria.php");
    exit;
}

// ========== AMBIL DATA KRITERIA ========== (dilakukan setelah proses CRUD agar data terbaru)
$data = mysqli_query($conn, "SELECT * FROM kriteria ORDER BY id ASC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Master Data Kriteria | SPK Karyawan</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    body { background: #f5f6fa; }
    .navbar { box-shadow: 0 2px 8px rgba(44,62,80,.08);}
    .nav-link.active, .nav-link.fw-bold { color: #fff !important; background: #212529; border-radius: .7rem; }
    .card-main { box-shadow: 0 4px 24px rgba(44,62,80,.09); border-radius: 1.1rem; background: #fff;}
    .table-responsive { animation: fadeIn .8s; }
    @keyframes fadeIn { from {opacity: 0;transform: translateY(32px);} to {opacity: 1;transform: none;} }
    .badge-benefit { background: #22c55e !important; }
    .badge-cost { background: #ef4444 !important; }
    .action-btns .btn { margin-right: .25rem; }
    .modal-content { border-radius: 1.1rem; }
    .input-group-text { background: #f1f5f9; }
    .alert { box-shadow: 0 2px 8px rgba(44,62,80,.11);}
    .bobot-indikator { font-size:1.1rem;font-weight:500; }
    .bobot-valid { color: #22c55e; }
    .bobot-warn { color: #eab308; }
    .bobot-error { color: #ef4444; }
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
          <a class="nav-link active fw-bold" href="kriteria.php">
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

<!-- ========== ALERT NOTIFIKASI ========== -->
<div class="container pt-3">
  <?php if(isset($_SESSION['alert'])): ?>
    <div class="alert alert-<?= $_SESSION['alert_type'] ?? 'success'; ?> alert-dismissible fade show" role="alert">
      <i class="bi bi-info-circle-fill me-2"></i>
      <?= $_SESSION['alert']; unset($_SESSION['alert']); ?>
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
    </div>
  <?php endif; ?>
</div>

<!-- ========== HEADER & TABEL KONTEN ========== -->
<div class="container my-4">
  <div class="card card-main p-4">
    <!-- Judul, tombol tambah, dan indikator bobot -->
    <div class="row mb-3 align-items-center">
      <div class="col">
        <h3 class="fw-bold mb-1">
          <i class="bi bi-sliders me-2"></i> Master Data Kriteria
        </h3>
        <div class="text-muted mb-1" style="font-size:1rem">Pengelolaan kriteria untuk proses penilaian karyawan</div>
        <!-- Bonus: Indikator total bobot -->
        <?php
        $bobotClass = "bobot-valid";
        if ($total_bobot > 1.001) $bobotClass = "bobot-error";
        elseif ($total_bobot > 0.999 && $total_bobot <= 1.001) $bobotClass = "bobot-valid";
        else $bobotClass = "bobot-warn";
        ?>
        <div class="bobot-indikator mt-1 mb-0 <?= $bobotClass ?>">
          Total Bobot Saat Ini: <?= number_format($total_bobot, 3) ?>
          <?php if($bobotClass=="bobot-valid"): ?>
            <i class="bi bi-check-circle"></i>
          <?php elseif($bobotClass=="bobot-error"): ?>
            <i class="bi bi-exclamation-triangle"></i>
          <?php else: ?>
            <i class="bi bi-exclamation-circle"></i>
          <?php endif; ?>
        </div>
      </div>
      <div class="col-auto">
        <button class="btn btn-primary btn-sm shadow-sm rounded-2 px-3 fw-semibold d-flex align-items-center"
                data-bs-toggle="modal" data-bs-target="#modalTambah">
          <i class="bi bi-plus-circle me-2"></i> Tambah Kriteria
        </button>
      </div>
    </div>
    <!-- TABEL DATA KRITERIA -->
    <div class="table-responsive">
      <table class="table table-striped table-hover table-bordered align-middle mb-0">
        <thead class="table-light">
          <tr class="text-center align-middle">
            <th width="5%">#</th>
            <th><i class="bi bi-list-check me-1"></i> Nama Kriteria</th>
            <th><i class="bi bi-bar-chart me-1"></i> Bobot</th>
            <th><i class="bi bi-info-circle me-1"></i> Tipe</th>
            <th width="18%"><i class="bi bi-gear me-1"></i> Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php $no = 1; while ($row = mysqli_fetch_assoc($data)): ?>
          <tr>
            <td class="text-center"><?= $no++ ?></td>
            <td><?= htmlspecialchars($row['nama_kriteria']) ?></td>
            <td class="text-center"><?= htmlspecialchars($row['bobot']) ?></td>
            <td class="text-center">
              <?php if($row['tipe']=='benefit'): ?>
                <span class="badge badge-benefit fw-semibold px-3 py-2">Benefit</span>
              <?php else: ?>
                <span class="badge badge-cost fw-semibold px-3 py-2">Cost</span>
              <?php endif; ?>
            </td>
            <td class="text-center action-btns">
              <!-- Tombol Edit -->
              <button class="btn btn-warning btn-sm rounded-2 px-2 py-1 me-1 d-inline-flex align-items-center"
                      data-bs-toggle="modal" data-bs-target="#modalEdit"
                      data-id="<?= $row['id'] ?>"
                      data-nama="<?= htmlspecialchars($row['nama_kriteria']) ?>"
                      data-bobot="<?= htmlspecialchars($row['bobot']) ?>"
                      data-tipe="<?= $row['tipe'] ?>">
                <i class="bi bi-pencil-square"></i>
              </button>
              <!-- Tombol Hapus -->
              <a href="kriteria.php?hapus=<?= $row['id'] ?>"
                 class="btn btn-danger btn-sm rounded-2 px-2 py-1 d-inline-flex align-items-center"
                 onclick="return confirm('Hapus data ini?')">
                <i class="bi bi-trash"></i>
              </a>
            </td>
          </tr>
          <?php endwhile; ?>
          <?php if($no == 1): ?>
          <tr>
            <td colspan="5" class="text-center text-muted py-4">
              <i class="bi bi-emoji-frown fs-3"></i><br>
              Tidak ada data kriteria.
            </td>
          </tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<!-- ========== MODAL TAMBAH KRITERIA ========== -->
<div class="modal fade" id="modalTambah" tabindex="-1">
  <div class="modal-dialog">
    <form method="POST" class="modal-content">
      <div class="modal-header bg-light border-0">
        <h5 class="modal-title fw-bold"><i class="bi bi-plus-circle me-2"></i> Tambah Kriteria</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body pb-2">
        <div class="mb-3">
          <label class="form-label fw-semibold">Nama Kriteria</label>
          <div class="input-group">
            <span class="input-group-text"><i class="bi bi-list-check"></i></span>
            <input type="text" name="nama" class="form-control" required placeholder="Masukkan nama kriteria">
          </div>
        </div>
        <div class="mb-3">
          <label class="form-label fw-semibold">Bobot</label>
          <div class="input-group">
            <span class="input-group-text"><i class="bi bi-bar-chart"></i></span>
            <input type="number" step="0.01" name="bobot" class="form-control" required placeholder="Contoh: 0.25">
          </div>
        </div>
        <div class="mb-3">
          <label class="form-label fw-semibold">Tipe</label>
          <div class="input-group">
            <span class="input-group-text"><i class="bi bi-info-circle"></i></span>
            <select name="tipe" class="form-select" required>
              <option value="benefit">Benefit</option>
              <option value="cost">Cost</option>
            </select>
          </div>
        </div>
      </div>
      <div class="modal-footer bg-light border-0">
        <button type="submit" name="tambah" class="btn btn-primary btn-sm rounded-2">
          <i class="bi bi-save me-1"></i> Simpan
        </button>
        <button type="button" class="btn btn-secondary btn-sm rounded-2" data-bs-dismiss="modal">
          <i class="bi bi-x-circle me-1"></i> Batal
        </button>
      </div>
    </form>
  </div>
</div>

<!-- ========== MODAL EDIT KRITERIA ========== -->
<div class="modal fade" id="modalEdit" tabindex="-1">
  <div class="modal-dialog">
    <form method="POST" class="modal-content">
      <div class="modal-header bg-light border-0">
        <h5 class="modal-title fw-bold"><i class="bi bi-pencil-square me-2"></i> Edit Kriteria</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body pb-2">
        <input type="hidden" name="id" id="edit-id">
        <div class="mb-3">
          <label class="form-label fw-semibold">Nama Kriteria</label>
          <div class="input-group">
            <span class="input-group-text"><i class="bi bi-list-check"></i></span>
            <input type="text" name="nama" id="edit-nama" class="form-control" required>
          </div>
        </div>
        <div class="mb-3">
          <label class="form-label fw-semibold">Bobot</label>
          <div class="input-group">
            <span class="input-group-text"><i class="bi bi-bar-chart"></i></span>
            <input type="number" step="0.01" name="bobot" id="edit-bobot" class="form-control" required>
          </div>
        </div>
        <div class="mb-3">
          <label class="form-label fw-semibold">Tipe</label>
          <div class="input-group">
            <span class="input-group-text"><i class="bi bi-info-circle"></i></span>
            <select name="tipe" id="edit-tipe" class="form-select" required>
              <option value="benefit">Benefit</option>
              <option value="cost">Cost</option>
            </select>
          </div>
        </div>
      </div>
      <div class="modal-footer bg-light border-0">
        <button type="submit" name="edit" class="btn btn-success btn-sm rounded-2">
          <i class="bi bi-check2-circle me-1"></i> Simpan Perubahan
        </button>
        <button type="button" class="btn btn-secondary btn-sm rounded-2" data-bs-dismiss="modal">
          <i class="bi bi-x-circle me-1"></i> Batal
        </button>
      </div>
    </form>
  </div>
</div>

<!-- ========== SCRIPTS (JS for Modal Edit) ========== -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
  // Modal Edit: Autoload data ke input saat tombol edit diklik
  var modalEdit = document.getElementById('modalEdit');
  modalEdit.addEventListener('show.bs.modal', function (event) {
    var button = event.relatedTarget;
    document.getElementById('edit-id').value = button.getAttribute('data-id');
    document.getElementById('edit-nama').value = button.getAttribute('data-nama');
    document.getElementById('edit-bobot').value = button.getAttribute('data-bobot');
    document.getElementById('edit-tipe').value = button.getAttribute('data-tipe');
  });
</script>
</body>
</html>
