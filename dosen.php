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
?>
<!DOCTYPE html>
<html class="scroll-smooth dark" lang="id">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>Dosen Teknik Informatika - <?= htmlspecialchars(get_site_setting('site_title', 'HIMATI POLHAS')) ?></title>
    <meta name="description" content="Direktori Tenaga Pengajar dan Dosen Tetap Jurusan Teknik Informatika Politeknik Hasnur."/>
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

<main class="pt-32 pb-28">
    <section class="max-w-[1350px] mx-auto px-6 md:px-12 text-center mb-16">
        <span class="bg-orange-500/10 text-orange-600 dark:text-orange-400 px-5 py-1.5 rounded-full text-xs font-bold uppercase tracking-wider">Direktori Pengajar</span>
        <h1 class="font-headline-lg text-3xl sm:text-4xl md:text-5xl font-extrabold text-zinc-900 dark:text-white mt-3 mb-4">Dosen Teknik Informatika</h1>
        <p class="text-zinc-600 dark:text-zinc-400 text-base md:text-lg max-w-2xl mx-auto">Daftar tenaga pengajar, pembimbing akademis, dan staf akademik Program Studi Teknik Informatika Politeknik Hasnur</p>
    </section>

    <section class="max-w-[1350px] mx-auto px-6 md:px-12">
        <div class="flex flex-wrap justify-center items-center gap-8">
            <?php
            $res_dosen = @mysqli_query($koneksi, "SELECT * FROM dosen ORDER BY urutan ASC, id_dosen ASC");
            if ($res_dosen && mysqli_num_rows($res_dosen) > 0) {
                while ($dos = mysqli_fetch_assoc($res_dosen)) {
                    $img = (!empty($dos['foto']) && (str_starts_with($dos['foto'], 'http') || file_exists(__DIR__ . '/' . $dos['foto']))) ? $dos['foto'] : 'https://via.placeholder.com/300';
                    $clean_dosen_nama = htmlspecialchars(htmlspecialchars_decode($dos['nama'], ENT_QUOTES), ENT_QUOTES, 'UTF-8');
                    $clean_dosen_jabatan = htmlspecialchars(htmlspecialchars_decode($dos['jabatan'], ENT_QUOTES), ENT_QUOTES, 'UTF-8');
                    $clean_nidn = htmlspecialchars($dos['nidn']);
                    
                    echo "<div class='bg-zinc-50 dark:bg-zinc-900 p-8 rounded-3xl w-80 shadow-lg border border-zinc-200 dark:border-zinc-800 hover:-translate-y-2 transition-all text-center group'>
                        <div class='w-44 h-56 rounded-2xl overflow-hidden mx-auto mb-6 shadow-md border-2 border-orange-500/40 group-hover:border-orange-500 transition-colors'>
                            <img class='w-full h-full object-cover group-hover:scale-105 transition-transform duration-500' src='{$img}' alt='{$clean_dosen_nama}'/>
                        </div>
                        <h3 class='font-bold text-zinc-900 dark:text-white text-xl leading-snug mb-1.5'>{$clean_dosen_nama}</h3>
                        <p class='text-xs text-orange-500 font-bold uppercase tracking-wider mb-3'>{$clean_dosen_jabatan}</p>
                        <span class='inline-block bg-white dark:bg-zinc-800 text-zinc-700 dark:text-zinc-300 px-4 py-1.5 rounded-full text-xs font-mono border border-zinc-200 dark:border-zinc-700 shadow-sm'>
                            NIDN: {$clean_nidn}
                        </span>
                    </div>";
                }
            } else {
                echo "<div class='text-center py-16 text-zinc-500'>Belum ada data Dosen TI tersimpan.</div>";
            }
            ?>
        </div>
    </section>
</main>

<footer class="bg-zinc-950 text-zinc-400 py-12 border-t border-zinc-800/80 text-center">
    <div class="max-w-[1350px] mx-auto px-6">
        <p class="text-sm">© <?= date('Y') ?> HIMATI POLHAS (<?= htmlspecialchars(get_site_setting('kabinet_name', 'Kabinet Arunika')) ?>). Hak Cipta Dilindungi.</p>
    </div>
</footer>
<script src="assets/js/main.js"></script>
</body>
</html>
