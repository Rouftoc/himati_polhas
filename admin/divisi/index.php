<?php
require_once __DIR__ . '/../includes/header.php';
global $koneksi;

if (isset($_GET['action']) && $_GET['action'] === 'delete' && isset($_GET['id_divisi'])) {
    $id_divisi = (int)$_GET['id_divisi'];
    $del = mysqli_query($koneksi, "DELETE FROM divisi WHERE id_divisi = $id_divisi");
    if ($del) {
        set_flash('success', 'Divisi berhasil dihapus.');
    } else {
        set_flash('danger', 'Gagal menghapus divisi.');
    }
    header('Location: index.php');
    exit;
}

$query = "SELECT * FROM divisi ORDER BY urutan ASC, id_divisi ASC";
$result = mysqli_query($koneksi, $query);
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold m-0"><i class="fa-solid fa-sitemap me-2 text-warning"></i> Manajemen Divisi Organisasi</h4>
        <small class="text-secondary">Kelola daftar divisi pilar organisasi HIMATI POLHAS</small>
    </div>
    <a href="create.php" class="btn btn-brand-orange">
        <i class="fa-solid fa-plus me-1"></i> Tambah Divisi Baru
    </a>
</div>

<div class="card card-custom p-4">
    <div class="table-responsive">
        <table class="table table-custom align-middle">
            <thead>
                <tr>
                    <th width="60">Urutan</th>
                    <th>Nama Divisi</th>
                    <th>Ikon (Google Icons)</th>
                    <th>Deskripsi Peran</th>
                    <th width="140" class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if ($result && mysqli_num_rows($result) > 0) {
                    while ($row = mysqli_fetch_assoc($result)) {
                        echo "<tr>
                            <td class='fw-bold text-center'>{$row['urutan']}</td>
                            <td class='fw-bold text-dark'>" . htmlspecialchars($row['nama_divisi']) . "</td>
                            <td><span class='badge bg-light text-dark border px-2.5 py-1.5'><i class='fa-solid fa-tag me-1 text-warning'></i> " . htmlspecialchars($row['ikon']) . "</span></td>
                            <td class='small text-muted'>" . htmlspecialchars($row['deskripsi']) . "</td>
                            <td class='text-end'>
                                <a href='edit.php?id={$row['id_divisi']}' class='btn btn-sm btn-outline-warning me-1' title='Edit'><i class='fa-solid fa-pen'></i></a>
                                <a href='index.php?action=delete&id_divisi={$row['id_divisi']}' class='btn btn-sm btn-outline-danger' onclick=\"return confirmDelete(event, 'index.php?action=delete&id_divisi={$row['id_divisi']}')\" title='Hapus'><i class='fa-solid fa-trash'></i></a>
                            </td>
                        </tr>";
                    }
                } else {
                    echo "<tr><td colspan='5' class='text-center text-muted py-4'>Belum ada divisi. Klik 'Tambah Divisi Baru' untuk membuat.</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
