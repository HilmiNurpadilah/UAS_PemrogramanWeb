<?php
session_start();
require_once __DIR__ . '/../koneksi.php';

// Auth Protection: Must be logged in as Admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$is_edit = $id > 0;

$username = '';
$role = 'user';
$is_default = 0;
$nama = '';
$profesi = '';
$error = '';
$success = '';

if ($is_edit) {
    $stmt = mysqli_prepare($koneksi, "SELECT u.*, c.nama, c.profesi FROM users u LEFT JOIN cv c ON u.id = c.user_id WHERE u.id = ? LIMIT 1");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);
    $user = mysqli_fetch_assoc($res);
    mysqli_stmt_close($stmt);

    if (!$user) {
        header("Location: users.php");
        exit();
    }

    $username   = $user['username'];
    $role       = $user['role'];
    $is_default = $user['is_default'];
    $nama       = $user['nama'] ?? '';
    $profesi    = $user['profesi'] ?? '';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username_in   = trim($_POST['username'] ?? '');
    $password_in   = trim($_POST['password'] ?? '');
    $role_in       = trim($_POST['role'] ?? 'user');
    $is_default_in = isset($_POST['is_default']) ? 1 : 0;
    $nama_in       = trim($_POST['nama'] ?? '');
    $profesi_in    = trim($_POST['profesi'] ?? '');

    if (empty($username_in)) {
        $error = "Username tidak boleh kosong!";
    } elseif (!$is_edit && empty($password_in)) {
        $error = "Password wajib diisi untuk user baru!";
    } else {
        // Cek keunikan username
        $stmt_check = mysqli_prepare($koneksi, "SELECT id FROM users WHERE username = ? AND id != ? LIMIT 1");
        mysqli_stmt_bind_param($stmt_check, "si", $username_in, $id);
        mysqli_stmt_execute($stmt_check);
        $res_check = mysqli_stmt_get_result($stmt_check);
        if (mysqli_num_rows($res_check) > 0) {
            $error = "Username '$username_in' sudah digunakan user lain!";
        }
        mysqli_stmt_close($stmt_check);

        if (empty($error)) {
            // Jika is_default diset ke 1, reset is_default user lain menjadi 0
            if ($is_default_in == 1) {
                mysqli_query($koneksi, "UPDATE users SET is_default = 0");
            }

            if ($is_edit) {
                // Update User Existing
                if (!empty($password_in)) {
                    $hashed_pw = password_hash($password_in, PASSWORD_DEFAULT);
                    $stmt_u = mysqli_prepare($koneksi, "UPDATE users SET username = ?, password = ?, role = ?, is_default = ? WHERE id = ?");
                    mysqli_stmt_bind_param($stmt_u, "sssii", $username_in, $hashed_pw, $role_in, $is_default_in, $id);
                } else {
                    $stmt_u = mysqli_prepare($koneksi, "UPDATE users SET username = ?, role = ?, is_default = ? WHERE id = ?");
                    mysqli_stmt_bind_param($stmt_u, "ssii", $username_in, $role_in, $is_default_in, $id);
                }
                mysqli_stmt_execute($stmt_u);
                mysqli_stmt_close($stmt_u);

                // Update CV info jika ada
                $stmt_cv_chk = mysqli_prepare($koneksi, "SELECT id FROM cv WHERE user_id = ? LIMIT 1");
                mysqli_stmt_bind_param($stmt_cv_chk, "i", $id);
                mysqli_stmt_execute($stmt_cv_chk);
                $res_cv_chk = mysqli_stmt_get_result($stmt_cv_chk);

                if (mysqli_num_rows($res_cv_chk) > 0) {
                    $stmt_cv = mysqli_prepare($koneksi, "UPDATE cv SET nama = ?, profesi = ? WHERE user_id = ?");
                    mysqli_stmt_bind_param($stmt_cv, "ssi", $nama_in, $profesi_in, $id);
                    mysqli_stmt_execute($stmt_cv);
                    mysqli_stmt_close($stmt_cv);
                } else {
                    $stmt_cv = mysqli_prepare($koneksi, "INSERT INTO cv (user_id, nama, profesi, profil, email, telepon, alamat, pendidikan, pengalaman, project, hobi, foto) VALUES (?, ?, ?, 'Profil belum diisi', '-', '-', '-', '-', '-', '-', '-', 'default.png')");
                    mysqli_stmt_bind_param($stmt_cv, "iss", $id, $nama_in, $profesi_in);
                    mysqli_stmt_execute($stmt_cv);
                    mysqli_stmt_close($stmt_cv);
                }

                header("Location: users.php?msg=" . urlencode("User berhasil diperbarui."));
                exit();

            } else {
                // Tambah User Baru
                $hashed_pw = password_hash($password_in, PASSWORD_DEFAULT);
                $stmt_ins = mysqli_prepare($koneksi, "INSERT INTO users (username, password, role, is_default) VALUES (?, ?, ?, ?)");
                mysqli_stmt_bind_param($stmt_ins, "sssi", $username_in, $hashed_pw, $role_in, $is_default_in);
                mysqli_stmt_execute($stmt_ins);
                $new_user_id = mysqli_insert_id($koneksi);
                mysqli_stmt_close($stmt_ins);

                // Buat record CV default untuk user baru
                $nama_val = !empty($nama_in) ? $nama_in : $username_in;
                $profesi_val = !empty($profesi_in) ? $profesi_in : 'Web Developer';

                $stmt_cv_ins = mysqli_prepare($koneksi, "INSERT INTO cv (user_id, nama, profesi, profil, email, telepon, alamat, pendidikan, pengalaman, project, hobi, foto) VALUES (?, ?, ?, 'Halo, saya baru saja mendaftar di portal CV!', 'email@domain.com', '08123456789', 'Indonesia', 'Pendidikan belum diisi', 'Pengalaman belum diisi', 'Project belum diisi', 'Hobi belum diisi', 'default.png')");
                mysqli_stmt_bind_param($stmt_cv_ins, "iss", $new_user_id, $nama_val, $profesi_val);
                mysqli_stmt_execute($stmt_cv_ins);
                mysqli_stmt_close($stmt_cv_ins);

                header("Location: users.php?msg=" . urlencode("User baru berhasil ditambahkan!"));
                exit();
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?php echo $is_edit ? 'Edit User' : 'Tambah User Baru'; ?> - Admin Project CV</title>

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
        <a href="users.php" class="nav-link">Kelola User</a>
      </li>
    </ul>
    <ul class="navbar-nav ml-auto">
      <li class="nav-item">
        <a class="nav-link text-danger" href="../logout.php"><i class="fas fa-sign-out-alt mr-1"></i> Logout</a>
      </li>
    </ul>
  </nav>

  <!-- Sidebar -->
  <aside class="main-sidebar sidebar-dark-primary elevation-4">
    <a href="dashboard.php" class="brand-link">
      <i class="fas fa-id-card brand-image mt-1 ml-3 mr-2"></i>
      <span class="brand-text font-weight-light">Project <b>CV Admin</b></span>
    </a>
    <div class="sidebar">
      <div class="user-panel mt-3 pb-3 mb-3 d-flex">
        <div class="image"><img src="../assets/images/default.png" class="img-circle elevation-2" alt="User Image"></div>
        <div class="info"><a href="#" class="d-block"><?php echo htmlspecialchars($_SESSION['username']); ?> <span class="badge badge-success ml-1">Admin</span></a></div>
      </div>
      <nav class="mt-2">
        <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu">
          <li class="nav-item"><a href="dashboard.php" class="nav-link"><i class="nav-icon fas fa-tachometer-alt"></i><p>Dashboard</p></a></li>
          <li class="nav-item"><a href="users.php" class="nav-link active"><i class="nav-icon fas fa-users"></i><p>Kelola User</p></a></li>
          <li class="nav-header">AKUN</li>
          <li class="nav-item"><a href="../logout.php" class="nav-link text-danger"><i class="nav-icon fas fa-sign-out-alt"></i><p>Logout</p></a></li>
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
            <h1 class="m-0 font-weight-bold"><?php echo $is_edit ? 'Edit Data User' : 'Form Tambah User Baru'; ?></h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="users.php">Kelola User</a></li>
              <li class="breadcrumb-item active"><?php echo $is_edit ? 'Edit User' : 'Tambah User'; ?></li>
            </ol>
          </div>
        </div>
      </div>
    </div>

    <!-- Main content -->
    <div class="content">
      <div class="container-fluid">
        
        <?php if (!empty($error)): ?>
          <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-triangle mr-1"></i> <?php echo htmlspecialchars($error); ?>
            <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
          </div>
        <?php endif; ?>

        <div class="row">
          <div class="col-md-8 offset-md-2">
            <div class="card card-primary">
              <div class="card-header">
                <h3 class="card-title font-weight-bold">
                  <i class="fas <?php echo $is_edit ? 'fa-user-edit' : 'fa-user-plus'; ?> mr-1"></i> 
                  <?php echo $is_edit ? 'Edit Pengguna ID #' . $id : 'Isi Form Untuk Menambah User Baru'; ?>
                </h3>
              </div>

              <form action="user_form.php<?php echo $is_edit ? '?id='.$id : ''; ?>" method="post">
                <div class="card-body">

                  <div class="form-group">
                    <label for="username">Username <span class="text-danger">*</span></label>
                    <input type="text" name="username" id="username" class="form-control" value="<?php echo htmlspecialchars($username); ?>" required placeholder="Masukkan username">
                    <small class="form-text text-muted">Username akan digunakan untuk login dan URL profile (contoh: localhost/project_cv/username)</small>
                  </div>

                  <div class="form-group">
                    <label for="password">
                      Password <?php echo $is_edit ? '<span class="text-muted font-weight-normal">(Kosongkan jika tidak ingin mengubah password)</span>' : '<span class="text-danger">*</span>'; ?>
                    </label>
                    <input type="password" name="password" id="password" class="form-control" placeholder="<?php echo $is_edit ? 'Masukkan password baru untuk mereset' : 'Masukkan password'; ?>" <?php echo $is_edit ? '' : 'required'; ?>>
                  </div>

                  <div class="form-group">
                    <label for="role">Role / Level Akses <span class="text-danger">*</span></label>
                    <select name="role" id="role" class="form-control" required>
                      <option value="user" <?php echo $role === 'user' ? 'selected' : ''; ?>>User (Pengguna Biasa / Pemilik CV)</option>
                      <option value="admin" <?php echo $role === 'admin' ? 'selected' : ''; ?>>Admin (Pengelola Sistem)</option>
                    </select>
                  </div>

                  <hr>

                  <h5 class="font-weight-bold text-primary mb-3"><i class="fas fa-id-card mr-1"></i> Data Awal Profil CV</h5>

                  <div class="form-group">
                    <label for="nama">Nama Lengkap</label>
                    <input type="text" name="nama" id="nama" class="form-control" value="<?php echo htmlspecialchars($nama); ?>" placeholder="Contoh: Budi Santoso">
                  </div>

                  <div class="form-group">
                    <label for="profesi">Profesi / Judul Subtitle</label>
                    <input type="text" name="profesi" id="profesi" class="form-control" value="<?php echo htmlspecialchars($profesi); ?>" placeholder="Contoh: Web Developer & Graphic Designer">
                  </div>

                  <div class="form-group">
                    <div class="custom-control custom-checkbox">
                      <input type="checkbox" class="custom-control-input" id="is_default" name="is_default" value="1" <?php echo $is_default == 1 ? 'checked' : ''; ?>>
                      <label class="custom-control-label font-weight-bold" for="is_default">Jadikan CV user ini sebagai Tampilan Default Utama di localhost/project_cv</label>
                    </div>
                  </div>

                </div>

                <div class="card-footer d-flex justify-content-between">
                  <a href="users.php" class="btn btn-secondary"><i class="fas fa-arrow-left mr-1"></i> Batal</a>
                  <button type="submit" class="btn btn-primary font-weight-bold">
                    <i class="fas fa-save mr-1"></i> <?php echo $is_edit ? 'Simpan Perubahan' : 'Tambah User Baru'; ?>
                  </button>
                </div>
              </form>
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
