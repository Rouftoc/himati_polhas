<?php
require_once __DIR__ . '/../includes/header.php';
global $koneksi;

if (isset($_GET['action']) && $_GET['action'] === 'delete' && isset($_GET['id_berita'])) {
    $id_berita = (int)$_GET['id_berita'];
    $del = mysqli_query($koneksi, "DELETE FROM berita WHERE id_berita = $id_berita");
    if ($del) {
        set_flash('success', 'Berita berhasil dihapus.');
    } else {
        set_flash('danger', 'Gagal menghapus berita.');
    }
    header('Location: index.php');
    exit;
}

$query = "SELECT * FROM berita ORDER BY tanggal DESC";
$result = mysqli_query($koneksi, $query);
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold m-0"><i class="fa-solid fa-newspaper me-2 text-warning"></i> Manajemen Berita & Artikel</h4>
        <small class="text-secondary">Kelola daftar publikasi dan berita terbaru HIMATI POLHAS</small>
    </div>
    <a href="create.php" class="btn btn-brand-orange">
        <i class="fa-solid fa-plus me-1"></i> Tambah Berita Baru
    </a>
</div>

<div class="card card-custom p-4">
    <div class="table-responsive">
        <table class="table table-custom align-middle">
            <thead>
                <tr>
                    <th width="60">ID</th>
                    <th width="80">Gambar</th>
                    <th>Judul Berita</th>
                    <th>Kategori</th>
                    <th>Tanggal</th>
                    <th width="140" class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if ($result && mysqli_num_rows($result) > 0) {
                    while ($row = mysqli_fetch_assoc($result)) {
                        $img = !empty($row['gambar']) ? (str_starts_with($row['gambar'], 'http') ? $row['gambar'] : base_url($row['gambar'])) : 'https://via.placeholder.com/150';
                        echo "<tr>
                            <td class='fw-bold text-center'>#{$row['id_berita']}</td>
                            <td><img src='{$img}' class='rounded-3 border object-cover' style='width: 55px; height: 40px;' alt='Thumb'></td>
                            <td class='fw-bold text-dark'>" . htmlspecialchars($row['judul']) . "</td>
                            <td><span class='badge bg-warning text-dark px-2.5 py-1.5'>" . htmlspecialchars($row['kategori']) . "</span></td>
                            <td class='small text-muted font-monospace'>" . date('d M Y', strtotime($row['tanggal'])) . "</td>
                            <td class='text-end'>
                                <a href='edit.php?id={$row['id_berita']}' class='btn btn-sm btn-outline-warning me-1' title='Edit'><i class='fa-solid fa-pen'></i></a>
                                <a href='index.php?action=delete&id_berita={$row['id_berita']}' class='btn btn-sm btn-outline-danger' onclick=\"return confirmDelete(event, 'index.php?action=delete&id_berita={$row['id_berita']}')\" title='Hapus'><i class='fa-solid fa-trash'></i></a>
                            </td>
                        </tr>";
                    }
                } else {
                    echo "<tr><td colspan='6' class='text-center text-muted py-4'>Belum ada berita. Klik 'Tambah Berita Baru' untuk membuat.</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
