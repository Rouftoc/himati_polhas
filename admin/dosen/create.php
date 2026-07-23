<?php
require_once __DIR__ . '/../includes/header.php';
global $koneksi;

$nama = '';
$nidn = '';
$jabatan = 'Dosen Tetap TI';
$urutan = 1;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = sanitize($_POST['nama'] ?? '');
    $nidn = sanitize($_POST['nidn'] ?? '');
    $jabatan = sanitize($_POST['jabatan'] ?? 'Dosen Tetap TI');
    $urutan = (int)($_POST['urutan'] ?? 1);

    $foto_path = '';
    if (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
        $uploaded = upload_image('foto', 'dosen');
        if ($uploaded) {
            $foto_path = $uploaded;
        }
    } else if (!empty($_POST['foto_url'])) {
        $foto_path = sanitize($_POST['foto_url']);
    }

    $sql = "INSERT INTO dosen (nama, nidn, jabatan, foto, urutan) 
            VALUES ('$nama', '$nidn', '$jabatan', '$foto_path', $urutan)";
    $insert = mysqli_query($koneksi, $sql);
    if ($insert) {
        set_flash('success', 'Dosen baru berhasil ditambahkan.');
        header('Location: index.php');
        exit;
    } else {
        set_flash('danger', 'Gagal menambahkan data Dosen.');
    }
}
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold m-0"><i class="fa-solid fa-plus-circle me-2 text-warning"></i> Tambah Dosen TI Baru</h4>
        <small class="text-secondary">Isi nama lengkap beserta gelar, NIDN, dan foto dosen</small>
    </div>
    <a href="index.php" class="btn btn-outline-secondary">
        <i class="fa-solid fa-arrow-left me-1"></i> Kembali
    </a>
</div>

<div class="card card-custom p-4 max-w-2xl">
    <form method="POST" enctype="multipart/form-data">
        <div class="row g-3">
            <div class="col-12 col-md-8">
                <label class="form-label fw-bold small">Nama Lengkap Dosen & Gelar</label>
                <input type="text" name="nama" class="form-control" required value="<?= htmlspecialchars($nama) ?>" placeholder="Contoh: Nursanty, S.Kom., M.T.">
            </div>

            <div class="col-12 col-md-4">
                <label class="form-label fw-bold small">NIDN</label>
                <input type="text" name="nidn" class="form-control font-monospace" required value="<?= htmlspecialchars($nidn) ?>" placeholder="Contoh: 1102048901">
            </div>

            <div class="col-12 col-md-8">
                <label class="form-label fw-bold small">Jabatan / Peran Tambahan</label>
                <input type="text" name="jabatan" class="form-control" value="<?= htmlspecialchars($jabatan) ?>" placeholder="Contoh: Ketua Program Studi TI / Dosen Tetap">
            </div>

            <div class="col-12 col-md-4">
                <label class="form-label fw-bold small">Urutan Tampil</label>
                <input type="number" name="urutan" class="form-control" required value="<?= $urutan ?>">
            </div>

            <div class="col-12">
                <label class="form-label fw-bold small">Foto Dosen</label>
                <input type="file" name="foto" class="form-control mb-1.5" accept="image/*">
                <small class="text-muted d-block mb-1" style="font-size: 0.75rem;">Atau masukkan Link / URL Foto Gambar:</small>
                <input type="text" name="foto_url" class="form-control form-control-sm" placeholder="https://...">
            </div>

            <div class="col-12 pt-3">
                <button type="submit" class="btn btn-brand-orange px-4 py-2">
                    <i class="fa-solid fa-save me-1"></i> Simpan Data Dosen
                </button>
            </div>
        </div>
    </form>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
