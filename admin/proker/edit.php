<?php
require_once __DIR__ . '/../includes/header.php';
global $koneksi;

$id_proker = isset($_GET['id_proker']) ? (int)$_GET['id_proker'] : (isset($_GET['id']) ? (int)$_GET['id'] : 0);
if ($id_proker <= 0) {
    header('Location: index.php');
    exit;
}

$res = mysqli_query($koneksi, "SELECT * FROM proker WHERE id_proker = $id_proker");
if (!$res || mysqli_num_rows($res) === 0) {
    set_flash('danger', 'Data program kerja tidak ditemukan.');
    header('Location: index.php');
    exit;
}

$data = mysqli_fetch_assoc($res);
$nama_program = $data['nama_program'];
$bulan = $data['bulan'];
$status = $data['status'];
$deskripsi = $data['deskripsi'];
$urutan = $data['urutan'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_program = sanitize($_POST['nama_program'] ?? '');
    $bulan = sanitize($_POST['bulan'] ?? 'JANUARI');
    $status = sanitize($_POST['status'] ?? 'Mendatang');
    $deskripsi = sanitize($_POST['deskripsi'] ?? '');
    $urutan = (int)($_POST['urutan'] ?? 1);

    $sql = "UPDATE proker SET 
            nama_program = '$nama_program', 
            bulan = '$bulan', 
            status = '$status', 
            deskripsi = '$deskripsi', 
            urutan = $urutan 
            WHERE id_proker = $id_proker";
    $update = mysqli_query($koneksi, $sql);
    if ($update) {
        set_flash('success', 'Program kerja berhasil diperbarui.');
        header('Location: index.php');
        exit;
    } else {
        set_flash('danger', 'Gagal memperbarui program kerja.');
    }
}
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold m-0"><i class="fa-solid fa-pen-to-square me-2 text-warning"></i> Edit Program Kerja</h4>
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
                    <i class="fa-solid fa-save me-1"></i> Perbarui Program Kerja
                </button>
            </div>
        </div>
    </form>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
