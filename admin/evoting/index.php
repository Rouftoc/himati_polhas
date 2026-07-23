<?php
require_once __DIR__ . '/../includes/header.php';
global $koneksi;

if (isset($_GET['action']) && $_GET['action'] === 'export_csv') {
    if (ob_get_length()) ob_clean();
    $total_suara = get_total_suara_evoting();
    
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename=Hasil_Evoting_HIMATI_' . date('Y-m-d_His') . '.csv');
    
    $output = fopen('php://output', 'w');
    fputs($output, "\xEF\xBB\xBF");
    
    fputcsv($output, ['LAPORAN HASIL PEROLEHAN SUARA E-VOTING HIMATI POLHAS']);
    fputcsv($output, ['Waktu Unduh', date('d-m-Y H:i:s')]);
    fputcsv($output, ['Total Suara Masuk', $total_suara . ' Suara']);
    fputcsv($output, []);
    
    fputcsv($output, ['--- REKAPITULASI PEROLEHAN SUARA PASLON ---']);
    fputcsv($output, ['Nomor Urut', 'Nama Calon Ketua', 'Nama Calon Wakil Ketua', 'Jumlah Suara', 'Persentase']);
    
    $paslon_res = mysqli_query($koneksi, "SELECT * FROM paslon ORDER BY nomor_urut ASC");
    if ($paslon_res) {
        while ($p = mysqli_fetch_assoc($paslon_res)) {
            $v_cnt = get_paslon_vote_count($p['id_paslon']);
            $pct = $total_suara > 0 ? round(($v_cnt / $total_suara) * 100, 1) : 0;
            fputcsv($output, [
                'PASLON #' . sprintf("%02d", $p['nomor_urut']),
                $p['nama_ketum'],
                $p['nama_waketum'],
                $v_cnt,
                $pct . '%'
            ]);
        }
    }
    
    fputcsv($output, []);
    fputcsv($output, ['--- LOG DAFTAR PEMILIH MAHASISWA ---']);
    fputcsv($output, ['No', 'NIM Mahasiswa', 'Nama Pemilih', 'Pilihan Paslon', 'Waktu Memberikan Suara']);
    
    $votes_res = mysqli_query($koneksi, "SELECT s.*, p.nomor_urut, p.nama_ketum FROM suara_evoting s JOIN paslon p ON s.id_paslon = p.id_paslon ORDER BY s.id_suara ASC");
    if ($votes_res && mysqli_num_rows($votes_res) > 0) {
        $no = 1;
        while ($v = mysqli_fetch_assoc($votes_res)) {
            fputcsv($output, [
                $no++,
                "'" . $v['nim'],
                $v['nama_pemilih'],
                'PASLON #' . sprintf("%02d", $v['nomor_urut']) . ' - ' . $v['nama_ketum'],
                date('d-m-Y H:i:s', strtotime($v['created_at']))
            ]);
        }
    } else {
        fputcsv($output, ['-', 'Belum ada data pemilih', '-', '-', '-']);
    }
    
    fclose($output);
    exit;
}

$edit_data = null;

if (isset($_GET['action']) && $_GET['action'] === 'delete_paslon' && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    mysqli_query($koneksi, "DELETE FROM paslon WHERE id_paslon = $id");
    set_flash('success', 'Data pasangan calon berhasil dihapus.');
    header('Location: index.php');
    exit;
}

if (isset($_GET['action']) && $_GET['action'] === 'reset_votes') {
    mysqli_query($koneksi, "TRUNCATE TABLE suara_evoting");
    set_flash('success', 'Semua perolehan suara berhasil direset untuk periode baru.');
    header('Location: index.php');
    exit;
}

if (isset($_GET['action']) && $_GET['action'] === 'delete_vote' && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    mysqli_query($koneksi, "DELETE FROM suara_evoting WHERE id_suara = $id");
    set_flash('success', 'Data pemilih berhasil dihapus.');
    header('Location: index.php');
    exit;
}

if (isset($_GET['action']) && $_GET['action'] === 'edit' && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $res = mysqli_query($koneksi, "SELECT * FROM paslon WHERE id_paslon = $id");
    if ($res && mysqli_num_rows($res) > 0) {
        $edit_data = mysqli_fetch_assoc($res);
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_paslon'])) {
    $id_paslon = (int)($_POST['id_paslon'] ?? 0);
    $nomor_urut = (int)$_POST['nomor_urut'];
    $nama_ketum = sanitize($_POST['nama_ketum']);
    $nama_waketum = sanitize($_POST['nama_waketum']);
    $visi = sanitize($_POST['visi']);
    $misi = sanitize($_POST['misi']);
    $foto_input = sanitize($_POST['foto_url']);
    $uploaded_foto = upload_image('foto_file', 'paslon');
    $foto = $uploaded_foto ? $uploaded_foto : $foto_input;

    if (!empty($nama_ketum) && !empty($nama_waketum) && $nomor_urut > 0) {
        if ($id_paslon > 0) {
            $sql = "UPDATE paslon SET nomor_urut = $nomor_urut, nama_ketum = '$nama_ketum', nama_waketum = '$nama_waketum', visi = '$visi', misi = '$misi'";
            if (!empty($foto)) {
                $sql .= ", foto = '$foto'";
            }
            $sql .= " WHERE id_paslon = $id_paslon";
            mysqli_query($koneksi, $sql);
            set_flash('success', 'Data Pasangan Calon berhasil diperbarui.');
        } else {
            $sql = "INSERT INTO paslon (nomor_urut, nama_ketum, nama_waketum, foto, visi, misi) VALUES ($nomor_urut, '$nama_ketum', '$nama_waketum', '$foto', '$visi', '$misi')";
            if (mysqli_query($koneksi, $sql)) {
                set_flash('success', 'Pasangan Calon baru berhasil ditambahkan.');
            } else {
                set_flash('danger', 'Gagal menambahkan Paslon. Pastikan nomor urut belum digunakan.');
            }
        }
        header('Location: index.php');
        exit;
    } else {
        set_flash('danger', 'Harap isi semua kolom wajib!');
    }
}

$total_suara = get_total_suara_evoting();

$paslon_res = mysqli_query($koneksi, "SELECT * FROM paslon ORDER BY nomor_urut ASC");
$paslon_list = [];
if ($paslon_res) {
    while ($p = mysqli_fetch_assoc($paslon_res)) {
        $p['vote_count'] = get_paslon_vote_count($p['id_paslon']);
        $p['percentage'] = $total_suara > 0 ? round(($p['vote_count'] / $total_suara) * 100, 1) : 0;
        $paslon_list[] = $p;
    }
}

$votes_res = mysqli_query($koneksi, "SELECT s.*, p.nomor_urut, p.nama_ketum, p.nama_waketum FROM suara_evoting s JOIN paslon p ON s.id_paslon = p.id_paslon ORDER BY s.id_suara DESC");
?>

<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <div>
        <h4 class="fw-bold m-0"><i class="fa-solid fa-vote-yea me-2 text-warning"></i> Manajemen E-Voting Ketum & Waketum</h4>
        <small class="text-secondary">Kelola Pasangan Calon (Paslon), pantau perolehan suara real-time, dan log daftar pemilih.</small>
    </div>
    <div class="d-flex gap-2 flex-wrap">
        <a href="index.php?action=export_csv" class="btn btn-outline-success">
            <i class="fa-solid fa-file-excel me-1"></i> Unduh Hasil (Excel/CSV)
        </a>
        <button type="button" class="btn btn-brand-orange" data-bs-toggle="modal" data-bs-target="#paslonModal">
            <i class="fa-solid fa-plus me-1"></i> Tambah Paslon Baru
        </button>
        <?php if ($total_suara > 0): ?>
            <a href="index.php?action=reset_votes" class="btn btn-outline-danger" onclick="return confirmDelete(event, 'index.php?action=reset_votes', 'APAKAH ANDA YAKIN INGIN MERESET SEMUA SUARA MASUK? Tindakan ini tidak dapat dibatalkan!')">
                <i class="fa-solid fa-rotate-left me-1"></i> Reset Voting
            </a>
        <?php endif; ?>
    </div>
</div>

<div class="row g-4 mb-4">
    <div class="col-12 col-lg-5">
        <div class="card card-custom p-4 h-100">
            <h6 class="fw-bold mb-3"><i class="fa-solid fa-chart-pie me-2 text-warning"></i> Ringkasan Perolehan Suara</h6>
            <div class="d-flex align-items-center gap-3 mb-4 p-3 bg-light rounded-3">
                <div class="stat-icon-wrapper stat-icon-amber" style="width: 50px; height: 50px; font-size: 1.5rem;">
                    <i class="fa-solid fa-box-archive"></i>
                </div>
                <div>
                    <div class="text-muted small">Total Suara Masuk</div>
                    <div class="fs-2 fw-bold text-dark"><?= number_format($total_suara) ?> <span class="fs-6 text-muted font-monospace">Mahasiswa</span></div>
                </div>
            </div>

            <div class="space-y-3">
                <?php if (count($paslon_list) > 0): ?>
                    <?php foreach ($paslon_list as $paslon): ?>
                        <div class="mb-3">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <span class="fw-bold text-dark small">Paslon #<?= $paslon['nomor_urut'] ?>: <?= htmlspecialchars($paslon['nama_ketum']) ?> & <?= htmlspecialchars($paslon['nama_waketum']) ?></span>
                                <span class="badge bg-warning text-dark font-monospace"><?= $paslon['vote_count'] ?> Suara (<?= $paslon['percentage'] ?>%)</span>
                            </div>
                            <div class="progress" style="height: 12px; border-radius: 6px;">
                                <div class="progress-bar bg-warning progress-bar-striped progress-bar-animated" role="progressbar" style="width: <?= $paslon['percentage'] ?>%;" aria-valuenow="<?= $paslon['percentage'] ?>" aria-valuemin="0" aria-valuemax="100"></div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p class="text-muted small text-center my-4">Belum ada data kandidat Paslon.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="col-12 col-lg-7">
        <div class="card card-custom p-4 h-100">
            <h6 class="fw-bold mb-3"><i class="fa-solid fa-id-card me-2 text-warning"></i> Daftar Pasangan Calon (Paslon)</h6>
            <div class="row g-3">
                <?php if (count($paslon_list) > 0): ?>
                    <?php foreach ($paslon_list as $paslon): 
                        $img = !empty($paslon['foto']) ? (str_starts_with($paslon['foto'], 'http') ? $paslon['foto'] : base_url($paslon['foto'])) : 'https://via.placeholder.com/300x200';
                    ?>
                        <div class="col-12 col-md-6">
                            <div class="card h-100 border rounded-3 p-3 position-relative">
                                <div class="position-absolute top-0 end-0 m-3">
                                    <span class="badge bg-warning text-dark fw-bold fs-6">#<?= $paslon['nomor_urut'] ?></span>
                                </div>
                                <img src="<?= $img ?>" class="rounded-3 mb-2 object-fit-cover w-100" style="height: 140px;" alt="Foto Paslon">
                                <h6 class="fw-bold text-dark mb-1"><?= htmlspecialchars($paslon['nama_ketum']) ?></h6>
                                <small class="text-secondary d-block mb-2">& <?= htmlspecialchars($paslon['nama_waketum']) ?></small>
                                
                                <div class="border-top pt-2 mt-auto d-flex justify-content-between align-items-center">
                                    <span class="small text-muted font-monospace"><?= $paslon['vote_count'] ?> Suara</span>
                                    <div>
                                        <a href="index.php?action=edit&id=<?= $paslon['id_paslon'] ?>" class="btn btn-sm btn-outline-warning me-1" title="Edit Paslon"><i class="fa-solid fa-pen"></i></a>
                                        <a href="index.php?action=delete_paslon&id=<?= $paslon['id_paslon'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirmDelete(event, 'index.php?action=delete_paslon&id=<?= $paslon['id_paslon'] ?>')" title="Hapus Paslon"><i class="fa-solid fa-trash"></i></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="col-12 text-center text-muted py-4">Belum ada kandidat. Klik 'Tambah Paslon Baru' untuk mendaftarkan.</div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<div class="card card-custom p-4">
    <h6 class="fw-bold mb-3"><i class="fa-solid fa-clock-rotate-left me-2 text-warning"></i> Log Transaksi Pemilih (Voting Audit)</h6>
    <div class="table-responsive">
        <table class="table table-custom align-middle">
            <thead>
                <tr>
                    <th width="50">ID</th>
                    <th>NIM Mahasiswa</th>
                    <th>Nama Pemilih</th>
                    <th>Paslon Pilihan</th>
                    <th>Waktu Vote</th>
                    <th width="80" class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($votes_res && mysqli_num_rows($votes_res) > 0): ?>
                    <?php while ($v = mysqli_fetch_assoc($votes_res)): ?>
                        <tr>
                            <td class="fw-bold text-center">#<?= $v['id_suara'] ?></td>
                            <td><span class="badge bg-light text-dark border px-2.5 py-1.5 font-monospace"><?= htmlspecialchars($v['nim']) ?></span></td>
                            <td class="fw-bold text-dark"><?= htmlspecialchars($v['nama_pemilih']) ?></td>
                            <td><span class="badge bg-warning text-dark font-monospace">PASLON #<?= $v['nomor_urut'] ?> (<?= htmlspecialchars($v['nama_ketum']) ?>)</span></td>
                            <td class="small text-muted font-monospace"><?= date('d M Y H:i:s', strtotime($v['created_at'])) ?></td>
                            <td class="text-end">
                                <a href="index.php?action=delete_vote&id=<?= $v['id_suara'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirmDelete(event, 'index.php?action=delete_vote&id=<?= $v['id_suara'] ?>')" title="Hapus Vote"><i class="fa-solid fa-trash"></i></a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="6" class="text-center text-muted py-4">Belum ada transaksi suara masuk.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="modal fade" id="paslonModal" tabindex="-1" aria-labelledby="paslonModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <form method="POST" enctype="multipart/form-data">
                <input type="hidden" name="id_paslon" value="<?= $edit_data['id_paslon'] ?? 0 ?>">
                <div class="modal-header border-bottom">
                    <h5 class="modal-title fw-bold" id="paslonModalLabel"><?= $edit_data ? 'Edit Pasangan Calon' : 'Tambah Pasangan Calon Baru' ?></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4 space-y-3">
                    <div class="row g-3">
                        <div class="col-12 col-md-3">
                            <label class="form-label fw-bold small">Nomor Urut</label>
                            <input type="number" name="nomor_urut" class="form-control" required value="<?= $edit_data['nomor_urut'] ?? 1 ?>" min="1">
                        </div>
                        <div class="col-12 col-md-4.5">
                            <label class="form-label fw-bold small">Nama Calon Ketua</label>
                            <input type="text" name="nama_ketum" class="form-control" required value="<?= htmlspecialchars($edit_data['nama_ketum'] ?? '') ?>" placeholder="Nama lengkap Ketua">
                        </div>
                        <div class="col-12 col-md-4.5">
                            <label class="form-label fw-bold small">Nama Calon Wakil Ketua</label>
                            <input type="text" name="nama_waketum" class="form-control" required value="<?= htmlspecialchars($edit_data['nama_waketum'] ?? '') ?>" placeholder="Nama lengkap Wakil Ketua">
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-bold small">Foto Paslon (File Upload)</label>
                            <input type="file" name="foto_file" class="form-control mb-1.5" accept="image/*">
                            <small class="text-muted d-block mb-1" style="font-size: 0.75rem;">Atau gunakan Link / URL Foto Gambar (Opsional):</small>
                            <input type="text" name="foto_url" class="form-control form-control-sm" placeholder="https://..." value="<?= htmlspecialchars($edit_data['foto'] ?? '') ?>">
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-bold small">Visi</label>
                            <textarea name="visi" class="form-control" rows="2" placeholder="Visi kandidat..."><?= htmlspecialchars($edit_data['visi'] ?? '') ?></textarea>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-bold small">Misi</label>
                            <textarea name="misi" class="form-control" rows="3" placeholder="Poin-poin misi kandidat..."><?= htmlspecialchars($edit_data['misi'] ?? '') ?></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-top p-3">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" name="save_paslon" class="btn btn-brand-orange px-4"><i class="fa-solid fa-save me-1"></i> Simpan Paslon</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php if ($edit_data): ?>
<script>
document.addEventListener('DOMContentLoaded', showEditPaslonModal);
</script>
<?php endif; ?>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
