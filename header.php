<?php
    // pe ce pagină suntem
    $currentPage = basename($_SERVER['PHP_SELF']);
    $onHome      = ($currentPage === 'index.php');

    // linkuri speciale care trebuie să scrolleze pe home
    $despreHref  = $onHome ? '#despre'  : '/logistic-site/index.php#despre';
    $contactHref = $onHome ? '#contact' : '/logistic-site/index.php#contact';
?>
<header class="w-full bg-[#020617]/95 border-b border-slate-800 sticky top-0 z-[100] backdrop-blur">
    <div class="max-w-6xl mx-auto px-4 py-3 flex items-center justify-between">

        <!-- LOGO -->
        <a href="index.php" class="flex items-center gap-2 group">
            <div class="p-2 rounded-xl bg-gradient-to-br from-emerald-500/40 to-cyan-500/40 
                         group-hover:from-emerald-500 group-hover:to-cyan-500 transition-all duration-300">
                <svg xmlns="http://www.w3.org/2000/svg" 
                    class="w-7 h-7 text-emerald-300 group-hover:text-white"
                    fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6"
                        d="M3 13V6a1 1 0 011-1h8v12H7m8-9h4l3 4v5h-7m2 0a2 2 0 11-4 0 2 2 0 014 0zM7 17a2 2 0 11-4 0 2 2 0 014 0z"/>
                </svg>
            </div>

            <div class="flex flex-col leading-tight">
                <span class="text-lg font-bold bg-gradient-to-r from-white to-slate-300 bg-clip-text text-transparent">
                    TRUCKJOBS.MD
                </span>
            </div>
        </a>

        <!-- NAV DESKTOP -->
        <nav class="hidden md:flex items-center gap-8 text-sm font-medium">

            <!-- Acasă -->
            <a href="index.php"
               class="nav-link <?= $onHome ? 'nav-link--active' : '' ?>">
                <span>Acasă</span>
            </a>

            <!-- Șoferi -->
            <a href="driver.php"
               class="nav-link <?= $currentPage === 'driver.php' ? 'nav-link--active' : '' ?>">
                <span>Șoferi – Caut job</span>
            </a>

            <!-- Companii -->
            <a href="company.php"
               class="nav-link <?= $currentPage === 'company.php' ? 'nav-link--active' : '' ?>">
                <span>Companii – Caut șoferi</span>
            </a>

            <!-- Colaborări -->
            <a href="colaborari.php"
               class="nav-link <?= $currentPage === 'colaborari.php' ? 'nav-link--active' : '' ?>">
                <span>Colaborări</span>
            </a>

            <!-- Despre noi (scrol pe home) -->
            <a href="<?= $despreHref ?>" class="nav-link">
                <span>Despre noi</span>
            </a>

            <!-- Contact (scrol pe home) -->
            <a href="<?= $contactHref ?>" class="nav-link">
                <span>Contact</span>
            </a>
        </nav>

        <!-- BUTON MENIU MOBIL -->
        <button id="openMobileMenu"
            class="md:hidden text-3xl text-white cursor-pointer z-[999]">
            ☰
        </button>

    </div>
</header>

<!-- MENIU MOBIL FULLSCREEN -->
<div id="mobileMenu"
    class="fixed top-0 left-0 w-full h-full bg-[#020617] z-[9999] hidden flex flex-col p-10 pt-24 gap-6 text-xl font-semibold">

    <button id="closeMobileMenu"
        class="absolute top-6 right-6 text-4xl text-white">
        ✕
    </button>

    <a href="index.php" class="mobile-link">Acasă</a>
    <a href="driver.php" class="mobile-link">Șoferi – Caut job</a>
    <a href="company.php" class="mobile-link">Companii – Caut șoferi</a>
    <a href="colaborari.php" class="mobile-link">Colaborări</a>
    <a href="<?= $despreHref ?>" class="mobile-link">Despre noi</a>
    <a href="<?= $contactHref ?>" class="mobile-link">Contact</a>
</div>

<style>
    /* linkuri desktop */
    .nav-link {
        position: relative;
        padding-bottom: 4px;
        color: #cbd5e1; /* slate-300 */
        transition: color 0.25s ease;
    }

    .nav-link span {
        background-image: linear-gradient(to right, #34d399, #22d3ee);
        -webkit-background-clip: text;
        color: transparent;
        font-weight: 500;
        transition: transform 0.25s ease, font-weight 0.25s ease;
    }

    .nav-link::after {
        content: "";
        position: absolute;
        left: 0;
        bottom: 0;
        width: 0;
        height: 2px;
        border-radius: 999px;
        background: linear-gradient(to right, #34d399, #22d3ee);
        transition: width 0.25s ease;
    }

    .nav-link:hover span {
        font-weight: 700;
        transform: translateY(-1px);
    }

    .nav-link:hover::after {
        width: 100%;
    }

    .nav-link--active::after {
        width: 100%;
    }

    .nav-link--active span {
        font-weight: 800;
    }

    /* meniul mobil */
    .mobile-link {
        color: #e5e7eb; /* slate-200 */
        padding: 0.4rem 0;
        display: flex;
        align-items: center;
        gap: 0.5rem;
        transition: transform 0.2s ease, color 0.2s ease;
    }

    .mobile-link:hover {
        transform: translateX(4px);
        color: #a5f3fc; /* cyan-200 */
    }
</style>

<script>
document.addEventListener("DOMContentLoaded", () => {
    const openBtn  = document.getElementById('openMobileMenu');
    const closeBtn = document.getElementById('closeMobileMenu');
    const menu     = document.getElementById('mobileMenu');
    const html     = document.documentElement;

    function openMenu() {
        menu.classList.remove('hidden');
        html.style.overflow = 'hidden';
    }

    function closeMenu() {
        menu.classList.add('hidden');
        html.style.overflow = 'auto';
    }

    if (openBtn && closeBtn && menu) {
        openBtn.addEventListener('click', openMenu);
        closeBtn.addEventListener('click', closeMenu);

        // închide meniul când dai click pe un link
        menu.querySelectorAll('a').forEach(link => {
            link.addEventListener('click', closeMenu);
        });
    }
});
</script>
