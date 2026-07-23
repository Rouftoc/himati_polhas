<?php
require_once __DIR__ . '/../includes/header.php';
global $koneksi;

$nama_program = '';
$bulan = 'JANUARI';
$status = 'Mendatang';
$deskripsi = '';
$urutan = 1;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_program = sanitize($_POST['nama_program'] ?? '');
    $bulan = sanitize($_POST['bulan'] ?? 'JANUARI');
    $status = sanitize($_POST['status'] ?? 'Mendatang');
    $deskripsi = sanitize($_POST['deskripsi'] ?? '');
    $urutan = (int)($_POST['urutan'] ?? 1);

    $sql = "INSERT INTO proker (nama_program, bulan, status, deskripsi, urutan) 
            VALUES ('$nama_program', '$bulan', '$status', '$deskripsi', $urutan)";
    $insert = mysqli_query($koneksi, $sql);
    if ($insert) {
        set_flash('success', 'Program kerja baru berhasil ditambahkan.');
        header('Location: index.php');
        exit;
    } else {
        set_flash('danger', 'Gagal menambahkan program kerja.');
    }
}
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold m-0"><i class="fa-solid fa-plus-circle me-2 text-warning"></i> Tambah Proker Baru</h4>
        <small class="text-secondary">Kelola rincian agenda program kerja HIMATI</small>
    </div>
    <a href="index.php" class="btn btn-outline-secondary">
        <i class="fa-solid fa-arrow-left me-1"></i> Kembali
    </a>
</div>

<div class="card card-custom p-4 max-w-2xl">
    <form method="POST">
        <div class="row g-3">
            <div class="col-12 col-md-8">
                <label class="form-label fw-bold small">Nama Program Kerja</label>
                <input type="text" name="nama_program" class="form-control" required value="<?= htmlspecialchars($nama_program) ?>" placeholder="Contoh: Workshop UI/UX Design System">
            </div>

            <div class="col-12 col-md-4">
                <label class="form-label fw-bold small">Bulan / Periode</label>
                <input type="text" name="bulan" class="form-control" required value="<?= htmlspecialchars($bulan) ?>" placeholder="Contoh: MARET">
            </div>

            <div class="col-12 col-md-6">
                <label class="form-label fw-bold small">Status Pelaksanaan</label>
                <select name="status" class="form-select" required>
                    <option value="Selesai" <?= $status == 'Selesai' ? 'selected' : '' ?>>Selesai</option>
                    <option value="Berlangsung" <?= $status == 'Berlangsung' ? 'selected' : '' ?>>Berlangsung</option>
                    <option value="Mendatang" <?= $status == 'Mendatang' ? 'selected' : '' ?>>Mendatang</option>
                </select>
            </div>

            <div class="col-12 col-md-6">
                <label class="form-label fw-bold small">Urutan Tampil (No Index)</label>
                <input type="number" name="urutan" class="form-control" required value="<?= $urutan ?>">
            </div>

            <div class="col-12">
                <label class="form-label fw-bold small">Deskripsi Singkat</label>
                <textarea name="deskripsi" class="form-control" rows="3" required placeholder="Jelaskan mengenai agenda ini..."><?= htmlspecialchars($deskripsi) ?></textarea>
            </div>

            <div class="col-12 pt-3">
                <button type="submit" class="btn btn-brand-orange px-4 py-2">
                    <i class="fa-solid fa-save me-1"></i> Simpan Program Kerja
                </button>
            </div>
        </div>
    </form>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
