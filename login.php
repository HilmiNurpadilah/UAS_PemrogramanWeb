<?php
session_start();
require_once __DIR__ . '/koneksi.php';

// Jika sudah login, redirect sesuai role
if (isset($_SESSION['user_id']) && isset($_SESSION['role'])) {
    if ($_SESSION['role'] === 'admin') {
        header("Location: admin/dashboard.php");
        exit();
    } else if ($_SESSION['role'] === 'user') {
        header("Location: user/dashboard.php");
        exit();
    }
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if (!empty($username) && !empty($password)) {
        // Gunakan Prepared Statement untuk keamanan dari SQL Injection
        $stmt = mysqli_prepare($koneksi, "SELECT id, username, password, role FROM users WHERE username = ? LIMIT 1");
        mysqli_stmt_bind_param($stmt, "s", $username);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);

        if ($row = mysqli_fetch_assoc($result)) {
            // Verifikasi password dengan password_verify()
            if (password_verify($password, $row['password'])) {
                $_SESSION['user_id']  = $row['id'];
                $_SESSION['username'] = $row['username'];
                $_SESSION['role']     = $row['role'];

                if ($row['role'] === 'admin') {
                    header("Location: admin/dashboard.php");
                    exit();
                } else {
                    header("Location: user/dashboard.php");
                    exit();
                }
            } else {
                $error = "Password yang Anda masukkan salah!";
            }
        } else {
            $error = "Username tidak ditemukan dalam sistem!";
        }
        mysqli_stmt_close($stmt);
    } else {
        $error = "Silakan isi username dan password!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Login System - Project CV</title>
  
  <!-- Font Awesome & AdminLTE CSS -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free/css/all.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  
  <style>
    body.login-page {
      background: linear-gradient(135deg, #1d2671, #c33764);
      height: 100vh;
    }
    .login-box {
      width: 400px;
    }
    .card {
      border-radius: 15px;
      box-shadow: 0 15px 35px rgba(0,0,0,0.3);
      overflow: hidden;
    }
    .card-header {
      background: #007bff;
      color: white;
    }
  </style>
</head>
<body class="hold-transition login-page">
<div class="login-box">
  <div class="card card-outline card-primary">
    <div class="card-header text-center py-3">
      <a href="/project_cv/" class="h2 text-white font-weight-bold"><b>Project</b> CV</a>
      <p class="mb-0 text-white-50">Sistem Informasi Manajemen CV</p>
    </div>
    <div class="card-body login-card-body p-4">
      <p class="login-box-msg">Masukan username dan password Anda</p>

      <?php if (!empty($error)): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
          <i class="fas fa-exclamation-circle mr-1"></i> <?php echo htmlspecialchars($error); ?>
          <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
      <?php endif; ?>

      <form action="login.php" method="post">
        <div class="input-group mb-3">
          <input type="text" name="username" class="form-control" placeholder="Username" required autofocus>
          <div class="input-group-append">
            <div class="input-group-text">
              <span class="fas fa-user"></span>
            </div>
          </div>
        </div>
        
        <div class="input-group mb-3">
          <input type="password" name="password" class="form-control" placeholder="Password" required>
          <div class="input-group-append">
            <div class="input-group-text">
              <span class="fas fa-lock"></span>
            </div>
          </div>
        </div>
        
        <div class="row mt-4">
          <div class="col-12">
            <button type="submit" class="btn btn-primary btn-block btn-flat font-weight-bold" style="border-radius: 6px;">
              <i class="fas fa-sign-in-alt mr-1"></i> Masuk Sekarang
            </button>
          </div>
        </div>
      </form>

      <div class="text-center mt-3">
        <a href="/project_cv/" class="text-muted"><i class="fas fa-arrow-left mr-1"></i> Kembali ke Halaman Utama CV</a>
      </div>
    </div>
  </div>
</div>

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/jquery@3.6/dist/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>
</body>
</html>
