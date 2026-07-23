<?php
session_start();
require_once __DIR__ . '/../koneksi.php';

// Auth Protection: Must be logged in as Admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id > 0) {
    // Reset semua user is_default menjadi 0
    mysqli_query($koneksi, "UPDATE users SET is_default = 0");

    // Set user terpilih is_default menjadi 1
    $stmt = mysqli_prepare($koneksi, "UPDATE users SET is_default = 1 WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    
    if (mysqli_stmt_execute($stmt)) {
        // Ambil username untuk notifikasi
        $stmt_u = mysqli_prepare($koneksi, "SELECT username FROM users WHERE id = ? LIMIT 1");
        mysqli_stmt_bind_param($stmt_u, "i", $id);
        mysqli_stmt_execute($stmt_u);
        $res_u = mysqli_stmt_get_result($stmt_u);
        $u_row = mysqli_fetch_assoc($res_u);
        $username = $u_row['username'] ?? 'User';
        mysqli_stmt_close($stmt_u);

        $msg = "CV milik $username berhasil diset sebagai tampilan CV Default!";
    } else {
        $msg = "Gagal mengubah CV Default: " . mysqli_error($koneksi);
    }
    mysqli_stmt_close($stmt);
} else {
    $msg = "ID User tidak valid!";
}

header("Location: users.php?msg=" . urlencode($msg));
exit();
?>
