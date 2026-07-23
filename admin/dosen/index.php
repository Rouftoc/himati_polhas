<?php
require_once __DIR__ . '/../includes/header.php';
global $koneksi;

if (isset($_GET['action']) && $_GET['action'] === 'delete' && isset($_GET['id'])) {
    $id_dosen = (int)$_GET['id'];
    $del = mysqli_query($koneksi, "DELETE FROM dosen WHERE id_dosen = $id_dosen");
    if ($del) {
        set_flash('success', 'Data Dosen berhasil dihapus.');
    } else {
        set_flash('danger', 'Gagal menghapus data Dosen.');
    }
    header('Location: index.php');
    exit;
}

$query = "SELECT * FROM dosen ORDER BY urutan ASC, id_dosen ASC";
$result = mysqli_query($koneksi, $query);
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold m-0"><i class="fa-solid fa-user-graduate me-2 text-warning"></i> Kelola Data Dosen TI</h4>
        <small class="text-secondary">Daftar dosen Teknik Informatika Politeknik Hasnur (Nama, NIDN, & Foto)</small>
    </div>
    <a href="create.php" class="btn btn-brand-orange">
        <i class="fa-solid fa-plus me-1"></i> Tambah Dosen Baru
    </a>
</div>

<div class="card card-custom p-4">
    <div class="table-responsive">
        <table class="table table-custom align-middle">
            <thead>
                <tr>
                    <th width="60">Urutan</th>
                    <th width="80">Foto</th>
                    <th>Nama Dosen & Gelar</th>
                    <th>NIDN</th>
                    <th>Jabatan / Peran</th>
                    <th width="140" class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if ($result && mysqli_num_rows($result) > 0) {
                    while ($row = mysqli_fetch_assoc($result)) {
                        $img = !empty($row['foto']) ? (str_starts_with($row['foto'], 'http') ? $row['foto'] : base_url($row['foto'])) : 'https://via.placeholder.com/150';
                        echo "<tr>
                            <td class='fw-bold text-center'>{$row['urutan']}</td>
                            <td>
                                <img src='{$img}' alt='Foto Dosen' class='rounded-3 border object-cover' style='width: 45px; height: 55px;'>
                            </td>
                            <td class='fw-bold text-dark'>" . htmlspecialchars($row['nama']) . "</td>
                            <td><span class='badge bg-light text-dark border px-2.5 py-1.5 font-monospace'>" . htmlspecialchars($row['nidn']) . "</span></td>
                            <td>" . htmlspecialchars($row['jabatan']) . "</td>
                            <td class='text-end'>
                                <a href='edit.php?id={$row['id_dosen']}' class='btn btn-sm btn-outline-warning me-1' title='Edit'><i class='fa-solid fa-pen'></i></a>
                                <a href='index.php?action=delete&id={$row['id_dosen']}' class='btn btn-sm btn-outline-danger' onclick=\"return confirmDelete(event, 'index.php?action=delete&id={$row['id_dosen']}')\" title='Hapus'><i class='fa-solid fa-trash'></i></a>
                            </td>
                        </tr>";
                    }
                } else {
                    echo "<tr><td colspan='6' class='text-center text-muted py-4'>Belum ada data Dosen TI.</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
