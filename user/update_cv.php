<?php
session_start();
require_once __DIR__ . '/../koneksi.php';

// Auth Protection: Must be logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: edit_cv.php");
    exit();
}

$user_id    = $_SESSION['user_id'];
$nama       = trim($_POST['nama'] ?? '');
$profesi    = trim($_POST['profesi'] ?? '');
$profil     = trim($_POST['profil'] ?? '');
$email      = trim($_POST['email'] ?? '');
$telepon    = trim($_POST['telepon'] ?? '');
$alamat     = trim($_POST['alamat'] ?? '');
$pendidikan = trim($_POST['pendidikan'] ?? '');
$pengalaman = trim($_POST['pengalaman'] ?? '');
$project    = trim($_POST['project'] ?? '');
$hobi       = trim($_POST['hobi'] ?? '');

$error = '';

// Ambil data foto lama terlebih dahulu
$stmt_old = mysqli_prepare($koneksi, "SELECT foto FROM cv WHERE user_id = ? LIMIT 1");
mysqli_stmt_bind_param($stmt_old, "i", $user_id);
mysqli_stmt_execute($stmt_old);
$res_old = mysqli_stmt_get_result($stmt_old);
$cv_old = mysqli_fetch_assoc($res_old);
$foto_nama = $cv_old['foto'] ?? 'default.png';
mysqli_stmt_close($stmt_old);

// Proses Upload Foto jika ada file baru diunggah
if (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
    $fileTmpPath   = $_FILES['foto']['tmp_name'];
    $fileName      = $_FILES['foto']['name'];
    $fileSize      = $_FILES['foto']['size'];
    $fileType      = $_FILES['foto']['type'];
    
    $fileNameCmps  = explode(".", $fileName);
    $fileExtension = strtolower(end($fileNameCmps));

    $allowedExtensions = array('jpg', 'jpeg', 'png');
    $maxFileSize       = 2 * 1024 * 1024; // 2 Megabytes

    if (!in_array($fileExtension, $allowedExtensions)) {
        $error = "Ekstensi file foto tidak diizinkan! Gunakan format JPG, JPEG, atau PNG.";
    } elseif ($fileSize > $maxFileSize) {
        $error = "Ukuran file foto terlalu besar! Maksimal 2 MB.";
    } else {
        // Buat nama file unik
        $newFileName = 'foto_' . $user_id . '_' . time() . '.' . $fileExtension;
        $uploadFileDir = __DIR__ . '/../assets/images/';

        if (!is_dir($uploadFileDir)) {
            mkdir($uploadFileDir, 0777, true);
        }

        $dest_path = $uploadFileDir . $newFileName;

        if (move_uploaded_file($fileTmpPath, $dest_path)) {
            // Hapus foto lama jika bukan default.png
            if (!empty($foto_nama) && $foto_nama !== 'default.png') {
                $old_file_path = $uploadFileDir . $foto_nama;
                if (file_exists($old_file_path)) {
                    @unlink($old_file_path);
                }
            }
            $foto_nama = $newFileName;
        } else {
            $error = "Terjadi kesalahan saat memindahkan file foto ke direktori tujuan!";
        }
    }
}

if (!empty($error)) {
    header("Location: edit_cv.php?error=" . urlencode($error));
    exit();
}

// Check jika data CV sudah ada atau belum
if ($cv_old) {
    $stmt = mysqli_prepare($koneksi, "UPDATE cv SET nama = ?, profesi = ?, profil = ?, email = ?, telepon = ?, alamat = ?, pendidikan = ?, pengalaman = ?, project = ?, hobi = ?, foto = ? WHERE user_id = ?");
    mysqli_stmt_bind_param($stmt, "sssssssssssi", $nama, $profesi, $profil, $email, $telepon, $alamat, $pendidikan, $pengalaman, $project, $hobi, $foto_nama, $user_id);
} else {
    $stmt = mysqli_prepare($koneksi, "INSERT INTO cv (user_id, nama, profesi, profil, email, telepon, alamat, pendidikan, pengalaman, project, hobi, foto) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "isssssssssss", $user_id, $nama, $profesi, $profil, $email, $telepon, $alamat, $pendidikan, $pengalaman, $project, $hobi, $foto_nama);
}

if (mysqli_stmt_execute($stmt)) {
    $msg = "Data CV berhasil diperbarui secara langsung!";
    header("Location: edit_cv.php?msg=" . urlencode($msg));
} else {
    $error = "Gagal memperbarui data CV: " . mysqli_error($koneksi);
    header("Location: edit_cv.php?error=" . urlencode($error));
}
mysqli_stmt_close($stmt);
exit();
?>
