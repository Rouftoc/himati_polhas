<?php
require_once __DIR__ . '/../includes/header.php';
global $koneksi;

if (isset($_GET['action']) && $_GET['action'] === 'delete' && isset($_GET['id_proker'])) {
    $id_proker = (int)$_GET['id_proker'];
    $del = mysqli_query($koneksi, "DELETE FROM proker WHERE id_proker = $id_proker");
    if ($del) {
        set_flash('success', 'Program Kerja berhasil dihapus.');
    } else {
        set_flash('danger', 'Gagal menghapus program kerja.');
    }
    header('Location: index.php');
    exit;
}

$query = "SELECT * FROM proker ORDER BY urutan ASC, id_proker ASC";
$result = mysqli_query($koneksi, $query);
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold m-0"><i class="fa-solid fa-calendar-check me-2 text-warning"></i> Manajemen Program Kerja</h4>
        <small class="text-secondary">Kelola roadmap agenda kegiatan HIMATI POLHAS</small>
    </div>
    <a href="create.php" class="btn btn-brand-orange">
        <i class="fa-solid fa-plus me-1"></i> Tambah Proker Baru
    </a>
</div>

<div class="card card-custom p-4">
    <div class="table-responsive">
        <table class="table table-custom align-middle">
            <thead>
                <tr>
                    <th width="60">Urutan</th>
                    <th>Nama Program Kerja</th>
                    <th>Bulan / Waktu</th>
                    <th>Status Agenda</th>
                    <th>Deskripsi</th>
                    <th width="140" class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if ($result && mysqli_num_rows($result) > 0) {
                    while ($row = mysqli_fetch_assoc($result)) {
                        $badge = $row['status'] == 'Selesai' ? 'bg-success' : ($row['status'] == 'Berlangsung' ? 'bg-warning text-dark' : 'bg-secondary');
                        echo "<tr>
                            <td class='fw-bold text-center'>{$row['urutan']}</td>
                            <td class='fw-bold text-dark'>" . htmlspecialchars($row['nama_program']) . "</td>
                            <td><span class='badge bg-light text-dark border px-2.5 py-1.5'>" . htmlspecialchars($row['bulan']) . "</span></td>
                            <td><span class='badge {$badge} px-2.5 py-1.5'>" . htmlspecialchars($row['status']) . "</span></td>
                            <td class='small text-muted'>" . htmlspecialchars($row['deskripsi']) . "</td>
                            <td class='text-end'>
                                <a href='edit.php?id={$row['id_proker']}' class='btn btn-sm btn-outline-warning me-1' title='Edit'><i class='fa-solid fa-pen'></i></a>
                                <a href='index.php?action=delete&id_proker={$row['id_proker']}' class='btn btn-sm btn-outline-danger' onclick=\"return confirmDelete(event, 'index.php?action=delete&id_proker={$row['id_proker']}')\" title='Hapus'><i class='fa-solid fa-trash'></i></a>
                            </td>
                        </tr>";
                    }
                } else {
                    echo "<tr><td colspan='6' class='text-center text-muted py-4'>Belum ada program kerja. Klik 'Tambah Proker Baru' untuk membuat.</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
