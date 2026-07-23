<?php
require_once __DIR__ . '/../includes/header.php';
global $koneksi;

if (isset($_GET['action']) && $_GET['action'] === 'delete' && isset($_GET['id_struktur'])) {
    $id_struktur = (int)$_GET['id_struktur'];
    $del = mysqli_query($koneksi, "DELETE FROM struktur WHERE id_struktur = $id_struktur");
    if ($del) {
        set_flash('success', 'Pengurus berhasil dihapus.');
    } else {
        set_flash('danger', 'Gagal menghapus pengurus.');
    }
    header('Location: index.php');
    exit;
}

$query = "SELECT * FROM struktur ORDER BY urutan ASC, id_struktur ASC";
$result = mysqli_query($koneksi, $query);
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold m-0"><i class="fa-solid fa-users me-2 text-warning"></i> Manajemen Pengurus Harian</h4>
        <small class="text-secondary">Kelola daftar jajaran struktur pengurus Kabinet Arunika</small>
    </div>
    <a href="create.php" class="btn btn-brand-orange">
        <i class="fa-solid fa-plus me-1"></i> Tambah Pengurus Baru
    </a>
</div>

<div class="card card-custom p-4">
    <div class="table-responsive">
        <table class="table table-custom align-middle">
            <thead>
                <tr>
                    <th width="60">Urutan</th>
                    <th width="80">Foto</th>
                    <th>Nama Lengkap</th>
                    <th>Jabatan</th>
                    <th>Kategori</th>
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
                                <img src='{$img}' alt='Foto Pengurus' class='rounded-3 border object-cover' style='width: 45px; height: 55px;'>
                            </td>
                            <td class='fw-bold text-dark'>" . htmlspecialchars($row['nama']) . "</td>
                            <td><span class='badge bg-warning bg-opacity-10 text-warning fw-bold border border-warning border-opacity-25 px-2.5 py-1.5'>" . htmlspecialchars($row['jabatan']) . "</span></td>
                            <td><span class='badge bg-light text-dark border px-2.5 py-1.5'>" . htmlspecialchars($row['kategori']) . "</span></td>
                            <td class='text-end'>
                                <a href='edit.php?id={$row['id_struktur']}' class='btn btn-sm btn-outline-warning me-1' title='Edit'><i class='fa-solid fa-pen'></i></a>
                                <a href='index.php?action=delete&id_struktur={$row['id_struktur']}' class='btn btn-sm btn-outline-danger' onclick=\"return confirmDelete(event, 'index.php?action=delete&id_struktur={$row['id_struktur']}')\" title='Hapus'><i class='fa-solid fa-trash'></i></a>
                            </td>
                        </tr>";
                    }
                } else {
                    echo "<tr><td colspan='6' class='text-center text-muted py-4'>Belum ada data pengurus. Klik 'Tambah Pengurus Baru' untuk membuat.</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
