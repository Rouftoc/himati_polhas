<?php
$current_script = basename($_SERVER['SCRIPT_NAME']);
$is_home = ($current_script === 'index.php');
$home_link = $is_home ? '#home' : 'index.php';
?>
<header class="fixed top-0 left-0 right-0 z-50 bg-white/90 dark:bg-[#09090b]/90 backdrop-blur-xl border-b border-zinc-200 dark:border-zinc-800/80 transition-all duration-300" id="top-nav">
    <nav class="flex justify-between items-center w-full px-6 md:px-12 py-4 max-w-[1400px] mx-auto">
        <a href="<?= $home_link ?>" class="flex items-center gap-3 group">
            <img src="assets/images/logo-himati-polhas.png" alt="Logo HIMATI POLHAS" class="h-11 w-auto object-contain group-hover:scale-105 transition-transform" />
            <?php 
            $logo_kabinet_url = get_site_setting('logo_kabinet');
            if (!empty($logo_kabinet_url) && (str_starts_with($logo_kabinet_url, 'http') || file_exists(__DIR__ . '/../' . $logo_kabinet_url))): 
            ?>
                <span class="text-zinc-300 dark:text-zinc-700 font-light text-xl">×</span>
                <img src="<?= htmlspecialchars($logo_kabinet_url) ?>" alt="Logo Kabinet" class="h-10 w-auto object-contain group-hover:scale-105 transition-transform" />
            <?php endif; ?>
            <div class="flex flex-col ms-1">
                <span class="font-headline-md text-lg md:text-xl font-extrabold text-zinc-900 dark:text-white tracking-wide leading-tight">HIMATI POLHAS</span>
                <span class="text-[10px] text-orange-500 font-bold tracking-widest uppercase"><?= htmlspecialchars(get_site_setting('kabinet_name', 'Kabinet Arunika')) ?></span>
            </div>
        </a>

        <div class="hidden lg:flex items-center gap-7 xl:gap-9">
            <a class="nav-link text-sm <?= $is_home ? 'text-orange-500 font-bold' : 'text-zinc-700 dark:text-zinc-200 hover:text-orange-500 font-semibold' ?> tracking-wide transition-colors" href="<?= $is_home ? '#home' : 'index.php' ?>">Beranda</a>
            <a class="nav-link text-sm <?= $current_script === 'berita.php' ? 'text-orange-500 font-bold' : 'text-zinc-700 dark:text-zinc-200 hover:text-orange-500 font-semibold' ?> tracking-wide transition-colors" href="berita.php">Berita</a>
            <a class="nav-link text-sm <?= $current_script === 'galeri.php' ? 'text-orange-500 font-bold' : 'text-zinc-700 dark:text-zinc-200 hover:text-orange-500 font-semibold' ?> tracking-wide transition-colors" href="galeri.php">Galeri</a>
            <a class="nav-link text-sm <?= $current_script === 'dosen.php' ? 'text-orange-500 font-bold' : 'text-zinc-700 dark:text-zinc-200 hover:text-orange-500 font-semibold' ?> tracking-wide transition-colors" href="dosen.php">Dosen TI</a>
            
            <button onclick="toggleTheme()" class="p-2.5 rounded-full border border-zinc-300 dark:border-zinc-700 text-zinc-800 dark:text-zinc-200 hover:bg-zinc-100 dark:hover:bg-zinc-800 transition-all flex items-center justify-center shadow-sm" title="Toggle Mode Terang/Gelap">
                <span class="material-symbols-outlined text-xl" id="theme-icon">light_mode</span>
            </button>

            <?php if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true): ?>
                <a href="admin/index.php" class="bg-orange-500 hover:bg-orange-600 text-white px-5 py-2 rounded-full text-xs font-bold tracking-wide transition-all shadow-md shadow-orange-500/25 hover:scale-105 active:scale-95 flex items-center gap-1.5">
                    <span class="material-symbols-outlined text-sm">dashboard</span> Dashboard
                </a>
            <?php else: ?>
                <a href="admin/login.php" class="bg-orange-500 hover:bg-orange-600 text-white px-5 py-2 rounded-full text-xs font-bold tracking-wide transition-all shadow-md shadow-orange-500/25 hover:scale-105 active:scale-95 flex items-center gap-1.5">
                    <span class="material-symbols-outlined text-sm">login</span> Login
                </a>
            <?php endif; ?>
        </div>

        <div class="flex items-center gap-3 lg:hidden">
            <button onclick="toggleTheme()" class="p-2 rounded-full border border-zinc-300 dark:border-zinc-700 text-zinc-800 dark:text-zinc-200 hover:bg-zinc-100 dark:hover:bg-zinc-800 transition-all flex items-center justify-center">
                <span class="material-symbols-outlined text-xl" id="theme-icon-mobile">light_mode</span>
            </button>

            <button class="text-zinc-900 dark:text-white p-2 focus:outline-none" onclick="toggleMenu()" aria-label="Toggle Navigation">
                <span class="material-symbols-outlined text-3xl" id="menu-icon">menu</span>
            </button>
        </div>
    </nav>

    <div class="hidden lg:hidden flex-col px-6 pt-4 pb-8 space-y-3 border-t border-zinc-200 dark:border-zinc-800 bg-white/95 dark:bg-[#09090b]/95 backdrop-blur-xl" id="mobile-menu">
        <a class="mobile-link text-zinc-700 dark:text-zinc-200 hover:text-orange-500 py-1 pl-3 text-base" href="<?= $is_home ? '#home' : 'index.php' ?>" onclick="closeMenu()">Beranda</a>
        <a class="mobile-link text-zinc-700 dark:text-zinc-200 hover:text-orange-500 py-1 pl-3 text-base" href="berita.php">Berita & Artikel</a>
        <a class="mobile-link text-zinc-700 dark:text-zinc-200 hover:text-orange-500 py-1 pl-3 text-base" href="galeri.php">Galeri Kegiatan</a>
        <a class="mobile-link text-zinc-700 dark:text-zinc-200 hover:text-orange-500 py-1 pl-3 text-base" href="dosen.php">Dosen TI</a>
        <?php if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true): ?>
            <a href="admin/index.php" class="bg-orange-500 text-white w-full py-3.5 rounded-full text-base font-semibold shadow-md active:scale-95 transition-transform mt-2 text-center block">
                Dashboard Admin
            </a>
        <?php else: ?>
            <a href="admin/login.php" class="bg-orange-500 text-white w-full py-3.5 rounded-full text-base font-semibold shadow-md active:scale-95 transition-transform mt-2 text-center block">
                Login Admin
            </a>
        <?php endif; ?>
    </div>
</header>


