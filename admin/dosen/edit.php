<?php
require_once __DIR__ . '/../includes/header.php';
global $koneksi;

$id_dosen = isset($_GET['id_dosen']) ? (int)$_GET['id_dosen'] : (isset($_GET['id']) ? (int)$_GET['id'] : 0);
if ($id_dosen <= 0) {
    header('Location: index.php');
    exit;
}

$res = mysqli_query($koneksi, "SELECT * FROM dosen WHERE id_dosen = $id_dosen");
if (!$res || mysqli_num_rows($res) === 0) {
    set_flash('danger', 'Data dosen tidak ditemukan.');
    header('Location: index.php');
    exit;
}

$data = mysqli_fetch_assoc($res);
$nama = $data['nama'];
$nidn = $data['nidn'];
$jabatan = $data['jabatan'];
$foto = $data['foto'];
$urutan = $data['urutan'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = sanitize($_POST['nama'] ?? '');
    $nidn = sanitize($_POST['nidn'] ?? '');
    $jabatan = sanitize($_POST['jabatan'] ?? 'Dosen Tetap TI');
    $urutan = (int)($_POST['urutan'] ?? 1);

    $foto_path = $foto;
    if (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
        $uploaded = upload_image('foto', 'dosen');
        if ($uploaded) {
            $foto_path = $uploaded;
        }
    } else if (!empty($_POST['foto_url'])) {
        $foto_path = sanitize($_POST['foto_url']);
    }

    $sql = "UPDATE dosen SET 
            nama = '$nama', 
            nidn = '$nidn', 
            jabatan = '$jabatan', 
            foto = '$foto_path', 
            urutan = $urutan 
            WHERE id_dosen = $id_dosen";
    $update = mysqli_query($koneksi, $sql);
    if ($update) {
        set_flash('success', 'Data Dosen berhasil diperbarui.');
        header('Location: index.php');
        exit;
    } else {
        set_flash('danger', 'Gagal memperbarui data Dosen.');
    }
}
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold m-0"><i class="fa-solid fa-pen-to-square me-2 text-warning"></i> Edit Data Dosen TI</h4>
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
                <input type="text" name="foto_url" class="form-control form-control-sm" placeholder="https://..." value="<?= htmlspecialchars($foto) ?>">
                <?php if (!empty($foto)): ?>
                    <small class="text-muted d-block mt-1">Foto saat ini: <?= htmlspecialchars($foto) ?></small>
                <?php endif; ?>
            </div>

            <div class="col-12 pt-3">
                <button type="submit" class="btn btn-brand-orange px-4 py-2">
                    <i class="fa-solid fa-save me-1"></i> Perbarui Data Dosen
                </button>
            </div>
        </div>
    </form>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
