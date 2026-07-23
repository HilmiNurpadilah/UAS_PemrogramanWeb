-- ========================================================
-- Database Schema for Project CV (UAS Pemrograman Internet)
-- Database Name: project_cv
-- ========================================================

CREATE DATABASE IF NOT EXISTS `project_cv` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `project_cv`;

-- --------------------------------------------------------
-- Table structure for table `users`
-- --------------------------------------------------------

DROP TABLE IF EXISTS `cv`;
DROP TABLE IF EXISTS `users`;

CREATE TABLE `users` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `username` VARCHAR(50) NOT NULL UNIQUE,
  `password` VARCHAR(255) NOT NULL,
  `role` ENUM('admin', 'user') NOT NULL DEFAULT 'user',
  `is_default` TINYINT(1) NOT NULL DEFAULT 0,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------
-- Table structure for table `cv`
-- --------------------------------------------------------

CREATE TABLE `cv` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `user_id` INT NOT NULL UNIQUE,
  `nama` VARCHAR(100) NOT NULL,
  `profesi` VARCHAR(255) NOT NULL,
  `profil` TEXT NOT NULL,
  `email` VARCHAR(100) NOT NULL,
  `telepon` VARCHAR(50) NOT NULL,
  `alamat` TEXT NOT NULL,
  `pendidikan` TEXT NOT NULL,
  `pengalaman` TEXT NOT NULL,
  `project` TEXT NOT NULL,
  `hobi` TEXT NOT NULL,
  `foto` VARCHAR(255) DEFAULT 'default.png',
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------
-- Seed Data for `users`
-- Passwords:
-- admin   : admin123 ($2y$10$RM9ULW4m50ondiQ7VIxsGem72wNvWXua732KQWK3su8dgzyHZh.HK)
-- hilmi   : 12345    ($2y$10$dVNM.w9mhErLanoV6VRILeXpiGfYusfvtoVcgVP.wPbIH.Na6DLpi)
-- andi    : 12345    ($2y$10$dVNM.w9mhErLanoV6VRILeXpiGfYusfvtoVcgVP.wPbIH.Na6DLpi)
-- --------------------------------------------------------

INSERT INTO `users` (`id`, `username`, `password`, `role`, `is_default`, `created_at`) VALUES
(1, 'admin', '$2y$10$RM9ULW4m50ondiQ7VIxsGem72wNvWXua732KQWK3su8dgzyHZh.HK', 'admin', 0, NOW()),
(2, 'hilmi', '$2y$10$dVNM.w9mhErLanoV6VRILeXpiGfYusfvtoVcgVP.wPbIH.Na6DLpi', 'user', 1, NOW()),
(3, 'andi',  '$2y$10$dVNM.w9mhErLanoV6VRILeXpiGfYusfvtoVcgVP.wPbIH.Na6DLpi', 'user', 0, NOW());

-- --------------------------------------------------------
-- Seed Data for `cv`
-- --------------------------------------------------------

INSERT INTO `cv` (`id`, `user_id`, `nama`, `profesi`, `profil`, `email`, `telepon`, `alamat`, `pendidikan`, `pengalaman`, `project`, `hobi`, `foto`) VALUES
(1, 2, 'Hilmi Nurpadilah', 'Fullstack Web Developer & Student', 'Saya adalah seorang mahasiswa Teknik Informatika yang berdedikasi tinggi dengan ketertarikan mendalam pada web development, UI/UX design, dan arsitektur perangkat lunak.', 'hilmipdlh@email.com', '0891 2345 6789', 'Bandung, Jawa Barat, Indonesia', 'Teknik Informatika - Universitas Bale Bandung (2023 - Sekarang)\nSMK Negeri 1 Bandung - Rekayasa Perangkat Lunak (2020 - 2023)', 'Web Developer Intern di PT Teknologi Nusantara (2024)\n- Mengembangkan modul admin menggunakan PHP Native & MySQL\n- Merancang antarmuka berbasis Bootstrap & AdminLTE\n\nKetua Divisi Himpunan Mahasiswa Informatika (2024)\n- Mengkoordinasikan workshop pemrograman web untuk mahasiswa baru', 'Website Portal CV Online - Platform pembuatan dan manajemen CV multi-user berbasis PHP Native & MySQL.\nLanding Page Promosi Produk - Website responsif menggunakan HTML5, CSS3, dan JavaScript.\nSistem Informasi Inventory - Aplikasi pengolahan stok barang berbasis web.', 'Coding & Web Design\nMembaca Buku & Artikel Teknologi\nBermain Musik\nE-Sports', 'default.png'),
(2, 3, 'Andi Pratama', 'UI/UX Designer & Frontend Engineer', 'Seorang Frontend Engineer dan UI/UX Designer yang berfokus pada pembuatan tampilan antarmuka web yang modern, interaktif, dan mudah digunakan.', 'andi.pratama@email.com', '0812 9876 5432', 'Jakarta Selatan, DKI Jakarta', 'S1 Sistem Informasi - Universitas Indonesia (2022 - Sekarang)', 'Frontend Designer di Digital Creative Studio (2023 - Sekarang)\n- Membuat prototype interaktif dengan Figma\n- Mengimplementasikan desain Figma ke HTML/CSS/JavaScript', 'Aplikasi E-Commerce Redesign - Desain ulang UI/UX aplikasi belanja online.\nDashboard Analytics UI - Template dashboard dengan AdminLTE 3.', 'Desain Grafis & Digital Art\nFotografi\nTraveling', 'default.png');
