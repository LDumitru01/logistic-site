<section id="contact" class="py-16 md:py-24 bg-[#020617] relative overflow-hidden">

    <!-- Lumini ambientale -->
    <div class="hidden md:block absolute top-10 right-10 w-72 h-72 bg-emerald-500/10 rounded-full blur-3xl"></div>
    <div class="hidden md:block absolute bottom-10 left-10 w-72 h-72 bg-cyan-500/10 rounded-full blur-3xl"></div>

    <div class="max-w-6xl mx-auto px-6 md:px-8 relative">

        <!-- Titlu -->
        <div class="text-center mb-14">
            <p class="inline-flex items-center gap-2 px-4 py-1 rounded-full bg-emerald-500/10 text-emerald-300
                       text-xs font-semibold tracking-[0.25em] uppercase mb-4">
                Contact
            </p>

            <h2 class="text-3xl sm:text-4xl md:text-5xl font-extrabold 
                       bg-gradient-to-r from-emerald-400 to-cyan-400 bg-clip-text text-transparent mb-4">
                Contactează TruckJobs.md
            </h2>

            <p class="text-slate-400 text-base sm:text-lg max-w-2xl mx-auto">
                Suntem aici pentru șoferi, companii și parteneri. Scrie-ne și revenim rapid cu un răspuns.
            </p>
        </div>

        <!-- Box general -->
        <div class="grid md:grid-cols-2 gap-12 items-start">

            <!-- Informații contacte -->
            <div class="space-y-6">

                <h3 class="text-xl font-bold text-white">Date de contact</h3>

                <div class="space-y-4 text-slate-300 text-sm sm:text-base">

                <!-- Telefon -->
                <p class="flex items-center gap-3">
                    <span class="text-emerald-400">
                        <svg xmlns="http://www.w3.org/2000/svg" 
                            class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                d="M2 3l4 1 2 6-3 2c1 3 4 6 7 7l2-3 6 2 1 4c-1 2-3 3-5 3C7 25 0 18 0 10c0-2 1-4 2-5z"/>
                        </svg>
                    </span>
                    <a href="https://wa.me/37368537343" target="_blank" class="hover:text-emerald-300 transition">
                        +373 685 37 343
                    </a>
                </p>

                <!-- Email -->
                <p class="flex items-center gap-3">
                    <span class="text-emerald-400">
                        <svg xmlns="http://www.w3.org/2000/svg"
                            class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3 7l9 6 9-6M5 5h14a2 2 0 012 2v10a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2z"/>
                        </svg>
                    </span>
                    <a href="mailto:admin@truckjobs01.com" class="hover:text-emerald-300 transition">
                        admin@truckjobs01.com
                    </a>
                </p>

                <!-- Website -->
                <p class="flex items-ce nter gap-3">
                    <span class="text-emerald-400">
                        <svg xmlns="http://www.w3.org/2000/svg"
                            class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 3a9 9 0 110 18 9 9 0 010-18zm0 0C9 5 7 8 7 12s2 7 5 9c3-2 5-5 5-9s-2-7-5-9zm0 0v18"/>
                        </svg>
                    </span>
                    <a href="https://truckjobs.md" target="_blank" class="hover:text-emerald-300 transition">
                        TruckJobs.md
                    </a>
                </p>

            </div>

                <div class="pt-4">
                    <p class="text-slate-400 text-sm sm:text-base max-w-sm">
                        Preferi un mesaj rapid? Scrie-ne direct pe WhatsApp – răspundem de obicei în câteva minute.
                    </p>
                </div>

            </div>

            <!-- Formular -->
            <div class="bg-slate-900/50 border border-slate-800 rounded-3xl shadow-xl backdrop-blur-xl p-6 sm:p-8 space-y-6">

                <h3 class="text-xl font-bold text-white mb-2">Formular rapid</h3>

                <form action="#" method="POST" class="space-y-5">

                    <!-- Nume -->
                    <div>
                        <label class="block text-slate-300 mb-1">Nume</label>
                        <input type="text" name="nume"
                            class="w-full bg-slate-800/60 border border-slate-700 rounded-xl px-4 py-2.5 text-white
                                   focus:border-emerald-400 focus:ring-emerald-400/30 focus:ring-2 outline-none transition">
                    </div>

                    <!-- Telefon -->
                    <div>
                        <label class="block text-slate-300 mb-1">Telefon</label>
                        <input type="text" name="telefon"
                            class="w-full bg-slate-800/60 border border-slate-700 rounded-xl px-4 py-2.5 text-white
                                   focus:border-emerald-400 focus:ring-emerald-400/30 focus:ring-2 outline-none transition">
                    </div>

                    <!-- Mesaj -->
                    <div>
                        <label class="block text-slate-300 mb-1">Mesaj</label>
                        <textarea name="mesaj" rows="4"
                            class="w-full bg-slate-800/60 border border-slate-700 rounded-xl px-4 py-2.5 text-white
                                   focus:border-emerald-400 focus:ring-emerald-400/30 focus:ring-2 outline-none transition"></textarea>
                    </div>

                    <!-- Select -->
                    <div>
                        <label class="block text-slate-300 mb-1">Sunt:</label>
                        <select name="tip"
                            class="w-full bg-slate-800/60 border border-slate-700 rounded-xl px-4 py-2.5 text-white
                                   focus:border-emerald-400 focus:ring-emerald-400/30 focus:ring-2 outline-none transition">
                            <option>Șofer</option>
                            <option>Companie</option>
                            <option>Colaborare</option>
                        </select>
                    </div>

                    <!-- Buton -->
                    <button type="submit"
                        class="w-full bg-gradient-to-r from-emerald-400 to-cyan-400 text-slate-900 font-bold py-3 rounded-xl
                               hover:opacity-90 transition shadow-lg shadow-emerald-500/20">
                        Trimite mesaj
                    </button>

                </form>

            </div>

        </div>

    </div>
</section>
