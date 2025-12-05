<?php
require_once 'config.php';
?>
<?php include 'head.php'; ?>
<body class="bg-slate-950 text-white">
<?php include 'header.php'; ?>

<main class="relative w-full pt-28 pb-20">
    <div class="max-w-6xl mx-auto px-4 w-full">

        <!-- ANIMAȚII FUNDAL (la fel ca la company) -->
        <div class="absolute inset-0 -z-10">
            <div class="absolute top-20 left-10 w-40 h-40 bg-emerald-500/20 blur-3xl rounded-full animate-pulse"></div>
            <div class="absolute bottom-10 right-20 w-56 h-56 bg-cyan-500/20 blur-3xl rounded-full animate-ping"></div>
        </div>

        <!-- TITLU -->
        <h1 class="text-center text-4xl md:text-5xl font-extrabold mb-4 bg-gradient-to-r from-emerald-400 to-cyan-400 text-transparent bg-clip-text drop-shadow-xl">
            Pentru șoferi profesioniști
        </h1>

        <p class="text-center text-slate-400 max-w-2xl mx-auto mb-16 text-base">
            Dacă ești șofer profesionist și cauți un job serios, complet transparent,
            aici e locul potrivit pentru tine.
        </p>

        <!-- CARDURI SUPER WOW – ALINIERE CENTRATĂ -->
        <div class="grid md:grid-cols-2 gap-10">

            <!-- CARD 1 -->
            <div class="group bg-slate-900/60 border border-slate-800 rounded-3xl p-10 shadow-2xl hover:shadow-emerald-500/20 transition-all duration-300 flex flex-col items-center text-center">

                <div class="p-3 bg-emerald-500/20 rounded-2xl mb-4">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-10 h-10 text-emerald-400 group-hover:scale-110 transition"
                         fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M5 13l4 4L19 7" />
                    </svg>
                </div>

                <h2 class="text-2xl font-semibold mb-6">Ce beneficii ai?</h2>

                <ul class="text-slate-300 text-sm space-y-3 leading-relaxed">
                    <li>• Găsești companii serioase, verificate.</li>
                    <li>• Joburi reale, fără promisiuni false.</li>
                    <li>• Te potrivim cu rute care ți se potrivesc.</li>
                    <li>• Salarii clare și la timp, negociate corect.</li>
                </ul>
            </div>

            <!-- CARD 2 -->
            <div class="group bg-slate-900/60 border border-slate-800 rounded-3xl p-10 shadow-2xl hover:shadow-cyan-500/20 transition-all duration-300 flex flex-col items-center text-center">

                <div class="p-3 bg-cyan-500/20 rounded-2xl mb-4">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-10 h-10 text-cyan-400 group-hover:scale-110 transition"
                         fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6v6l4 2" />
                    </svg>
                </div>

                <h2 class="text-2xl font-semibold mb-6">Ce companii te așteaptă?</h2>

                <ul class="text-slate-300 text-sm space-y-3 leading-relaxed">
                    <li>• Internațional UE / UK + curse interne.</li>
                    <li>• Frigo, prelată, container, cisternă.</li>
                    <li>• Solo sau echipaj — alegi ce vrei.</li>
                    <li>• Camioane întreținute, Euro 5–6.</li>
                </ul>
            </div>

        </div>

        <!-- CARDURI MICI - ALINIATE PERFECT CA LA COMPANY -->
        <div class="grid md:grid-cols-3 gap-8 mt-10 text-center">

            <div class="group bg-slate-900/50 border border-slate-800 rounded-3xl p-8 shadow-xl hover:shadow-emerald-500/10 transition duration-300">
                <h3 class="font-semibold text-lg mb-3">Proces ușor</h3>
                <p class="text-slate-400 text-sm">Completezi formularul și te contactăm doar cu oferte potrivite.</p>
            </div>

            <div class="group bg-slate-900/50 border border-slate-800 rounded-3xl p-8 shadow-xl hover:shadow-emerald-500/10 transition duration-300">
                <h3 class="font-semibold text-lg mb-3">Confidențialitate</h3>
                <p class="text-slate-400 text-sm">Datele tale sunt private — doar companiile selectate le primesc.</p>
            </div>

            <div class="group bg-slate-900/50 border border-slate-800 rounded-3xl p-8 shadow-xl hover:shadow-emerald-500/10 transition duration-300">
                <h3 class="font-semibold text-lg mb-3">Fără taxe</h3>
                <p class="text-slate-400 text-sm">Serviciul este complet gratuit pentru șoferi.</p>
            </div>

        </div>

        <!-- TITLU FORMULAR -->
        <div class="text-center mt-24 mb-12">

            <h2 class="text-4xl md:text-5xl font-extrabold mb-4 bg-gradient-to-r from-emerald-400 to-cyan-400 text-transparent bg-clip-text drop-shadow-lg">
                Sunt șofer – caut job
            </h2>

            <!-- Linie luminoasă sub titlu -->
            <div class="w-24 h-1 mx-auto mb-6 bg-gradient-to-r from-emerald-400 to-cyan-400 rounded-full shadow-lg shadow-emerald-400/30"></div>

            <p class="text-slate-300 text-base max-w-2xl mx-auto leading-relaxed">
                Completează formularul cu datele tale. Informațiile tale rămân confidențiale
                și vor fi folosite pentru a te potrivi cu cele mai bune oportunități din domeniul transportului.
            </p>

        </div>

        <!-- FORMULARUL -->
        <form action="driver_store.php" method="POST"
              class="bg-slate-900/70 border border-slate-800 rounded-2xl p-8 grid gap-6 text-sm">

            <div>
                <label class="block mb-1">Nume complet *</label>
                <input type="text" name="full_name" required
                       class="w-full px-3 py-2 rounded-lg bg-slate-950 border border-slate-700 focus:outline-none focus:border-emerald-400">
            </div>

            <div class="grid md:grid-cols-2 gap-4">
                <div>
                    <label class="block mb-1">Email *</label>
                    <input type="email" name="email" required
                           class="w-full px-3 py-2 rounded-lg bg-slate-950 border border-slate-700 focus:outline-none focus:border-emerald-400">
                </div>
                <div>
                    <label class="block mb-1">Telefon *</label>
                    <input type="text" name="phone" required
                           class="w-full px-3 py-2 rounded-lg bg-slate-950 border border-slate-700 focus:outline-none focus:border-emerald-400">
                </div>
            </div>

            <div class="grid md:grid-cols-2 gap-4">
                <div>
                    <label class="block mb-1">Locație (țară/oras)</label>
                    <input type="text" name="location"
                           class="w-full px-3 py-2 rounded-lg bg-slate-950 border border-slate-700 focus:outline-none focus:border-emerald-400">
                </div>
                <div>
                    <label class="block mb-1">Ani experiență ca șofer profesionist</label>
                    <input type="number" name="experience_years" min="0"
                           class="w-full px-3 py-2 rounded-lg bg-slate-950 border border-slate-700 focus:outline-none focus:border-emerald-400">
                </div>
            </div>

            <div>
                <label class="block mb-1">Categorii permis</label>
                <input type="text" name="license_categories" placeholder="Ex: B, C, E, ADR..."
                       class="w-full px-3 py-2 rounded-lg bg-slate-950 border border-slate-700 focus:outline-none focus:border-emerald-400">
            </div>

            <div>
                <label class="block mb-1">Preferințe (tip job, rute, salariu etc.)</label>
                <textarea name="preferences" rows="4"
                          class="w-full px-3 py-2 rounded-lg bg-slate-950 border border-slate-700 focus:outline-none focus:border-emerald-400"></textarea>
            </div>

            <button type="submit"
                    class="mt-2 inline-flex items-center justify-center px-6 py-2 rounded-full bg-emerald-500 text-slate-950 font-semibold hover:bg-emerald-400">
                Trimite aplicația
            </button>
        </form>

    </div>
</main>

<?php include 'footer.php'; ?>
</body>
