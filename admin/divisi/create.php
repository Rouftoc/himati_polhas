<?php
require_once __DIR__ . '/../includes/header.php';
global $koneksi;

$nama_divisi = '';
$deskripsi = '';
$ikon = 'group';
$urutan = 1;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_divisi = sanitize($_POST['nama_divisi'] ?? '');
    $deskripsi = sanitize($_POST['deskripsi'] ?? '');
    $ikon = sanitize($_POST['ikon'] ?? 'group');
    $urutan = (int)($_POST['urutan'] ?? 1);

    $sql = "INSERT INTO divisi (nama_divisi, deskripsi, ikon, urutan) 
            VALUES ('$nama_divisi', '$deskripsi', '$ikon', $urutan)";
    $insert = mysqli_query($koneksi, $sql);
    if ($insert) {
        set_flash('success', 'Divisi baru berhasil ditambahkan.');
        header('Location: index.php');
        exit;
    } else {
        set_flash('danger', 'Gagal menambahkan divisi.');
    }
}
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold m-0"><i class="fa-solid fa-plus-circle me-2 text-warning"></i> Tambah Divisi Baru</h4>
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
                    <i class="fa-solid fa-save me-1"></i> Simpan Divisi
                </button>
            </div>
        </div>
    </form>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
