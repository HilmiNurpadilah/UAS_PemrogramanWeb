<?php
session_start();
require_once __DIR__ . '/../koneksi.php';

// Auth Protection: Must be logged in as User (or Admin editing own profile)
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$username = $_SESSION['username'];
$msg = $_GET['msg'] ?? '';
$error = $_GET['error'] ?? '';

// Fetch User's CV Data
$stmt = mysqli_prepare($koneksi, "SELECT * FROM cv WHERE user_id = ? LIMIT 1");
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$cv = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

// If CV doesn't exist yet, create an empty record for safety
if (!$cv) {
    $stmt_init = mysqli_prepare($koneksi, "INSERT INTO cv (user_id, nama, profesi, profil, email, telepon, alamat, pendidikan, pengalaman, project, hobi, foto) VALUES (?, ?, 'Developer', 'Profil baru', 'email@example.com', '-', '-', '-', '-', '-', '-', 'default.png')");
    mysqli_stmt_bind_param($stmt_init, "is", $user_id, $username);
    mysqli_stmt_execute($stmt_init);
    mysqli_stmt_close($stmt_init);

    // Re-fetch
    $stmt = mysqli_prepare($koneksi, "SELECT * FROM cv WHERE user_id = ? LIMIT 1");
    mysqli_stmt_bind_param($stmt, "i", $user_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $cv = mysqli_fetch_assoc($result);
    mysqli_stmt_close($stmt);
}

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
  <title>Edit CV - Project CV</title>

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
        <a href="edit_cv.php" class="nav-link active font-weight-bold">Edit CV</a>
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
      <span class="brand-text font-weight-light">User <b>Panel CV</b></span>
    </a>

    <div class="sidebar">
      <div class="user-panel mt-3 pb-3 mb-3 d-flex">
        <div class="image">
          <img src="<?php echo $fotoUrl; ?>" class="img-circle elevation-2" style="width:34px; height:34px; object-fit:cover;" alt="User Image">
        </div>
        <div class="info">
          <a href="#" class="d-block"><?php echo htmlspecialchars($username); ?></a>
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
            <a href="edit_cv.php" class="nav-link active">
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
            <h1 class="m-0 font-weight-bold">Edit Curriculum Vitae (CV)</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="dashboard.php">User</a></li>
              <li class="breadcrumb-item active">Edit CV</li>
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
            <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
          </div>
        <?php endif; ?>

        <?php if (!empty($error)): ?>
          <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-triangle mr-1"></i> <?php echo htmlspecialchars($error); ?>
            <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
          </div>
        <?php endif; ?>

        <div class="card card-warning card-outline">
          <div class="card-header">
            <h3 class="card-title font-weight-bold"><i class="fas fa-user-edit mr-1"></i> Form Pengisian Data CV</h3>
          </div>

          <form action="update_cv.php" method="post" enctype="multipart/form-data">
            <div class="card-body">

              <!-- Upload Foto Profil -->
              <div class="row mb-4 align-items-center">
                <div class="col-md-3 text-center">
                  <label class="d-block font-weight-bold">Foto Profil Saat Ini</label>
                  <img src="<?php echo $fotoUrl; ?>" class="img-circle elevation-2 mb-2" style="width: 130px; height: 130px; object-fit: cover; border: 3px solid #ffc107;" alt="Foto Profil Current">
                </div>
                <div class="col-md-9">
                  <div class="form-group">
                    <label for="foto">Upload Foto Profil Baru</label>
                    <div class="custom-file">
                      <input type="file" name="foto" class="custom-file-input" id="foto" accept=".jpg,.jpeg,.png">
                      <label class="custom-file-label" for="foto">Pilih file foto (JPG, JPEG, PNG)</label>
                    </div>
                    <small class="form-text text-muted"><i class="fas fa-info-circle"></i> Format foto: <strong>JPG, JPEG, PNG</strong>. Ukuran file maksimal: <strong>2 MB</strong>. Jika tidak mengunggah foto baru, foto lama tetap digunakan.</small>
                  </div>
                </div>
              </div>

              <hr>

              <!-- Identitas Diri -->
              <h5 class="font-weight-bold text-primary mb-3"><i class="fas fa-id-card mr-1"></i> Identitas & Kontak</h5>

              <div class="row">
                <div class="col-md-6">
                  <div class="form-group">
                    <label for="nama">Nama Lengkap <span class="text-danger">*</span></label>
                    <input type="text" name="nama" id="nama" class="form-control" value="<?php echo htmlspecialchars($cv['nama'] ?? ''); ?>" required placeholder="Masukkan Nama Lengkap">
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="form-group">
                    <label for="profesi">Profesi / Subtitle <span class="text-danger">*</span></label>
                    <input type="text" name="profesi" id="profesi" class="form-control" value="<?php echo htmlspecialchars($cv['profesi'] ?? ''); ?>" required placeholder="Contoh: Web Developer & UI/UX Designer">
                  </div>
                </div>
              </div>

              <div class="form-group">
                <label for="profil">Profil Ringkas / Deskripsi Diri</label>
                <textarea name="profil" id="profil" class="form-control" rows="4" placeholder="Jelaskan mengenai diri Anda secara ringkas..."><?php echo htmlspecialchars($cv['profil'] ?? ''); ?></textarea>
              </div>

              <div class="row">
                <div class="col-md-4">
                  <div class="form-group">
                    <label for="email">Alamat Email <span class="text-danger">*</span></label>
                    <input type="email" name="email" id="email" class="form-control" value="<?php echo htmlspecialchars($cv['email'] ?? ''); ?>" required placeholder="nama@email.com">
                  </div>
                </div>
                <div class="col-md-4">
                  <div class="form-group">
                    <label for="telepon">Nomor Telepon / WA <span class="text-danger">*</span></label>
                    <input type="text" name="telepon" id="telepon" class="form-control" value="<?php echo htmlspecialchars($cv['telepon'] ?? ''); ?>" required placeholder="08xxxxxxxxxx">
                  </div>
                </div>
                <div class="col-md-4">
                  <div class="form-group">
                    <label for="alamat">Alamat Lengkap <span class="text-danger">*</span></label>
                    <input type="text" name="alamat" id="alamat" class="form-control" value="<?php echo htmlspecialchars($cv['alamat'] ?? ''); ?>" required placeholder="Kota, Provinsi, Negara">
                  </div>
                </div>
              </div>

              <hr>

              <!-- Detail CV -->
              <h5 class="font-weight-bold text-primary mb-3"><i class="fas fa-graduation-cap mr-1"></i> Detail Riwayat & Skill</h5>

              <div class="form-group">
                <label for="pendidikan">Riwayat Pendidikan</label>
                <textarea name="pendidikan" id="pendidikan" class="form-control" rows="4" placeholder="Tuliskan riwayat pendidikan Anda (Gunakan baris baru untuk setiap tingkat)..."><?php echo htmlspecialchars($cv['pendidikan'] ?? ''); ?></textarea>
              </div>

              <div class="form-group">
                <label for="pengalaman">Pengalaman Kerja / Organisasi</label>
                <textarea name="pengalaman" id="pengalaman" class="form-control" rows="4" placeholder="Tuliskan pengalaman kerja atau organisasi..."><?php echo htmlspecialchars($cv['pengalaman'] ?? ''); ?></textarea>
              </div>

              <div class="form-group">
                <label for="project">Portofolio & Project (Gunakan format: Judul Project - Deskripsi singkat)</label>
                <textarea name="project" id="project" class="form-control" rows="4" placeholder="Website Portal CV - Dibuat dengan PHP & MySQL&#10;Landing Page Produk - Dibuat dengan HTML5 & Bootstrap"><?php echo htmlspecialchars($cv['project'] ?? ''); ?></textarea>
              </div>

              <div class="form-group">
                <label for="hobi">Minat & Hobi</label>
                <textarea name="hobi" id="hobi" class="form-control" rows="3" placeholder="Contoh: Coding, Desain Grafis, Membaca Buku, Traveling"><?php echo htmlspecialchars($cv['hobi'] ?? ''); ?></textarea>
              </div>

            </div>

            <div class="card-footer d-flex justify-content-between">
              <a href="dashboard.php" class="btn btn-secondary"><i class="fas fa-arrow-left mr-1"></i> Batal</a>
              <button type="submit" class="btn btn-success font-weight-bold px-4">
                <i class="fas fa-save mr-1"></i> Simpan & Update CV
              </button>
            </div>
          </form>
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
<script>
  // Update custom file label on file selection
  $(".custom-file-input").on("change", function() {
    var fileName = $(this).val().split("\\").pop();
    $(this).siblings(".custom-file-label").addClass("selected").html(fileName);
  });
</script>
</body>
</html>
