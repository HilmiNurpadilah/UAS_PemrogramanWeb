<?php
// Prevent direct access without router setting $row
if (!isset($row)) {
    require_once __DIR__ . '/router.php';
    exit();
}

// Cek foto profil
$fotoFilename = !empty($row['foto']) ? $row['foto'] : 'default.png';
$fotoPathLocal = __DIR__ . '/assets/images/' . $fotoFilename;
if (!file_exists($fotoPathLocal) || is_dir($fotoPathLocal)) {
    $fotoUrl = 'assets/images/default.png';
} else {
    $fotoUrl = 'assets/images/' . htmlspecialchars($fotoFilename);
}

// Session check untuk menentukan tombol navigasi atas
$isLoggedIn = isset($_SESSION['user_id']);
$loggedInRole = $_SESSION['role'] ?? '';
$loggedInUserId = $_SESSION['user_id'] ?? null;
$isOwner = $isLoggedIn && ($loggedInUserId == $row['user_id']);
$isAdmin = $isLoggedIn && ($loggedInRole === 'admin');
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>CV <?php echo htmlspecialchars($row['nama'] ?? 'Pengguna'); ?> - Project CV</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- AdminLTE, Bootstrap, Font Awesome -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free/css/all.min.css">
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">

  <!-- AOS Animation -->
  <link rel="stylesheet" href="https://unpkg.com/aos@2.3.1/dist/aos.css"/>

  <style>
    body {
      background: linear-gradient(135deg, #1d2671, #c33764);
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      min-height: 100vh;
    }

    .cv-container {
      position: relative;
      padding-top: 20px;
    }

    .action-nav {
      display: flex;
      justify-content: flex-end;
      gap: 10px;
      margin-bottom: 15px;
    }

    .cv-card {
      margin-top: 10px;
      margin-bottom: 40px;
      border-radius: 20px;
      overflow: hidden;
      box-shadow: 0 15px 35px rgba(0,0,0,0.35);
      border: none;
    }

    .profile-header {
      background: linear-gradient(135deg, #007bff, #6610f2);
      color: white;
      padding: 45px 20px;
      text-align: center;
      position: relative;
      overflow: hidden;
    }

    .profile-header::before {
      content: "";
      position: absolute;
      width: 220%;
      height: 220%;
      background: rgba(255,255,255,0.08);
      transform: rotate(45deg);
      top: -70%;
      left: -60%;
    }

    .profile-header * {
      position: relative;
      z-index: 1;
    }

    .profile-img {
      width: 150px;
      height: 150px;
      object-fit: cover;
      border-radius: 50%;
      border: 5px solid white;
      margin-bottom: 18px;
      box-shadow: 0 8px 20px rgba(0,0,0,0.3);
      transition: transform 0.3s ease;
    }

    .profile-img:hover {
      transform: scale(1.05);
    }

    .section-title {
      color: #007bff;
      border-bottom: 2px solid #007bff;
      padding-bottom: 6px;
      margin-bottom: 18px;
      font-weight: bold;
    }

    .info-box-custom {
      transition: 0.3s;
      border-radius: 12px;
      overflow: hidden;
    }

    .info-box-custom:hover {
      transform: translateY(-5px);
      box-shadow: 0 10px 25px rgba(0,0,0,0.15);
    }

    .skill-bar {
      margin-bottom: 15px;
    }

    .skill-bar p {
      margin-bottom: 5px;
      font-weight: bold;
    }

    .progress {
      height: 20px;
      border-radius: 20px;
      overflow: hidden;
      background-color: #e9ecef;
    }

    .progress-bar {
      font-size: 12px;
      font-weight: bold;
    }

    .list-group-item {
      transition: 0.3s;
      border-radius: 8px !important;
      margin-bottom: 8px;
      border: 1px solid #eef2f5;
    }

    .list-group-item:hover {
      background-color: #f4f6f9;
      transform: translateX(5px);
    }

    .contact-item {
      margin-bottom: 14px;
      font-size: 16px;
      display: flex;
      align-items: center;
    }

    .contact-item i {
      color: #007bff;
      width: 30px;
      font-size: 18px;
    }

    .card-outline {
      transition: 0.3s;
      border-radius: 12px;
    }

    .card-outline:hover {
      transform: translateY(-5px);
      box-shadow: 0 8px 20px rgba(0,0,0,0.15);
    }

    footer {
      background-color: #f4f6f9;
      padding: 18px;
      text-align: center;
      font-weight: bold;
      color: #6c757d;
      border-top: 1px solid #dee2e6;
    }

    .badge-default-cv {
      background: rgba(255, 255, 255, 0.25);
      color: #fff;
      padding: 4px 12px;
      border-radius: 20px;
      font-size: 12px;
      text-transform: uppercase;
      letter-spacing: 1px;
    }
  </style>
</head>

<body>

  <div class="container cv-container">
    
    <!-- Tombol Navigasi Atas -->
    <div class="action-nav">
      <?php if ($isLoggedIn): ?>
        <?php if ($isAdmin): ?>
          <a href="/project_cv/admin/dashboard.php" class="btn btn-light btn-rounded shadow-sm font-weight-bold">
            <i class="fas fa-user-shield text-primary"></i> Admin Dashboard
          </a>
        <?php else: ?>
          <a href="/project_cv/user/dashboard.php" class="btn btn-light btn-rounded shadow-sm font-weight-bold">
            <i class="fas fa-tachometer-alt text-info"></i> User Dashboard
          </a>
        <?php endif; ?>

        <?php if ($isOwner): ?>
          <a href="/project_cv/user/edit_cv.php" class="btn btn-warning btn-rounded shadow-sm font-weight-bold">
            <i class="fas fa-edit"></i> Edit CV Saya
          </a>
        <?php endif; ?>

        <a href="/project_cv/logout.php" class="btn btn-danger btn-rounded shadow-sm font-weight-bold">
          <i class="fas fa-sign-out-alt"></i> Logout
        </a>
      <?php else: ?>
        <a href="/project_cv/login.php" class="btn btn-success btn-rounded shadow-sm font-weight-bold px-4">
          <i class="fas fa-sign-in-alt"></i> Login System
        </a>
      <?php endif; ?>
    </div>

    <div class="card cv-card">

      <!-- Header Profile -->
      <div class="profile-header">
        <?php if (!empty($row['is_default']) && $row['is_default'] == 1): ?>
          <div class="mb-2">
            <span class="badge-default-cv"><i class="fas fa-star text-warning"></i> Default System CV</span>
          </div>
        <?php endif; ?>
        
        <img src="<?php echo $fotoUrl; ?>" class="profile-img" alt="Foto Profil <?php echo htmlspecialchars($row['nama'] ?? ''); ?>">
        <h1 class="font-weight-bold mb-1"><?php echo htmlspecialchars($row['nama'] ?? 'Belum Ada Nama'); ?></h1>
        <p class="lead mb-0"><?php echo htmlspecialchars($row['profesi'] ?? 'Belum Ada Profesi'); ?></p>
      </div>

      <div class="card-body p-4">
        <div class="row">

          <!-- Kolom Kiri -->
          <div class="col-md-4" data-aos="fade-right">

            <h4 class="section-title">
              <i class="fas fa-user"></i> Profil Ringkas
            </h4>
            <p class="text-justify">
              <?php echo nl2br(htmlspecialchars($row['profil'] ?? '-')); ?>
            </p>

            <h4 class="section-title mt-4">
              <i class="fas fa-address-book"></i> Informasi Kontak
            </h4>

            <div class="contact-item">
              <i class="fas fa-envelope"></i> <span><?php echo htmlspecialchars($row['email'] ?? '-'); ?></span>
            </div>

            <div class="contact-item">
              <i class="fas fa-phone"></i> <span><?php echo htmlspecialchars($row['telepon'] ?? '-'); ?></span>
            </div>

            <div class="contact-item">
              <i class="fas fa-map-marker-alt"></i> <span><?php echo htmlspecialchars($row['alamat'] ?? '-'); ?></span>
            </div>

            <h4 class="section-title mt-4">
              <i class="fas fa-code"></i> Keahlian Utama
            </h4>

            <div class="skill-bar">
              <p class="d-flex justify-content-between"><span>HTML5 & CSS3</span> <span>90%</span></p>
              <div class="progress">
                <div class="progress-bar bg-primary" style="width: 90%">90%</div>
              </div>
            </div>

            <div class="skill-bar">
              <p class="d-flex justify-content-between"><span>PHP Native & MySQL</span> <span>85%</span></p>
              <div class="progress">
                <div class="progress-bar bg-success" style="width: 85%">85%</div>
              </div>
            </div>

            <div class="skill-bar">
              <p class="d-flex justify-content-between"><span>JavaScript & jQuery</span> <span>75%</span></p>
              <div class="progress">
                <div class="progress-bar bg-warning" style="width: 75%">75%</div>
              </div>
            </div>

            <div class="skill-bar">
              <p class="d-flex justify-content-between"><span>Bootstrap 4 & AdminLTE</span> <span>88%</span></p>
              <div class="progress">
                <div class="progress-bar bg-info" style="width: 88%">88%</div>
              </div>
            </div>

          </div>

          <!-- Kolom Kanan -->
          <div class="col-md-8" data-aos="fade-left">

            <h4 class="section-title">
              <i class="fas fa-graduation-cap"></i> Riwayat Pendidikan
            </h4>

            <div class="card info-box-custom shadow-sm border-left-primary">
              <div class="card-body">
                <?php echo nl2br(htmlspecialchars($row['pendidikan'] ?? '-')); ?>
              </div>
            </div>

            <h4 class="section-title mt-4">
              <i class="fas fa-briefcase"></i> Pengalaman Kerja / Organisasi
            </h4>

            <div class="card card-outline card-primary shadow-sm">
              <div class="card-body">
                <?php echo nl2br(htmlspecialchars($row['pengalaman'] ?? '-')); ?>
              </div>
            </div>

            <h4 class="section-title mt-4">
              <i class="fas fa-folder-open"></i> Portfolio & Project
            </h4>

            <ul class="list-group shadow-sm">
              <?php
              $projectText = $row['project'] ?? '';
              $projects = explode("\n", $projectText);
              $hasProject = false;
              foreach ($projects as $proj) {
                  $proj = trim($proj);
                  if ($proj !== '') {
                      $hasProject = true;
                      $parts = explode("-", $proj, 2);
                      if (count($parts) == 2) {
                          echo '<li class="list-group-item"><strong><i class="fas fa-check-circle text-success mr-2"></i>' . htmlspecialchars(trim($parts[0])) . '</strong><br><span class="text-muted ml-4">' . htmlspecialchars(trim($parts[1])) . '</span></li>';
                      } else {
                          echo '<li class="list-group-item"><i class="fas fa-check-circle text-success mr-2"></i>' . htmlspecialchars($proj) . '</li>';
                      }
                  }
              }
              if (!$hasProject) {
                  echo '<li class="list-group-item text-muted">Belum ada project yang ditambahkan.</li>';
              }
              ?>
            </ul>

            <h4 class="section-title mt-4">
              <i class="fas fa-star"></i> Minat & Hobi
            </h4>

            <div class="card shadow-sm">
              <div class="card-body">
                <?php echo nl2br(htmlspecialchars($row['hobi'] ?? '-')); ?>
              </div>
            </div>

          </div>
        </div>
      </div>

      <footer>
        © <?php echo date("Y"); ?> <?php echo htmlspecialchars($row['nama'] ?? 'User'); ?> - Project CV UAS Pemrograman Internet
      </footer>

    </div>
  </div>

  <!-- Scripts -->
  <script src="https://cdn.jsdelivr.net/npm/jquery@3.6/dist/jquery.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>
  <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
  <script>
    AOS.init({
      duration: 800,
      once: true
    });
  </script>
</body>
</html>
