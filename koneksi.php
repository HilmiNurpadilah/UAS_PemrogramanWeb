<?php
// Pengaturan Koneksi Database MySQL
$host = "localhost";
$user = "root";
$password = "";
$database = "project_cv";

// Membuat koneksi ke database MySQL
$koneksi = mysqli_connect($host, $user, $password, $database);

// Periksa apakah koneksi berhasil
if (!$koneksi) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

// Set karakter encoding ke UTF-8
mysqli_set_charset($koneksi, "utf8mb4");
?>