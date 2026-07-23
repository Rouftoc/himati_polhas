-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Jul 23, 2026 at 02:36 AM
-- Server version: 8.0.30
-- PHP Version: 8.3.24

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_himati_polhas`
--

-- --------------------------------------------------------

--
-- Table structure for table `berita`
--

CREATE TABLE `berita` (
  `id_berita` int NOT NULL,
  `judul` varchar(200) NOT NULL,
  `kategori` varchar(50) NOT NULL,
  `tanggal` date NOT NULL,
  `ringkasan` text NOT NULL,
  `isi` longtext NOT NULL,
  `gambar` text,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `berita`
--

INSERT INTO `berita` (`id_berita`, `judul`, `kategori`, `tanggal`, `ringkasan`, `isi`, `gambar`, `created_at`) VALUES
(1, 'Seminar AI: Masa Depan Teknologi Generatif', 'SEMINAR', '2024-01-12', 'Mengulas bagaimana AI akan mengubah lanskap industri teknologi di masa depan bersama praktisi Google...', 'Mengulas bagaimana Artificial Intelligence dan Generative AI akan mengubah lanskap industri teknologi masa depan bersama para praktisi senior dari Google dan Startup Unicorn.', 'https://lh3.googleusercontent.com/aida-public/AB6AXuDkzjfu4ViU90gMi4gJK9F8EYj54i8curll5wJ-tpQ4KWRrev1PRiRaqiSDexIH76sRKMt0wWPjs6xBfmBf5wtRvZyu7WouM6zNmb8M1fYX2IahO4ucg7NUy8Dz3-rBsAgILi0joaea9UzQwyZue4BnMO-rNPvojHXAeDkd8xFH9o1ZhJyIacO6c6-C0eP9BEKCii_Ijrc6hv4D9ATixMJqkOCMysgdCRV3gjek_axuJXx7au4FjmFTgQ8VrLHgIclLUJfE-DoObAHv', '2026-07-22 20:47:12'),
(2, 'Kunjungan Industri ke Data Center Nasional', 'KUNJUNGAN', '2024-01-05', 'Mahasiswa diajak melihat langsung infrastruktur cloud skala besar yang menopang kedaulatan digital...', 'Mahasiswa diajak melihat langsung infrastruktur cloud skala besar dan server center yang menopang kedaulatan data digital nasional.', 'https://lh3.googleusercontent.com/aida-public/AB6AXuARlYRhw2YRD5O4jWYVJUGUzbu31ZX7Zn21BqnHRpjT3zkmQrV4Zp2RZJf6oOCTn0MS5Aukd0Ga1EU0qfPDQfIqPilJUtkZauvlTnotH5JAZhjv5QeqiYD5GQRZu-OmOVHyGIrszMSdY4flIxaBUbqGaGFvI6euj8LjawluS9Tr49Ez13y3J8e3evUPXPrrm3b8A0zpeSrd3G7p1drp8_kUdJzS3Sq2yrObXpk71aailQRdkflstuIKXxjmiZzJ_9gYo-YUA0OLEXtR', '2026-07-22 20:47:12'),
(3, 'Pelatihan Intensif Framework Laravel 10', 'PELATIHAN', '2023-12-28', 'Membangun aplikasi web modern dengan efisien menggunakan standar industri terbaru...', 'Membangun aplikasi web modern skala enterprise dengan efisien menggunakan standar arsitektur industri terbaru.', 'https://lh3.googleusercontent.com/aida-public/AB6AXuBaW8aKbjjIDnlwGFlQjSXpCtv3iMnZEKfxjUU6sDnw3eR65nJRW2cE9sjcGMO8oKN6CbvCHiEtFqrZV6aN4-n8N05KB-j0GHW42R5CMzg2KoJPJ1ckx1hTShTnbwqyAN-DTOOt3IIcduEx63BaGyRENeDt3jh6cUiWU8bfE9JlzqLh8LuWACn6EI33dH-VsRszMY5uw9x9T_9qtAbq7YIj_LVKW9VAse7xhMWt9VsX_A0cVr7XLy3g3z3CjmZRLkgW5nxi2rKDRzvq', '2026-07-22 20:47:12'),
(4, 'Musyawarah Besar: Re-Generasi Kepemimpinan', 'MUBES', '2023-12-20', 'Pemilihan Ketua Himpunan baru untuk periode 2024-2025 telah resmi dilaksanakan dengan demokratis...', 'Pemilihan Ketua Himpunan dan serah terima jabatan pengurus baru periode 2024-2025 secara demokratis.', 'https://lh3.googleusercontent.com/aida-public/AB6AXuB_V9NyKl_lhsDd-AvSLFsIo5-mfTKzivh8Vc7QGuOg5jXX13qgWbeyrRxX6myicPKdoJCBs4_3XuKkLtRTLwZZXLPM0XXaXQQzvcgJwNKrtBCNXamAc3Ymf5xXTriTV8WfoDI__q3aYd-IZt31UWw-_wGc_AAbpQ-G0HI_t_aa5V3rlBGw6NZRXibl2egmSQ_06demLsLu2ic7UKJd7wKHGAFGVUnxTgxqJmqtP1pxAYRjY6Xn0mg3CbYuhCww8I3x2VDj4nQhz0qV', '2026-07-22 20:47:12');

-- --------------------------------------------------------

--
-- Table structure for table `divisi`
--

CREATE TABLE `divisi` (
  `id_divisi` int NOT NULL,
  `nama_divisi` varchar(100) NOT NULL,
  `deskripsi` text NOT NULL,
  `ikon` varchar(50) DEFAULT 'group',
  `urutan` int DEFAULT '0',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `divisi`
--

INSERT INTO `divisi` (`id_divisi`, `nama_divisi`, `deskripsi`, `ikon`, `urutan`, `created_at`) VALUES
(1, 'KPM (Kaderisasi & Pengembangan Mahasiswa)', 'Mengembangkan kualitas dan karakter anggota melalui pelatihan kepemimpinan berkala, kaderisasi terstruktur, serta monitoring performa internal pengurus.', 'group', 1, '2026-07-22 20:47:11'),
(2, 'Media Digital', 'Mengelola identitas visual, konten kreatif media sosial, produksi podcast/video, dan publikasi strategi informasi branding organisasi.', 'palette', 2, '2026-07-22 20:47:11'),
(3, 'Jurnalis', 'Merancang seminar teknologi nasional, kompetisi hackathon, webinar karier, dan acara keakraban kampus.', 'celebration', 3, '2026-07-22 20:47:11'),
(4, 'Hubungan Eksternal', 'Membangun hubungan sinergis dengan mahasiswa, organisasi intra/ekstra kampus, mitra industri, dan jejaring alumni.', 'campaign', 4, '2026-07-22 20:47:11'),
(5, 'Ekonomi Kreatif', 'Mengembangkan unit bisnis merchandise resmi HIMATI dan usaha kreatif pendukung kemandirian finansial organisasi.', 'payments', 5, '2026-07-22 20:47:11');

-- --------------------------------------------------------

--
-- Table structure for table `dosen`
--

CREATE TABLE `dosen` (
  `id_dosen` int NOT NULL,
  `nama` varchar(150) NOT NULL,
  `nidn` varchar(50) NOT NULL,
  `foto` text,
  `jabatan` varchar(100) DEFAULT 'Dosen Teknik Informatika',
  `urutan` int DEFAULT '0',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `dosen`
--

INSERT INTO `dosen` (`id_dosen`, `nama`, `nidn`, `foto`, `jabatan`, `urutan`, `created_at`) VALUES
(1, 'Yazid Aufar M.Kom', '1102048901', '', 'Koordinator Program Studi Teknik Informatika', 1, '2026-07-22 21:58:33'),
(2, 'Ahmad Ridho, S.T., M.Kom.', '1115089202', '', 'Dosen Tetap TI', 2, '2026-07-22 21:58:33'),
(3, 'Siti Rahmah, M.Pd.', '1120059003', '', 'Dosen Tetap TI', 3, '2026-07-22 21:58:33');

-- --------------------------------------------------------

--
-- Table structure for table `galeri`
--

CREATE TABLE `galeri` (
  `id_galeri` int NOT NULL,
  `judul` varchar(150) NOT NULL,
  `gambar` text NOT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `galeri`
--

INSERT INTO `galeri` (`id_galeri`, `judul`, `gambar`, `created_at`) VALUES
(1, 'Tech Expo HIMATI', 'https://lh3.googleusercontent.com/aida-public/AB6AXuBbHh_ewPcPZyt159xvKkzHbdfoEmQ_pOkgedjQMLbNVFfZqpqPc4v129sp4h2pWlbHbqAlBNgiW4X5l9JI6ZLGqZer5jFSWA3JCVX3tZYDVwj-PF0vHXf8R2Dkzun595avrpJpcnT7sfUk7xyF0bkRahxjxMaAmm3XD0DumBJhGIwJd_1IcWnCJiDSfK_vE0i7Z3CbDi314Qli5h-zP3kab1CXGqyM72qv0WqJtxKaXQGq4C8akwy2TNrzqjLgRb6niR2gL_JyxTES', '2026-07-22 20:47:12'),
(2, 'Diskusi Study Club', 'https://lh3.googleusercontent.com/aida-public/AB6AXuD3MfmlUnBsNhCRUxi9hEKWxp-K5s5uI4Dk43xGIdHYegENZNtT1MORKjX8_7Av_JXZPQZvK4KkzoXxRW1RJ_UlB486HB4wKg4XuQQIumwuJPrX_tsh1VGEGVsDIPzUYanSlMJLhccEItbisZYjKpWDpvsXM1ObdgsrWBSCLCRXH7IvvlKQP2kIpvH6QoNAOFigxgDHMuHD7sBU-bK2sDqUv12v4Z_C-344ix-uAv12yXYze8ZmubYSnJflbtmXeYPyMA3tD3pX4UfF', '2026-07-22 20:47:12'),
(3, 'Kompetisi Robotik', 'https://lh3.googleusercontent.com/aida-public/AB6AXuAHNLE05vUK6CH3sLJxYQTnLzCWvoleFc1lybBykDqDx__iRRnwVpABt2b1rvKQVOMKksmlghkNq3B8bmArf1wVMeWbIKdieu8sIkqSAWz2HUgmQ4C0p86BbOOjoqBquDThf5OolS1sGyBCvO0C5Do0zbWXciLCnl4-kXmVK4qbdqWC38Djj9NUbn3NFfoDs-s286QcRJkxyQKepocljLMniH8VypZBUYTpfF6px1Ky2kCi_6uqoa4A0k94dDSOaiJ1TlaffEf1YoYe', '2026-07-22 20:47:12'),
(4, 'Kelulusan Alumni HIMATI', 'https://lh3.googleusercontent.com/aida-public/AB6AXuCCkRRP19R-nabhnVsLmgxyIsxKng17-M11SC_gTdUgESIkhbYtdYXmngDwBiyb_yf0FoHDCjn0kSNiUPRGEUajdmtjW48TKhMbR_Bp2HkhEfQVsd7SJelWUEogu1hmeJ6h-8PzorPv1xtEA8P7wFw0_pvC-FqRrqIVCQo0kUoqztVbR59TJm9ZkhZEpfRDiGKkjY7Bg7wYbMkm-7_9mFHSmXI1GiiT2XI66OxdUnF8uB8LcKHGLATSiuuUKquiG1iID0zQyegbYVqv', '2026-07-22 20:47:12'),
(5, 'Tech Keynote Session', 'https://lh3.googleusercontent.com/aida-public/AB6AXuBfb9yThexBpAXouEuS35hbvTr4YlQw0iMGZmD01iLK-M0r9TrJLIreOP8cRWmweoV2msGRIP1dMzcAiOF0OMbRpgvcjxWTVUqrhnecuMgmQQjaZ17_zIlOeZaRqnCyfVx-xiCbnuPfduwBVopFhi8yfXsp4IESZBizmC1dEREiErkDmLDTOze2sXmRZ1_xedwLsv2leo4Tdjv2i9xotrR8EiglAXU0421eHy-4JJegKKpESGv-HrkHJ24-pih2IHNzvu-_RvCIw7cQ', '2026-07-22 20:47:12');

-- --------------------------------------------------------

--
-- Table structure for table `paslon`
--

CREATE TABLE `paslon` (
  `id_paslon` int NOT NULL,
  `nomor_urut` int NOT NULL,
  `nama_ketum` varchar(100) NOT NULL,
  `nama_waketum` varchar(100) NOT NULL,
  `foto` text,
  `visi` text NOT NULL,
  `misi` text NOT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `paslon`
--

INSERT INTO `paslon` (`id_paslon`, `nomor_urut`, `nama_ketum`, `nama_waketum`, `foto`, `visi`, `misi`, `created_at`) VALUES
(1, 1, 'Tuha', 'Imis', 'uploads/paslon/1784771780_6a6174c4eedc6.jpg', '-', '-', '2026-07-23 08:56:20'),
(2, 2, 'Imis', 'Tuha', 'uploads/paslon/1784771850_6a61750a342c3.jpg', '-', '-', '2026-07-23 08:57:30');

-- --------------------------------------------------------

--
-- Table structure for table `pendaftaran`
--

CREATE TABLE `pendaftaran` (
  `id_pendaftaran` int NOT NULL,
  `nama_lengkap` varchar(100) NOT NULL,
  `nim` varchar(30) NOT NULL,
  `angkatan` varchar(10) NOT NULL,
  `divisi_pilihan` varchar(100) NOT NULL,
  `status` enum('Pending','Diterima','Ditolak') DEFAULT 'Pending',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `pesan_kontak`
--

CREATE TABLE `pesan_kontak` (
  `id_pesan` int NOT NULL,
  `nama_lengkap` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `subjek` varchar(150) NOT NULL,
  `isi_pesan` text NOT NULL,
  `is_read` tinyint(1) DEFAULT '0',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `pesan_kontak`
--

INSERT INTO `pesan_kontak` (`id_pesan`, `nama_lengkap`, `email`, `subjek`, `isi_pesan`, `is_read`, `created_at`) VALUES
(1, 'Asep', 'asep@gmail.com', 'Kolaborasi Event', 'p', 1, '2026-07-22 22:09:33');

-- --------------------------------------------------------

--
-- Table structure for table `proker`
--

CREATE TABLE `proker` (
  `id_proker` int NOT NULL,
  `nama_program` varchar(150) NOT NULL,
  `bulan` varchar(50) NOT NULL,
  `status` enum('Selesai','Berlangsung','Mendatang') DEFAULT 'Mendatang',
  `deskripsi` text NOT NULL,
  `urutan` int DEFAULT '0',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `proker`
--

INSERT INTO `proker` (`id_proker`, `nama_program`, `bulan`, `status`, `deskripsi`, `urutan`, `created_at`) VALUES
(1, 'Workshop UI/UX Design System', 'JANUARI', 'Selesai', 'Mempelajari fundamental design system, wireframing, dan interactive prototyping menggunakan Figma bersama praktisi industri.', 1, '2026-07-22 20:47:12'),
(2, 'Bootcamp Fullstack Web Development', 'FEBRUARI', 'Berlangsung', 'Intensive learning path dari HTML, CSS, JavaScript Modern, Backend API, hingga deployment ke cloud platform server.', 2, '2026-07-22 20:47:12'),
(3, 'Informatics National Competition', 'MARET', 'Mendatang', 'Kompetisi pemrograman competitive programming dan UI/UX design skala nasional untuk mengasah problem-solving mahasiswa.', 3, '2026-07-22 20:47:12');

-- --------------------------------------------------------

--
-- Table structure for table `settings`
--

CREATE TABLE `settings` (
  `id_setting` int NOT NULL,
  `setting_key` varchar(50) NOT NULL,
  `setting_value` text
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `settings`
--

INSERT INTO `settings` (`id_setting`, `setting_key`, `setting_value`) VALUES
(1, 'site_title', 'HIMATI POLHAS - Himpunan Mahasiswa Teknik Informatika Politeknik Hasnur'),
(2, 'kabinet_name', 'Kabinet Arunika'),
(3, 'hero_title', 'Himpunan Mahasiswa Teknik Informatika Politeknik Hasnur'),
(4, 'hero_description', 'Dengan website ini, kalian bisa memantau acara mendatang ataupun acara yang sedang berlangsung dari HIMATI. Dan juga, kalian dapat mencari informasi mengenai jurusan Teknik Informatika, termasuk informasi tentang peminatan dan lain sebagainya.'),
(5, 'about_title', 'Tentang HIMATI Politeknik Hasnur'),
(6, 'about_description', 'Himpunan Mahasiswa Teknik Informatika Politeknik Hasnur (HIMATI POLHAS) Kabinet Arunika adalah wadah utama pengembangan kompetensi akademis, kepemimpinan, serta kreativitas teknologi bagi seluruh mahasiswa Teknik Informatika.'),
(7, 'visi', 'Menjadi organisasi mahasiswa yang unggul, inovatif, dan berintegritas tinggi dalam pengembangan potensi IT serta pembentukan talenta digital bereputasi.'),
(8, 'misi', 'Menyelenggarakan kegiatan akademik yang menantang, mempererat solidaritas anggota, serta menjalin kolaborasi strategis dengan dunia industri dan alumni.'),
(9, 'alamat', 'Gedung Kampus Politeknik Hasnur, Handil Bakti, Kalimantan Selatan.'),
(10, 'email', 'himati@politeknikhasnur.ac.id'),
(11, 'telepon', '+62 812-5400-0000'),
(12, 'instagram', 'https://instagram.com'),
(13, 'linkedin', 'https://linkedin.com'),
(14, 'youtube', 'https://youtube.com'),
(15, 'github', 'https://github.com'),
(16, 'about_image', 'uploads/setting/1784731857_6a60d8d100507.png'),
(91, 'logo_kabinet', 'uploads/kabinet/1784731878_6a60d8e612c0c.png');

-- --------------------------------------------------------

--
-- Table structure for table `struktur`
--

CREATE TABLE `struktur` (
  `id_struktur` int NOT NULL,
  `nama` varchar(100) NOT NULL,
  `jabatan` varchar(100) NOT NULL,
  `kategori` varchar(100) NOT NULL DEFAULT 'BPH',
  `foto` text,
  `urutan` int DEFAULT '0',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `struktur`
--

INSERT INTO `struktur` (`id_struktur`, `nama`, `jabatan`, `kategori`, `foto`, `urutan`, `created_at`) VALUES
(1, 'Muhammad Thoha', 'Ketua Himpunan', 'BPH', 'uploads/struktur/1784730597_6a60d3e5cb345.jpg', 1, '2026-07-22 20:47:12'),
(2, 'Mislaini', 'Wakil Ketua Himpunan', 'BPH', 'uploads/struktur/1784730852_6a60d4e44820f.jpg', 2, '2026-07-22 20:47:12'),
(4, 'Seftia Hadliani', 'Sekretaris', 'Sekretaris', 'uploads/struktur/1784730886_6a60d506ade6f.jpg', 4, '2026-07-22 20:47:12'),
(5, 'Halimatus Sa\'diah', 'Bendahara', 'Bendahara', 'uploads/struktur/1784730906_6a60d51a147d5.jpg', 5, '2026-07-22 20:47:12');

-- --------------------------------------------------------

--
-- Table structure for table `suara_evoting`
--

CREATE TABLE `suara_evoting` (
  `id_suara` int NOT NULL,
  `id_paslon` int NOT NULL,
  `nim` varchar(30) NOT NULL,
  `nama_pemilih` varchar(100) NOT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id_user` int NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `nama_lengkap` varchar(100) NOT NULL,
  `role` varchar(20) DEFAULT 'admin',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id_user`, `username`, `password`, `nama_lengkap`, `role`, `created_at`) VALUES
(1, 'admin', '$2y$10$e0MYzXyjpJS7Pd0RVvHwHe1f8Osqm0uU9l6JzXN4oT/4GgYl0PqG6', 'Administrator', 'admin', '2026-07-22 20:47:11');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `berita`
--
ALTER TABLE `berita`
  ADD PRIMARY KEY (`id_berita`);

--
-- Indexes for table `divisi`
--
ALTER TABLE `divisi`
  ADD PRIMARY KEY (`id_divisi`);

--
-- Indexes for table `dosen`
--
ALTER TABLE `dosen`
  ADD PRIMARY KEY (`id_dosen`);

--
-- Indexes for table `galeri`
--
ALTER TABLE `galeri`
  ADD PRIMARY KEY (`id_galeri`);

--
-- Indexes for table `paslon`
--
ALTER TABLE `paslon`
  ADD PRIMARY KEY (`id_paslon`),
  ADD UNIQUE KEY `nomor_urut` (`nomor_urut`);

--
-- Indexes for table `pendaftaran`
--
ALTER TABLE `pendaftaran`
  ADD PRIMARY KEY (`id_pendaftaran`);

--
-- Indexes for table `pesan_kontak`
--
ALTER TABLE `pesan_kontak`
  ADD PRIMARY KEY (`id_pesan`);

--
-- Indexes for table `proker`
--
ALTER TABLE `proker`
  ADD PRIMARY KEY (`id_proker`);

--
-- Indexes for table `settings`
--
ALTER TABLE `settings`
  ADD PRIMARY KEY (`id_setting`),
  ADD UNIQUE KEY `setting_key` (`setting_key`);

--
-- Indexes for table `struktur`
--
ALTER TABLE `struktur`
  ADD PRIMARY KEY (`id_struktur`);

--
-- Indexes for table `suara_evoting`
--
ALTER TABLE `suara_evoting`
  ADD PRIMARY KEY (`id_suara`),
  ADD UNIQUE KEY `nim` (`nim`),
  ADD KEY `id_paslon` (`id_paslon`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id_user`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `berita`
--
ALTER TABLE `berita`
  MODIFY `id_berita` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `divisi`
--
ALTER TABLE `divisi`
  MODIFY `id_divisi` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `dosen`
--
ALTER TABLE `dosen`
  MODIFY `id_dosen` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `galeri`
--
ALTER TABLE `galeri`
  MODIFY `id_galeri` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `paslon`
--
ALTER TABLE `paslon`
  MODIFY `id_paslon` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `pendaftaran`
--
ALTER TABLE `pendaftaran`
  MODIFY `id_pendaftaran` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `pesan_kontak`
--
ALTER TABLE `pesan_kontak`
  MODIFY `id_pesan` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `proker`
--
ALTER TABLE `proker`
  MODIFY `id_proker` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `settings`
--
ALTER TABLE `settings`
  MODIFY `id_setting` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=93;

--
-- AUTO_INCREMENT for table `struktur`
--
ALTER TABLE `struktur`
  MODIFY `id_struktur` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `suara_evoting`
--
ALTER TABLE `suara_evoting`
  MODIFY `id_suara` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id_user` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `suara_evoting`
--
ALTER TABLE `suara_evoting`
  ADD CONSTRAINT `suara_evoting_ibfk_1` FOREIGN KEY (`id_paslon`) REFERENCES `paslon` (`id_paslon`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
