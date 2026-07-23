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

$category = isset($_GET['kategori']) ? sanitize($_GET['kategori']) : '';
?>
<!DOCTYPE html>
<html class="scroll-smooth dark" lang="id">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>Berita & Artikel - <?= htmlspecialchars(get_site_setting('site_title', 'HIMATI POLHAS')) ?></title>
    <meta name="description" content="Kumpulan berita, artikel teknologi, seminar, dan dokumentasi kegiatan HIMATI POLHAS."/>
    
    <!-- Theme Initializer -->
    <script src="assets/js/theme-init.js"></script>

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800;900&family=Inter:wght@300;400;500;600;700&family=Geist:wght@400;500;600;700&display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>

    <!-- External Custom CSS -->
    <link rel="stylesheet" href="assets/css/style.css"/>

    <!-- Tailwind Config JS -->
    <script src="assets/js/tailwind-config.js"></script>
</head>
<body class="bg-white dark:bg-[#09090b] text-zinc-900 dark:text-zinc-100 font-body-md overflow-x-hidden transition-colors duration-300">

<?php require_once __DIR__ . '/includes/navbar.php'; ?>

<main class="pt-32 pb-28">
    <!-- Header Section -->
    <section class="max-w-[1350px] mx-auto px-6 md:px-12 text-center mb-12">
        <span class="bg-orange-500/10 text-orange-600 dark:text-orange-400 px-5 py-1.5 rounded-full text-xs font-bold uppercase tracking-wider">Kabar Himpunan</span>
        <h1 class="font-headline-lg text-3xl sm:text-4xl md:text-5xl font-extrabold text-zinc-900 dark:text-white mt-3 mb-4">Berita & Informasi Terbaru</h1>
        <p class="text-zinc-600 dark:text-zinc-400 text-base md:text-lg max-w-2xl mx-auto">Update seputar kegiatan, seminar, wawasan IT, dan prestasi mahasiswa Teknik Informatika</p>
    </section>

    <!-- Filter Categories -->
    <section class="max-w-[1350px] mx-auto px-6 md:px-12 mb-12 flex flex-wrap justify-center gap-3">
        <a href="berita.php" class="px-5 py-2 rounded-full text-xs font-bold transition-all <?= empty($category) ? 'bg-orange-500 text-white shadow-md shadow-orange-500/25' : 'bg-zinc-100 dark:bg-zinc-800 text-zinc-700 dark:text-zinc-300 hover:bg-orange-500/10 hover:text-orange-500' ?>">Semua Kategori</a>
        <?php
        $cats = ['SEMINAR', 'WORKSHOP', 'KUNJUNGAN', 'PELATIHAN', 'MUBES', 'PRESTASI'];
        foreach ($cats as $cat) {
            $active = ($category === $cat) ? 'bg-orange-500 text-white shadow-md shadow-orange-500/25' : 'bg-zinc-100 dark:bg-zinc-800 text-zinc-700 dark:text-zinc-300 hover:bg-orange-500/10 hover:text-orange-500';
            echo "<a href='berita.php?kategori={$cat}' class='px-5 py-2 rounded-full text-xs font-bold transition-all {$active}'>{$cat}</a>";
        }
        ?>
    </section>

    <!-- News Grid -->
    <section class="max-w-[1350px] mx-auto px-6 md:px-12">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <?php
            $sql = "SELECT * FROM berita";
            if (!empty($category)) {
                $sql .= " WHERE kategori = '$category'";
            }
            $sql .= " ORDER BY tanggal DESC, id_berita DESC";
            
            $res = @mysqli_query($koneksi, $sql);
            if ($res && mysqli_num_rows($res) > 0) {
                while ($b = mysqli_fetch_assoc($res)) {
                    $img = (!empty($b['gambar']) && (str_starts_with($b['gambar'], 'http') || file_exists(__DIR__ . '/' . $b['gambar']))) ? $b['gambar'] : 'https://via.placeholder.com/600x400';
                    $clean_title = htmlspecialchars(htmlspecialchars_decode($b['judul'], ENT_QUOTES), ENT_QUOTES, 'UTF-8');
                    $clean_summary = htmlspecialchars(htmlspecialchars_decode($b['ringkasan'], ENT_QUOTES), ENT_QUOTES, 'UTF-8');
                    $clean_content = htmlspecialchars(htmlspecialchars_decode($b['isi'], ENT_QUOTES), ENT_QUOTES, 'UTF-8');
                    $date_fmt = date('d M Y', strtotime($b['tanggal']));

                    echo "<div class='bg-zinc-50 dark:bg-zinc-900 rounded-3xl overflow-hidden shadow-lg border border-zinc-200 dark:border-zinc-800 flex flex-col hover:-translate-y-1.5 transition-transform duration-300 group'>
                        <div class='h-52 overflow-hidden relative'>
                            <img src='{$img}' alt='{$clean_title}' class='w-full h-full object-cover group-hover:scale-105 transition-transform duration-500'/>
                            <span class='absolute top-4 left-4 bg-orange-500 text-white text-[10px] font-extrabold uppercase px-3 py-1 rounded-full tracking-wider shadow-md'>{$b['kategori']}</span>
                        </div>
                        <div class='p-6 flex flex-col flex-grow'>
                            <span class='text-xs text-zinc-500 dark:text-zinc-400 font-medium mb-2 flex items-center gap-1.5'>
                                <span class='material-symbols-outlined text-base text-orange-500'>calendar_today</span> {$date_fmt}
                            </span>
                            <h3 class='font-bold text-xl text-zinc-900 dark:text-white mb-3 line-clamp-2 leading-snug'>{$clean_title}</h3>
                            <p class='text-zinc-600 dark:text-zinc-400 text-sm leading-relaxed mb-5 line-clamp-3 flex-grow'>{$clean_summary}</p>
                            <button onclick=\"openNewsModal('{$clean_title}', '{$date_fmt}', '{$b['kategori']}', '{$img}', `" . addslashes($clean_content) . "`)\" class='mt-auto inline-flex items-center gap-1.5 text-xs font-bold text-orange-500 hover:text-orange-600 uppercase tracking-wider'>
                                Baca Selengkapnya <span class='material-symbols-outlined text-sm'>arrow_forward</span>
                            </button>
                        </div>
                    </div>";
                }
            } else {
                echo "<div class='col-span-3 text-center py-16 text-zinc-500'>Belum ada berita dipublikasikan untuk kategori ini.</div>";
            }
            ?>
        </div>
    </section>
</main>

<!-- News Article Modal -->
<div id="news-modal" class="fixed inset-0 z-50 hidden bg-black/80 backdrop-blur-md flex items-center justify-center p-4">
    <div class="bg-white dark:bg-zinc-900 rounded-3xl max-w-3xl w-full max-h-[90vh] overflow-y-auto p-6 md:p-8 shadow-2xl border border-zinc-200 dark:border-zinc-800 relative">
        <button onclick="closeNewsModal()" class="absolute top-5 right-5 p-2 rounded-full bg-zinc-100 dark:bg-zinc-800 text-zinc-600 dark:text-zinc-300 hover:bg-orange-500 hover:text-white transition-colors">
            <span class="material-symbols-outlined">close</span>
        </button>
        <span id="modal-category" class="bg-orange-500 text-white text-[10px] font-extrabold uppercase px-3 py-1 rounded-full inline-block tracking-wider mb-3"></span>
        <h2 id="modal-title" class="font-headline-lg text-2xl md:text-3xl font-extrabold text-zinc-900 dark:text-white mb-2"></h2>
        <p id="modal-date" class="text-xs text-zinc-500 dark:text-zinc-400 mb-6"></p>
        <div class="rounded-2xl overflow-hidden mb-6 h-64 md:h-80">
            <img id="modal-image" src="" alt="News Detail" class="w-full h-full object-cover"/>
        </div>
        <div id="modal-content" class="text-zinc-700 dark:text-zinc-300 text-base leading-relaxed space-y-4 whitespace-pre-line"></div>
    </div>
</div>

<script>
function openNewsModal(title, date, category, image, content) {
    document.getElementById('modal-title').innerText = title;
    document.getElementById('modal-date').innerText = 'Diterbitkan: ' + date;
    document.getElementById('modal-category').innerText = category;
    document.getElementById('modal-image').src = image;
    document.getElementById('modal-content').innerText = content;
    document.getElementById('news-modal').classList.remove('hidden');
}

function closeNewsModal() {
    document.getElementById('news-modal').classList.add('hidden');
}
</script>

<!-- Footer -->
<footer class="bg-zinc-950 text-zinc-400 py-12 border-t border-zinc-800/80 text-center">
    <div class="max-w-[1350px] mx-auto px-6">
        <p class="text-sm">© <?= date('Y') ?> HIMATI POLHAS (<?= htmlspecialchars(get_site_setting('kabinet_name', 'Kabinet Arunika')) ?>). Hak Cipta Dilindungi.</p>
    </div>
</footer>

<!-- Custom JavaScript -->
<script src="assets/js/main.js"></script>
</body>
</html>
