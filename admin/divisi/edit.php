<?php
require_once __DIR__ . '/../includes/header.php';
global $koneksi;

$id_divisi = isset($_GET['id_divisi']) ? (int)$_GET['id_divisi'] : (isset($_GET['id']) ? (int)$_GET['id'] : 0);
if ($id_divisi <= 0) {
    header('Location: index.php');
    exit;
}

$res = mysqli_query($koneksi, "SELECT * FROM divisi WHERE id_divisi = $id_divisi");
if (!$res || mysqli_num_rows($res) === 0) {
    set_flash('danger', 'Data divisi tidak ditemukan.');
    header('Location: index.php');
    exit;
}

$data = mysqli_fetch_assoc($res);
$nama_divisi = $data['nama_divisi'];
$deskripsi = $data['deskripsi'];
$ikon = $data['ikon'];
$urutan = $data['urutan'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_divisi = sanitize($_POST['nama_divisi'] ?? '');
    $deskripsi = sanitize($_POST['deskripsi'] ?? '');
    $ikon = sanitize($_POST['ikon'] ?? 'group');
    $urutan = (int)($_POST['urutan'] ?? 1);

    $sql = "UPDATE divisi SET 
            nama_divisi = '$nama_divisi', 
            deskripsi = '$deskripsi', 
            ikon = '$ikon', 
            urutan = $urutan 
            WHERE id_divisi = $id_divisi";
    $update = mysqli_query($koneksi, $sql);
    if ($update) {
        set_flash('success', 'Divisi berhasil diperbarui.');
        header('Location: index.php');
        exit;
    } else {
        set_flash('danger', 'Gagal memperbarui divisi.');
    }
}
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold m-0"><i class="fa-solid fa-pen-to-square me-2 text-warning"></i> Edit Divisi</h4>
        <small class="text-secondary">Atur informasi rincian divisi organisasi</small>
    </div>
    <a href="index.php" class="btn btn-outline-secondary">
        <i class="fa-solid fa-arrow-left me-1"></i> Kembali
    </a>
</div>

<div class="card card-custom p-4 max-w-2xl">
    <form method="POST">
        <div class="row g-3">
            <div class="col-12 col-md-8">
                <label class="form-label fw-bold small">Nama Divisi</label>
                <input type="text" name="nama_divisi" class="form-control" required value="<?= htmlspecialchars($nama_divisi) ?>" placeholder="Contoh: PSDM (Pengembangan Sumber Daya)">
            </div>

            <div class="col-12 col-md-4">
                <label class="form-label fw-bold small">Kode Ikon Google Symbol</label>
                <input type="text" name="ikon" class="form-control" required value="<?= htmlspecialchars($ikon) ?>" placeholder="group / palette / celebration">
            </div>

            <div class="col-12 col-md-6">
                <label class="form-label fw-bold small">Urutan Tampil</label>
                <input type="number" name="urutan" class="form-control" required value="<?= $urutan ?>">
            </div>

            <div class="col-12">
                <label class="form-label fw-bold small">Deskripsi Peran Divisi</label>
                <textarea name="deskripsi" class="form-control" rows="3" required placeholder="Jelaskan peran divisi ini..."><?= htmlspecialchars($deskripsi) ?></textarea>
            </div>

            <div class="col-12 pt-3">
                <button type="submit" class="btn btn-brand-orange px-4 py-2">
                    <i class="fa-solid fa-save me-1"></i> Perbarui Divisi
                </button>
            </div>
        </div>
    </form>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
