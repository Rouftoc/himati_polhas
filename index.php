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

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action_type']) && $_POST['action_type'] === 'contact') {
        $nama = sanitize($_POST['nama_lengkap'] ?? '');
        $email = sanitize($_POST['email'] ?? '');
        $subjek = sanitize($_POST['subjek'] ?? '');
        $isi = sanitize($_POST['isi_pesan'] ?? '');

        if (!empty($nama) && !empty($email) && !empty($isi)) {
            $ins = mysqli_query($koneksi, "INSERT INTO pesan_kontak (nama_lengkap, email, subjek, isi_pesan) VALUES ('$nama', '$email', '$subjek', '$isi')");
            if ($ins) {
                $msg_type = 'success';
                $msg_text = 'Pesan Anda telah berhasil dikirim ke Pengurus HIMATI!';
            } else {
                $msg_type = 'danger';
                $msg_text = 'Gagal mengirim pesan, silakan coba lagi.';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html class="scroll-smooth dark" lang="id">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title><?= htmlspecialchars(get_site_setting('site_title', 'HIMATI POLHAS - Himpunan Mahasiswa Teknik Informatika Politeknik Hasnur')) ?></title>
    <meta name="description" content="Website Resmi Himpunan Mahasiswa Teknik Informatika Politeknik Hasnur (HIMATI POLHAS) - <?= htmlspecialchars(get_site_setting('kabinet_name', 'Kabinet Arunika')) ?>."/>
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

<main>
    <section class="relative min-h-screen flex items-center justify-center pt-52 sm:pt-60 lg:pt-64 pb-32 md:pb-40 overflow-hidden bg-white dark:bg-[#09090b] transition-colors duration-300" id="home">
        <div class="absolute inset-0 tech-grid pointer-events-none z-0"></div>
        <div class="absolute inset-0 pointer-events-none z-0">
            <div class="absolute top-0 left-1/2 -translate-x-1/2 w-[900px] h-[600px] bg-radial from-orange-500/25 via-orange-600/10 to-transparent blur-[100px]"></div>
            <div class="absolute top-0 left-1/4 w-[400px] h-[750px] bg-gradient-to-b from-orange-500/20 via-orange-600/5 to-transparent -rotate-12 transform origin-top blur-3xl"></div>
            <div class="absolute top-0 right-1/4 w-[400px] h-[750px] bg-gradient-to-b from-orange-500/20 via-orange-600/5 to-transparent rotate-12 transform origin-top blur-3xl"></div>
        </div>

        <div class="max-w-5xl mx-auto px-6 md:px-12 text-center relative z-10 space-y-9 md:space-y-11">
            <h1 class="font-headline-xl text-3xl sm:text-5xl lg:text-[58px] font-black text-orange-500 dark:text-orange-500 tracking-tight leading-[1.25]">
                <?= htmlspecialchars(get_site_setting('hero_title', 'Himpunan Mahasiswa Teknik Informatika Politeknik Hasnur')) ?>
            </h1>
            <h2 class="font-headline-md text-2xl sm:text-4xl lg:text-[42px] font-bold text-zinc-900 dark:text-white tracking-wide">
                <?= htmlspecialchars(get_site_setting('kabinet_name', 'Kabinet Arunika')) ?>
            </h2>
            <p class="font-body-lg text-base sm:text-lg lg:text-xl text-zinc-600 dark:text-zinc-300/90 max-w-4xl mx-auto leading-relaxed pt-2">
                <?= htmlspecialchars(get_site_setting('hero_description', 'Dengan website ini, kalian bisa memantau acara mendatang ataupun acara yang sedang berlangsung dari HIMATI. Dan juga, kalian dapat mencari informasi mengenai jurusan Teknik Informatika, termasuk informasi tentang peminatan dan lain sebagainya.')) ?>
            </p>
            <div class="flex flex-wrap items-center justify-center gap-5 pt-4">
                <a href="evoting.php" class="bg-orange-500 hover:bg-orange-600 text-white px-9 py-4 rounded-full font-bold text-base shadow-xl shadow-orange-500/35 hover:scale-105 active:scale-95 transition-all flex items-center gap-2">
                    <span class="material-symbols-outlined text-xl">how_to_vote</span> Vote Ketum & Waketum
                </a>
                <a href="#programs" class="border border-zinc-300 dark:border-zinc-700 hover:border-orange-500 bg-zinc-100/80 dark:bg-zinc-900/80 text-zinc-900 dark:text-white px-9 py-4 rounded-full font-bold text-base flex items-center gap-2 hover:scale-105 active:scale-95 transition-all shadow-sm">
                    Lihat Event Terbaru <span class="text-lg font-normal text-orange-500">›</span>
                </a>
            </div>
        </div>
    </section>

    <section class="py-28 md:py-36 reveal bg-zinc-50 dark:bg-[#09090b] transition-colors duration-300" id="about">
        <div class="max-w-[1350px] mx-auto px-6 md:px-12">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 lg:gap-16 items-center">
                <div class="order-2 lg:order-1">
                    <div class="relative group">
                        <div class="bg-white dark:bg-zinc-900 rounded-3xl p-4 shadow-2xl border border-zinc-200 dark:border-zinc-800 overflow-hidden">
                            <?php 
                            $default_about_img = "https://lh3.googleusercontent.com/aida-public/AB6AXuDkdubpNeB0e0Ce6Ky9CnxOgKIey6Bk5PovX9-TUeJdBlrTWLCjgd8Vp5Wek-39sQDNlkO5S9fV-5hpLCKg99vvis_JbvKVfsdvIbF1xGHYSUkef45ofkjPPCYqmtKgosb91wopO1mxDEVbMnZz9UsRrq7Kf8ZfOPH2DoMSx6XEfuVVTvU30DzkPSCtOjNK66H4OLQrL-L2JkKQwi8qjDdjTPipKfhi7xxJ_zQNNQiKgUR0zknoPUq7qO3S_h1Oqp6KAg-ycZf8l5ow";
                            $about_setting = get_site_setting('about_image');
                            $about_img = !empty($about_setting) ? $about_setting : $default_about_img;
                            ?>
                            <img class="rounded-2xl w-full h-[500px] object-cover group-hover:scale-105 transition-transform duration-500" data-alt="Student organization committee" src="<?= htmlspecialchars($about_img) ?>" alt="Pengurus HIMATI POLHAS"/>
                        </div>
                    </div>
                </div>

                <div class="order-1 lg:order-2 space-y-7">
                    <div class="inline-block bg-orange-500/10 text-orange-600 dark:text-orange-400 px-5 py-1.5 rounded-full text-xs font-bold uppercase tracking-wider">
                        Profil & Landasan
                    </div>
                    <h2 class="font-headline-lg text-3xl sm:text-4xl md:text-5xl text-zinc-900 dark:text-white font-extrabold leading-tight">
                        <?= htmlspecialchars(get_site_setting('about_title', 'Tentang HIMATI Politeknik Hasnur')) ?>
                    </h2>
                    <p class="text-zinc-600 dark:text-zinc-300 text-base md:text-lg leading-relaxed">
                        <?= htmlspecialchars(get_site_setting('about_description', 'Himpunan Mahasiswa Teknik Informatika Politeknik Hasnur (HIMATI POLHAS) Kabinet Arunika adalah wadah utama pengembangan kompetensi akademis, kepemimpinan, serta kreativitas teknologi bagi seluruh mahasiswa Teknik Informatika.')) ?>
                    </p>

                    <div class="space-y-6 pt-3">
                        <div class="flex gap-5 p-6 bg-white dark:bg-zinc-900 rounded-2xl border-l-4 border-orange-500 shadow-md border border-zinc-200 dark:border-zinc-800">
                            <div class="bg-orange-500/10 p-3.5 rounded-xl shrink-0 h-fit text-orange-500">
                                <span class="material-symbols-outlined text-3xl">visibility</span>
                            </div>
                            <div>
                                <h3 class="font-headline-md text-xl text-zinc-900 dark:text-white font-bold mb-1.5">Visi</h3>
                                <p class="text-base text-zinc-600 dark:text-zinc-400 leading-relaxed">
                                    <?= htmlspecialchars(get_site_setting('visi', 'Menjadi organisasi mahasiswa yang unggul, inovatif, dan berintegritas tinggi dalam pengembangan potensi IT serta pembentukan talenta digital bereputasi.')) ?>
                                </p>
                            </div>
                        </div>

                        <div class="flex gap-5 p-6 bg-white dark:bg-zinc-900 rounded-2xl border-l-4 border-zinc-900 dark:border-white shadow-md border border-zinc-200 dark:border-zinc-800">
                            <div class="bg-zinc-900/10 dark:bg-white/10 p-3.5 rounded-xl shrink-0 h-fit text-zinc-900 dark:text-white">
                                <span class="material-symbols-outlined text-3xl">assignment_turned_in</span>
                            </div>
                            <div>
                                <h3 class="font-headline-md text-xl text-zinc-900 dark:text-white font-bold mb-1.5">Misi</h3>
                                <p class="text-base text-zinc-600 dark:text-zinc-400 leading-relaxed">
                                    <?= htmlspecialchars(get_site_setting('misi', 'Menyelenggarakan kegiatan akademik yang menantang, mempererat solidaritas anggota, serta menjalin kolaborasi strategis dengan dunia industri dan alumni.')) ?>
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-28 md:py-36 bg-white dark:bg-[#09090b] reveal transition-colors duration-300" id="divisions">
        <div class="max-w-[1350px] mx-auto px-6 md:px-12">
            <div class="text-center mb-16">
                <span class="bg-orange-500/10 text-orange-600 dark:text-orange-400 px-5 py-1.5 rounded-full text-xs font-bold uppercase tracking-wider">Struktur Kerja</span>
                <h2 class="font-headline-lg text-3xl sm:text-4xl md:text-5xl text-zinc-900 dark:text-white font-extrabold mt-3">Divisi Organisasi</h2>
                <p class="text-zinc-600 dark:text-zinc-400 text-base md:text-lg max-w-2xl mx-auto mt-3">Pilar penggerak roda organisasi HIMATI dalam menjalankan fungsi pelayanan mahasiswa</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-6 gap-8">
                <?php
                $res_div = @mysqli_query($koneksi, "SELECT * FROM divisi ORDER BY urutan ASC, id_divisi ASC");
                if ($res_div && mysqli_num_rows($res_div) > 0) {
                    $idx = 0;
                    while ($div = mysqli_fetch_assoc($res_div)) {
                        $col_span = ($idx < 2) ? 'md:col-span-3' : 'md:col-span-2';
                        $border_color = ($idx < 2) ? 'border-orange-500' : 'border-zinc-900 dark:border-white';
                        $icon_bg = ($idx < 2) ? 'bg-orange-500/10 text-orange-500' : 'bg-zinc-900/10 dark:bg-white/10 text-zinc-900 dark:text-white';
                        echo "<div class='{$col_span} bg-zinc-50 dark:bg-zinc-900 p-8 md:p-10 rounded-3xl hover:shadow-2xl hover:-translate-y-1.5 transition-all duration-300 group border-t-4 {$border_color} border border-zinc-200 dark:border-zinc-800'>
                            <div class='mb-6 {$icon_bg} w-16 h-16 rounded-2xl flex items-center justify-center group-hover:scale-110 transition-transform'>
                                <span class='material-symbols-outlined text-3xl'>" . htmlspecialchars($div['ikon']) . "</span>
                            </div>
                            <h3 class='font-headline-md text-2xl font-bold mb-3 text-zinc-900 dark:text-white'>" . htmlspecialchars($div['nama_divisi']) . "</h3>
                            <p class='text-zinc-600 dark:text-zinc-400 text-base leading-relaxed'>" . htmlspecialchars($div['deskripsi']) . "</p>
                        </div>";
                        $idx++;
                    }
                }
                ?>
            </div>
        </div>
    </section>

    <section class="py-28 md:py-36 relative overflow-hidden bg-zinc-50 dark:bg-zinc-950 transition-colors duration-300" id="programs">
        <div class="max-w-[1350px] mx-auto px-6 md:px-12 relative">
            <div class="text-center mb-20">
                <span class="bg-orange-500/10 text-orange-600 dark:text-orange-400 px-5 py-1.5 rounded-full text-xs font-bold uppercase tracking-wider">Roadmap Kegiatan</span>
                <h2 class="font-headline-lg text-3xl sm:text-4xl md:text-5xl text-zinc-900 dark:text-white font-extrabold mt-3">Agenda Tahun Ini</h2>
                <p class="text-zinc-600 dark:text-zinc-400 text-base md:text-lg mt-2">Rangkaian program kerja strategis <?= htmlspecialchars(get_site_setting('kabinet_name', 'Kabinet Arunika')) ?></p>
            </div>

            <div class="relative space-y-16 before:content-[''] before:absolute before:left-4 md:before:left-1/2 before:w-[3px] before:h-full before:bg-orange-500/30 before:-translate-x-1/2">
                <?php
                $res_proker = @mysqli_query($koneksi, "SELECT * FROM proker ORDER BY urutan ASC, id_proker ASC");
                if ($res_proker && mysqli_num_rows($res_proker) > 0) {
                    $p_idx = 0;
                    while ($p = mysqli_fetch_assoc($res_proker)) {
                        $is_even = ($p_idx % 2 === 0);
                        $badge_bg = $p['status'] == 'Selesai' ? 'bg-green-500/10 text-green-600 dark:text-green-400' : ($p['status'] == 'Berlangsung' ? 'bg-orange-500/10 text-orange-600 dark:text-orange-400' : 'bg-zinc-200 dark:bg-zinc-800 text-zinc-600 dark:text-zinc-400');
                        $icon_bg = $p['status'] == 'Mendatang' ? 'bg-zinc-400 dark:bg-zinc-700' : 'bg-orange-500';
                        $icon_sym = $p['status'] == 'Selesai' ? 'check' : ($p['status'] == 'Berlangsung' ? 'code' : 'trophy');

                        if ($is_even) {
                            echo "<div class='relative flex flex-col md:flex-row items-center md:justify-between reveal'>
                                <div class='md:w-5/12 ml-12 md:ml-0 order-2 md:order-1 bg-white dark:bg-zinc-900 p-8 rounded-3xl border-l-4 border-orange-500 shadow-lg border border-zinc-200 dark:border-zinc-800'>
                                    <div class='flex items-center justify-between mb-3'>
                                        <span class='font-bold text-orange-500 text-sm tracking-wider'>" . htmlspecialchars($p['bulan']) . "</span>
                                        <span class='{$badge_bg} text-xs px-3 py-1 rounded-full font-semibold'>" . htmlspecialchars($p['status']) . "</span>
                                    </div>
                                    <h4 class='font-headline-md text-xl font-bold text-zinc-900 dark:text-white'>" . htmlspecialchars($p['nama_program']) . "</h4>
                                    <p class='text-sm md:text-base text-zinc-600 dark:text-zinc-400 mt-2.5 leading-relaxed'>" . htmlspecialchars($p['deskripsi']) . "</p>
                                </div>
                                <div class='absolute left-0 md:left-1/2 -translate-x-1/2 w-10 h-10 rounded-full {$icon_bg} border-4 border-white dark:border-zinc-900 z-10 flex items-center justify-center text-white shadow-lg'>
                                    <span class='material-symbols-outlined text-base'>{$icon_sym}</span>
                                </div>
                                <div class='md:w-5/12 hidden md:block order-3'></div>
                            </div>";
                        } else {
                            echo "<div class='relative flex flex-col md:flex-row items-center md:justify-between reveal'>
                                <div class='md:w-5/12 hidden md:block order-1'></div>
                                <div class='absolute left-0 md:left-1/2 -translate-x-1/2 w-10 h-10 rounded-full {$icon_bg} border-4 border-white dark:border-zinc-900 z-10 flex items-center justify-center text-white shadow-lg'>
                                    <span class='material-symbols-outlined text-base'>{$icon_sym}</span>
                                </div>
                                <div class='md:w-5/12 ml-12 md:ml-0 order-2 bg-white dark:bg-zinc-900 p-8 rounded-3xl border-l-4 border-orange-500 shadow-lg border border-zinc-200 dark:border-zinc-800'>
                                    <div class='flex items-center justify-between mb-3'>
                                        <span class='font-bold text-orange-500 text-sm tracking-wider'>" . htmlspecialchars($p['bulan']) . "</span>
                                        <span class='{$badge_bg} text-xs px-3 py-1 rounded-full font-semibold'>" . htmlspecialchars($p['status']) . "</span>
                                    </div>
                                    <h4 class='font-headline-md text-xl font-bold text-zinc-900 dark:text-white'>" . htmlspecialchars($p['nama_program']) . "</h4>
                                    <p class='text-sm md:text-base text-zinc-600 dark:text-zinc-400 mt-2.5 leading-relaxed'>" . htmlspecialchars($p['deskripsi']) . "</p>
                                </div>
                            </div>";
                        }
                        $p_idx++;
                    }
                }
                ?>
            </div>
        </div>
    </section>

    <section class="py-28 md:py-36 bg-zinc-50 dark:bg-zinc-950 reveal transition-colors duration-300" id="structure">
        <div class="max-w-[1350px] mx-auto px-6 md:px-12 text-center">
            <span class="bg-orange-500/10 text-orange-600 dark:text-orange-400 px-5 py-1.5 rounded-full text-xs font-bold uppercase tracking-wider">Pengurus Harian & Divisi</span>
            <h2 class="font-headline-lg text-3xl sm:text-4xl md:text-5xl font-extrabold text-zinc-900 dark:text-white mt-3 mb-16">Struktur Organisasi</h2>
            
            <?php
            $rendered_ids = [0];
            $res_bph = @mysqli_query($koneksi, "SELECT * FROM struktur WHERE kategori='BPH' OR jabatan LIKE '%Ketua Himpunan%' OR jabatan LIKE '%Wakil Ketua%' ORDER BY urutan ASC, id_struktur ASC");
            if ($res_bph && mysqli_num_rows($res_bph) > 0) {
                echo "<div class='flex flex-col md:flex-row justify-center items-center gap-10 md:gap-14 mb-16'>";
                while ($bph = mysqli_fetch_assoc($res_bph)) {
                    $rendered_ids[] = (int)$bph['id_struktur'];
                    $img = (!empty($bph['foto']) && (str_starts_with($bph['foto'], 'http') || file_exists(__DIR__ . '/' . $bph['foto']))) ? $bph['foto'] : 'https://via.placeholder.com/300';
                    $clean_bph_nama = htmlspecialchars(htmlspecialchars_decode($bph['nama'], ENT_QUOTES), ENT_QUOTES, 'UTF-8');
                    $clean_bph_jabatan = htmlspecialchars(htmlspecialchars_decode($bph['jabatan'], ENT_QUOTES), ENT_QUOTES, 'UTF-8');
                    echo "<div class='bg-white dark:bg-zinc-900 p-8 rounded-3xl max-w-sm w-full shadow-xl border border-zinc-200 dark:border-zinc-800 hover:-translate-y-2 transition-all'>
                        <div class='w-48 h-60 rounded-2xl overflow-hidden border-4 border-orange-500 shadow-md mx-auto mb-5'>
                            <img class='w-full h-full object-cover' src='{$img}' alt='{$clean_bph_nama}'/>
                        </div>
                        <h4 class='font-headline-md text-2xl font-bold text-zinc-900 dark:text-white'>{$clean_bph_nama}</h4>
                        <p class='text-orange-500 font-semibold text-base mt-1'>{$clean_bph_jabatan}</p>
                    </div>";
                }
                echo "</div>";
            }

            $rendered_ids_str = implode(',', $rendered_ids);
            $res_sec = @mysqli_query($koneksi, "SELECT * FROM struktur WHERE (kategori IN ('Sekretaris', 'Bendahara') OR jabatan LIKE '%Sekretaris%' OR jabatan LIKE '%Bendahara%') AND id_struktur NOT IN ($rendered_ids_str) ORDER BY urutan ASC, id_struktur ASC");
            if ($res_sec && mysqli_num_rows($res_sec) > 0) {
                echo "<div class='flex flex-wrap justify-center items-center gap-6 md:gap-8 max-w-6xl mx-auto mb-16'>";
                while ($sec = mysqli_fetch_assoc($res_sec)) {
                    $rendered_ids[] = (int)$sec['id_struktur'];
                    $img = (!empty($sec['foto']) && (str_starts_with($sec['foto'], 'http') || file_exists(__DIR__ . '/' . $sec['foto']))) ? $sec['foto'] : 'https://via.placeholder.com/300';
                    $clean_sec_nama = htmlspecialchars(htmlspecialchars_decode($sec['nama'], ENT_QUOTES), ENT_QUOTES, 'UTF-8');
                    $clean_sec_jabatan = htmlspecialchars(htmlspecialchars_decode($sec['jabatan'], ENT_QUOTES), ENT_QUOTES, 'UTF-8');
                    echo "<div class='bg-white dark:bg-zinc-900 p-6 rounded-3xl w-60 shadow-md border border-zinc-200 dark:border-zinc-800 hover:shadow-xl hover:-translate-y-1 transition-all'>
                        <div class='w-36 h-44 rounded-2xl overflow-hidden mx-auto mb-4 shadow border-2 border-zinc-200 dark:border-zinc-700'>
                            <img class='w-full h-full object-cover' src='{$img}' alt='{$clean_sec_nama}'/>
                        </div>
                        <p class='font-bold text-zinc-900 dark:text-white text-base leading-tight'>{$clean_sec_nama}</p>
                        <p class='text-xs text-orange-500 font-semibold mt-1.5 uppercase tracking-wider'>{$clean_sec_jabatan}</p>
                    </div>";
                }
                echo "</div>";
            }

            $rendered_ids_str = implode(',', $rendered_ids);
            $res_rem = @mysqli_query($koneksi, "SELECT * FROM struktur WHERE id_struktur NOT IN ($rendered_ids_str) ORDER BY urutan ASC, id_struktur ASC");
            
            if ($res_rem && mysqli_num_rows($res_rem) > 0) {
                $divisions = [];
                while ($m = mysqli_fetch_assoc($res_rem)) {
                    $cat = !empty($m['kategori']) ? htmlspecialchars_decode($m['kategori'], ENT_QUOTES) : 'Divisi Organisasi';
                    $divisions[$cat][] = $m;
                }

                foreach ($divisions as $div_title => $members) {
                    $koordinators = [];
                    $anggotas = [];

                    foreach ($members as $mem) {
                        $jab = strtolower($mem['jabatan']);
                        if (str_contains($jab, 'koor') || str_contains($jab, 'ketua') || str_contains($jab, 'kepala')) {
                            $koordinators[] = $mem;
                        } else {
                            $anggotas[] = $mem;
                        }
                    }

                    echo "<div class='mt-16 pt-10 border-t border-zinc-200 dark:border-zinc-800/80'>
                        <div class='mb-10 text-center'>
                            <span class='inline-block bg-orange-500/10 text-orange-600 dark:text-orange-400 px-4 py-1 rounded-full text-xs font-bold uppercase tracking-widest mb-2'>Divisi Organisasi</span>
                            <h3 class='font-headline-md text-2xl md:text-3xl font-extrabold text-zinc-900 dark:text-white'>" . htmlspecialchars(htmlspecialchars_decode($div_title, ENT_QUOTES), ENT_QUOTES, 'UTF-8') . "</h3>
                        </div>";

                    if (!empty($koordinators)) {
                        echo "<div class='flex flex-wrap justify-center items-center gap-6 mb-8'>";
                        foreach ($koordinators as $koor) {
                            $img = (!empty($koor['foto']) && (str_starts_with($koor['foto'], 'http') || file_exists(__DIR__ . '/' . $koor['foto']))) ? $koor['foto'] : 'https://via.placeholder.com/300';
                            $clean_nama = htmlspecialchars(htmlspecialchars_decode($koor['nama'], ENT_QUOTES), ENT_QUOTES, 'UTF-8');
                            $clean_jabatan = htmlspecialchars(htmlspecialchars_decode($koor['jabatan'], ENT_QUOTES), ENT_QUOTES, 'UTF-8');
                            echo "<div class='bg-white dark:bg-zinc-900 p-6 rounded-3xl w-64 shadow-lg border-2 border-orange-500/80 hover:-translate-y-1 transition-all'>
                                <div class='w-36 h-44 rounded-2xl overflow-hidden mx-auto mb-4 shadow border-2 border-orange-500/50'>
                                    <img class='w-full h-full object-cover' src='{$img}' alt='{$clean_nama}'/>
                                </div>
                                <span class='bg-orange-500 text-white text-[10px] font-extrabold uppercase px-2.5 py-0.5 rounded-full mb-1.5 inline-block tracking-wider'>KOORDINATOR</span>
                                <p class='font-bold text-zinc-900 dark:text-white text-base leading-tight'>{$clean_nama}</p>
                                <p class='text-xs text-orange-500 font-semibold mt-1'>{$clean_jabatan}</p>
                            </div>";
                        }
                        echo "</div>";
                    }
                    if (!empty($anggotas)) {
                        echo "<div class='flex flex-wrap justify-center items-center gap-6 max-w-5xl mx-auto'>";
                        foreach ($anggotas as $ang) {
                            $img = (!empty($ang['foto']) && (str_starts_with($ang['foto'], 'http') || file_exists(__DIR__ . '/' . $ang['foto']))) ? $ang['foto'] : 'https://via.placeholder.com/300';
                            $clean_nama = htmlspecialchars(htmlspecialchars_decode($ang['nama'], ENT_QUOTES), ENT_QUOTES, 'UTF-8');
                            $clean_jabatan = htmlspecialchars(htmlspecialchars_decode($ang['jabatan'], ENT_QUOTES), ENT_QUOTES, 'UTF-8');
                            echo "<div class='bg-white dark:bg-zinc-900 p-5 rounded-3xl w-56 shadow-sm border border-zinc-200 dark:border-zinc-800 hover:shadow-md transition-shadow'>
                                <div class='w-28 h-36 rounded-2xl overflow-hidden mx-auto mb-3 shadow-sm border border-zinc-200 dark:border-zinc-700'>
                                    <img class='w-full h-full object-cover' src='{$img}' alt='{$clean_nama}'/>
                                </div>
                                <p class='font-bold text-zinc-900 dark:text-white text-sm leading-tight'>{$clean_nama}</p>
                                <p class='text-xs text-zinc-500 dark:text-zinc-400 font-medium mt-0.5'>{$clean_jabatan}</p>
                            </div>";
                        }
                        echo "</div>";
                    }

                    echo "</div>";
                }
            }
            ?>
        </div>
    </section>

    <section class="py-28 md:py-36 reveal bg-white dark:bg-[#09090b] transition-colors duration-300" id="contact">
        <div class="max-w-[1350px] mx-auto px-6 md:px-12">
            <div class="text-center mb-16">
                <span class="bg-orange-500/10 text-orange-600 dark:text-orange-400 px-5 py-1.5 rounded-full text-xs font-bold uppercase tracking-wider">Kontak & Sekretariat</span>
                <h2 class="font-headline-lg text-3xl sm:text-4xl md:text-5xl font-extrabold text-zinc-900 dark:text-white mt-3">Hubungi Kami</h2>
                <p class="text-zinc-600 dark:text-zinc-400 text-base md:text-lg mt-2">Punya pertanyaan atau ingin berkolaborasi? Kirimkan pesan Anda kepada pengurus HIMATI</p>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-5 gap-10">
                <div class="lg:col-span-2 space-y-6">
                    <div class="bg-zinc-50 dark:bg-zinc-900 p-7 rounded-3xl shadow-md border border-zinc-200 dark:border-zinc-800 flex items-start gap-4">
                        <div class="bg-orange-500/10 p-3.5 rounded-2xl text-orange-500 shrink-0">
                            <span class="material-symbols-outlined text-2xl">location_on</span>
                        </div>
                        <div>
                            <h4 class="font-bold text-zinc-900 dark:text-white text-lg">Sekretariat Utama</h4>
                            <p class="text-sm md:text-base text-zinc-600 dark:text-zinc-400 mt-1 leading-relaxed"><?= htmlspecialchars(get_site_setting('alamat', 'Gedung Kampus Politeknik Hasnur, Handil Bakti, Kalimantan Selatan.')) ?></p>
                        </div>
                    </div>

                    <div class="bg-zinc-50 dark:bg-zinc-900 p-7 rounded-3xl shadow-md border border-zinc-200 dark:border-zinc-800 flex items-start gap-4">
                        <div class="bg-orange-500/10 p-3.5 rounded-2xl text-orange-500 shrink-0">
                            <span class="material-symbols-outlined text-2xl">mail</span>
                        </div>
                        <div>
                            <h4 class="font-bold text-zinc-900 dark:text-white text-lg">Email Resmi</h4>
                            <p class="text-sm md:text-base text-zinc-600 dark:text-zinc-400 mt-1"><?= htmlspecialchars(get_site_setting('email', 'himati@politeknikhasnur.ac.id')) ?></p>
                        </div>
                    </div>

                    <div class="bg-zinc-50 dark:bg-zinc-900 p-7 rounded-3xl shadow-md border border-zinc-200 dark:border-zinc-800 flex items-start gap-4">
                        <div class="bg-orange-500/10 p-3.5 rounded-2xl text-orange-500 shrink-0">
                            <span class="material-symbols-outlined text-2xl">call</span>
                        </div>
                        <div>
                            <h4 class="font-bold text-zinc-900 dark:text-white text-lg">Narahubung (WhatsApp)</h4>
                            <p class="text-sm md:text-base text-zinc-600 dark:text-zinc-400 mt-1"><?= htmlspecialchars(get_site_setting('telepon', '+62 812-5400-0000')) ?></p>
                        </div>
                    </div>
                </div>

                <div class="lg:col-span-3 bg-zinc-50 dark:bg-zinc-900 p-8 md:p-10 rounded-3xl shadow-xl border border-zinc-200 dark:border-zinc-800">
                    <form method="POST" action="index.php#contact" class="space-y-5">
                        <input type="hidden" name="action_type" value="contact"/>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                            <div>
                                <label class="block text-xs font-bold text-zinc-900 dark:text-white mb-2 uppercase tracking-wider">Nama Lengkap</label>
                                <input type="text" name="nama_lengkap" required placeholder="Masukkan nama anda" class="w-full px-5 py-3.5 rounded-2xl border border-zinc-300 dark:border-zinc-700 bg-white dark:bg-zinc-800 text-zinc-900 dark:text-white focus:border-orange-500 focus:ring-2 focus:ring-orange-500/20 outline-none text-base"/>
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-zinc-900 dark:text-white mb-2 uppercase tracking-wider">Alamat Email</label>
                                <input type="email" name="email" required placeholder="nama@email.com" class="w-full px-5 py-3.5 rounded-2xl border border-zinc-300 dark:border-zinc-700 bg-white dark:bg-zinc-800 text-zinc-900 dark:text-white focus:border-orange-500 focus:ring-2 focus:ring-orange-500/20 outline-none text-base"/>
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-zinc-900 dark:text-white mb-2 uppercase tracking-wider">Subjek Pesan</label>
                            <input type="text" name="subjek" required placeholder="Contoh: Kolaborasi Event / Pertanyaan Pendaftaran" class="w-full px-5 py-3.5 rounded-2xl border border-zinc-300 dark:border-zinc-700 bg-white dark:bg-zinc-800 text-zinc-900 dark:text-white focus:border-orange-500 focus:ring-2 focus:ring-orange-500/20 outline-none text-base"/>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-zinc-900 dark:text-white mb-2 uppercase tracking-wider">Isi Pesan</label>
                            <textarea name="isi_pesan" rows="4" required placeholder="Tuliskan pesan lengkap anda disini..." class="w-full px-5 py-3.5 rounded-2xl border border-zinc-300 dark:border-zinc-700 bg-white dark:bg-zinc-800 text-zinc-900 dark:text-white focus:border-orange-500 focus:ring-2 focus:ring-orange-500/20 outline-none text-base"></textarea>
                        </div>

                        <button type="submit" class="w-full bg-orange-500 text-white py-4 rounded-2xl font-bold text-base hover:bg-orange-600 transition-all shadow-lg shadow-orange-500/25 active:scale-95 flex items-center justify-center gap-2">
                            <span class="material-symbols-outlined text-xl">send</span> Kirim Pesan Sekarang
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </section>
</main>

<footer class="bg-zinc-950 text-white border-t border-zinc-800 py-20">
    <div class="max-w-[1350px] mx-auto px-6 md:px-12 grid grid-cols-1 md:grid-cols-4 gap-12">
        <div class="space-y-4">
            <div class="flex items-center gap-3">
                <img src="assets/images/logo-himati-polhas.png" alt="Logo HIMATI POLHAS" class="h-11 w-auto rounded-md shadow-md bg-white p-0.5" />
                <div class="flex flex-col">
                    <span class="font-headline-lg text-xl font-black tracking-tight text-white">HIMATI POLHAS</span>
                    <span class="text-[10px] text-orange-500 font-semibold tracking-wider uppercase">Politeknik Hasnur</span>
                </div>
            </div>
            <p class="text-zinc-400 text-sm md:text-base leading-relaxed">
                Himpunan Mahasiswa Teknik Informatika Politeknik Hasnur (<?= htmlspecialchars(get_site_setting('kabinet_name', 'Kabinet Arunika')) ?>). Wadah pengabdian, karya, dan inovasi generasi unggul digital.
            </p>
        </div>

        <div>
            <h4 class="font-bold text-white mb-5 uppercase tracking-wider text-xs">Navigasi Utama</h4>
            <ul class="space-y-3 text-sm md:text-base text-zinc-400">
                <li><a class="hover:text-orange-500 transition-colors" href="#home">Home</a></li>
                <li><a class="hover:text-orange-500 transition-colors" href="#about">Tentang HIMATI</a></li>
                <li><a class="hover:text-orange-500 transition-colors" href="#divisions">Divisi Organisasi</a></li>
                <li><a class="hover:text-orange-500 transition-colors" href="#programs">Program Kerja</a></li>
            </ul>
        </div>

        <div>
            <h4 class="font-bold text-white mb-5 uppercase tracking-wider text-xs">Informasi</h4>
            <ul class="space-y-3 text-sm md:text-base text-zinc-400">
                <li><a class="hover:text-orange-500 transition-colors" href="berita.php">Berita & Artikel</a></li>
                <li><a class="hover:text-orange-500 transition-colors" href="galeri.php">Galeri Foto</a></li>
                <li><a class="hover:text-orange-500 transition-colors" href="dosen.php">Dosen TI</a></li>
                <li><a class="hover:text-orange-500 transition-colors" href="#structure">Struktur Pengurus</a></li>
                <li><a class="hover:text-orange-500 transition-colors" href="#contact">Kontak Kami</a></li>
            </ul>
        </div>

        <div>
            <h4 class="font-bold text-white mb-5 uppercase tracking-wider text-xs">Lokasi & Admin</h4>
            <p class="text-sm md:text-base text-zinc-400 mb-5 leading-relaxed"><?= htmlspecialchars(get_site_setting('alamat')) ?></p>
            <div class="flex gap-3.5">
                <a class="w-10 h-10 rounded-xl bg-zinc-900 text-zinc-300 hover:text-white hover:bg-orange-500 transition-all flex items-center justify-center shadow-sm" href="admin/login.php" title="Panel Admin"><span class="material-symbols-outlined text-xl">admin_panel_settings</span></a>
            </div>
        </div>
    </div>

    <div class="max-w-[1350px] mx-auto px-6 md:px-12 mt-16 pt-8 border-t border-zinc-800 flex flex-col sm:flex-row items-center justify-between gap-4 text-zinc-500 text-xs md:text-sm">
        <p>© <?= date('Y') ?> Himpunan Mahasiswa Teknik Informatika Politeknik Hasnur (HIMATI POLHAS). All rights reserved.</p>
        <button onclick="scrollToTop()" class="flex items-center gap-1.5 text-zinc-400 hover:text-orange-500 transition-colors">
            Back to Top <span class="material-symbols-outlined text-base">arrow_upward</span>
        </button>
    </div>
</footer>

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
