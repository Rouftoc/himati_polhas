<?php
require_once __DIR__ . '/../includes/header.php';
global $koneksi;

if (isset($_GET['action']) && $_GET['action'] === 'delete' && isset($_GET['id_galeri'])) {
    $id_galeri = (int)$_GET['id_galeri'];
    $del = mysqli_query($koneksi, "DELETE FROM galeri WHERE id_galeri = $id_galeri");
    if ($del) {
        set_flash('success', 'Foto galeri berhasil dihapus.');
    } else {
        set_flash('danger', 'Gagal menghapus foto galeri.');
    }
    header('Location: index.php');
    exit;
}

$query = "SELECT * FROM galeri ORDER BY id_galeri DESC";
$result = mysqli_query($koneksi, $query);
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold m-0"><i class="fa-solid fa-images me-2 text-warning"></i> Manajemen Galeri Foto</h4>
        <small class="text-secondary">Kelola album dokumentasi kegiatan HIMATI POLHAS</small>
    </div>
    <a href="create.php" class="btn btn-brand-orange">
        <i class="fa-solid fa-plus me-1"></i> Upload Foto Baru
    </a>
</div>

<div class="card card-custom p-4">
    <div class="row g-4">
        <?php
        if ($result && mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_assoc($result)) {
                $img = !empty($row['gambar']) ? (str_starts_with($row['gambar'], 'http') ? $row['gambar'] : base_url($row['gambar'])) : 'https://via.placeholder.com/300';
                echo "<div class='col-12 col-sm-6 col-md-4 col-xl-3'>
                    <div class='card h-100 border rounded-3 overflow-hidden shadow-sm'>
                        <img src='{$img}' class='card-img-top object-fit-cover' style='height: 180px;' alt='Galeri'>
                        <div class='card-body p-3 flex-column justify-content-between'>
                            <h6 class='fw-bold mb-2 text-truncate'>" . htmlspecialchars($row['judul']) . "</h6>
                            <div class='d-flex justify-content-between align-items-center pt-2 border-top'>
                                <small class='text-muted'>" . date('d M Y', strtotime($row['created_at'])) . "</small>
                                <a href='index.php?action=delete&id_galeri={$row['id_galeri']}' class='btn btn-sm btn-outline-danger' onclick=\"return confirmDelete(event, 'index.php?action=delete&id_galeri={$row['id_galeri']}')\"><i class='fa-solid fa-trash'></i> Hapus</a>
                            </div>
                        </div>
                    </div>
                </div>";
            }
        } else {
            echo "<div class='col-12 text-center text-muted py-5'>Belum ada dokumentasi galeri. Klik 'Upload Foto Baru' untuk menambah.</div>";
        }
        ?>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
