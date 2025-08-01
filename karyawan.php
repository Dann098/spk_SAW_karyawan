<?php
// --- Contoh pengambilan data dari database (MySQLi) ---
session_start();
include 'config/db.php';

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}
// ========== PROSES TAMBAH KARYAWAN ==========
if (isset($_POST['nama']) && isset($_POST['nip']) && isset($_POST['jabatan']) && isset($_POST['unit_kerja']) && !isset($_POST['id'])) {
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $nip = mysqli_real_escape_string($conn, $_POST['nip']);
    $jabatan = mysqli_real_escape_string($conn, $_POST['jabatan']);
    $unit_kerja = mysqli_real_escape_string($conn, $_POST['unit_kerja']);

    $query = "INSERT INTO karyawan (nama, nip, jabatan, unit_kerja) VALUES ('$nama', '$nip', '$jabatan', '$unit_kerja')";
    if (mysqli_query($conn, $query)) {
        $_SESSION['alert'] = "Berhasil menambahkan karyawan baru!";
        $_SESSION['alert_type'] = "success";
    } else {
        $_SESSION['alert'] = "Gagal menambah karyawan.";
        $_SESSION['alert_type'] = "danger";
    }
    header("Location: karyawan.php");
    exit;
}

// ========== PROSES UPDATE KARYAWAN ==========
if (isset($_POST['id']) && isset($_POST['nama']) && isset($_POST['nip']) && isset($_POST['jabatan']) && isset($_POST['unit_kerja'])) {
    $id = (int)$_POST['id'];
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $nip = mysqli_real_escape_string($conn, $_POST['nip']);
    $jabatan = mysqli_real_escape_string($conn, $_POST['jabatan']);
    $unit_kerja = mysqli_real_escape_string($conn, $_POST['unit_kerja']);

    $query = "UPDATE karyawan SET nama='$nama', nip='$nip', jabatan='$jabatan', unit_kerja='$unit_kerja' WHERE id=$id";
    if (mysqli_query($conn, $query)) {
        $_SESSION['alert'] = "Data karyawan berhasil diperbarui!";
        $_SESSION['alert_type'] = "success";
    } else {
        $_SESSION['alert'] = "Gagal memperbarui data karyawan.";
        $_SESSION['alert_type'] = "danger";
    }
    header("Location: karyawan.php");
    exit;
}

// ========== PROSES HAPUS KARYAWAN ==========
if (isset($_POST['hapus_id'])) {
    $hapus_id = (int)$_POST['hapus_id'];
    $query = "DELETE FROM karyawan WHERE id=$hapus_id";
    if (mysqli_query($conn, $query)) {
        $_SESSION['alert'] = "Karyawan berhasil dihapus.";
        $_SESSION['alert_type'] = "success";
    } else {
        $_SESSION['alert'] = "Gagal menghapus karyawan.";
        $_SESSION['alert_type'] = "danger";
    }
    header("Location: karyawan.php");
    exit;
}
 // Sesuaikan file koneksi Anda
// Query data karyawan, sesuaikan nama tabel & kolom
$result = mysqli_query($conn, "SELECT * FROM karyawan ORDER BY id DESC");

// Siapkan array karyawan (prevent error jika query gagal)
$karyawan = [];
if ($result) {
    while($row = mysqli_fetch_assoc($result)) {
        $karyawan[] = $row;
    }
}
// Jika belum ada, array tetap kosong (prevent warning!)
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Master Data Karyawan | SPK Karyawan</title>
    <!-- Bootstrap 5.3 CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body { background: #f5f6fa; }
        .navbar { box-shadow: 0 2px 8px rgba(44,62,80,.05);}
        .content-header { border-bottom: 2px solid #e9ecef; background: #fff; box-shadow: 0 2px 8px rgba(44,62,80,.04); }
        .table-responsive { animation: fadeIn .8s; }
        @keyframes fadeIn { from {opacity: 0;transform: translateY(24px);} to {opacity: 1;transform: none;} }
        .table thead th { background: #f8f9fa; }
        .action-btns .btn { margin-right: .25rem; }
        .modal .input-group-text { background: #f5f6fa; }
        .modal-content { border-radius: 1.2rem; box-shadow: 0 8px 32px rgba(44,62,80,.08);}
        .alert { box-shadow: 0 2px 8px rgba(44,62,80,.10);}
        .box { background: #fff; border-radius: 1.1rem; box-shadow: 0 4px 20px rgba(44,62,80,.07); }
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
          <a class="nav-link  active fw-bold" href="karyawan.php">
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

<!-- ========== HEADER KONTEN ========== -->
<div class="container mb-4">
    <div class="row align-items-center content-header py-3 px-2 rounded-3 mt-3 box">
        <div class="col">
            <h2 class="fw-bold mb-1">
                <i class="bi bi-person-lines-fill me-2"></i> Master Data Karyawan
            </h2>
            <div class="text-muted mb-0" style="font-size:1rem">Manajemen data karyawan perusahaan secara efisien</div>
        </div>
        <div class="col-auto">
            <!-- Button Tambah Karyawan -->
            <button class="btn btn-primary btn-sm shadow-sm rounded-2 px-3 fw-semibold d-flex align-items-center"
                    data-bs-toggle="modal" data-bs-target="#modalTambahKaryawan">
                <i class="bi bi-plus-circle me-2"></i> Tambah Karyawan
            </button>
        </div>
    </div>
</div>

<!-- ========== TABEL DATA KARYAWAN ========== -->
<div class="container">
    <div class="box p-4">
        <div class="table-responsive">
            <!-- Data karyawan dinamis dengan PHP -->
            <table class="table table-hover table-striped table-bordered align-middle mb-0">
                <thead>
                    <tr class="text-center align-middle">
                        <th width="5%">#</th>
                        <th><i class="bi bi-person-badge me-1"></i> Nama</th>
                        <th><i class="bi bi-123 me-1"></i> NIP</th>
                        <th><i class="bi bi-briefcase me-1"></i> Jabatan</th>
                        <th><i class="bi bi-building me-1"></i> Unit Kerja</th>
                        <th width="15%"><i class="bi bi-gear me-1"></i> Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no=1; foreach($karyawan as $row): ?>
                    <tr>
                        <td class="text-center"><?= $no++; ?></td>
                        <td>
                            <i class="bi bi-person me-1 text-primary"></i>
                            <?= htmlspecialchars($row['nama']); ?>
                        </td>
                        <td><?= htmlspecialchars($row['nip']); ?></td>
                        <td>
                            <i class="bi bi-briefcase me-1 text-secondary"></i>
                            <?= htmlspecialchars($row['jabatan']); ?>
                        </td>
                        <td>
                            <i class="bi bi-building me-1 text-success"></i>
                            <?= htmlspecialchars($row['unit_kerja']); ?>
                        </td>
                        <td class="text-center action-btns">
                            <!-- Tombol Edit -->
                            <button class="btn btn-warning btn-sm rounded-2 px-2 py-1 me-1 d-inline-flex align-items-center"
                                    data-bs-toggle="modal"
                                    data-bs-target="#modalEditKaryawan"
                                    data-id="<?= $row['id']; ?>"
                                    data-nama="<?= htmlspecialchars($row['nama']); ?>"
                                    data-nip="<?= htmlspecialchars($row['nip']); ?>"
                                    data-jabatan="<?= htmlspecialchars($row['jabatan']); ?>"
                                    data-unit_kerja="<?= htmlspecialchars($row['unit_kerja']); ?>">
                                <i class="bi bi-pencil"></i>
                            </button>
                            <!-- Tombol Hapus -->
                            <form method="post" action="karyawan.php" class="d-inline"
                                  onsubmit="return confirm('Yakin ingin menghapus karyawan ini?')">
                                <input type="hidden" name="hapus_id" value="<?= $row['id']; ?>">
                                <button type="submit" class="btn btn-danger btn-sm rounded-2 px-2 py-1 d-inline-flex align-items-center">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if(empty($karyawan)): ?>
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">
                            <i class="bi bi-emoji-frown fs-3"></i><br>
                            Tidak ada data karyawan.
                        </td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- ========== MODAL TAMBAH KARYAWAN ========== -->
<div class="modal fade" id="modalTambahKaryawan" tabindex="-1" aria-labelledby="tambahKaryawanLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <form method="post" action="karyawan.php">
        <div class="modal-header bg-light border-0">
          <h5 class="modal-title fw-bold" id="tambahKaryawanLabel">
            <i class="bi bi-person-plus me-2"></i> Tambah Karyawan
          </h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body pb-2">
          <div class="mb-3">
            <label class="form-label fw-semibold">Nama Lengkap</label>
            <div class="input-group">
              <span class="input-group-text"><i class="bi bi-person"></i></span>
              <input type="text" name="nama" class="form-control" required placeholder="Masukkan nama karyawan">
            </div>
          </div>
          <div class="mb-3">
            <label class="form-label fw-semibold">NIP</label>
            <div class="input-group">
              <span class="input-group-text"><i class="bi bi-123"></i></span>
              <input type="text" name="nip" class="form-control" required placeholder="Nomor Induk Pegawai">
            </div>
          </div>
          <div class="mb-3">
            <label class="form-label fw-semibold">Jabatan</label>
            <div class="input-group">
              <span class="input-group-text"><i class="bi bi-briefcase"></i></span>
              <input type="text" name="jabatan" class="form-control" required placeholder="Jabatan/Posisi">
            </div>
          </div>
          <div class="mb-3">
            <label class="form-label fw-semibold">Unit Kerja</label>
            <div class="input-group">
              <span class="input-group-text"><i class="bi bi-building"></i></span>
              <input type="text" name="unit_kerja" class="form-control" required placeholder="Unit Kerja">
            </div>
          </div>
        </div>
        <div class="modal-footer bg-light border-0">
          <button type="button" class="btn btn-secondary btn-sm rounded-2" data-bs-dismiss="modal">
            <i class="bi bi-x-circle me-1"></i> Batal
          </button>
          <button type="submit" class="btn btn-primary btn-sm rounded-2">
            <i class="bi bi-save me-1"></i> Simpan
          </button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- ========== MODAL EDIT KARYAWAN (DUMMY, SIAP DIKONEKSIKAN PHP/JS) ========== -->
<div class="modal fade" id="modalEditKaryawan" tabindex="-1" aria-labelledby="editKaryawanLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <form method="post" action="karyawan.php">
        <div class="modal-header bg-light border-0">
          <h5 class="modal-title fw-bold" id="editKaryawanLabel">
            <i class="bi bi-pencil-square me-2"></i> Edit Karyawan
          </h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body pb-2">
          <input type="hidden" name="id" id="edit-id">
          <div class="mb-3">
            <label class="form-label fw-semibold">Nama Lengkap</label>
            <div class="input-group">
              <span class="input-group-text"><i class="bi bi-person"></i></span>
              <input type="text" name="nama" class="form-control" id="edit-nama" required>
            </div>
          </div>
          <div class="mb-3">
            <label class="form-label fw-semibold">NIP</label>
            <div class="input-group">
              <span class="input-group-text"><i class="bi bi-123"></i></span>
              <input type="text" name="nip" class="form-control" id="edit-nip" required>
            </div>
          </div>
          <div class="mb-3">
            <label class="form-label fw-semibold">Jabatan</label>
            <div class="input-group">
              <span class="input-group-text"><i class="bi bi-briefcase"></i></span>
              <input type="text" name="jabatan" class="form-control" id="edit-jabatan" required>
            </div>
          </div>
          <div class="mb-3">
            <label class="form-label fw-semibold">Unit Kerja</label>
            <div class="input-group">
              <span class="input-group-text"><i class="bi bi-building"></i></span>
              <input type="text" name="unit_kerja" class="form-control" id="edit-unit_kerja" required>
            </div>
          </div>
        </div>
        <div class="modal-footer bg-light border-0">
          <button type="button" class="btn btn-secondary btn-sm rounded-2" data-bs-dismiss="modal">
            <i class="bi bi-x-circle me-1"></i> Tutup
          </button>
          <button type="submit" class="btn btn-success btn-sm rounded-2">
            <i class="bi bi-check2-circle me-1"></i> Simpan Perubahan
          </button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Bootstrap 5 JS CDN & Modal Edit Karyawan Script -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Populate data ke Modal Edit Karyawan saat tombol edit ditekan
    var modalEdit = document.getElementById('modalEditKaryawan');
    modalEdit.addEventListener('show.bs.modal', function (event) {
        var button = event.relatedTarget;
        document.getElementById('edit-id').value = button.getAttribute('data-id');
        document.getElementById('edit-nama').value = button.getAttribute('data-nama');
        document.getElementById('edit-nip').value = button.getAttribute('data-nip');
        document.getElementById('edit-jabatan').value = button.getAttribute('data-jabatan');
        document.getElementById('edit-unit_kerja').value = button.getAttribute('data-unit_kerja');
    });
</script>
</body>
</html>
