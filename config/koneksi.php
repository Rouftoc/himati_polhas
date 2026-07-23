<?php
global $koneksi;

$host   = "localhost";
$user   = "root";
$pass   = "";
$dbname = "db_himati_polhas";


$koneksi = @mysqli_connect($host, $user, $pass, $dbname);

if (!$koneksi) {
    $koneksi = @mysqli_connect($host, $user, $pass);
    if ($koneksi) {
        @mysqli_query($koneksi, "CREATE DATABASE IF NOT EXISTS `$dbname` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
        @mysqli_select_db($koneksi, $dbname);
    }
}

if ($koneksi) {
    @mysqli_set_charset($koneksi, "utf8mb4");
    @mysqli_query($koneksi, "CREATE TABLE IF NOT EXISTS `dosen` (
      `id_dosen` INT AUTO_INCREMENT PRIMARY KEY,
      `nama` VARCHAR(150) NOT NULL,
      `nidn` VARCHAR(50) NOT NULL,
      `foto` TEXT DEFAULT NULL,
      `jabatan` VARCHAR(100) DEFAULT 'Dosen Teknik Informatika',
      `urutan` INT DEFAULT 0,
      `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
}
?>
