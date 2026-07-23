<?php
require_once __DIR__ . '/../includes/header.php';
global $koneksi;

$id_berita = isset($_GET['id_berita']) ? (int)$_GET['id_berita'] : (isset($_GET['id']) ? (int)$_GET['id'] : 0);
if ($id_berita <= 0) {
    header('Location: index.php');
    exit;
}

$res = mysqli_query($koneksi, "SELECT * FROM berita WHERE id_berita = $id_berita");
if (!$res || mysqli_num_rows($res) === 0) {
    set_flash('danger', 'Data berita tidak ditemukan.');
    header('Location: index.php');
    exit;
}

$data = mysqli_fetch_assoc($res);
$judul = $data['judul'];
$kategori = $data['kategori'];
$tanggal = $data['tanggal'];
$ringkasan = $data['ringkasan'];
$isi = $data['isi'];
$gambar = $data['gambar'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $judul = sanitize($_POST['judul'] ?? '');
    $kategori = sanitize($_POST['kategori'] ?? '');
    $tanggal = sanitize($_POST['tanggal'] ?? date('Y-m-d'));
    $ringkasan = sanitize($_POST['ringkasan'] ?? '');
    $isi = sanitize($_POST['isi'] ?? '');

    $image_path = $gambar;
    if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] === UPLOAD_ERR_OK) {
        $uploaded = upload_image('gambar', 'berita');
        if ($uploaded) {
            $image_path = $uploaded;
        }
    }

    $sql = "UPDATE berita SET 
            judul = '$judul', 
            kategori = '$kategori', 
            tanggal = '$tanggal', 
            ringkasan = '$ringkasan', 
            isi = '$isi', 
            gambar = '$image_path' 
            WHERE id_berita = $id_berita";
    $update = mysqli_query($koneksi, $sql);
    if ($update) {
        set_flash('success', 'Berita berhasil diperbarui.');
        header('Location: index.php');
        exit;
    } else {
        set_flash('danger', 'Gagal memperbarui berita: ' . mysqli_error($koneksi));
    }
}
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold m-0"><i class="fa-solid fa-pen-to-square me-2 text-warning"></i> Edit Berita</h4>
        <small class="text-secondary">Perbarui formulir berita yang dipilih</small>
    </div>
    <a href="index.php" class="btn btn-outline-secondary">
        <i class="fa-solid fa-arrow-left me-1"></i> Kembali
    </a>
</div>

<div class="card card-custom p-4 max-w-4xl">
    <form method="POST" enctype="multipart/form-data">
        <div class="row g-3">
            <div class="col-12 col-md-8">
                <label class="form-label fw-bold small">Judul Berita</label>
                <input type="text" name="judul" class="form-control" required value="<?= htmlspecialchars($judul) ?>" placeholder="Masukkan judul berita">
            </div>

            <div class="col-12 col-md-4">
                <label class="form-label fw-bold small">Kategori</label>
                <select name="kategori" class="form-select" required>
                    <option value="SEMINAR" <?= $kategori == 'SEMINAR' ? 'selected' : '' ?>>SEMINAR</option>
                    <option value="WORKSHOP" <?= $kategori == 'WORKSHOP' ? 'selected' : '' ?>>WORKSHOP</option>
                    <option value="KUNJUNGAN" <?= $kategori == 'KUNJUNGAN' ? 'selected' : '' ?>>KUNJUNGAN</option>
                    <option value="PELATIHAN" <?= $kategori == 'PELATIHAN' ? 'selected' : '' ?>>PELATIHAN</option>
                    <option value="MUBES" <?= $kategori == 'MUBES' ? 'selected' : '' ?>>MUBES</option>
                    <option value="PRESTASI" <?= $kategori == 'PRESTASI' ? 'selected' : '' ?>>PRESTASI</option>
                    <option value="LAINNYA" <?= $kategori == 'LAINNYA' ? 'selected' : '' ?>>LAINNYA</option>
                </select>
            </div>

            <div class="col-12 col-md-4">
                <label class="form-label fw-bold small">Tanggal Berita</label>
                <input type="date" name="tanggal" class="form-control" required value="<?= $tanggal ?>">
            </div>

            <div class="col-12 col-md-8">
                <label class="form-label fw-bold small">Foto Header / Thumbnail</label>
                <input type="file" name="gambar" class="form-control" accept="image/*">
                <?php if (!empty($gambar)): ?>
                    <small class="text-muted d-block mt-1">Gambar saat ini: <?= htmlspecialchars($gambar) ?></small>
                <?php endif; ?>
            </div>

            <div class="col-12">
                <label class="form-label fw-bold small">Ringkasan Berita (Singkat)</label>
                <textarea name="ringkasan" class="form-control" rows="2" required placeholder="Ringkasan singkat yang akan muncul pada kartu berita..."><?= htmlspecialchars($ringkasan) ?></textarea>
            </div>

            <div class="col-12">
                <label class="form-label fw-bold small">Isi Lengkap Berita</label>
                <textarea name="isi" class="form-control" rows="6" required placeholder="Tuliskan berita lengkap disini..."><?= htmlspecialchars($isi) ?></textarea>
            </div>

            <div class="col-12 pt-3">
                <button type="submit" class="btn btn-brand-orange px-4 py-2">
                    <i class="fa-solid fa-save me-1"></i> Perbarui Berita
                </button>
            </div>
        </div>
    </form>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
