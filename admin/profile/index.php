<?php
require_once __DIR__ . '/../includes/header.php';
global $koneksi;

$admin_id = $_SESSION['admin_id'] ?? 1;

$query = "SELECT * FROM users WHERE id_user = $admin_id LIMIT 1";
$res = @mysqli_query($koneksi, $query);
$admin_data = $res ? mysqli_fetch_assoc($res) : null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_lengkap  = sanitize($_POST['nama_lengkap'] ?? '');
    $username      = sanitize($_POST['username'] ?? '');
    $password_baru = $_POST['password_baru'] ?? '';

    if (!empty($nama_lengkap) && !empty($username)) {
        if (!empty($password_baru)) {
            $hashed_pass = password_hash($password_baru, PASSWORD_BCRYPT);
            $upd = mysqli_query($koneksi, "UPDATE users SET nama_lengkap = '$nama_lengkap', username = '$username', password = '$hashed_pass' WHERE id_user = $admin_id");
        } else {
            $upd = mysqli_query($koneksi, "UPDATE users SET nama_lengkap = '$nama_lengkap', username = '$username' WHERE id_user = $admin_id");
        }

        if ($upd) {
            $_SESSION['admin_nama'] = $nama_lengkap;
            $_SESSION['admin_username'] = $username;
            set_flash('success', 'Profil Administrator berhasil diperbarui!');
            header('Location: index.php');
            exit;
        } else {
            set_flash('danger', 'Gagal memperbarui profil.');
        }
    } else {
        set_flash('danger', 'Harap isi Nama Lengkap dan Username.');
    }
}
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold m-0"><i class="fa-solid fa-user-gear me-2 text-warning"></i> Kelola Profil Administrator</h4>
        <small class="text-secondary">Perbarui nama lengkap, username login, dan kata sandi akun admin Anda</small>
    </div>
</div>

<div class="row g-4">
    <div class="col-12 col-lg-7">
        <div class="card card-custom p-4 h-100">
            <h6 class="fw-bold mb-3"><i class="fa-solid fa-pen-to-square me-2 text-warning"></i> Edit Informasi Akun</h6>
            <hr class="mt-1 mb-4 opacity-25">
            
            <form method="POST" action="index.php" class="space-y-4">
                <div class="mb-3">
                    <label class="form-label fw-bold small">Nama Lengkap Administrator</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light border-end-0"><i class="fa-solid fa-id-card text-muted"></i></span>
                        <input type="text" name="nama_lengkap" class="form-control border-start-0" required value="<?= htmlspecialchars($admin_data['nama_lengkap'] ?? $_SESSION['admin_nama'] ?? 'Administrator') ?>" placeholder="Masukkan nama lengkap admin">
                    </div>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-12 col-md-6">
                        <label class="form-label fw-bold small">Username Login</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0"><i class="fa-solid fa-user text-muted"></i></span>
                            <input type="text" name="username" class="form-control border-start-0" required value="<?= htmlspecialchars($admin_data['username'] ?? $_SESSION['admin_username'] ?? 'admin') ?>" placeholder="Masukkan username">
                        </div>
                    </div>

                    <div class="col-12 col-md-6">
                        <label class="form-label fw-bold small">Password Baru (Opsional)</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0"><i class="fa-solid fa-lock text-muted"></i></span>
                            <input type="password" name="password_baru" class="form-control border-start-0" placeholder="Biarkan kosong jika tidak diganti">
                        </div>
                    </div>
                </div>

                <div class="pt-2">
                    <button type="submit" class="btn btn-brand-orange px-4 py-2.5">
                        <i class="fa-solid fa-floppy-disk me-1.5"></i> Simpan Perubahan Profil
                    </button>
                </div>
            </form>
        </div>
    </div>

    <div class="col-12 col-lg-5">
        <!-- Card 1: Account Status Summary -->
        <div class="card card-custom p-4 mb-4">
            <div class="d-flex align-items-center gap-3.5 mb-3">
                <div class="position-relative">
                    <div class="bg-warning bg-opacity-10 text-warning rounded-circle d-flex align-items-center justify-center p-3" style="width: 64px; height: 64px;">
                        <i class="fa-solid fa-user-shield fs-2"></i>
                    </div>
                    <span class="position-absolute bottom-0 end-0 bg-success border border-2 border-white rounded-circle p-1.5" title="Sesi Aktif"></span>
                </div>
                <div>
                    <h5 class="fw-bold m-0 text-dark"><?= htmlspecialchars($_SESSION['admin_nama'] ?? 'Administrator') ?></h5>
                    <span class="badge bg-warning text-dark font-monospace mt-1">Administrator Utama</span>
                </div>
            </div>

            <div class="border-top pt-3 space-y-2">
                <div class="d-flex justify-content-between text-sm py-1 border-bottom border-light">
                    <span class="text-secondary small">Username:</span>
                    <span class="fw-bold font-monospace text-dark"><?= htmlspecialchars($_SESSION['admin_username'] ?? 'admin') ?></span>
                </div>
                <div class="d-flex justify-content-between text-sm py-1 border-bottom border-light">
                    <span class="text-secondary small">Hak Akses (Role):</span>
                    <span class="badge bg-light text-dark border">Super Admin</span>
                </div>
                <div class="d-flex justify-content-between text-sm py-1">
                    <span class="text-secondary small">Status Sesi:</span>
                    <span class="text-success fw-bold small"><i class="fa-solid fa-circle-check me-1"></i> Aktif & Terverifikasi</span>
                </div>
            </div>
        </div>

        <div class="card card-custom p-4">
            <h6 class="fw-bold mb-3"><i class="fa-solid fa-shield-halved me-2 text-warning"></i> Panduan Keamanan Akun</h6>
            <ul class="list-unstyled text-secondary small space-y-2.5 mb-0">
                <li class="d-flex items-start gap-2">
                    <i class="fa-solid fa-check text-success mt-1 shrink-0"></i>
                    <span>Gunakan kombinasi password yang kuat (minimal 8 karakter dengan huruf dan angka).</span>
                </li>
                <li class="d-flex items-start gap-2">
                    <i class="fa-solid fa-check text-success mt-1 shrink-0"></i>
                    <span>Jangan berikan akses login akun admin kepada pihak yang tidak berkepentingan.</span>
                </li>
                <li class="d-flex items-start gap-2">
                    <i class="fa-solid fa-check text-success mt-1 shrink-0"></i>
                    <span>Selalu lakukan <strong>Logout</strong> setelah selesai mengelola Panel Kontrol SIM HIMATI.</span>
                </li>
            </ul>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
