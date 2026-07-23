<?php
require_once __DIR__ . '/../includes/header.php';
global $koneksi;

$id_struktur = isset($_GET['id_struktur']) ? (int)$_GET['id_struktur'] : (isset($_GET['id']) ? (int)$_GET['id'] : 0);
if ($id_struktur <= 0) {
    header('Location: index.php');
    exit;
}

$res = mysqli_query($koneksi, "SELECT * FROM struktur WHERE id_struktur = $id_struktur");
if (!$res || mysqli_num_rows($res) === 0) {
    set_flash('danger', 'Data pengurus tidak ditemukan.');
    header('Location: index.php');
    exit;
}

$data = mysqli_fetch_assoc($res);
$nama = $data['nama'];
$jabatan = $data['jabatan'];
$kategori = $data['kategori'];
$foto = $data['foto'];
$urutan = $data['urutan'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = sanitize($_POST['nama'] ?? '');
    $jabatan = sanitize($_POST['jabatan'] ?? '');
    $kategori = sanitize($_POST['kategori'] ?? 'BPH');
    $urutan = (int)($_POST['urutan'] ?? 1);

    $foto_path = $foto;
    if (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
        $uploaded = upload_image('foto', 'struktur');
        if ($uploaded) {
            $foto_path = $uploaded;
        }
    }

    $sql = "UPDATE struktur SET 
            nama = '$nama', 
            jabatan = '$jabatan', 
            kategori = '$kategori', 
            foto = '$foto_path', 
            urutan = $urutan 
            WHERE id_struktur = $id_struktur";
    $update = mysqli_query($koneksi, $sql);
    if ($update) {
        set_flash('success', 'Data pengurus berhasil diperbarui.');
        header('Location: index.php');
        exit;
    } else {
        set_flash('danger', 'Gagal memperbarui data pengurus.');
    }
}
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold m-0"><i class="fa-solid fa-pen-to-square me-2 text-warning"></i> Edit Pengurus</h4>
        <small class="text-secondary">Kelola profil pengurus harian HIMATI POLHAS</small>
    </div>
    <a href="index.php" class="btn btn-outline-secondary">
        <i class="fa-solid fa-arrow-left me-1"></i> Kembali
    </a>
</div>

<div class="card card-custom p-4 max-w-2xl">
    <form method="POST" enctype="multipart/form-data">
        <div class="row g-3">
            <div class="col-12 col-md-6">
                <label class="form-label fw-bold small">Nama Lengkap Pengurus</label>
                <input type="text" name="nama" class="form-control" required value="<?= htmlspecialchars($nama) ?>" placeholder="Masukkan nama pengurus">
            </div>

            <div class="col-12 col-md-6">
                <label class="form-label fw-bold small">Jabatan</label>
                <input type="text" name="jabatan" class="form-control" required value="<?= htmlspecialchars($jabatan) ?>" placeholder="Contoh: Ketua Himpunan / Sekretaris I">
            </div>

            <div class="col-12 col-md-6">
                <label class="form-label fw-bold small">Kategori / Divisi Pengurus</label>
                <select name="kategori" class="form-select" required>
                    <optgroup label="Pimpinan & Inti (BPH)">
                        <option value="BPH" <?= $kategori == 'BPH' ? 'selected' : '' ?>>BPH (Ketua / Wakil Himpunan)</option>
                        <option value="Sekretaris" <?= $kategori == 'Sekretaris' ? 'selected' : '' ?>>Sekretaris</option>
                        <option value="Bendahara" <?= $kategori == 'Bendahara' ? 'selected' : '' ?>>Bendahara</option>
                    </optgroup>
                    <optgroup label="Divisi Organisasi (Dinamis dari Data Divisi)">
                        <?php
                        $res_divisi = @mysqli_query($koneksi, "SELECT * FROM divisi ORDER BY urutan ASC, id_divisi ASC");
                        if ($res_divisi && mysqli_num_rows($res_divisi) > 0) {
                            while ($d = mysqli_fetch_assoc($res_divisi)) {
                                $div_nama = htmlspecialchars($d['nama_divisi']);
                                $sel = ($kategori == $d['nama_divisi']) ? 'selected' : '';
                                echo "<option value='{$div_nama}' {$sel}>{$div_nama}</option>";
                            }
                        } else {
                            echo "<option value='Divisi' " . ($kategori == 'Divisi' ? 'selected' : '') . ">Anggota Divisi</option>";
                        }
                        ?>
                    </optgroup>
                </select>
            </div>

            <div class="col-12 col-md-6">
                <label class="form-label fw-bold small">Urutan Tampil</label>
                <input type="number" name="urutan" class="form-control" required value="<?= $urutan ?>">
            </div>

            <div class="col-12">
                <label class="form-label fw-bold small">Foto Profil</label>
                <input type="file" name="foto" class="form-control" accept="image/*">
                <?php if (!empty($foto)): ?>
                    <small class="text-muted d-block mt-1">Foto saat ini: <?= htmlspecialchars($foto) ?></small>
                <?php endif; ?>
            </div>

            <div class="col-12 pt-3">
                <button type="submit" class="btn btn-brand-orange px-4 py-2">
                    <i class="fa-solid fa-save me-1"></i> Perbarui Pengurus
                </button>
            </div>
        </div>
    </form>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
