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
    <title>Galeri Kegiatan - <?= htmlspecialchars(get_site_setting('site_title', 'HIMATI POLHAS')) ?></title>
    <meta name="description" content="Dokumentasi foto kegiatan, expo, workshop, dan momen kebersamaan HIMATI POLHAS."/>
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
        <span class="bg-orange-500/10 text-orange-600 dark:text-orange-400 px-5 py-1.5 rounded-full text-xs font-bold uppercase tracking-wider">Dokumentasi Foto</span>
        <h1 class="font-headline-lg text-3xl sm:text-4xl md:text-5xl font-extrabold text-zinc-900 dark:text-white mt-3 mb-4">Galeri Kegiatan HIMATI</h1>
        <p class="text-zinc-600 dark:text-zinc-400 text-base md:text-lg max-w-2xl mx-auto">Momen-momen berharga, kegiatan mahasiswa, dan kenangan indah dalam perjalanan HIMATI POLHAS</p>
    </section>

    <section class="max-w-[1350px] mx-auto px-6 md:px-12">
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
            <?php
            $res = @mysqli_query($koneksi, "SELECT * FROM galeri ORDER BY id_galeri DESC");
            if ($res && mysqli_num_rows($res) > 0) {
                while ($g = mysqli_fetch_assoc($res)) {
                    $img = (!empty($g['gambar']) && (str_starts_with($g['gambar'], 'http') || file_exists(__DIR__ . '/' . $g['gambar']))) ? $g['gambar'] : 'https://via.placeholder.com/600x400';
                    $clean_title = htmlspecialchars(htmlspecialchars_decode($g['judul'], ENT_QUOTES), ENT_QUOTES, 'UTF-8');
                    $safe_title = addslashes($clean_title);

                    echo "<div class='group relative rounded-3xl overflow-hidden shadow-lg border border-zinc-200 dark:border-zinc-800 bg-zinc-900 h-64 cursor-pointer hover:shadow-2xl transition-all' onclick=\"openLightbox('{$img}', '{$safe_title}')\">
                        <img src='{$img}' alt='{$clean_title}' class='w-full h-full object-cover group-hover:scale-110 transition-transform duration-700 opacity-90 group-hover:opacity-100'/>
                        <div class='absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex flex-col justify-end p-6'>
                            <p class='text-white font-bold text-base leading-snug'>{$clean_title}</p>
                            <small class='text-orange-400 text-xs mt-1 flex items-center gap-1 font-semibold'><span class='material-symbols-outlined text-sm'>zoom_in</span> Klik untuk perbesar</small>
                        </div>
                    </div>";
                }
            } else {
                echo "<div class='col-span-4 text-center py-16 text-zinc-500'>Belum ada foto galeri diunggah.</div>";
            }
            ?>
        </div>
    </section>
</main>

<div id="lightbox-modal" class="fixed inset-0 z-50 hidden bg-black/90 backdrop-blur-md flex flex-col items-center justify-center p-4" onclick="closeLightbox()">
    <button onclick="closeLightbox()" class="absolute top-6 right-6 p-3 rounded-full bg-white/10 text-white hover:bg-orange-500 transition-colors">
        <span class="material-symbols-outlined text-2xl">close</span>
    </button>
    <div class="max-w-4xl max-h-[85vh] p-2" onclick="event.stopPropagation()">
        <img id="lightbox-img" src="" alt="Zoom Photo" class="max-w-full max-h-[75vh] object-contain rounded-2xl shadow-2xl border border-white/20 mx-auto"/>
        <p id="lightbox-caption" class="text-center text-white font-bold text-lg mt-4"></p>
    </div>
</div>

<script>
function openLightbox(src, caption) {
    document.getElementById('lightbox-img').src = src;
    document.getElementById('lightbox-caption').innerText = caption;
    document.getElementById('lightbox-modal').classList.remove('hidden');
}

function closeLightbox() {
    document.getElementById('lightbox-modal').classList.add('hidden');
}
</script>

<footer class="bg-zinc-950 text-zinc-400 py-12 border-t border-zinc-800/80 text-center">
    <div class="max-w-[1350px] mx-auto px-6">
        <p class="text-sm">© <?= date('Y') ?> HIMATI POLHAS (<?= htmlspecialchars(get_site_setting('kabinet_name', 'Kabinet Arunika')) ?>). Hak Cipta Dilindungi.</p>
    </div>
</footer>

<script src="assets/js/main.js"></script>
</body>
</html>
