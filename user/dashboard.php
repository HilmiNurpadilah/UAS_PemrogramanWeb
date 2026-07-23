<?php
session_start();
require_once __DIR__ . '/../koneksi.php';

// Auth Protection: Must be logged in as User
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'user') {
    header("Location: ../login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$username = $_SESSION['username'];

// Fetch User's CV Data
$stmt = mysqli_prepare($koneksi, "SELECT u.username, u.is_default, c.* FROM users u LEFT JOIN cv c ON u.id = c.user_id WHERE u.id = ? LIMIT 1");
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$cv = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

$fotoFilename = !empty($cv['foto']) ? $cv['foto'] : 'default.png';
$fotoPath = '../assets/images/' . $fotoFilename;
if (!file_exists(__DIR__ . '/' . $fotoPath) || is_dir(__DIR__ . '/' . $fotoPath)) {
    $fotoUrl = '../assets/images/default.png';
} else {
    $fotoUrl = '../assets/images/' . htmlspecialchars($fotoFilename);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Dashboard User - Project CV</title>

  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free/css/all.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
</head>
<body class="hold-transition sidebar-mini">
<div class="wrapper">

  <!-- Navbar -->
  <nav class="main-header navbar navbar-expand navbar-white navbar-light">
    <ul class="navbar-nav">
      <li class="nav-item">
        <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
      </li>
      <li class="nav-item d-none d-sm-inline-block">
        <a href="dashboard.php" class="nav-link font-weight-bold">Home</a>
      </li>
      <li class="nav-item d-none d-sm-inline-block">
        <a href="/project_cv/<?php echo htmlspecialchars($username); ?>" target="_blank" class="nav-link text-primary">
          <i class="fas fa-external-link-alt mr-1"></i> Lihat CV Saya di Public
        </a>
      </li>
    </ul>

    <ul class="navbar-nav ml-auto">
      <li class="nav-item">
        <a class="nav-link text-danger" href="../logout.php">
          <i class="fas fa-sign-out-alt mr-1"></i> Logout
        </a>
      </li>
    </ul>
  </nav>

  <!-- Sidebar -->
  <aside class="main-sidebar sidebar-dark-primary elevation-4">
    <a href="dashboard.php" class="brand-link">
      <i class="fas fa-user-circle brand-image mt-1 ml-3 mr-2"></i>
      <span class="brand-text font-weight-light">User <b>Panel CV</b></span>
    </a>

    <div class="sidebar">
      <div class="user-panel mt-3 pb-3 mb-3 d-flex">
        <div class="image">
          <img src="<?php echo $fotoUrl; ?>" class="img-circle elevation-2" style="width:34px; height:34px; object-fit:cover;" alt="Foto Profil">
        </div>
        <div class="info">
          <a href="#" class="d-block"><?php echo htmlspecialchars($username); ?> <span class="badge badge-info ml-1">User</span></a>
        </div>
      </div>

      <nav class="mt-2">
        <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu">
          <li class="nav-item">
            <a href="dashboard.php" class="nav-link active">
              <i class="nav-icon fas fa-tachometer-alt"></i>
              <p>Dashboard</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="edit_cv.php" class="nav-link">
              <i class="nav-icon fas fa-edit"></i>
              <p>Edit CV</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="/project_cv/<?php echo htmlspecialchars($username); ?>" target="_blank" class="nav-link">
              <i class="nav-icon fas fa-eye"></i>
              <p>Lihat CV</p>
            </a>
          </li>
          <li class="nav-header">AKUN</li>
          <li class="nav-item">
            <a href="../logout.php" class="nav-link text-danger">
              <i class="nav-icon fas fa-sign-out-alt"></i>
              <p>Logout</p>
            </a>
          </li>
        </ul>
      </nav>
    </div>
  </aside>

  <!-- Content Wrapper -->
  <div class="content-wrapper">
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0 font-weight-bold">Dashboard Pengguna</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="#">User</a></li>
              <li class="breadcrumb-item active">Dashboard</li>
            </ol>
          </div>
        </div>
      </div>
    </div>

    <!-- Main content -->
    <div class="content">
      <div class="container-fluid">
        
        <!-- Welcome Card -->
        <div class="card card-primary card-outline">
          <div class="card-body">
            <div class="row align-items-center">
              <div class="col-md-2 text-center mb-3 mb-md-0">
                <img src="<?php echo $fotoUrl; ?>" class="img-fluid rounded-circle shadow" style="width: 110px; height: 110px; object-fit: cover; border: 4px solid #007bff;" alt="Foto Profile">
              </div>
              <div class="col-md-7">
                <h3 class="font-weight-bold mb-1">Selamat datang, <?php echo htmlspecialchars($cv['nama'] ?? $username); ?>! 👋</h3>
                <p class="text-muted mb-2"><i class="fas fa-briefcase text-primary mr-1"></i> <?php echo htmlspecialchars($cv['profesi'] ?? 'Belum mengisi profesi'); ?></p>
                <p class="mb-0">URL CV Anda: <a href="/project_cv/<?php echo htmlspecialchars($username); ?>" target="_blank" class="font-weight-bold text-primary">localhost/project_cv/<?php echo htmlspecialchars($username); ?></a></p>
              </div>
              <div class="col-md-3 text-md-right mt-3 mt-md-0">
                <a href="edit_cv.php" class="btn btn-warning font-weight-bold btn-block mb-2">
                  <i class="fas fa-edit mr-1"></i> Edit CV Saya
                </a>
                <a href="/project_cv/<?php echo htmlspecialchars($username); ?>" target="_blank" class="btn btn-outline-primary btn-block font-weight-bold">
                  <i class="fas fa-eye mr-1"></i> Preview Live CV
                </a>
              </div>
            </div>
          </div>
        </div>

        <!-- Quick Detail Cards -->
        <div class="row">
          <div class="col-md-6">
            <div class="card card-info">
              <div class="card-header">
                <h3 class="card-title font-weight-bold"><i class="fas fa-user-tag mr-1"></i> Informasi Profil Ringkas</h3>
              </div>
              <div class="card-body">
                <p><strong>Email:</strong> <?php echo htmlspecialchars($cv['email'] ?? '-'); ?></p>
                <p><strong>Telepon:</strong> <?php echo htmlspecialchars($cv['telepon'] ?? '-'); ?></p>
                <p><strong>Alamat:</strong> <?php echo htmlspecialchars($cv['alamat'] ?? '-'); ?></p>
                <p class="mb-0"><strong>Profil:</strong><br><?php echo nl2br(htmlspecialchars($cv['profil'] ?? '-')); ?></p>
              </div>
            </div>
          </div>

          <div class="col-md-6">
            <div class="card card-success">
              <div class="card-header">
                <h3 class="card-title font-weight-bold"><i class="fas fa-graduation-cap mr-1"></i> Pendidikan & Pengalaman</h3>
              </div>
              <div class="card-body">
                <p><strong>Pendidikan:</strong><br><?php echo nl2br(htmlspecialchars($cv['pendidikan'] ?? '-')); ?></p>
                <hr>
                <p class="mb-0"><strong>Pengalaman:</strong><br><?php echo nl2br(htmlspecialchars($cv['pengalaman'] ?? '-')); ?></p>
              </div>
            </div>
          </div>
        </div>

      </div>
    </div>
  </div>

  <footer class="main-footer">
    <div class="float-right d-none d-sm-inline">Pemrograman Internet UAS</div>
    <strong>Copyright &copy; <?php echo date("Y"); ?> <a href="/project_cv/">Project CV</a>.</strong> All rights reserved.
  </footer>
</div>

<script src="https://cdn.jsdelivr.net/npm/jquery@3.6/dist/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>
</body>
</html>
