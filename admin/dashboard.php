<?php
session_start();
require_once __DIR__ . '/../koneksi.php';

// Auth Protection: Must be logged in as Admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}

// Fetch stats
$resTotalUser = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM users");
$totalUser = mysqli_fetch_assoc($resTotalUser)['total'];

$resTotalCV = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM cv");
$totalCV = mysqli_fetch_assoc($resTotalCV)['total'];

$resDefaultUser = mysqli_query($koneksi, "SELECT username FROM users WHERE is_default = 1 LIMIT 1");
$defaultUserRow = mysqli_fetch_assoc($resDefaultUser);
$defaultUsername = $defaultUserRow ? $defaultUserRow['username'] : 'Belum ditentukan';

// Fetch users for list summary
$resUsers = mysqli_query($koneksi, "SELECT u.id, u.username, u.role, u.is_default, u.created_at, c.nama FROM users u LEFT JOIN cv c ON u.id = c.user_id ORDER BY u.id DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Admin Dashboard - Project CV</title>

  <!-- Google Font: Source Sans Pro -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free/css/all.min.css">
  <!-- AdminLTE CSS -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
</head>
<body class="hold-transition sidebar-mini">
<div class="wrapper">

  <!-- Navbar -->
  <nav class="main-header navbar navbar-expand navbar-white navbar-light">
    <!-- Left navbar links -->
    <ul class="navbar-nav">
      <li class="nav-item">
        <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
      </li>
      <li class="nav-item d-none d-sm-inline-block">
        <a href="dashboard.php" class="nav-link font-weight-bold">Home</a>
      </li>
      <li class="nav-item d-none d-sm-inline-block">
        <a href="/project_cv/" target="_blank" class="nav-link text-primary"><i class="fas fa-external-link-alt mr-1"></i> Lihat Live Website</a>
      </li>
    </ul>

    <!-- Right navbar links -->
    <ul class="navbar-nav ml-auto">
      <li class="nav-item">
        <a class="nav-link text-danger" href="../logout.php">
          <i class="fas fa-sign-out-alt mr-1"></i> Logout
        </a>
      </li>
    </ul>
  </nav>
  <!-- /.navbar -->

  <!-- Main Sidebar Container -->
  <aside class="main-sidebar sidebar-dark-primary elevation-4">
    <!-- Brand Logo -->
    <a href="dashboard.php" class="brand-link">
      <i class="fas fa-id-card brand-image mt-1 ml-3 mr-2"></i>
      <span class="brand-text font-weight-light">Project <b>CV Admin</b></span>
    </a>

    <!-- Sidebar -->
    <div class="sidebar">
      <!-- Sidebar user panel -->
      <div class="user-panel mt-3 pb-3 mb-3 d-flex">
        <div class="image">
          <img src="../assets/images/default.png" class="img-circle elevation-2" alt="User Image">
        </div>
        <div class="info">
          <a href="#" class="d-block"><?php echo htmlspecialchars($_SESSION['username']); ?> <span class="badge badge-success ml-1">Admin</span></a>
        </div>
      </div>

      <!-- Sidebar Menu -->
      <nav class="mt-2">
        <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu">
          <li class="nav-item">
            <a href="dashboard.php" class="nav-link active">
              <i class="nav-icon fas fa-tachometer-alt"></i>
              <p>Dashboard</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="users.php" class="nav-link">
              <i class="nav-icon fas fa-users"></i>
              <p>Kelola User</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="users.php" class="nav-link">
              <i class="nav-icon fas fa-star"></i>
              <p>Pilih CV Default</p>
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
      <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->
  </aside>

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0 font-weight-bold">Dashboard Admin</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="#">Admin</a></li>
              <li class="breadcrumb-item active">Dashboard</li>
            </ol>
          </div>
        </div>
      </div>
    </div>
    <!-- /.content-header -->

    <!-- Main content -->
    <div class="content">
      <div class="container-fluid">
        
        <!-- Small boxes (Stat box) -->
        <div class="row">
          <div class="col-lg-4 col-6">
            <div class="small-box bg-info">
              <div class="inner">
                <h3><?php echo $totalUser; ?></h3>
                <p>Total User Terdaftar</p>
              </div>
              <div class="icon">
                <i class="fas fa-users"></i>
              </div>
              <a href="users.php" class="small-box-footer">Kelola User <i class="fas fa-arrow-circle-right"></i></a>
            </div>
          </div>

          <div class="col-lg-4 col-6">
            <div class="small-box bg-success">
              <div class="inner">
                <h3><?php echo $totalCV; ?></h3>
                <p>Total Profil CV</p>
              </div>
              <div class="icon">
                <i class="fas fa-file-alt"></i>
              </div>
              <a href="users.php" class="small-box-footer">Lihat Semua CV <i class="fas fa-arrow-circle-right"></i></a>
            </div>
          </div>

          <div class="col-lg-4 col-12">
            <div class="small-box bg-warning">
              <div class="inner">
                <h3><?php echo htmlspecialchars($defaultUsername); ?></h3>
                <p>CV Default Aktif</p>
              </div>
              <div class="icon">
                <i class="fas fa-star"></i>
              </div>
              <a href="users.php" class="small-box-footer">Ubah CV Default <i class="fas fa-arrow-circle-right"></i></a>
            </div>
          </div>
        </div>
        <!-- /.row -->

        <div class="row">
          <div class="col-md-12">
            <div class="card card-primary card-outline">
              <div class="card-header d-flex justify-content-between align-items-center">
                <h3 class="card-title font-weight-bold">
                  <i class="fas fa-users mr-1"></i> Data Seluruh User & CV
                </h3>
                <div class="card-tools">
                  <a href="user_form.php" class="btn btn-sm btn-primary">
                    <i class="fas fa-plus mr-1"></i> Tambah User Baru
                  </a>
                </div>
              </div>
              <div class="card-body p-0">
                <div class="table-responsive">
                  <table class="table table-striped table-hover mb-0">
                    <thead>
                      <tr>
                        <th>ID</th>
                        <th>Username</th>
                        <th>Nama Lengkap</th>
                        <th>Role</th>
                        <th>Status Default</th>
                        <th>Tanggal Terdaftar</th>
                        <th class="text-center">Aksi</th>
                      </tr>
                    </thead>
                    <tbody>
                      <?php if (mysqli_num_rows($resUsers) > 0): ?>
                        <?php while ($u = mysqli_fetch_assoc($resUsers)): ?>
                          <tr>
                            <td><?php echo $u['id']; ?></td>
                            <td><strong><?php echo htmlspecialchars($u['username']); ?></strong></td>
                            <td><?php echo htmlspecialchars($u['nama'] ?? 'Belum ada CV'); ?></td>
                            <td>
                              <?php if ($u['role'] === 'admin'): ?>
                                <span class="badge badge-danger">Admin</span>
                              <?php else: ?>
                                <span class="badge badge-info">User</span>
                              <?php endif; ?>
                            </td>
                            <td>
                              <?php if ($u['is_default'] == 1): ?>
                                <span class="badge badge-success"><i class="fas fa-check-circle"></i> CV Default</span>
                              <?php else: ?>
                                <span class="badge badge-secondary">Biasa</span>
                              <?php endif; ?>
                            </td>
                            <td><?php echo date("d M Y H:i", strtotime($u['created_at'])); ?></td>
                            <td class="text-center">
                              <a href="/project_cv/<?php echo htmlspecialchars($u['username']); ?>" target="_blank" class="btn btn-xs btn-info" title="Lihat CV">
                                <i class="fas fa-eye"></i> Lihat
                              </a>
                              <?php if ($u['is_default'] != 1): ?>
                                <a href="set_default.php?id=<?php echo $u['id']; ?>" class="btn btn-xs btn-warning" title="Jadikan CV Default" onclick="return confirm('Jadikan CV ini sebagai tampilan default saat localhost/project_cv dibuka?');">
                                  <i class="fas fa-star"></i> Set Default
                                </a>
                              <?php endif; ?>
                              <a href="user_form.php?id=<?php echo $u['id']; ?>" class="btn btn-xs btn-primary" title="Edit User">
                                <i class="fas fa-edit"></i> Edit
                              </a>
                              <?php if ($u['id'] != $_SESSION['user_id']): ?>
                                <a href="delete_user.php?id=<?php echo $u['id']; ?>" class="btn btn-xs btn-danger" onclick="return confirm('Apakah Anda yakin ingin menghapus user ini beserta data CV-nya?');" title="Hapus User">
                                  <i class="fas fa-trash"></i> Hapus
                                </a>
                              <?php endif; ?>
                            </td>
                          </tr>
                        <?php endwhile; ?>
                      <?php else: ?>
                        <tr>
                          <td colspan="7" class="text-center py-3 text-muted">Belum ada data user.</td>
                        </tr>
                      <?php endif; ?>
                    </tbody>
                  </table>
                </div>
              </div>
            </div>
          </div>
        </div>

      </div>
    </div>
    <!-- /.content -->
  </div>
  <!-- /.content-wrapper -->

  <!-- Main Footer -->
  <footer class="main-footer">
    <div class="float-right d-none d-sm-inline">
      Pemrograman Internet UAS
    </div>
    <strong>Copyright &copy; <?php echo date("Y"); ?> <a href="/project_cv/">Project CV</a>.</strong> All rights reserved.
  </footer>
</div>

<!-- jQuery & Bootstrap & AdminLTE -->
<script src="https://cdn.jsdelivr.net/npm/jquery@3.6/dist/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>
</body>
</html>
