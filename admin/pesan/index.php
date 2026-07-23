<?php
require_once __DIR__ . '/../includes/header.php';
global $koneksi;

if (isset($_GET['action']) && isset($_GET['id_pesan'])) {
    $id_pesan = (int)$_GET['id_pesan'];
    $action = $_GET['action'];

    if ($action === 'mark_read') {
        mysqli_query($koneksi, "UPDATE pesan_kontak SET is_read = 1 WHERE id_pesan = $id_pesan");
        set_flash('success', 'Pesan ditandai sebagai sudah dibaca.');
    } else if ($action === 'mark_unread') {
        mysqli_query($koneksi, "UPDATE pesan_kontak SET is_read = 0 WHERE id_pesan = $id_pesan");
        set_flash('success', 'Pesan ditandai sebagai belum dibaca.');
    } else if ($action === 'delete') {
        mysqli_query($koneksi, "DELETE FROM pesan_kontak WHERE id_pesan = $id_pesan");
        set_flash('success', 'Pesan berhasil dihapus.');
    }
    header('Location: index.php');
    exit;
}

$filter = isset($_GET['filter']) ? sanitize($_GET['filter']) : 'all';
$where_clause = "";
if ($filter === 'unread') {
    $where_clause = "WHERE is_read = 0";
} else if ($filter === 'read') {
    $where_clause = "WHERE is_read = 1";
}

$query = "SELECT * FROM pesan_kontak {$where_clause} ORDER BY is_read ASC, id_pesan DESC";
$result = mysqli_query($koneksi, $query);
?>

<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <div>
        <h4 class="fw-bold m-0"><i class="fa-solid fa-envelope me-2 text-warning"></i> Pesan Masuk (Inbox Kontak)</h4>
        <small class="text-secondary">Kelola pesan dan pertanyaan mahasiswa / pengunjung dari formulir kontak website</small>
    </div>
    
    <div class="btn-group" role="group">
        <a href="index.php?filter=all" class="btn btn-sm <?= $filter === 'all' ? 'btn-warning text-dark font-bold' : 'btn-outline-secondary' ?>">Semua Pesan</a>
        <a href="index.php?filter=unread" class="btn btn-sm <?= $filter === 'unread' ? 'btn-warning text-dark font-bold' : 'btn-outline-secondary' ?>">Belum Dibaca</a>
        <a href="index.php?filter=read" class="btn btn-sm <?= $filter === 'read' ? 'btn-warning text-dark font-bold' : 'btn-outline-secondary' ?>">Sudah Dibaca</a>
    </div>
</div>

<div class="card card-custom p-4">
    <div class="table-responsive">
        <table class="table table-custom align-middle">
            <thead>
                <tr>
                    <th width="50">Status</th>
                    <th>Nama Pengirim</th>
                    <th>Subjek / Perihal</th>
                    <th>Isi Pesan (Ringkasan)</th>
                    <th>Tanggal Masuk</th>
                    <th width="140" class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if ($result && mysqli_num_rows($result) > 0) {
                    while ($row = mysqli_fetch_assoc($result)) {
                        $is_unread = ($row['is_read'] == 0);
                        $bg_class = $is_unread ? 'fw-bold table-light' : 'text-muted';
                        $status_badge = $is_unread ? '<span class="badge bg-danger rounded-circle p-1.5" title="Belum Dibaca"><span class="visually-hidden">New</span></span>' : '<i class="fa-solid fa-check-double text-success" title="Sudah Dibaca"></i>';
                        $subjek_display = !empty($row['subjek']) ? htmlspecialchars($row['subjek']) : 'Tanpa Subjek';
                        $isi_short = htmlspecialchars(mb_strimwidth($row['pesan'], 0, 60, '...'));
                        
                        echo "<tr class='{$bg_class}'>
                            <td class='text-center'>{$status_badge}</td>
                            <td>
                                <div class='fw-bold text-dark'>" . htmlspecialchars($row['nama']) . "</div>
                                <small class='text-muted font-monospace'>" . htmlspecialchars($row['email']) . "</small>
                            </td>
                            <td class='fw-semibold'>" . $subjek_display . "</td>
                            <td class='small'>" . $isi_short . "</td>
                            <td class='small font-monospace'>" . date('d M Y H:i', strtotime($row['created_at'])) . "</td>
                            <td class='text-end'>
                                <button type='button' class='btn btn-sm btn-outline-info me-1' data-bs-toggle='modal' data-bs-target='#msgModal{$row['id_pesan']}' title='Detail Pesan'><i class='fa-solid fa-eye'></i></button>";
                        
                        if ($is_unread) {
                            echo "<a href='index.php?action=mark_read&id_pesan={$row['id_pesan']}' class='btn btn-sm btn-outline-success me-1' title='Tandai Sudah Dibaca'><i class='fa-solid fa-check'></i></a>";
                        } else {
                            echo "<a href='index.php?action=mark_unread&id_pesan={$row['id_pesan']}' class='btn btn-sm btn-outline-secondary me-1' title='Tandai Belum Dibaca'><i class='fa-solid fa-rotate-left'></i></a>";
                        }

                        echo "<a href='index.php?action=delete&id_pesan={$row['id_pesan']}' class='btn btn-sm btn-outline-danger' onclick=\"return confirmDelete(event, 'index.php?action=delete&id_pesan={$row['id_pesan']}')\" title='Hapus Pesan'><i class='fa-solid fa-trash'></i></a>
                            </td>
                        </tr>";
                    }
                } else {
                    echo "<tr><td colspan='6' class='text-center text-muted py-4'>Tidak ada pesan masuk.</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</div>

<?php
if ($result && mysqli_num_rows($result) > 0) {
    mysqli_data_seek($result, 0); 
    while ($row = mysqli_fetch_assoc($result)) {
        ?>
        <div class="modal fade" id="msgModal<?= $row['id_pesan'] ?>" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content border-0 shadow-lg rounded-4">
                    <div class="modal-header border-bottom">
                        <h5 class="modal-title fw-bold"><i class="fa-solid fa-envelope-open me-2 text-warning"></i> Detail Pesan Masuk</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body p-4">
                        <div class="row g-3 mb-3 p-3 bg-light rounded-3">
                            <div class="col-12 col-md-6">
                                <small class="text-secondary d-block">Nama Pengirim:</small>
                                <span class="fw-bold text-dark"><?= htmlspecialchars($row['nama']) ?></span>
                            </div>
                            <div class="col-12 col-md-6">
                                <small class="text-secondary d-block">Alamat Email:</small>
                                <a href="mailto:<?= htmlspecialchars($row['email']) ?>" class="fw-bold text-orange-500 font-monospace text-decoration-none"><i class="fa-solid fa-paper-plane me-1"></i> <?= htmlspecialchars($row['email']) ?></a>
                            </div>
                            <div class="col-12 col-md-6">
                                <small class="text-secondary d-block">Subjek Perihal:</small>
                                <span class="fw-bold text-dark"><?= htmlspecialchars($row['subjek'] ?? '-') ?></span>
                            </div>
                            <div class="col-12 col-md-6">
                                <small class="text-secondary d-block">Waktu Dikirim:</small>
                                <span class="font-monospace text-muted"><?= date('d F Y - H:i:s', strtotime($row['created_at'])) ?></span>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold small text-muted">Isi Pesan:</label>
                            <div class="p-3 border rounded-3 bg-white" style="white-space: pre-line; line-height: 1.6;">
                                <?= htmlspecialchars($row['pesan']) ?>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer border-top p-3 d-flex justify-content-between">
                        <a href="mailto:<?= htmlspecialchars($row['email']) ?>?subject=RE: <?= urlencode($row['subjek'] ?? 'Pesan Kontak HIMATI') ?>" class="btn btn-warning text-dark font-bold"><i class="fa-solid fa-reply me-1"></i> Balas Email</a>
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                    </div>
                </div>
            </div>
        </div>
        <?php
    }
}
?>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
