<?php
require_once __DIR__ . '/includes/header.php';
global $koneksi;

$count_berita = 0;
$count_proker = 0;
$count_pengurus = 0;
$count_pesan = 0;

if ($koneksi) {
    $res1 = @mysqli_query($koneksi, "SELECT COUNT(*) as total FROM berita");
    if ($res1) $count_berita = (int)mysqli_fetch_assoc($res1)['total'];

    $res2 = @mysqli_query($koneksi, "SELECT COUNT(*) as total FROM proker");
    if ($res2) $count_proker = (int)mysqli_fetch_assoc($res2)['total'];

    $res3 = @mysqli_query($koneksi, "SELECT COUNT(*) as total FROM struktur");
    if ($res3) $count_pengurus = (int)mysqli_fetch_assoc($res3)['total'];

    $res4 = @mysqli_query($koneksi, "SELECT COUNT(*) as total FROM pesan_kontak WHERE is_read = 0");
    if ($res4) $count_pesan = (int)mysqli_fetch_assoc($res4)['total'];
}

$chart_labels = [];
$chart_data = [];

$res_pas_chart = @mysqli_query($koneksi, "SELECT id_paslon, nomor_urut, nama_ketum, nama_waketum FROM paslon ORDER BY nomor_urut ASC");
if ($res_pas_chart && mysqli_num_rows($res_pas_chart) > 0) {
    while ($p_chart = mysqli_fetch_assoc($res_pas_chart)) {
        $p_id = (int)$p_chart['id_paslon'];
        $v_count = get_paslon_vote_count($p_id);
        $chart_labels[] = 'Paslon #' . sprintf("%02d", $p_chart['nomor_urut']) . ' (' . $p_chart['nama_ketum'] . ')';
        $chart_data[] = $v_count;
    }
}

$months_id = [
    1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
    5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
    9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
];
$days_id = [
    'Sunday' => 'Minggu', 'Monday' => 'Senin', 'Tuesday' => 'Selasa',
    'Wednesday' => 'Rabu', 'Thursday' => 'Kamis', 'Friday' => 'Jumat', 'Saturday' => 'Sabtu'
];

$current_year = (int)date('Y');
$current_month_num = (int)date('n');
$current_day = (int)date('j');
$month_name_id = $months_id[$current_month_num];
$day_name_id = $days_id[date('l')];

$first_day_timestamp = strtotime("$current_year-$current_month_num-01");
$days_in_month = (int)date('t', $first_day_timestamp);
$start_day_of_week = (int)date('w', $first_day_timestamp); 
?>

<div class="row g-4 mb-4">
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <span class="stat-label">Berita & Artikel</span>
                    <div class="stat-number"><?= $count_berita ?></div>
                </div>
                <div class="stat-icon-wrapper stat-icon-amber">
                    <i class="fa-solid fa-newspaper"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-xl-3">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <span class="stat-label">Program Kerja</span>
                    <div class="stat-number"><?= $count_proker ?></div>
                </div>
                <div class="stat-icon-wrapper stat-icon-blue">
                    <i class="fa-solid fa-calendar-check"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-xl-3">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <span class="stat-label">Jumlah Pengurus</span>
                    <div class="stat-number"><?= $count_pengurus ?></div>
                </div>
                <div class="stat-icon-wrapper stat-icon-emerald">
                    <i class="fa-solid fa-users"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-xl-3">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <span class="stat-label">Pesan Belum Dibaca</span>
                    <div class="stat-number"><?= $count_pesan ?></div>
                </div>
                <div class="stat-icon-wrapper stat-icon-rose">
                    <i class="fa-solid fa-envelope"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-12 col-lg-7">
        <div class="card card-custom p-4 mb-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="fw-bold m-0"><i class="fa-solid fa-chart-simple me-2 text-warning"></i> Grafik Visual Perolehan Suara E-Voting</h6>
                <a href="evoting/index.php" class="btn btn-sm btn-outline-custom">Kelola Paslon</a>
            </div>
            <div style="height: 230px; position: relative;">
                <canvas id="evotingChart"></canvas>
            </div>
        </div>

        <div class="card card-custom p-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="fw-bold m-0"><i class="fa-solid fa-check-to-slot me-2 text-warning"></i> Pemilih Terbaru (E-Voting)</h6>
                <a href="evoting/index.php" class="btn btn-sm btn-outline-custom">Lihat Semua</a>
            </div>
            <div class="table-responsive">
                <table class="table table-custom align-middle m-0">
                    <thead>
                        <tr>
                            <th>NIM</th>
                            <th>Nama Pemilih</th>
                            <th>Pilihan Paslon</th>
                            <th>Waktu Vote</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $query_v = "SELECT s.*, p.nomor_urut, p.nama_ketum FROM suara_evoting s JOIN paslon p ON s.id_paslon = p.id_paslon ORDER BY s.id_suara DESC LIMIT 5";
                        $res_v = @mysqli_query($koneksi, $query_v);
                        if ($res_v && mysqli_num_rows($res_v) > 0) {
                            while ($row = mysqli_fetch_assoc($res_v)) {
                                echo "<tr>
                                    <td class='fw-bold font-monospace text-dark'>" . htmlspecialchars($row['nim']) . "</td>
                                    <td>" . htmlspecialchars($row['nama_pemilih']) . "</td>
                                    <td><span class='badge bg-warning text-dark font-monospace'>PASLON #" . htmlspecialchars($row['nomor_urut']) . "</span></td>
                                    <td class='text-muted small'>" . date('d M H:i', strtotime($row['created_at'])) . "</td>
                                </tr>";
                            }
                        } else {
                            echo "<tr><td colspan='4' class='text-center text-muted py-4'>Belum ada mahasiswa yang voting.</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-12 col-lg-5">
        <div class="card card-custom p-4 mb-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="fw-bold m-0"><i class="fa-solid fa-calendar-days me-2 text-warning"></i> Kalender Kegiatan</h6>
                <span class="user-badge py-1 px-3" style="font-size: 0.75rem;">
                    <?= $day_name_id ?>, <?= $current_day ?> <?= $month_name_id ?>
                </span>
            </div>

            <div class="calendar-widget p-3 border rounded-3 mb-3 bg-light">
                <div class="calendar-header mb-2">
                    <span class="fw-bold text-dark fs-6"><?= $month_name_id ?> <?= $current_year ?></span>
                    <span class="badge bg-warning text-dark fw-bold" style="font-size: 0.65rem;">BULAN INI</span>
                </div>
                
                <div class="calendar-grid">
                    <div class="calendar-day-header">Mg</div>
                    <div class="calendar-day-header">Sn</div>
                    <div class="calendar-day-header">Sl</div>
                    <div class="calendar-day-header">Rb</div>
                    <div class="calendar-day-header">Km</div>
                    <div class="calendar-day-header">Jm</div>
                    <div class="calendar-day-header">Sb</div>

                    <?php
                    for ($i = 0; $i < $start_day_of_week; $i++) {
                        echo '<div class="calendar-day-cell empty"></div>';
                    }

                    for ($day = 1; $day <= $days_in_month; $day++) {
                        $is_today = ($day == $current_day) ? 'today' : '';
                        echo '<div class="calendar-day-cell ' . $is_today . '">' . $day . '</div>';
                    }
                    ?>
                </div>
            </div>

            <div class="pt-2 border-top">
                <div class="d-flex justify-content-between align-items-center mb-2.5">
                    <small class="text-uppercase fw-bold text-muted" style="letter-spacing: 0.05em; font-size: 0.7rem;">Agenda Proker Mendatang</small>
                    <a href="proker.php" class="small text-warning text-decoration-none fw-bold">Lihat Semua &rarr;</a>
                </div>
                
                <?php
                $res_agenda = @mysqli_query($koneksi, "SELECT * FROM proker WHERE status IN ('Berlangsung', 'Mendatang') ORDER BY urutan ASC LIMIT 2");
                if ($res_agenda && mysqli_num_rows($res_agenda) > 0) {
                    while ($ag = mysqli_fetch_assoc($res_agenda)) {
                        $ag_badge = $ag['status'] == 'Berlangsung' ? 'badge-status-pending' : 'badge-status-accepted';
                        echo '
                        <div class="agenda-item">
                            <div>
                                <div class="fw-bold text-dark small">' . htmlspecialchars($ag['nama_program']) . '</div>
                                <small class="text-muted" style="font-size: 0.75rem;"><i class="fa-regular fa-calendar-check me-1"></i> ' . htmlspecialchars($ag['bulan']) . '</small>
                            </div>
                            <span class="badge-status ' . $ag_badge . '">' . htmlspecialchars($ag['status']) . '</span>
                        </div>';
                    }
                } else {
                    echo '<div class="text-muted small py-2">Belum ada agenda mendatang.</div>';
                }
                ?>
            </div>
        </div>
    </div>
</div>

<script src="<?= base_url('assets/js/admin-dashboard.js') ?>"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    initEvotingChart(<?= json_encode($chart_labels) ?>, <?= json_encode($chart_data) ?>);
});
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
