<!-- floating contact buttons -->
<div class="fixed right-5 bottom-5 flex flex-col items-end gap-3 z-50">

    <!-- WhatsApp ROUND -->
    <a href="https://wa.me/37368537343"
       target="_blank"
       class="floating-btn w-14 h-14 rounded-full bg-emerald-500 flex items-center justify-center shadow-xl hover:bg-emerald-400 transition">
        <img src="https://cdn.jsdelivr.net/gh/simple-icons/simple-icons/icons/whatsapp.svg"
             class="w-7 h-7 invert" alt="whatsapp">
    </a>

    <!-- TikTok ROUND -->
    <a href="https://www.tiktok.com/@ivanspynu1"
       target="_blank"
       class="floating-btn w-14 h-14 rounded-full bg-white/10 backdrop-blur-xl border border-white/20 flex items-center justify-center shadow-xl hover:bg-white/20 transition">
        <img src="https://cdn.jsdelivr.net/gh/simple-icons/simple-icons/icons/tiktok.svg"
             class="w-7 h-7 invert" alt="tiktok">
    </a>

</div>

<footer id="contact" class="bg-[#020617] border-t border-slate-800 py-6 text-sm text-slate-400">
    <div class="max-w-6xl mx-auto px-4">
        <div class="flex justify-center">
            <a href="https://icode.md/ro/creare-site"
               class="text-[0.75rem] sm:text-xs text-gray-400 hover:text-emerald-400 transition">
                Administrare site | iCode.md
            </a>
        </div>
    </div>
</footer>

<!-- SCRIPT MENIU MOBIL -->
<script>
document.addEventListener('DOMContentLoaded', () => {
    const menu = document.getElementById('mobileMenu');
    const html = document.documentElement;

    if (!menu) return;

    function openMenu() {
        menu.classList.remove('hidden');     // devine flex (are deja clasa 'flex' în HTML)
        html.style.overflow = 'hidden';
    }

    function closeMenu() {
        menu.classList.add('hidden');
        html.style.overflow = 'auto';
    }

    document.addEventListener('click', (evt) => {
        const target = evt.target;

        if (target.closest('#openMobileMenu')) {
            openMenu();
            return;
        }

        if (target.closest('#closeMobileMenu')) {
            closeMenu();
            return;
        }

        if (target.closest('#mobileMenu a')) {
            closeMenu();
            return;
        }
    });
});
</script>
