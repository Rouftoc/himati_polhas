# 🚀 HIMATI POLHAS - Web Portal & Admin System

Official Web Portal & Management System untuk **Himpunan Mahasiswa Teknik Informatika (HIMATI)** Politeknik Hasnur.

![PHP](https://img.shields.io/badge/PHP-7.4%2B-blue?style=flat-square&logo=php)
![MySQL](https://img.shields.io/badge/MySQL-Database-orange?style=flat-square&logo=mysql)
![TailwindCSS](https://img.shields.io/badge/Tailwind_CSS-3.x-38B2AC?style=flat-square&logo=tailwind-css)
![License](https://img.shields.io/badge/License-MIT-green?style=flat-square)

---

## 📌 Fitur Utama

### 🌐 Public Portal (Mahasiswa & Umum)
- **Beranda (Homepage)**: Informasi umum kabinet, visi-misi, serta highlight proker & berita.
- **Berita & Artikel**: Portal berita seputar kegiatan HIMATI dan dunia IT.
- **Program Kerja (Proker)**: Daftar & status program kerja organisasi.
- **Struktur Organisasi**: Bagan pengurus & anggota divisi HIMATI.
- **Dosen TI**: Informasi & daftar dosen Teknik Informatika.
- **Galeri Foto**: Dokumentasi kegiatan & event HIMATI.
- **E-Voting**: Sistem pemungutan suara elektronik untuk pemilihan ketua himpunan/paslon.
- **Pendaftaran Anggota**: Form pendaftaran online untuk calon pengurus/anggota baru.

### 🛡️ Admin Dashboard (`/admin`)
- **Manajemen Berita**: Tambah, edit, hapus artikel & berita.
- **Manajemen Proker & Divisi**: Kelola daftar proker dan struktur divisi.
- **Manajemen Dosen & Struktur**: Update daftar dosen dan struktur kepengurusan.
- **Manajemen Galeri**: Upload & kelola foto kegiatan.
- **Manajemen E-Voting**: Kelola data paslon & hasil voting.
- **Manajemen Pendaftaran & Pesan**: Kelola data pendaftar & pesan masuk dari form kontak.
- **Pengaturan Sistem**: Pengaturan informasi website & profil admin.

---

## 🛠️ Teknologi & Stack

- **Language**: PHP (Native)
- **Database**: MySQL / MariaDB
- **Frontend**: HTML5, CSS3, JavaScript, Tailwind CSS
- **Design & Icons**: Font Awesome / Custom Asset Styles

---

## 💻 Cara Instalasi & Menginstal Secara Lokal

### Requirements
- Web Server (Laragon / XAMPP / WAMP)
- PHP >= 7.4
- MySQL Server

### Langkah-langkah
1. **Clone Repository**
   ```bash
   git clone https://github.com/Rouftoc/himati_polhas.git
   cd himati_polhas
   ```

2. **Import Database**
   - Buka phpMyAdmin (`http://localhost/phpmyadmin`) atau Database Client (HeidiSQL/DBeaver).
   - Buat database baru bernama `db_himati_polhas`.
   - Import file SQL yang berada di direktori `database/db_himati_polhas (1).sql`.

3. **Konfigurasi Database**
   - Cek konfigurasi koneksi pada file `config/koneksi.php`:
     ```php
     $host   = "localhost";
     $user   = "root";
     $pass   = "";
     $dbname = "db_himati_polhas";
     ```

4. **Jalankan Aplikasi**
   - Akses via browser: `http://localhost/himati_polhas`
   - Halaman Admin: `http://localhost/himati_polhas/admin`

---

## 📁 Struktur Folder Project

```text
himati_polhas/
├── admin/               # Halaman Admin & Dashboard Management
├── assets/              # Asset Static (CSS, JS, Images)
├── config/              # Konfigurasi Database & Helper PHP
├── database/            # File SQL Database Dump
├── includes/            # Komponen Reusable (Navbar, Footer, Header)
├── uploads/             # Direktori Upload Gambar & Media
├── index.php            # Landing Page Utama
├── berita.php           # Page Berita
├── dosen.php            # Page Dosen
├── evoting.php          # Page E-Voting
├── galeri.php           # Page Galeri
├── README.md            # Dokumentasi Project
└── .gitignore           # Git Ignore Configuration
```

---

## 🤝 Kontribusi

Kontribusi selalu terbuka! Jika ingin menambahkan fitur atau memperbaiki issue, silakan buat *Pull Request* atau buka *Issue* baru.

---

## 📄 Lisensi

Project ini dibuat untuk **HIMATI Politeknik Hasnur**. Lisensi terdistribusi di bawah [MIT License](LICENSE).
