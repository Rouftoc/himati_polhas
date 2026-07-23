<?php
require_once __DIR__ . '/config/koneksi.php';
require_once __DIR__ . '/config/helper.php';

global $koneksi;

function get_site_setting($key, $default = '') {
    global $koneksi;
    if (!$koneksi) return $default;
    $res = @mysqli_query($koneksi, "SELECT setting_value FROM settings WHERE setting_key = '$key'");
    if ($res && mysqli_num_rows($res) > 0) {
        return mysqli_fetch_assoc($res)['setting_value'];
    }
    return $default;
}

$msg_type = '';
$msg_text = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action_type']) && $_POST['action_type'] === 'vote') {
    $nama = sanitize($_POST['nama_pemilih'] ?? '');
    $nim = sanitize($_POST['nim'] ?? '');
    $id_paslon = (int)($_POST['id_paslon'] ?? 0);

    if (!empty($nama) && !empty($nim) && $id_paslon > 0) {
        if (has_voted_nim($nim)) {
            $msg_type = 'danger';
            $msg_text = 'NIM ' . htmlspecialchars($nim) . ' sudah pernah memberikan suara dalam pemilihan ini! (1 NIM = 1 Vote)';
        } else {
            $ins = mysqli_query($koneksi, "INSERT INTO suara_evoting (id_paslon, nim, nama_pemilih) VALUES ($id_paslon, '$nim', '$nama')");
            if ($ins) {
                $msg_type = 'success';
                $msg_text = 'Suara Anda berhasil dikirim! Terima kasih telah menggunakan hak pilih dalam E-Voting HIMATI POLHAS.';
            } else {
                $msg_type = 'danger';
                $msg_text = 'Gagal menyimpan suara pilihan Anda, silakan coba lagi.';
            }
        }
    } else {
        $msg_type = 'danger';
        $msg_text = 'Harap isi Nama Lengkap, NIM, dan pilih Pasangan Calon!';
    }
}

$total_votes_public = get_total_suara_evoting();
$res_paslon_pub = @mysqli_query($koneksi, "SELECT * FROM paslon ORDER BY nomor_urut ASC");
$paslon_pub_count = $res_paslon_pub ? mysqli_num_rows($res_paslon_pub) : 0;
?>
<!DOCTYPE html>
<html class="scroll-smooth dark" lang="id">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>E-Voting Pemilihan Ketum & Waketum - <?= htmlspecialchars(get_site_setting('site_title', 'HIMATI POLHAS')) ?></title>
    <meta name="description" content="Halaman Resmi E-Voting Pemilihan Ketua dan Wakil Ketua Himpunan Mahasiswa Teknik Informatika Politeknik Hasnur."/>
    <script src="assets/js/theme-init.js"></script>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800;900&family=Inter:wght@300;400;500;600;700&family=Geist:wght@400;500;600;700&display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
    <link rel="stylesheet" href="assets/css/style.css"/>
    <script src="assets/js/tailwind-config.js"></script>
</head>
<body class="bg-white dark:bg-[#09090b] text-zinc-900 dark:text-zinc-100 font-body-md overflow-x-hidden transition-colors duration-300">

<?php require_once __DIR__ . '/includes/navbar.php'; ?>

<main class="pt-32 pb-24 min-h-screen">
    <section class="max-w-[1350px] mx-auto px-6 md:px-12 mb-12">
        <div class="bg-zinc-900 text-white rounded-3xl p-8 md:p-14 border border-zinc-800 shadow-2xl relative overflow-hidden">
            <div class="relative z-10 flex flex-col md:flex-row items-start md:items-center justify-between gap-8">
                <div class="space-y-4 max-w-2xl">
                    <div class="inline-flex items-center gap-2 bg-orange-500/10 text-orange-500 px-4 py-1.5 rounded-full text-xs font-bold uppercase tracking-wider border border-orange-500/20">
                        <span class="material-symbols-outlined text-base">how_to_vote</span> E-Voting HIMATI POLHAS
                    </div>
                    <h1 class="font-headline-xl text-3xl sm:text-4xl md:text-5xl font-black tracking-tight leading-tight">
                        Pemilihan Ketua & Wakil Ketua Himpunan
                    </h1>
                    <p class="text-zinc-300 text-base md:text-lg leading-relaxed">
                        Selamat datang di portal pemilihan umum HIMATI POLHAS. Berikan suara Anda secara langsung, jujur, dan adil untuk menentukan arah gerak himpunan periode mendatang (1 NIM = 1 Vote).
                    </p>
                </div>

                <div class="bg-zinc-950 p-6 rounded-2xl border border-zinc-800 shadow-xl shrink-0 text-center w-full md:w-auto">
                    <span class="text-xs font-bold text-orange-400 uppercase tracking-widest block mb-1">Total Suara Masuk</span>
                    <div class="flex items-center justify-center gap-2">
                        <span class="material-symbols-outlined text-orange-500 text-3xl">mark_as_unread</span>
                        <span class="font-headline-xl text-3xl md:text-4xl font-black text-white font-monospace"><?= number_format($total_votes_public) ?></span>
                        <span class="text-xs text-orange-400 font-bold uppercase">Suara</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="max-w-[1350px] mx-auto px-6 md:px-12">
        <div class="grid grid-cols-1 <?= $paslon_pub_count > 1 ? 'lg:grid-cols-2' : 'max-w-xl mx-auto' ?> gap-8">
            <?php
            if ($res_paslon_pub && $paslon_pub_count > 0) {
                while ($p_pub = mysqli_fetch_assoc($res_paslon_pub)) {
                    $p_id = (int)$p_pub['id_paslon'];
                    $p_votes = get_paslon_vote_count($p_id);
                    $p_percent = $total_votes_public > 0 ? round(($p_votes / $total_votes_public) * 100, 1) : 0;
                    $p_foto = !empty($p_pub['foto']) ? (str_starts_with($p_pub['foto'], 'http') ? $p_pub['foto'] : $p_pub['foto']) : 'https://via.placeholder.com/600x400?text=Foto+Paslon';
                    $misi_items = array_filter(explode("\n", $p_pub['misi']));
                    ?>
                    <div class="bg-zinc-50 dark:bg-zinc-900 rounded-3xl p-8 border border-zinc-200 dark:border-zinc-800 shadow-xl flex flex-col justify-between hover:border-orange-500 transition-all duration-300 relative overflow-hidden group">
                        <div class="absolute top-0 right-0 bg-orange-500 text-white font-black px-6 py-2 rounded-bl-2xl text-sm tracking-wider shadow-md">
                            PASLON #<?= sprintf("%02d", $p_pub['nomor_urut']) ?>
                        </div>

                        <div>
                            <div class="relative mb-6 rounded-2xl overflow-hidden h-72 border border-zinc-200 dark:border-zinc-700 bg-zinc-950">
                                <img src="<?= htmlspecialchars($p_foto) ?>" alt="Paslon #<?= $p_pub['nomor_urut'] ?>" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" />
                                <div class="absolute inset-0 bg-zinc-950/60"></div>
                                <div class="absolute bottom-4 left-4 right-4">
                                    <h3 class="font-headline-md text-2xl font-bold text-white leading-tight"><?= htmlspecialchars($p_pub['nama_ketum']) ?></h3>
                                    <p class="text-orange-400 text-sm font-semibold">& <?= htmlspecialchars($p_pub['nama_waketum']) ?></p>
                                </div>
                            </div>

                            <div class="space-y-4 mb-6">
                                <div>
                                    <span class="text-[11px] font-bold uppercase tracking-wider text-orange-500 block mb-1">Visi Pasangan Calon</span>
                                    <p class="text-zinc-700 dark:text-zinc-300 text-sm md:text-base leading-relaxed bg-white dark:bg-zinc-950/60 p-4 rounded-2xl border border-zinc-200 dark:border-zinc-800"><?= htmlspecialchars($p_pub['visi']) ?></p>
                                </div>

                                <?php if (!empty($misi_items)): ?>
                                    <div>
                                        <span class="text-[11px] font-bold uppercase tracking-wider text-orange-500 block mb-1">Misi Pasangan Calon</span>
                                        <ul class="space-y-2 text-zinc-700 dark:text-zinc-300 text-sm">
                                            <?php foreach ($misi_items as $m_item): ?>
                                                <li class="flex items-start gap-2.5">
                                                    <span class="material-symbols-outlined text-orange-500 text-base shrink-0 mt-0.5">check_circle</span>
                                                    <span><?= htmlspecialchars(trim($m_item)) ?></span>
                                                </li>
                                            <?php endforeach; ?>
                                        </ul>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>

                        <div class="pt-6 border-t border-zinc-200 dark:border-zinc-800 space-y-4">
                            <div>
                                <div class="flex justify-between items-center text-xs text-zinc-500 dark:text-zinc-400 font-semibold mb-1.5">
                                    <span>Perolehan Suara</span>
                                    <span class="text-orange-500 font-bold"><?= $p_votes ?> Suara (<?= $p_percent ?>%)</span>
                                </div>
                                <div class="w-full bg-zinc-200 dark:bg-zinc-950 rounded-full h-3.5 overflow-hidden border border-zinc-300 dark:border-zinc-800">
                                    <div class="bg-orange-500 h-3.5 rounded-full transition-all duration-500" style="width: <?= $p_percent ?>%;"></div>
                                </div>
                            </div>

                            <button onclick="openVoteModal(<?= $p_id ?>)" class="w-full bg-orange-500 hover:bg-orange-600 text-white font-bold py-4 rounded-2xl transition-all flex items-center justify-center gap-2 shadow-lg shadow-orange-500/25 active:scale-95 text-base">
                                <span class="material-symbols-outlined text-xl">how_to_vote</span> Vote Paslon #<?= $p_pub['nomor_urut'] ?> Sekarang
                            </button>
                        </div>
                    </div>
                    <?php
                }
            } else {
                echo "<div class='text-center text-zinc-400 py-12 bg-zinc-100 dark:bg-zinc-900 rounded-3xl border border-zinc-200 dark:border-zinc-800 col-span-2'>Belum ada pasangan calon yang terdaftar untuk periode pemilihan ini.</div>";
            }
            ?>
        </div>
    </section>
</main>

<footer class="bg-zinc-950 text-white border-t border-zinc-800 py-12">
    <div class="max-w-[1350px] mx-auto px-6 md:px-12 flex flex-col sm:flex-row items-center justify-between gap-4 text-zinc-500 text-xs md:text-sm">
        <p>© <?= date('Y') ?> Himpunan Mahasiswa Teknik Informatika Politeknik Hasnur (HIMATI POLHAS).</p>
        <a href="index.php" class="text-orange-500 font-bold hover:underline flex items-center gap-1">
            <span class="material-symbols-outlined text-base">arrow_back</span> Kembali ke Beranda
        </a>
    </div>
</footer>

<div id="vote-modal" class="fixed inset-0 z-50 bg-black/75 backdrop-blur-md hidden flex items-center justify-center p-4">
    <div class="bg-white dark:bg-zinc-900 text-zinc-900 dark:text-white rounded-3xl max-w-lg w-full p-8 md:p-10 shadow-2xl relative border border-zinc-200 dark:border-zinc-800 animate-in fade-in zoom-in duration-200">
        <button onclick="closeVoteModal()" class="absolute top-6 right-6 text-zinc-400 hover:text-orange-500 p-1">
            <span class="material-symbols-outlined text-2xl">close</span>
        </button>
        <div class="flex items-center gap-3.5 mb-3">
            <img src="assets/images/logo-himati-polhas.png" alt="Logo" class="h-10 w-auto" />
            <h3 class="font-headline-md text-xl md:text-2xl font-bold text-zinc-900 dark:text-white">Form Voting Ketum & Waketum</h3>
        </div>
        <p class="text-sm text-zinc-600 dark:text-zinc-400 mb-6">Masukkan NIM & Nama Anda untuk berpartisipasi dalam E-Voting HIMATI POLHAS (1 NIM = 1 Suara).</p>
        
        <form method="POST" action="evoting.php" class="space-y-4">
            <input type="hidden" name="action_type" value="vote"/>
            <div>
                <label class="block text-xs font-bold mb-1.5 uppercase">NAMA LENGKAP MAHASISWA *</label>
                <input type="text" name="nama_pemilih" required placeholder="Masukkan nama lengkap anda" class="w-full px-4 py-3 rounded-2xl border border-zinc-300 dark:border-zinc-700 bg-white dark:bg-zinc-800 text-zinc-900 dark:text-white text-sm focus:ring-2 focus:ring-orange-500 outline-none"/>
            </div>
            <div>
                <label class="block text-xs font-bold mb-1.5 uppercase">NIM (NOMOR INDUK MAHASISWA) *</label>
                <input type="text" name="nim" required placeholder="Contoh: 230101001" class="w-full px-4 py-3 rounded-2xl border border-zinc-300 dark:border-zinc-700 bg-white dark:bg-zinc-800 text-zinc-900 dark:text-white text-sm focus:ring-2 focus:ring-orange-500 outline-none font-monospace"/>
                <small class="text-[11px] text-zinc-400 mt-1 block">NIM digunakan untuk verifikasi hak pilih unik agar tidak ada voting ganda.</small>
            </div>
            <div>
                <label class="block text-xs font-bold mb-1.5 uppercase">PILIHAN PASANGAN CALON (PASLON) *</label>
                <select name="id_paslon" id="vote-select-paslon" required class="w-full px-4 py-3 rounded-2xl border border-zinc-300 dark:border-zinc-700 bg-white dark:bg-zinc-800 text-zinc-900 dark:text-white text-sm focus:ring-2 focus:ring-orange-500 outline-none">
                    <option value="">-- Pilih Pasangan Calon --</option>
                    <?php
                    $res_pas_opt = @mysqli_query($koneksi, "SELECT id_paslon, nomor_urut, nama_ketum, nama_waketum FROM paslon ORDER BY nomor_urut ASC");
                    if ($res_pas_opt) {
                        while ($p_opt = mysqli_fetch_assoc($res_pas_opt)) {
                            echo "<option value='" . $p_opt['id_paslon'] . "'>PASLON #" . sprintf("%02d", $p_opt['nomor_urut']) . " - " . htmlspecialchars($p_opt['nama_ketum']) . " & " . htmlspecialchars($p_opt['nama_waketum']) . "</option>";
                        }
                    }
                    ?>
                </select>
            </div>
            <button type="submit" class="w-full bg-orange-500 text-white py-4 rounded-2xl font-bold hover:bg-orange-600 transition-colors mt-5 shadow-lg shadow-orange-500/25 flex items-center justify-center gap-2">
                <span class="material-symbols-outlined text-xl">how_to_vote</span> Kirim Suara Sekarang
            </button>
        </form>
    </div>
</div>

<div id="toast" class="fixed bottom-8 right-8 z-50 bg-zinc-900 text-white px-7 py-4 rounded-2xl shadow-2xl flex items-center gap-3.5 transform translate-y-36 transition-transform duration-300 border border-zinc-700">
    <span class="material-symbols-outlined text-orange-500 text-2xl">check_circle</span>
    <span id="toast-message" class="text-sm font-medium">Pesan berhasil dikirim!</span>
</div>

<script src="assets/js/main.js"></script>
<script>
    <?php if (!empty($msg_text)): ?>
        document.addEventListener('DOMContentLoaded', () => {
            showToast("<?= addslashes($msg_text) ?>");
        });
    <?php endif; ?>
</script>
</body>
</html>
