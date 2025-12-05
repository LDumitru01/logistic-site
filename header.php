<header class="w-full bg-[#020617]/95 border-b border-slate-800 sticky top-0 z-[100] backdrop-blur">
    <div class="max-w-6xl mx-auto px-4 py-3 flex items-center justify-between">

        <!-- LOGO -->
        <a href="./" class="flex items-center gap-2 group">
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
                <span class="text-lg font-extrabold tracking-wider bg-gradient-to-r from-white to-slate-300 bg-clip-text text-transparent">
                    IVAN
                </span>
                <span class="text-sm font-bold bg-gradient-to-r from-emerald-400 to-cyan-400 bg-clip-text text-transparent">
                    TRUCK JOBS
                </span>
            </div>
        </a>

        <!-- NAV DESKTOP -->
        <nav class="hidden md:flex items-center gap-10 text-sm font-medium">

            <a href="company.php" class="nav-link">
                <span class="hover:font-extrabold  bg-gradient-to-r from-emerald-400 to-cyan-400 text-transparent bg-clip-text drop-shadow-lg">Pentru companii</span>
            </a>
            <a href="driver.php" class="nav-link">
                <span class="hover:font-extrabold  bg-gradient-to-r from-emerald-400 to-cyan-400 text-transparent bg-clip-text drop-shadow-lg">Pentru șoferi</span>
            </a>
            <a href="#despre" class="nav-link">
                <span class="hover:font-extrabold  bg-gradient-to-r from-emerald-400 to-cyan-400 text-transparent bg-clip-text drop-shadow-lg">Despre mine</span>
            </a>
            <a href="#contact" class="nav-link">
                <span class="hover:font-extrabold  bg-gradient-to-r from-emerald-400 to-cyan-400 text-transparent bg-clip-text drop-shadow-lg">Contact</span>
            </a>

        </nav>



        <!-- MOBILE BUTTON -->
        <button id="openMobileMenu"
            class="md:hidden text-3xl text-white cursor-pointer z-[999]">
            ☰
        </button>

    </div>
</header>

<!-- MOBILE FULLSCREEN MENU -->
<div id="mobileMenu"
    class="fixed top-0 left-0 w-full h-full bg-[#020617] z-[9999] hidden flex flex-col p-10 pt-24 gap-6 text-2xl font-semibold">


    <button id="closeMobileMenu"
        class="absolute top-6 right-6 text-4xl text-white">
        ✕
    </button>

    <a href="company.php" class="mobile-link">Pentru companii</a>
    <a href="driver.php" class="mobile-link">Pentru șoferi</a>
    <a href="/#despre" class="mobile-link">Despre mine</a>
    <a href="/#contact" class="mobile-link">Contact</a>
</div>

<style>
    .nav-item {
        color: #cbd5e1;
        position: relative;
        transition: 0.3s;
    }
    .nav-item:hover { color: white; }
    .mobile-link { color: white; }
</style>


