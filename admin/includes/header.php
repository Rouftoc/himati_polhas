<?php
ob_start();
require_once __DIR__ . '/../../config/koneksi.php';
require_once __DIR__ . '/../../config/helper.php';
global $koneksi;
check_admin_login();

$current_uri = $_SERVER['PHP_SELF'];
$is_active = function($key) use ($current_uri) {
    if ($key === 'dashboard') {
        return basename($current_uri) === 'index.php' && basename(dirname($current_uri)) === 'admin';
    }
    return str_contains($current_uri, "/admin/{$key}/") || str_contains($current_uri, "/admin/{$key}.php") || str_contains($current_uri, "/admin/{$key}_form.php");
};

// Fetch Unread Message Count & Total E-Voting Count
$unread_msg_res = @mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM pesan_kontak WHERE is_read = 0");
$unread_msg_count = ($unread_msg_res && $row = mysqli_fetch_assoc($unread_msg_res)) ? (int)$row['total'] : 0;

$total_suara_evoting = get_total_suara_evoting();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - HIMATI POLHAS</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- FontAwesome 6 Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- SweetAlert2 & Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <!-- External Custom CSS -->
    <link rel="stylesheet" href="<?= base_url('assets/css/admin.css') ?>">
</head>
<body>

<!-- Sidebar Overlay Backdrop for Mobile -->
<div id="sidebar-overlay" onclick="toggleAdminSidebar()"></div>

<div class="d-flex" id="wrapper">
    <!-- Sidebar -->
    <div id="sidebar-wrapper">
        <div class="sidebar-heading d-flex align-items-center gap-3">
            <img src="<?= base_url('assets/images/logo-himati-polhas.png') ?>" alt="Logo">
            <div>
                <div class="sidebar-brand-title">HIMATI POLHAS</div>
            </div>
        </div>
        
        <div class="sidebar-nav-list list-group list-group-flush">
            <div class="sidebar-label">Utama</div>
            <a href="<?= base_url('admin/index.php') ?>" class="list-group-item <?= $is_active('dashboard') ? 'active' : '' ?>">
                <i class="fa-solid fa-gauge"></i> Dashboard
            </a>

            <div class="sidebar-label">Manajemen Konten</div>
            <a href="<?= base_url('admin/berita/index.php') ?>" class="list-group-item <?= $is_active('berita') ? 'active' : '' ?>">
                <i class="fa-solid fa-newspaper"></i> Berita & Artikel
            </a>
            <a href="<?= base_url('admin/proker/index.php') ?>" class="list-group-item <?= $is_active('proker') ? 'active' : '' ?>">
                <i class="fa-solid fa-calendar-check"></i> Program Kerja
            </a>
            <a href="<?= base_url('admin/divisi/index.php') ?>" class="list-group-item <?= $is_active('divisi') ? 'active' : '' ?>">
                <i class="fa-solid fa-sitemap"></i> Divisi Organisasi
            </a>
            <a href="<?= base_url('admin/struktur/index.php') ?>" class="list-group-item <?= $is_active('struktur') ? 'active' : '' ?>">
                <i class="fa-solid fa-users"></i> Pengurus Harian
            </a>
            <a href="<?= base_url('admin/dosen/index.php') ?>" class="list-group-item <?= $is_active('dosen') ? 'active' : '' ?>">
                <i class="fa-solid fa-user-graduate"></i> Dosen TI
            </a>
            <a href="<?= base_url('admin/galeri/index.php') ?>" class="list-group-item <?= $is_active('galeri') ? 'active' : '' ?>">
                <i class="fa-solid fa-images"></i> Galeri Foto
            </a>

            <div class="sidebar-label">Layanan & Pesan</div>
            <a href="<?= base_url('admin/evoting/index.php') ?>" class="list-group-item <?= $is_active('evoting') ? 'active' : '' ?> d-flex justify-content-between align-items-center">
                <div><i class="fa-solid fa-vote-yea"></i> E-Voting Pemilihan</div>
                <?php if ($total_suara_evoting > 0): ?>
                    <span class="badge rounded-pill bg-warning text-dark px-2 py-1 font-monospace" style="font-size: 0.7rem; font-weight: 700;" title="<?= $total_suara_evoting ?> Suara Masuk"><?= $total_suara_evoting ?></span>
                <?php endif; ?>
            </a>
            <a href="<?= base_url('admin/pesan/index.php') ?>" class="list-group-item <?= $is_active('pesan') ? 'active' : '' ?> d-flex justify-content-between align-items-center">
                <div><i class="fa-solid fa-envelope"></i> Pesan Masuk</div>
                <?php if ($unread_msg_count > 0): ?>
                    <span class="badge rounded-pill bg-danger text-white px-2 py-1 font-monospace" style="font-size: 0.7rem; font-weight: 700; box-shadow: 0 0 10px rgba(220, 53, 69, 0.5);" title="<?= $unread_msg_count ?> Pesan Belum Dibaca"><?= $unread_msg_count ?></span>
                <?php endif; ?>
            </a>
            <a href="<?= base_url('admin/pengaturan/index.php') ?>" class="list-group-item <?= $is_active('pengaturan') ? 'active' : '' ?>">
                <i class="fa-solid fa-gear"></i> Pengaturan Situs
            </a>
            
            <hr class="mx-3 text-secondary opacity-25 my-3">
            
            <a href="<?= base_url('index.php') ?>" target="_blank" class="list-group-item text-info">
                <i class="fa-solid fa-globe"></i> Lihat Website
            </a>
            <a href="<?= base_url('admin/logout.php') ?>" class="list-group-item text-danger" onclick="return confirmDelete(event, '<?= base_url('admin/logout.php') ?>', 'Anda akan keluar dari sesi Panel Admin SIM HIMATI.')">
                <i class="fa-solid fa-right-from-bracket"></i> Logout
            </a>
        </div>
    </div>

    <!-- Page Content Wrapper -->
    <div id="page-content-wrapper">
        <!-- Topbar Navbar -->
        <nav class="top-navbar d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center">
                <button class="btn btn-light border p-2 text-dark shadow-sm me-2.5 d-flex d-lg-none align-items-center justify-content-center" id="sidebar-toggle" onclick="toggleAdminSidebar()" title="Toggle Sidebar Menu">
                    <i class="fa-solid fa-bars fs-6"></i>
                </button>
                <h5 class="top-navbar-title">Panel Kontrol SIM HIMATI</h5>
            </div>
            
            <div class="d-flex align-items-center gap-3">
                <a href="<?= base_url('admin/pesan/index.php') ?>" class="btn btn-light rounded-circle position-relative border p-2 d-flex align-items-center justify-content-center shadow-sm" style="width: 40px; height: 40px;" title="Pesan Masuk">
                    <i class="fa-solid fa-bell text-secondary"></i>
                    <?php if ($unread_msg_count > 0): ?>
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-circle bg-danger p-1.5 border border-light" style="font-size: 0.65rem;">
                            <?= $unread_msg_count ?>
                            <span class="visually-hidden">pesan belum dibaca</span>
                        </span>
                    <?php endif; ?>
                </a>

                <a href="<?= base_url('admin/profile/index.php') ?>" class="user-badge text-decoration-none shadow-sm transition-all" title="Klik untuk memperbarui profil admin">
                    <i class="fa-solid fa-user-circle text-warning fs-5 me-1"></i>
                    <span><?= htmlspecialchars($_SESSION['admin_nama'] ?? 'Administrator') ?></span>
                    <i class="fa-solid fa-pen-to-square ms-1.5 small text-muted"></i>
                </a>
            </div>
        </nav>
        
        <div class="container-fluid p-4">
            <?= get_flash() ?>
