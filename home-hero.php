<!-- home-hero.php -->
<section class="relative min-h-[90vh] w-full text-white flex items-start pt-20 pb-16 -mt-10">

    <!-- Fundalul cu imagine -->
    <div class="absolute inset-0">
        <div class="w-full h-full bg-[url('uplouds/Truck.jpg')] bg-cover bg-center opacity-70"></div>

        <!-- Overlay întunecat -->
        <div class="absolute inset-0 bg-[#020617]/80 backdrop-blur-[1px]"></div>
    </div>

    <!-- Conținutul de deasupra imaginii -->
    <div class="relative max-w-6xl mx-auto px-4 w-full">

        <!-- Titlu mare centrat -->
        <h1 class="text-center text-3xl md:text-4xl lg:text-5xl font-bold leading-tight mb-10 drop-shadow-2xl max-w-4xl mx-auto">
            Fac legătura între șoferi serioși și companii de transport
            care chiar <span class="text-emerald-400 font-extrabold mb-4 bg-gradient-to-r from-emerald-400 to-cyan-400 text-transparent bg-clip-text drop-shadow-lg">plătesc corect</span>.
        </h1>

        <!-- Subtitlu -->
        <p class="text-center text-slate-300 max-w-3xl mx-auto text-sm md:text-base mb-12">
            Sunt șofer de camion și știu cum e viața pe drum. De aceea ajut șoferii să găsească joburi decente,
            iar firmele să găsească oameni care chiar vor să muncească.
        </p>

        <!-- CARDURI -->
        <div class="grid md:grid-cols-2 gap-8 mt-5">

            <!-- Card 1 -->
            <a href="company.php"
               class="group block bg-white/10 backdrop-blur-xl border border-white/10 rounded-3xl p-8 shadow-2xl hover:border-emerald-400/60 hover:shadow-emerald-500/20 transition-all">
                
                <h2 class="text-2xl font-semibold mb-4">Pentru companii – caut șoferi</h2>

                <p class="text-emerald-300 text-sm mb-2 font-medium">Cerințe pentru șoferi</p>

                <ul class="text-slate-300 text-sm space-y-2 mb-6">
                    <li>• Permis categoria C+E</li>
                    <li>• Experiență pe curse interne / internaționale</li>
                    <li>• Card tahograf + acte în regulă</li>
                    <li>• ADR (opțional)</li>
                    <li>• Disponibilitate de lucru 4/1 sau 6/2</li>
                </ul>

                <div class="inline-flex items-center px-5 py-2 rounded-full border border-emerald-400/50 text-emerald-300 text-sm group-hover:bg-emerald-400 group-hover:text-slate-900 transition">
                    Intră în pagina companiilor →
                </div>
            </a>

            <!-- Card 2 -->
            <a href="driver.php"
               class="group block bg-white/10 backdrop-blur-xl border border-white/10 rounded-3xl p-8 shadow-2xl hover:border-emerald-400/60 hover:shadow-emerald-500/20 transition-all">
                
                <h2 class="text-2xl font-semibold mb-4">Pentru șoferi – caut job</h2>

                <p class="text-emerald-300 text-sm mb-2 font-medium">Ce trebuie să ofere companiile</p>

                <ul class="text-slate-300 text-sm space-y-2 mb-6">
                    <li>• Contract legal + salariu la timp</li>
                    <li>• Program clar, realist</li>
                    <li>• Curse bine stabilite</li>
                    <li>• Camioane întreținute (Euro 5–6)</li>
                    <li>• Respect + dispeceri serioși</li>
                </ul>

                <div class="inline-flex items-center px-5 py-2 rounded-full border border-emerald-400/50 text-emerald-300 text-sm group-hover:bg-emerald-400 group-hover:text-slate-900 transition">
                    Intră în pagina șoferilor →
                </div>
            </a>

        </div>
    </div>

</section>
