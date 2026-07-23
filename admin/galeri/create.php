<?php
require_once __DIR__ . '/../includes/header.php';
global $koneksi;

$judul = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $judul = sanitize($_POST['judul'] ?? '');

    if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] === UPLOAD_ERR_OK) {
        $uploaded = upload_image('gambar', 'galeri');
        if ($uploaded) {
            $sql = "INSERT INTO galeri (judul, gambar) VALUES ('$judul', '$uploaded')";
            $insert = mysqli_query($koneksi, $sql);
            if ($insert) {
                set_flash('success', 'Foto galeri berhasil diunggah.');
                header('Location: index.php');
                exit;
            } else {
                set_flash('danger', 'Gagal menyimpan ke database.');
            }
        }
    } else {
        set_flash('danger', 'Pilih file gambar untuk diunggah.');
    }
}
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold m-0"><i class="fa-solid fa-cloud-arrow-up me-2 text-warning"></i> Upload Foto Galeri</h4>
        <small class="text-secondary">Tambah foto dokumentasi kegiatan baru</small>
    </div>
    <a href="index.php" class="btn btn-outline-secondary">
        <i class="fa-solid fa-arrow-left me-1"></i> Kembali
    </a>
</div>

<div class="card card-custom p-4 max-w-xl">
    <form method="POST" enctype="multipart/form-data">
        <div class="row g-3">
            <div class="col-12">
                <label class="form-label fw-bold small">Judul / Keterangan Foto</label>
                <input type="text" name="judul" class="form-control" required value="<?= htmlspecialchars($judul) ?>" placeholder="Contoh: Tech Expo HIMATI 2024">
            </div>

            <div class="col-12">
                <label class="form-label fw-bold small">File Gambar Foto</label>
                <input type="file" name="gambar" class="form-control" required accept="image/*">
            </div>

            <div class="col-12 pt-3">
                <button type="submit" class="btn btn-brand-orange px-4 py-2">
                    <i class="fa-solid fa-upload me-1"></i> Upload Foto
                </button>
            </div>
        </div>
    </form>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
