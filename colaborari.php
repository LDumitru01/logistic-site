<?php
require_once 'config.php';
?>
<?php include 'head.php'; ?>
<body class="bg-slate-950 text-white">
<?php include 'header.php'; ?>

<section id="colaborari" class="py-16 md:py-24 bg-[#020617] relative overflow-hidden">

    <!-- Lumini ambientale -->
    <div class="hidden md:block absolute top-10 left-0 w-72 h-72 bg-emerald-500/10 rounded-full blur-3xl"></div>
    <div class="hidden md:block absolute bottom-[-40px] right-0 w-80 h-80 bg-cyan-500/10 rounded-full blur-3xl"></div>

    <div class="max-w-6xl mx-auto px-4 md:px-6 relative">

        <!-- Titlu + intro -->
        <div class="text-center mb-12 md:mb-16">
            <p class="inline-flex items-center gap-2 px-4 py-1 rounded-full bg-emerald-500/10 text-emerald-300
                       text-xs font-semibold tracking-[0.25em] uppercase mb-4">
                Colaborări
            </p>

            <h1 class="text-3xl sm:text-4xl md:text-5xl font-extrabold 
                       bg-gradient-to-r from-emerald-400 to-cyan-400 bg-clip-text text-transparent mb-4">
                Colaborări TruckJobs.md
            </h1>

            <p class="text-slate-400 text-base sm:text-lg max-w-3xl mx-auto">
                Dacă activezi în domeniul transporturilor, logisticii sau serviciilor conexe, putem construi o colaborare
                pe termen lung care să aducă valoare ambelor părți.
            </p>
        </div>

        <!-- Conținut principal -->
        <div class="grid gap-10 md:gap-14 md:grid-cols-[minmax(0,1.4fr)_minmax(0,1.2fr)] items-start">

            <!-- Stânga: tipuri de parteneri -->
            <div class="space-y-8">

                <div class="space-y-3">
                    <h2 class="text-2xl font-bold text-white flex items-center gap-2">
                        <span class="inline-block w-1.5 h-6 bg-emerald-400 rounded-full"></span>
                        Colaborări disponibile
                    </h2>

                    <p class="text-slate-300 text-sm sm:text-base leading-relaxed">
                        Căutăm parteneri care vor să fie vizibili în fața șoferilor și companiilor de transport
                        care folosesc TruckJobs.md zilnic.
                    </p>

                    <ul class="space-y-2 text-slate-200 text-sm sm:text-base mt-2">
                        <li class="flex gap-2">
                            <span class="mt-[6px] h-1.5 w-1.5 rounded-full bg-emerald-400"></span>
                            <span>Companii de transport</span>
                        </li>
                        <li class="flex gap-2">
                            <span class="mt-[6px] h-1.5 w-1.5 rounded-full bg-emerald-400"></span>
                            <span>Service-uri camioane / vulcanizare</span>
                        </li>
                        <li class="flex gap-2">
                            <span class="mt-[6px] h-1.5 w-1.5 rounded-full bg-emerald-400"></span>
                            <span>Furnizori de piese & accesorii pentru camioane</span>
                        </li>
                        <li class="flex gap-2">
                            <span class="mt-[6px] h-1.5 w-1.5 rounded-full bg-emerald-400"></span>
                            <span>Școli de șoferi profesioniști</span>
                        </li>
                        <li class="flex gap-2">
                            <span class="mt-[6px] h-1.5 w-1.5 rounded-full bg-emerald-400"></span>
                            <span>Branduri media & logistică</span>
                        </li>
                        <li class="flex gap-2">
                            <span class="mt-[6px] h-1.5 w-1.5 rounded-full bg-emerald-400"></span>
                            <span>Echipamente camion (GPS, camere, anvelope etc.)</span>
                        </li>
                    </ul>
                </div>

                <div class="space-y-3">
                    <h2 class="text-xl font-bold text-white">
                        De ce să colaborezi cu TruckJobs.md?
                    </h2>
                    <p class="text-slate-300 text-sm sm:text-base leading-relaxed">
                        Lucrăm direct cu șoferi și companii din toată regiunea. O colaborare cu noi înseamnă
                        vizibilitate exact acolo unde publicul tău are nevoie de tine: pe drum, în parcare,
                        în căutare de soluții rapide.
                    </p>
                </div>

            </div>

            <!-- Dreapta: card cu tipuri de colaborare + buton -->
            <aside class="bg-slate-900/60 border border-slate-800 rounded-3xl shadow-2xl shadow-black/40 
                           p-6 sm:p-8 backdrop-blur-xl space-y-6">

                <div class="space-y-2">
                    <p class="text-xs uppercase tracking-[0.2em] text-slate-400">
                        Tipuri de colaborare
                    </p>
                    <h2 class="text-2xl font-bold text-white">
                        Cum putem lucra împreună
                    </h2>
                    <p class="text-slate-300 text-sm sm:text-base">
                        Alegem împreună formatul potrivit în funcție de brand, buget și obiective.
                    </p>
                </div>

                <ul class="space-y-2.5 text-slate-200 text-sm sm:text-base">
                    <li>• Promovare pe platforma <span class="font-semibold text-emerald-300">TruckJobs.md</span></li>
                    <li>• Campanii TikTok / Instagram pentru șoferi și companii</li>
                    <li>• Parteneriate lunare sau pe termen lung</li>
                    <li>• Prezentări și review-uri pentru produse sau servicii</li>
                    <li>• Listare în secțiunea dedicată „Parteneri”</li>
                </ul>

                <div class="pt-2">
                    <p class="text-slate-400 text-xs sm:text-sm mb-4">
                        Spune-ne ce tip de colaborare te interesează, iar noi îți răspundem cu o propunere clară.
                    </p>

                    <!-- Buton principal -->
                    <a href="index.php/contact.php#contact"
                       class="inline-flex items-center justify-center w-full
                              bg-gradient-to-r from-emerald-400 to-cyan-400 text-slate-900 font-bold py-3 rounded-xl
                              hover:opacity-90 transition shadow-lg shadow-emerald-500/20 text-sm sm:text-base">
                        Contactează-ne pentru colaborare
                    </a>
                </div>

            </aside>
        </div>

    </div>
</section>
