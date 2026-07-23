# Project CV Online Multi-User (UAS Pemrograman Internet)

Aplikasi **Web CV Online Multi-User** berbasis **PHP Native** dan **MySQL** yang dikembangkan menggunakan antarmuka modern **AdminLTE 3** dan **Bootstrap 4**. 

Aplikasi ini mendukung manajemen multi-user, di mana setiap user dapat memiliki dan mengelola tampilan CV digital mereka sendiri, serta dilengkapi dengan hak akses Admin untuk pengelolaan user dan penentuan tampilan CV default.

---

## 🚀 Fitur Utama

- **Public Front-End CV**: Halaman tampilan CV interaktif yang elegan dengan animasi (AOS), progress bar keahlian, card elevation, responsive layout, dan foto profil lingkaran.
- **Clean URL Routing (.htaccess & router.php)**:
  - `http://localhost/project_cv/` → Menampilkan CV Default yang dipilih Admin.
  - `http://localhost/project_cv/hilmi` → Menampilkan CV milik user **hilmi**.
  - `http://localhost/project_cv/andi` → Menampilkan CV milik user **andi**.
  - `http://localhost/project_cv/login.php` → Halaman Login Terpusat.
- **Hak Akses & Role Management (Multi User)**:
  - **Admin**: Dapat melihat seluruh data user, menambah user baru, mengubah data user, menghapus user, mereset password, serta menentukan CV default sistem.
  - **User**: Dapat mengedit data CV milik sendiri (Nama, Profesi, Profil, Email, Telepon, Alamat, Pendidikan, Pengalaman, Project, Hobi) dan mengunggah foto profil. Tidak dapat mengedit CV milik user lain.
- **Keamanan (Security)**:
  - Otentikasi Password menggunakan `password_hash()` dan `password_verify()`.
  - Pencegahan SQL Injection menggunakan **Prepared Statements (mysqli)**.
  - Proteksi Halaman Dashboard menggunakan **PHP Session**.
  - Validasi Upload File Foto (hanya JPG, JPEG, PNG dengan batasan ukuran maksimal 2 MB).

---

## 🛠️ Teknologi yang Digunakan

- **Language**: PHP Native (v7.4 / v8.x)
- **Database**: MySQL / MariaDB
- **Styling**: Bootstrap 4, AdminLTE 3, Vanilla CSS3, Font Awesome 5
- **Scripting**: JavaScript (ES6), jQuery, AOS (Animate On Scroll)
- **Server**: Apache (XAMPP Server with `mod_rewrite` enabled)

---

## 📂 Struktur Folder Project

```text
project_cv/
│
├── admin/
│      dashboard.php       # Dashboard utama Administrator
│      users.php           # Tabel manajemen data user
│      user_form.php       # Form Tambah & Edit User
│      delete_user.php     # Action script hapus user
│      set_default.php     # Action script menentukan CV default
│
├── user/
│      dashboard.php       # Dashboard utama Pengguna / Pemilik CV
│      edit_cv.php         # Form pengisian & edit data CV
│      update_cv.php       # Action script simpan & upload foto CV
│
├── assets/
│      css/
│         style.css        # Custom CSS tambahan
│      js/
│         main.js          # Custom JS tambahan
│      images/
│         default.png      # Foto profil default
│
├── koneksi.php            # File koneksi database MySQL
├── login.php              # Halaman autentikasi login
├── logout.php             # Action script logout & destroy session
├── index.php              # Entry point utama aplikasi
├── profile.php            # Template tampilan CV publik
├── router.php             # Controller URL Rewrite & Dynamic Router
├── .htaccess              # Konfigurasi Apache RewriteEngine
├── database.sql           # Script SQL pembuat database & seed data
└── README.md              # Dokumentasi lengkap project
```

---

## 🔐 Akun Default untuk Pengujian

Setelah database diimport, gunakan akun berikut untuk masuk ke sistem:

| Role | Username | Password | Keterangan |
| :--- | :--- | :--- | :--- |
| **Admin** | `admin` | `admin123` | Akses penuh ke seluruh fitur admin & manajemen user |
| **User 1** | `hilmi` | `12345` | CV Default awal (Tampil saat buka `localhost/project_cv/`) |
| **User 2** | `andi` | `12345` | CV User Andi (Tampil saat buka `localhost/project_cv/andi`) |

---

## 📥 Cara Install & Import Database di XAMPP

1. **Salin Folder Project**:
   - Pastikan folder project diletakkan di direktori `htdocs` XAMPP Anda:
     ```text
     C:\xampp\htdocs\project_cv\
     ```

2. **Jalankan Apache & MySQL**:
   - Buka **XAMPP Control Panel**.
   - Klik tombol **Start** pada modul **Apache** dan **MySQL**.

3. **Import Database (`database.sql`)**:
   - Buka peramban (browser) dan akses [http://localhost/phpmyadmin/](http://localhost/phpmyadmin/).
   - Pilih tab **Import**.
   - Klik **Choose File** dan pilih file `database.sql` yang berada di dalam folder project `project_cv`.
   - Klik tombol **Go / Kirim** di bagian bawah.
   - Database `project_cv` dan tabel `users` serta `cv` akan otomatis dibuat beserta data awal.

4. **Uji Coba Akses Website**:
   - Menampilkan CV Default: [http://localhost/project_cv/](http://localhost/project_cv/)
   - Menampilkan CV Hilmi: [http://localhost/project_cv/hilmi](http://localhost/project_cv/hilmi)
   - Menampilkan CV Andi: [http://localhost/project_cv/andi](http://localhost/project_cv/andi)
   - Menampilkan Halaman Login: [http://localhost/project_cv/login.php](http://localhost/project_cv/login.php)

---

## 📝 Catatan Penting untuk Dosen / Penguji

- Project ini **100% menggunakan PHP Native** tanpa framework external (No Laravel / CodeIgniter).
- Menggunakan `mod_rewrite` pada Apache `.htaccess` sehingga URL tampil bersih dan professional (`localhost/project_cv/hilmi` alih-alih `profile.php?user=hilmi`).
- Semua fitur berjalan langsung tanpa error di lingkungan XAMPP standar.
