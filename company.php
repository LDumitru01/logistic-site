<?php
require_once 'config.php';
?>
<?php include 'head.php'; ?>
<body class="bg-slate-950 text-white">
<?php include 'header.php'; ?>


<!-- MAIN – TOT CONȚINUTUL PAGINII -->
<main class="relative w-full pt-28 pb-20">

    <div class="max-w-6xl mx-auto px-4 w-full">

        <!-- ANIMAȚII FUNDAL -->
        <div class="absolute inset-0 -z-10">
            <div class="absolute top-20 left-10 w-40 h-40 bg-emerald-500/20 blur-3xl rounded-full animate-pulse"></div>
            <div class="absolute bottom-10 right-20 w-56 h-56 bg-cyan-500/20 blur-3xl rounded-full animate-ping"></div>
        </div>

        <!-- TITLU -->
        <h1 class="text-center text-4xl md:text-5xl font-extrabold mb-4 bg-gradient-to-r from-emerald-400 to-cyan-400 text-transparent bg-clip-text drop-shadow-xl">
            Pentru companii de transport
        </h1>

        <p class="text-center text-slate-400 max-w-2xl mx-auto mb-16 text-base">
            Cauți șoferi serioși, verificați și potriviți nevoilor tale?  
            Colaborezi direct cu un șofer profesionist — nu cu o agenție.
        </p>

        <!-- GRID PRINCIPAL – cardurile mari -->
        <div class="grid md:grid-cols-2 gap-10">

            <!-- CARD 1 -->
            <div class="group bg-slate-900/60 border border-slate-800 rounded-3xl p-10 shadow-2xl hover:shadow-emerald-500/20 transition-all duration-300">

                <div class="flex items-center gap-4 mb-6">
                    <div class="p-3 bg-emerald-500/20 rounded-2xl">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-7 h-7 text-emerald-400 group-hover:scale-110 transition"
                             fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M5 13l4 4L19 7"/>
                        </svg>
                    </div>
                    <h2 class="text-xl font-semibold">Beneficii pentru compania ta</h2>
                </div>

                <ul class="text-slate-300 text-sm space-y-3 leading-relaxed">
                    <li>• Economisești timp — nu mai filtrezi CV-uri slabe.</li>
                    <li>• Primești șoferi verificați și discutați prealabil.</li>
                    <li>• Îți comunic direct detalii despre curse și program.</li>
                    <li>• Poți testa colaborarea cu 1–2 șoferi fără risc.</li>
                </ul>
            </div>

            <!-- CARD 2 -->
            <div class="group bg-slate-900/60 border border-slate-800 rounded-3xl p-10 shadow-2xl hover:shadow-cyan-500/20 transition-all duration-300">

                <div class="flex items-center gap-4 mb-6">
                    <div class="p-3 bg-cyan-500/20 rounded-2xl">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-7 h-7 text-cyan-400 group-hover:scale-110 transition"
                             fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                  d="M3 12l2 2 4-4 6 6 6-6"/>
                        </svg>
                    </div>
                    <h2 class="text-xl font-semibold">Tipuri de șoferi pe care îi pot găsi</h2>
                </div>

                <ul class="text-slate-300 text-sm space-y-3 leading-relaxed">
                    <li>• Internațional (UE / UK) sau intern.</li>
                    <li>• Prelată, container, frigo, cisternă etc.</li>
                    <li>• Solo sau echipaj, în funcție de rută.</li>
                    <li>• Toate actele la zi: atestat, card, permis.</li>
                </ul>
            </div>

        </div>

        <!-- GRID SECUNDAR – carduri mici -->
        <div class="grid md:grid-cols-3 gap-8 mt-12">

            <div class="group bg-slate-900/50 border border-slate-800 rounded-2xl p-8 shadow-xl hover:shadow-emerald-500/10 transition duration-300">
                <h3 class="font-semibold text-lg mb-2">Proces simplu</h3>
                <p class="text-slate-400 text-sm">Îmi trimiți detaliile companiei și eu caut șoferii potriviți.</p>
            </div>

            <div class="group bg-slate-900/50 border border-slate-800 rounded-2xl p-8 shadow-xl hover:shadow-emerald-500/10 transition duration-300">
                <h3 class="text-lg font-semibold mb-2">Transparență totală</h3>
                <p class="text-slate-400 text-sm">Comunic din start cerințele reale ca să evităm surprize.</p>
            </div>

            <div class="group bg-slate-900/50 border border-slate-800 rounded-2xl p-8 shadow-xl hover:shadow-emerald-500/10 transition duration-300">
                <h3 class="text-lg font-semibold mb-2">Colaborare continuă</h3>
                <p class="text-slate-400 text-sm">Dacă totul merge bine, devin contactul tău principal.</p>
            </div>

        </div>


        <div class="text-center mt-24 mb-12">
            <h2 class="text-4xl md:text-5xl font-extrabold mb-4 bg-gradient-to-r from-emerald-400 to-cyan-400 text-transparent bg-clip-text drop-shadow-lg">Sunt companie – caut șoferi</h2>
            <div class="w-24 h-1 mx-auto mb-6 bg-gradient-to-r from-emerald-400 to-cyan-400 rounded-full shadow-lg shadow-emerald-400/30"></div>
            <p class="text-slate-300 text-base max-w-2xl mx-auto leading-relaxe">
                Completează formularul cu cerințele tale. Datele vor fi folosite pentru potrivirea cu șoferii disponibili.
            </p>
        </div>
        <!-- FORMULARUL PENTRU COMPANII -->
        
        

        <form action="company_store.php" method="POST"
              class="bg-slate-900/70 border border-slate-800 rounded-2xl p-8 grid gap-6 text-sm">

            <div>
                <label class="block mb-1">Nume companie *</label>
                <input type="text" name="company_name" required
                       class="w-full px-3 py-2 rounded-lg bg-slate-950 border border-slate-700 focus:outline-none focus:border-emerald-400">
            </div>

            <div class="grid md:grid-cols-2 gap-4">
                <div>
                    <label class="block mb-1">Persoană de contact *</label>
                    <input type="text" name="contact_person" required
                           class="w-full px-3 py-2 rounded-lg bg-slate-950 border border-slate-700 focus:outline-none focus:border-emerald-400">
                </div>
                <div>
                    <label class="block mb-1">Email *</label>
                    <input type="email" name="email" required
                           class="w-full px-3 py-2 rounded-lg bg-slate-950 border border-slate-700 focus:outline-none focus:border-emerald-400">
                </div>
            </div>

            <div class="grid md:grid-cols-2 gap-4">
                <div>
                    <label class="block mb-1">Telefon *</label>
                    <input type="text" name="phone" required
                           class="w-full px-3 py-2 rounded-lg bg-slate-950 border border-slate-700 focus:outline-none focus:border-emerald-400">
                </div>
                <div>
                    <label class="block mb-1">Locație (țară/oras)</label>
                    <input type="text" name="location"
                           class="w-full px-3 py-2 rounded-lg bg-slate-950 border border-slate-700 focus:outline-none focus:border-emerald-400">
                </div>
            </div>

            <div>
                <label class="block mb-1">Tipuri camioane / flota</label>
                <input type="text" name="truck_types" placeholder="Ex: TIR internațional, frigorific..."
                       class="w-full px-3 py-2 rounded-lg bg-slate-950 border border-slate-700 focus:outline-none focus:border-emerald-400">
            </div>

            <div>
                <label class="block mb-1">Cerințe pentru șoferi</label>
                <textarea name="requirements" rows="4"
                          class="w-full px-3 py-2 rounded-lg bg-slate-950 border border-slate-700 focus:outline-none focus:border-emerald-400"
                          placeholder="Ex: min. 2 ani exp., C+E, ADR, engleză..."></textarea>
            </div>

            <button type="submit"
                    class="mt-2 inline-flex items-center justify-center px-6 py-2 rounded-full bg-emerald-500 text-slate-950 font-semibold hover:bg-emerald-400">

                Trimite cererea
            </button>

        </form>

    </div>
</main>


<?php include 'footer.php'; ?>
</body>
