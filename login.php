<?php
session_start();
include 'config/db.php';
$error = "";

// login.php (versi tanpa hash, best practice: gunakan password_hash()/verify untuk produksi)
if (isset($_POST['login'])) {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    // Security: sanitasi input (opsional)
    $username = htmlspecialchars($username);
    $password = htmlspecialchars($password);

    $stmt = $conn->prepare("SELECT * FROM admin WHERE username = ? AND password = ?");
    $stmt->bind_param("ss", $username, $password);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();
        $_SESSION['admin'] = $user['username'];
        header("Location: dashboard.php");
        exit;
    } else {
        $error = "Username atau Password salah.";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin | SPK Karyawan</title>
    <!-- Bootstrap 5.3 CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #e3ebfa 0%, #f8fafc 100%);
            min-height: 100vh;
        }
        .login-wrapper {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .login-card {
            background: #fff;
            border-radius: 2rem;
            box-shadow: 0 8px 40px rgba(44,62,80,.13);
            padding: 2.2rem 2rem 1.8rem 2rem;
            max-width: 410px;
            width: 100%;
            position: relative;
            z-index: 2;
        }
        .login-logo {
            font-size: 2.5rem;
            color: #1769aa;
            margin-bottom: .7rem;
        }
        .form-control:focus {
            border-color: #1769aa;
            box-shadow: 0 0 0 0.15rem rgba(23, 105, 170, 0.12);
        }
        .btn-login {
            background: linear-gradient(90deg,#3b82f6 0,#1769aa 100%);
            border: none;
            color: #fff;
            font-weight: 600;
            transition: all 0.15s;
        }
        .btn-login:hover, .btn-login:focus {
            background: linear-gradient(90deg,#1769aa 0,#3b82f6 100%);
            color: #fff;
            box-shadow: 0 2px 14px 0 rgba(23,105,170,0.08);
        }
        .alert-danger {
            border-radius: 1rem;
        }
        .login-bg-icon {
            position: absolute;
            bottom: -60px;
            right: -55px;
            font-size: 9rem;
            color: #1769aa12;
            z-index: 1;
            pointer-events: none;
            user-select: none;
        }
    </style>
</head>
<body>
<div class="login-wrapper bg-gradient">
    <div class="position-relative w-100 d-flex justify-content-center">
        <div class="login-card shadow-lg">
            <div class="d-flex flex-column align-items-center">
                <!-- Logo / Icon Atas -->
                <div class="login-logo mb-1">
                    <i class="bi bi-shield-lock"></i>
                </div>
                <h3 class="fw-bold text-dark text-center mb-3 mt-1">Login Admin</h3>
            </div>
            <?php if ($error): ?>
                <div class="alert alert-danger d-flex align-items-center gap-2 py-2 px-3 fade show mb-3" role="alert">
                    <i class="bi bi-exclamation-circle fs-5"></i>
                    <span><?= $error ?></span>
                </div>
            <?php endif; ?>
            <form method="POST" class="mb-2">
                <div class="mb-3">
                    <label for="username" class="form-label fw-semibold">Username</label>
                    <div class="input-group input-group-lg">
                        <span class="input-group-text bg-light"><i class="bi bi-person"></i></span>
                        <input type="text" name="username" id="username" class="form-control" placeholder="Masukkan username" required autofocus>
                    </div>
                </div>
                <div class="mb-3">
                    <label for="password" class="form-label fw-semibold">Password</label>
                    <div class="input-group input-group-lg">
                        <span class="input-group-text bg-light"><i class="bi bi-lock"></i></span>
                        <input type="password" name="password" id="password" class="form-control" placeholder="Masukkan password" required>
                    </div>
                </div>
                <button type="submit" name="login" class="btn btn-login w-100 mt-2 py-2 rounded-3 d-flex justify-content-center align-items-center gap-2 fs-5">
                    <i class="bi bi-box-arrow-in-right"></i> <span>Login</span>
                </button>
            </form>
            <div class="login-bg-icon d-none d-md-block"><i class="bi bi-person-lock"></i></div>
        </div>
    </div>
</div>
<footer>
    <div class="container">
        <p class="text-center mt-3 text-muted small">&copy; 2025 SPK Karyawan. All rights reserved.</p>
    </div>
</footer>
</body>
</html>
