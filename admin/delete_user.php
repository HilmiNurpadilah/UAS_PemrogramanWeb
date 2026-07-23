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
    // Cegah admin menghapus dirinya sendiri yang sedang login
    if ($id == $_SESSION['user_id']) {
        header("Location: users.php?msg=" . urlencode("Anda tidak dapat menghapus akun admin yang sedang aktif!"));
        exit();
    }

    // Ambil nama foto user jika ada untuk dibersihkan dari server
    $stmt_f = mysqli_prepare($koneksi, "SELECT foto FROM cv WHERE user_id = ? LIMIT 1");
    mysqli_stmt_bind_param($stmt_f, "i", $id);
    mysqli_stmt_execute($stmt_f);
    $res_f = mysqli_stmt_get_result($stmt_f);
    if ($row_f = mysqli_fetch_assoc($res_f)) {
        if (!empty($row_f['foto']) && $row_f['foto'] !== 'default.png') {
            $filePath = __DIR__ . '/../assets/images/' . $row_f['foto'];
            if (file_exists($filePath)) {
                @unlink($filePath);
            }
        }
    }
    mysqli_stmt_close($stmt_f);

    // Hapus User (ON DELETE CASCADE otomatis menghapus data di tabel cv)
    $stmt = mysqli_prepare($koneksi, "DELETE FROM users WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    if (mysqli_stmt_execute($stmt)) {
        $msg = "User berhasil dihapus dari sistem.";
    } else {
        $msg = "Gagal menghapus user: " . mysqli_error($koneksi);
    }
    mysqli_stmt_close($stmt);
} else {
    $msg = "ID User tidak valid!";
}

header("Location: users.php?msg=" . urlencode($msg));
exit();
?>
