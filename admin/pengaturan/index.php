<?php
require_once __DIR__ . '/../includes/header.php';
global $koneksi;

function get_setting($key, $default = '') {
    global $koneksi;
    if (!$koneksi) return $default;
    $res = @mysqli_query($koneksi, "SELECT setting_value FROM settings WHERE setting_key = '$key'");
    if ($res && mysqli_num_rows($res) > 0) {
        return mysqli_fetch_assoc($res)['setting_value'];
    }
    return $default;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fields = ['site_title', 'kabinet_name', 'hero_title', 'hero_description', 'about_title', 'about_description', 'visi', 'misi', 'alamat', 'email', 'telepon', 'instagram', 'linkedin', 'youtube', 'github'];
    
    foreach ($fields as $field) {
        if (isset($_POST[$field])) {
            $val = sanitize($_POST[$field]);
            @mysqli_query($koneksi, "INSERT INTO settings (setting_key, setting_value) VALUES ('$field', '$val') ON DUPLICATE KEY UPDATE setting_value = '$val'");
        }
    }

    if (isset($_FILES['logo_kabinet']) && $_FILES['logo_kabinet']['error'] === UPLOAD_ERR_OK) {
        $uploaded = upload_image('logo_kabinet', 'kabinet');
        if ($uploaded) {
            @mysqli_query($koneksi, "INSERT INTO settings (setting_key, setting_value) VALUES ('logo_kabinet', '$uploaded') ON DUPLICATE KEY UPDATE setting_value = '$uploaded'");
        }
    }

    if (isset($_FILES['about_image']) && $_FILES['about_image']['error'] === UPLOAD_ERR_OK) {
        $uploaded_about = upload_image('about_image', 'setting');
        if ($uploaded_about) {
            @mysqli_query($koneksi, "INSERT INTO settings (setting_key, setting_value) VALUES ('about_image', '$uploaded_about') ON DUPLICATE KEY UPDATE setting_value = '$uploaded_about'");
        }
    } else if (!empty($_POST['about_image_url'])) {
        $url_about = sanitize($_POST['about_image_url']);
        @mysqli_query($koneksi, "INSERT INTO settings (setting_key, setting_value) VALUES ('about_image', '$url_about') ON DUPLICATE KEY UPDATE setting_value = '$url_about'");
    }

    set_flash('success', 'Pengaturan situs berhasil diperbarui!');
    header('Location: index.php');
    exit;
}
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold m-0"><i class="fa-solid fa-sliders me-2 text-warning"></i> Pengaturan Situs HIMATI POLHAS</h4>
        <small class="text-secondary">Kelola teks hero, logo kabinet, foto profil, visi misi, dan informasi kontak publik</small>
    </div>
</div>

<form method="POST" enctype="multipart/form-data">
    <div class="card card-custom overflow-hidden mb-4">
        <div class="card-header bg-light border-bottom p-3">
            <ul class="nav nav-pills card-header-pills gap-2" id="settingsTab" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active fw-bold text-sm px-3.5 py-2" id="hero-tab" data-bs-toggle="pill" data-bs-target="#hero-panel" type="button" role="tab" aria-controls="hero-panel" aria-selected="true">
                        <i class="fa-solid fa-flag me-1.5"></i> Identitas & Hero
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link fw-bold text-sm px-3.5 py-2" id="profile-tab" data-bs-toggle="pill" data-bs-target="#profile-panel" type="button" role="tab" aria-controls="profile-panel" aria-selected="false">
                        <i class="fa-solid fa-circle-info me-1.5"></i> Profil & Visi Misi
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link fw-bold text-sm px-3.5 py-2" id="contact-tab" data-bs-toggle="pill" data-bs-target="#contact-panel" type="button" role="tab" aria-controls="contact-panel" aria-selected="false">
                        <i class="fa-solid fa-address-book me-1.5"></i> Kontak & Media Sosial
                    </button>
                </li>
            </ul>
        </div>

        <div class="card-body p-4">
            <div class="tab-content" id="settingsTabContent">
                <div class="tab-pane fade show active" id="hero-panel" role="tabpanel" aria-labelledby="hero-tab">
                    <div class="row g-4">
                        <div class="col-12 col-md-6">
                            <label class="form-label fw-bold small">Nama Kabinet Organisasi</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0"><i class="fa-solid fa-landmark text-muted"></i></span>
                                <input type="text" name="kabinet_name" class="form-control border-start-0" required value="<?= htmlspecialchars(get_setting('kabinet_name', 'Kabinet Arunika')) ?>" placeholder="Contoh: Kabinet Arunika">
                            </div>
                        </div>

                        <div class="col-12 col-md-6">
                            <label class="form-label fw-bold small">Upload Logo Kabinet (PNG/WEBP)</label>
                            <input type="file" name="logo_kabinet" class="form-control mb-2" accept="image/*">
                            <?php 
                            $current_logo_kabinet = get_setting('logo_kabinet'); 
                            if ($current_logo_kabinet): 
                            ?>
                                <div class="p-2 border rounded-3 bg-light d-flex align-items-center gap-3" style="max-width: 320px;">
                                    <img src="<?= base_url($current_logo_kabinet) ?>" alt="Logo Kabinet" class="img-thumbnail bg-dark" style="height: 45px;">
                                    <div>
                                        <small class="fw-bold d-block text-dark">Logo Kabinet Aktif</small>
                                        <small class="text-muted font-monospace" style="font-size: 0.7rem;">File tersimpan di server</small>
                                    </div>
                                </div>
                            <?php endif; ?>
                        </div>

                        <div class="col-12">
                            <label class="form-label fw-bold small">Judul Utama Banner Hero</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0"><i class="fa-solid fa-heading text-muted"></i></span>
                                <input type="text" name="hero_title" class="form-control border-start-0" required value="<?= htmlspecialchars(get_setting('hero_title', 'Himpunan Mahasiswa Teknik Informatika Politeknik Hasnur')) ?>">
                            </div>
                        </div>

                        <div class="col-12">
                            <label class="form-label fw-bold small">Deskripsi Singkat Hero Section</label>
                            <textarea name="hero_description" class="form-control" rows="3" required placeholder="Tuliskan gambaran umum Himpunan Mahasiswa Teknik Informatika..."><?= htmlspecialchars(get_setting('hero_description')) ?></textarea>
                        </div>
                    </div>
                </div>

                <div class="tab-pane fade" id="profile-panel" role="tabpanel" aria-labelledby="profile-tab">
                    <div class="row g-4">
                        <div class="col-12 col-md-6">
                            <label class="form-label fw-bold small">Judul Section Profil / Tentang</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0"><i class="fa-solid fa-users-line text-muted"></i></span>
                                <input type="text" name="about_title" class="form-control border-start-0" required value="<?= htmlspecialchars(get_setting('about_title', 'Tentang HIMATI Politeknik Hasnur')) ?>">
                            </div>
                        </div>

                        <div class="col-12 col-md-6">
                            <label class="form-label fw-bold small">Foto Utama Profil / Sampul</label>
                            <input type="file" name="about_image" class="form-control mb-1.5" accept="image/*">
                            <small class="text-muted d-block mb-1.5" style="font-size: 0.75rem;">Atau gunakan Link / URL Gambar:</small>
                            <div class="input-group mb-2">
                                <span class="input-group-text bg-light border-end-0"><i class="fa-solid fa-link text-muted"></i></span>
                                <input type="text" name="about_image_url" class="form-control border-start-0 form-control-sm" placeholder="https://..." value="<?= htmlspecialchars(get_setting('about_image')) ?>">
                            </div>
                            <?php 
                            $current_about_img = get_setting('about_image'); 
                            if ($current_about_img): 
                                $preview_src = str_starts_with($current_about_img, 'http') ? $current_about_img : base_url($current_about_img);
                            ?>
                                <div class="p-2 border rounded-3 bg-light d-flex align-items-center gap-3" style="max-width: 320px;">
                                    <img src="<?= htmlspecialchars($preview_src) ?>" alt="Foto Profil" class="img-thumbnail object-cover" style="height: 50px; width: 70px;">
                                    <div>
                                        <small class="fw-bold d-block text-dark">Sampul Profil Aktif</small>
                                        <small class="text-muted font-monospace" style="font-size: 0.7rem;">File/URL Sampul</small>
                                    </div>
                                </div>
                            <?php endif; ?>
                        </div>

                        <div class="col-12">
                            <label class="form-label fw-bold small">Deskripsi Lengkap Profil HIMATI</label>
                            <textarea name="about_description" class="form-control" rows="3" required placeholder="Tuliskan deskripsi lengkap tentang HIMATI..."><?= htmlspecialchars(get_setting('about_description')) ?></textarea>
                        </div>

                        <div class="col-12 col-md-6">
                            <label class="form-label fw-bold small"><i class="fa-solid fa-eye me-1 text-warning"></i> Visi Himpunan</label>
                            <textarea name="visi" class="form-control" rows="4" required placeholder="Masukkan Visi HIMATI..."><?= htmlspecialchars(get_setting('visi')) ?></textarea>
                        </div>

                        <div class="col-12 col-md-6">
                            <label class="form-label fw-bold small"><i class="fa-solid fa-bullseye me-1 text-warning"></i> Misi Himpunan</label>
                            <textarea name="misi" class="form-control" rows="4" required placeholder="Masukkan poin-poin Misi HIMATI..."><?= htmlspecialchars(get_setting('misi')) ?></textarea>
                        </div>
                    </div>
                </div>

                <div class="tab-pane fade" id="contact-panel" role="tabpanel" aria-labelledby="contact-tab">
                    <div class="row g-4">
                        <div class="col-12 col-md-6">
                            <label class="form-label fw-bold small">Email Resmi Organisasi</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0"><i class="fa-solid fa-envelope text-warning"></i></span>
                                <input type="email" name="email" class="form-control border-start-0" required value="<?= htmlspecialchars(get_setting('email')) ?>" placeholder="himati@polhas.ac.id">
                            </div>
                        </div>

                        <div class="col-12 col-md-6">
                            <label class="form-label fw-bold small">No. Telepon / WhatsApp Official</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0"><i class="fa-solid fa-phone text-warning"></i></span>
                                <input type="text" name="telepon" class="form-control border-start-0" required value="<?= htmlspecialchars(get_setting('telepon')) ?>" placeholder="+62 812-xxxx-xxxx">
                            </div>
                        </div>

                        <div class="col-12">
                            <label class="form-label fw-bold small">Alamat Sekretariat / Kampus</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0"><i class="fa-solid fa-location-dot text-warning"></i></span>
                                <input type="text" name="alamat" class="form-control border-start-0" required value="<?= htmlspecialchars(get_setting('alamat')) ?>" placeholder="Jl. Handil Bakti, Kalsel...">
                            </div>
                        </div>

                        <div class="col-12 col-md-6">
                            <label class="form-label fw-bold small">Link Instagram Official</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0"><i class="fa-brands fa-instagram text-danger"></i></span>
                                <input type="url" name="instagram" class="form-control border-start-0" value="<?= htmlspecialchars(get_setting('instagram')) ?>" placeholder="https://instagram.com/himati_polhas">
                            </div>
                        </div>

                        <div class="col-12 col-md-6">
                            <label class="form-label fw-bold small">Link LinkedIn Official</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0"><i class="fa-brands fa-linkedin text-primary"></i></span>
                                <input type="url" name="linkedin" class="form-control border-start-0" value="<?= htmlspecialchars(get_setting('linkedin')) ?>" placeholder="https://linkedin.com/company/himati-polhas">
                            </div>
                        </div>

                        <div class="col-12 col-md-6">
                            <label class="form-label fw-bold small">Link YouTube Official</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0"><i class="fa-brands fa-youtube text-danger"></i></span>
                                <input type="url" name="youtube" class="form-control border-start-0" value="<?= htmlspecialchars(get_setting('youtube')) ?>" placeholder="https://youtube.com/@himatipolhas">
                            </div>
                        </div>

                        <div class="col-12 col-md-6">
                            <label class="form-label fw-bold small">Link GitHub Repository / Org</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0"><i class="fa-brands fa-github text-dark"></i></span>
                                <input type="url" name="github" class="form-control border-start-0" value="<?= htmlspecialchars(get_setting('github')) ?>" placeholder="https://github.com/himati-polhas">
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>

        <div class="card-footer bg-light border-top p-3.5 d-flex justify-content-between align-items-center">
            <small class="text-muted"><i class="fa-solid fa-circle-info me-1 text-warning"></i> Perubahan pengaturan akan berdampak langsung ke seluruh tampilan website publik.</small>
            <button type="submit" class="btn btn-brand-orange px-4 py-2 font-bold shadow-sm">
                <i class="fa-solid fa-floppy-disk me-1.5"></i> Simpan Semua Pengaturan
            </button>
        </div>
    </div>
</form>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
