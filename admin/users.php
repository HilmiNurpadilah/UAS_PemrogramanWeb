<?php
session_start();
require_once __DIR__ . '/../koneksi.php';

// Auth Protection: Must be logged in as Admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}

$msg = $_GET['msg'] ?? '';

// Fetch users with CV details
$query = "SELECT u.id, u.username, u.role, u.is_default, u.created_at, c.nama, c.email, c.profesi 
          FROM users u 
          LEFT JOIN cv c ON u.id = c.user_id 
          ORDER BY u.id ASC";
$result = mysqli_query($koneksi, $query);
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Kelola User - Admin Project CV</title>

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
        <a href="dashboard.php" class="nav-link">Home</a>
      </li>
      <li class="nav-item d-none d-sm-inline-block">
        <a href="users.php" class="nav-link active font-weight-bold">Kelola User</a>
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

  <!-- Main Sidebar Container -->
  <aside class="main-sidebar sidebar-dark-primary elevation-4">
    <a href="dashboard.php" class="brand-link">
      <i class="fas fa-id-card brand-image mt-1 ml-3 mr-2"></i>
      <span class="brand-text font-weight-light">Project <b>CV Admin</b></span>
    </a>

    <div class="sidebar">
      <div class="user-panel mt-3 pb-3 mb-3 d-flex">
        <div class="image">
          <img src="../assets/images/default.png" class="img-circle elevation-2" alt="User Image">
        </div>
        <div class="info">
          <a href="#" class="d-block"><?php echo htmlspecialchars($_SESSION['username']); ?> <span class="badge badge-success ml-1">Admin</span></a>
        </div>
      </div>

      <nav class="mt-2">
        <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu">
          <li class="nav-item">
            <a href="dashboard.php" class="nav-link">
              <i class="nav-icon fas fa-tachometer-alt"></i>
              <p>Dashboard</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="users.php" class="nav-link active">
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
    </div>
  </aside>

  <!-- Content Wrapper -->
  <div class="content-wrapper">
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0 font-weight-bold">Manajemen Data User</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="dashboard.php">Admin</a></li>
              <li class="breadcrumb-item active">Kelola User</li>
            </ol>
          </div>
        </div>
      </div>
    </div>

    <!-- Main content -->
    <div class="content">
      <div class="container-fluid">
        
        <?php if (!empty($msg)): ?>
          <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle mr-1"></i> <?php echo htmlspecialchars($msg); ?>
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
        <?php endif; ?>

        <div class="card card-primary card-outline">
          <div class="card-header d-flex justify-content-between align-items-center">
            <h3 class="card-title font-weight-bold"><i class="fas fa-users-cog mr-1"></i> Daftar User & CV System</h3>
            <div class="card-tools">
              <a href="user_form.php" class="btn btn-primary btn-sm">
                <i class="fas fa-user-plus mr-1"></i> Tambah User Baru
              </a>
            </div>
          </div>

          <div class="card-body p-0">
            <div class="table-responsive">
              <table class="table table-bordered table-striped table-hover mb-0">
                <thead class="thead-dark">
                  <tr>
                    <th width="50">ID</th>
                    <th>Username</th>
                    <th>Nama CV</th>
                    <th>Profesi</th>
                    <th>Role</th>
                    <th>CV Default</th>
                    <th class="text-center" width="260">Aksi</th>
                  </tr>
                </thead>
                <tbody>
                  <?php if (mysqli_num_rows($result) > 0): ?>
                    <?php while ($row = mysqli_fetch_assoc($result)): ?>
                      <tr>
                        <td><?php echo $row['id']; ?></td>
                        <td>
                          <strong><?php echo htmlspecialchars($row['username']); ?></strong>
                        </td>
                        <td><?php echo htmlspecialchars($row['nama'] ?? '-'); ?></td>
                        <td><?php echo htmlspecialchars($row['profesi'] ?? '-'); ?></td>
                        <td>
                          <?php if ($row['role'] === 'admin'): ?>
                            <span class="badge badge-danger">admin</span>
                          <?php else: ?>
                            <span class="badge badge-info">user</span>
                          <?php endif; ?>
                        </td>
                        <td>
                          <?php if ($row['is_default'] == 1): ?>
                            <span class="badge badge-success"><i class="fas fa-check-circle mr-1"></i> Ya (Default)</span>
                          <?php else: ?>
                            <span class="badge badge-secondary">Tidak</span>
                          <?php endif; ?>
                        </td>
                        <td class="text-center">
                          <a href="/project_cv/<?php echo htmlspecialchars($row['username']); ?>" target="_blank" class="btn btn-info btn-xs" title="Lihat CV Public">
                            <i class="fas fa-eye"></i> Lihat
                          </a>

                          <?php if ($row['is_default'] != 1): ?>
                            <a href="set_default.php?id=<?php echo $row['id']; ?>" class="btn btn-warning btn-xs" title="Pilih sebagai CV Default" onclick="return confirm('Apakah Anda yakin ingin menjadikan CV milik <?php echo htmlspecialchars($row['username']); ?> sebagai default?');">
                              <i class="fas fa-star"></i> Set Default
                            </a>
                          <?php endif; ?>

                          <a href="user_form.php?id=<?php echo $row['id']; ?>" class="btn btn-primary btn-xs" title="Edit / Reset Password">
                            <i class="fas fa-edit"></i> Edit
                          </a>

                          <?php if ($row['id'] != $_SESSION['user_id']): ?>
                            <a href="delete_user.php?id=<?php echo $row['id']; ?>" class="btn btn-danger btn-xs" title="Hapus User" onclick="return confirm('Hapus user <?php echo htmlspecialchars($row['username']); ?> secara permanen beserta CV-nya?');">
                              <i class="fas fa-trash"></i> Hapus
                            </a>
                          <?php endif; ?>
                        </td>
                      </tr>
                    <?php endwhile; ?>
                  <?php else: ?>
                    <tr>
                      <td colspan="7" class="text-center py-4 text-muted">Belum ada data user.</td>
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

  <footer class="main-footer">
    <div class="float-right d-none d-sm-inline">
      Pemrograman Internet UAS
    </div>
    <strong>Copyright &copy; <?php echo date("Y"); ?> <a href="/project_cv/">Project CV</a>.</strong> All rights reserved.
  </footer>
</div>

<script src="https://cdn.jsdelivr.net/npm/jquery@3.6/dist/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>
</body>
</html>
