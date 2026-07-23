<?php
// Start session if not started
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/koneksi.php';

// Ambil route dari parameter GET atau parse URI
$route = isset($_GET['route']) ? trim($_GET['route'], '/') : '';

// Jika route mengarah ke file php spesifik (misal: login.php, logout.php, profile.php), sertakan file tersebut jika ada
if (!empty($route) && file_exists(__DIR__ . '/' . $route)) {
    require_once __DIR__ . '/' . $route;
    exit();
}

// Logika routing CV
if (empty($route) || $route === 'index.php') {
    // Tampilkan CV Default (is_default = 1)
    $stmt = mysqli_prepare($koneksi, "SELECT u.id, u.username, u.role, u.is_default, c.* FROM users u LEFT JOIN cv c ON u.id = c.user_id WHERE u.is_default = 1 LIMIT 1");
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $userData = mysqli_fetch_assoc($result);
    mysqli_stmt_close($stmt);

    // Fallback jika belum ada user default
    if (!$userData) {
        $stmt = mysqli_prepare($koneksi, "SELECT u.id, u.username, u.role, u.is_default, c.* FROM users u LEFT JOIN cv c ON u.id = c.user_id LIMIT 1");
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $userData = mysqli_fetch_assoc($result);
        mysqli_stmt_close($stmt);
    }

    if ($userData) {
        $row = $userData;
        require __DIR__ . '/profile.php';
        exit();
    } else {
        die("Belum ada data user / CV di database.");
    }
} else {
    // Cari user berdasarkan username
    $username_param = $route;
    $stmt = mysqli_prepare($koneksi, "SELECT u.id, u.username, u.role, u.is_default, c.* FROM users u LEFT JOIN cv c ON u.id = c.user_id WHERE u.username = ? LIMIT 1");
    mysqli_stmt_bind_param($stmt, "s", $username_param);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $userData = mysqli_fetch_assoc($result);
    mysqli_stmt_close($stmt);

    if ($userData) {
        $row = $userData;
        require __DIR__ . '/profile.php';
        exit();
    } else {
        // Tampilan 404 jika username tidak ditemukan
        http_response_code(404);
        ?>
        <!DOCTYPE html>
        <html lang="id">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>User Tidak Ditemukan - Project CV</title>
            <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
            <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free/css/all.min.css">
            <style>
                body {
                    background: linear-gradient(135deg, #1d2671, #c33764);
                    height: 100vh;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    color: white;
                    font-family: 'Segoe UI', sans-serif;
                }
                .error-card {
                    background: rgba(255, 255, 255, 0.95);
                    color: #333;
                    border-radius: 15px;
                    padding: 40px;
                    text-align: center;
                    max-width: 500px;
                    box-shadow: 0 15px 35px rgba(0,0,0,0.3);
                }
            </style>
        </head>
        <body>
            <div class="error-card">
                <i class="fas fa-user-slash text-danger fa-5x mb-3"></i>
                <h2>User Tidak Ditemukan</h2>
                <p class="text-muted mb-4">Maaf, profil CV untuk username <strong>"<?php echo htmlspecialchars($username_param); ?>"</strong> tidak dapat ditemukan di sistem kami.</p>
                <a href="/project_cv/" class="btn btn-primary btn-pill"><i class="fas fa-home"></i> Kembali ke Beranda</a>
            </div>
        </body>
        </html>
        <?php
        exit();
    }
}
?>
