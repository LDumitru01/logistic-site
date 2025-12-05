<?php
// company.php

// DEBUG (poți dezactiva în producție)
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once 'config.php'; // aici ai $pdo

// Helper pt. array-uri din formular (checkbox-uri)
function getPostArray(string $key): array {
    if (!isset($_POST[$key]) || !is_array($_POST[$key])) {
        return [];
    }
    return array_values(array_unique(array_filter($_POST[$key], function ($v) {
        return $v !== '' && $v !== null;
    })));
}

$errors = [];
$successMessage = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // 1. Colectăm datele din formular
    $companyName     = trim($_POST['company_name'] ?? '');
    $contactPerson   = trim($_POST['contact_person'] ?? '');
    $email           = trim($_POST['email'] ?? '');
    $phone           = trim($_POST['phone'] ?? '');
    $companyNotes    = trim($_POST['company_notes'] ?? '');
    $minExperience   = (int)($_POST['min_experience'] ?? 0);
    $licensesOther   = trim($_POST['licenses_other'] ?? '');
    $truckOther      = trim($_POST['truck_types_other'] ?? '');
    $requirements    = trim($_POST['requirements'] ?? '');

    // Arrays
    $workCountries   = getPostArray('work_countries');
    $jobCategories   = getPostArray('job_categories');
    $truckTypes      = getPostArray('truck_types');
    $licenses        = getPostArray('licenses');

    // Validare simplă
    if ($companyName === '')   $errors[] = 'Numele companiei este obligatoriu.';
    if ($contactPerson === '') $errors[] = 'Persoana de contact este obligatorie.';
    if ($email === '')         $errors[] = 'Emailul este obligatoriu.';
    if ($phone === '')         $errors[] = 'Telefonul este obligatoriu.';
    if ($minExperience < 0)    $minExperience = 0;

    if (empty($errors)) {
        try {
            $pdo->beginTransaction();

            // Insert în companies
            $sql = "
                INSERT INTO companies
                    (company_name, contact_person, email, phone, company_notes,
                     min_experience, licenses_other, truck_types_other, requirements)
                VALUES
                    (:company_name, :contact_person, :email, :phone, :company_notes,
                     :min_experience, :licenses_other, :truck_types_other, :requirements)
            ";

            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':company_name'      => $companyName,
                ':contact_person'    => $contactPerson,
                ':email'             => $email,
                ':phone'             => $phone,
                ':company_notes'     => $companyNotes,
                ':min_experience'    => $minExperience,
                ':licenses_other'    => $licensesOther,
                ':truck_types_other' => $truckOther,
                ':requirements'      => $requirements,
            ]);

            $companyId = (int)$pdo->lastInsertId();

            // ȚĂRI
            if (!empty($workCountries)) {
                $stmtCountry = $pdo->prepare("
                    INSERT INTO company_work_countries (company_id, country_code)
                    VALUES (:company_id, :country_code)
                ");
                foreach ($workCountries as $code) {
                    $stmtCountry->execute([
                        ':company_id'   => $companyId,
                        ':country_code' => $code,
                    ]);
                }
            }

            // CATEGORII JOB
            if (!empty($jobCategories)) {
                $stmtJob = $pdo->prepare("
                    INSERT INTO company_job_categories (company_id, job_category_code)
                    VALUES (:company_id, :job_category_code)
                ");
                foreach ($jobCategories as $code) {
                    $stmtJob->execute([
                        ':company_id'        => $companyId,
                        ':job_category_code' => $code,
                    ]);
                }
            }

            // TIPURI CAMION
            if (!empty($truckTypes)) {
                $stmtTruck = $pdo->prepare("
                    INSERT INTO company_truck_types (company_id, truck_type_code)
                    VALUES (:company_id, :truck_type_code)
                ");
                foreach ($truckTypes as $code) {
                    $stmtTruck->execute([
                        ':company_id'      => $companyId,
                        ':truck_type_code' => $code,
                    ]);
                }
            }

            // PERMISE / CALIFICĂRI
            if (!empty($licenses)) {
                $stmtLic = $pdo->prepare("
                    INSERT INTO company_licenses (company_id, license_code)
                    VALUES (:company_id, :license_code)
                ");
                foreach ($licenses as $code) {
                    $stmtLic->execute([
                        ':company_id'   => $companyId,
                        ':license_code' => $code,
                    ]);
                }
            }

            $pdo->commit();

            $successMessage = 'Cererea companiei a fost trimisă cu succes. Te voi contacta în curând.';

            // opțional: golești câmpurile (aici doar resetăm $_POST)
            $_POST = [];

        } catch (Exception $e) {
            $pdo->rollBack();
            $errors[] = 'A apărut o eroare la salvarea datelor. Încearcă din nou.';
            // poți loga eroarea: error_log($e->getMessage());
        }
    }
}
?>

<?php
require_once 'config.php';
?>
<?php include 'head.php'; ?>
<body class="bg-slate-950 text-white">
<?php include 'header.php'; ?>


<!-- MAIN – TOT CONȚINUTUL PAGINII -->
<main class="relative w-full pt-28 pb-20">

    <div class="max-w-6xl mx-auto px-4 w-full">

        <!-- TITLU -->
        <h1 class="text-center text-4xl md:text-5xl font-extrabold mb-4 bg-gradient-to-r from-emerald-400 to-cyan-400 text-transparent bg-clip-text drop-shadow-xl">
            Căutați șoferi TIR? Suntem aici să ajutăm.
        </h1>

        <p class="text-center text-slate-400 max-w-2xl mx-auto mb-16 text-base">
            TruckJobs.md oferă servicii de intermediere și promovare pentru companii de transport.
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
        
        

        <form method="POST"
            class="bg-slate-900/70 border border-slate-800 rounded-2xl p-8 grid gap-8 text-sm">

            <!-- TITLU FORMULAR -->
            <div class="space-y-1">
                <h2 class="text-lg font-semibold text-white">Detalii companie & cerințe pentru șoferi</h2>
                <p class="text-xs text-slate-400">
                    Completează formularul cu cerințele tale. Datele vor fi folosite pentru potrivirea cu șoferii disponibili.
                </p>
            </div>

            <!-- DATE COMPANIE -->
            <div class="space-y-4">
                <h3 class="text-sm font-semibold text-emerald-400">Date companie</h3>

                <div>
                    <label class="block mb-1">Nume companie *</label>
                    <input type="text" name="company_name" required
                        class="w-full px-3 py-2 rounded-lg bg-slate-950 border border-slate-700 text-slate-100
                                focus:outline-none focus:border-emerald-400">
                </div>

                <div class="grid md:grid-cols-2 gap-4">
                    <div>
                        <label class="block mb-1">Persoană de contact *</label>
                        <input type="text" name="contact_person" required
                            class="w-full px-3 py-2 rounded-lg bg-slate-950 border border-slate-700 text-slate-100
                                    focus:outline-none focus:border-emerald-400">
                    </div>
                    <div>
                        <label class="block mb-1">Email *</label>
                        <input type="email" name="email" required
                            class="w-full px-3 py-2 rounded-lg bg-slate-950 border border-slate-700 text-slate-100
                                    focus:outline-none focus:border-emerald-400">
                    </div>
                </div>

                <div class="grid md:grid-cols-2 gap-4">
                    <div>
                        <label class="block mb-1">Telefon *</label>
                        <input type="text" name="phone" required
                            class="w-full px-3 py-2 rounded-lg bg-slate-950 border border-slate-700 text-slate-100
                                    focus:outline-none focus:border-emerald-400">
                    </div>
                    <div>
                        <label class="block mb-1">Observații (opțional)</label>
                        <input type="text" name="company_notes"
                            placeholder="Ex: program de lucru, persoană HR, etc."
                            class="w-full px-3 py-2 rounded-lg bg-slate-950 border border-slate-700 text-slate-100
                                    focus:outline-none focus:border-emerald-400">
                    </div>
                </div>
            </div>

            <!-- ZONE / ȚĂRI -->
            <div class="space-y-3">
                <h3 class="text-sm font-semibold text-emerald-400">Zone / țări în care va lucra șoferul *</h3>
                <p class="text-xs text-slate-400">
                    Bifează toate zonele / țările principale unde se vor efectua cursele.
                </p>

                <div class="grid sm:grid-cols-2 md:grid-cols-3 gap-2 text-sm">
                    <label class="inline-flex items-center gap-2">
                        <input type="checkbox" name="work_countries[]" value="MD"
                            class="rounded border-slate-700 bg-slate-950">
                        <span>Republica Moldova</span>
                    </label>

                    <label class="inline-flex items-center gap-2">
                        <input type="checkbox" name="work_countries[]" value="RO"
                            class="rounded border-slate-700 bg-slate-950">
                        <span>România</span>
                    </label>

                    <label class="inline-flex items-center gap-2">
                        <input type="checkbox" name="work_countries[]" value="EU"
                            class="rounded border-slate-700 bg-slate-950">
                        <span>Europa (mai multe țări UE)</span>
                    </label>

                    <label class="inline-flex items-center gap-2">
                        <input type="checkbox" name="work_countries[]" value="DE"
                            class="rounded border-slate-700 bg-slate-950">
                        <span>Germania</span>
                    </label>

                    <label class="inline-flex items-center gap-2">
                        <input type="checkbox" name="work_countries[]" value="FR"
                            class="rounded border-slate-700 bg-slate-950">
                        <span>Franța</span>
                    </label>

                    <label class="inline-flex items-center gap-2">
                        <input type="checkbox" name="work_countries[]" value="IT"
                            class="rounded border-slate-700 bg-slate-950">
                        <span>Italia</span>
                    </label>

                    <label class="inline-flex items-center gap-2">
                        <input type="checkbox" name="work_countries[]" value="ES"
                            class="rounded border-slate-700 bg-slate-950">
                        <span>Spania</span>
                    </label>

                    <label class="inline-flex items-center gap-2">
                        <input type="checkbox" name="work_countries[]" value="UK"
                            class="rounded border-slate-700 bg-slate-950">
                        <span>Marea Britanie</span>
                    </label>

                    <label class="inline-flex items-center gap-2">
                        <input type="checkbox" name="work_countries[]" value="SCANDI"
                            class="rounded border-slate-700 bg-slate-950">
                        <span>Scandinavia (DK/SE/NO)</span>
                    </label>

                    <label class="inline-flex items-center gap-2 sm:col-span-2 md:col-span-3">
                        <input type="checkbox" name="work_countries[]" value="NON_EU"
                            class="rounded border-slate-700 bg-slate-950">
                        <span>Țări extra-UE / UK / alte zone</span>
                    </label>
                </div>
            </div>

            <!-- TIP TRASEU / TIP JOB -->
            <div class="space-y-3">
                <h3 class="text-sm font-semibold text-emerald-400">Tip traseu / tip job *</h3>
                <p class="text-xs text-slate-400">
                    Bifează tipul de activitate pe care îl oferă compania.
                </p>

                <div class="grid sm:grid-cols-2 md:grid-cols-3 gap-2 text-sm">
                    <label class="inline-flex items-center gap-2">
                        <input type="checkbox" name="job_categories[]" value="international_eu"
                            class="rounded border-slate-700 bg-slate-950">
                        <span>Transport internațional (UE)</span>
                    </label>

                    <label class="inline-flex items-center gap-2">
                        <input type="checkbox" name="job_categories[]" value="international_non_eu"
                            class="rounded border-slate-700 bg-slate-950">
                        <span>Internațional extra-UE / UK</span>
                    </label>

                    <label class="inline-flex items-center gap-2">
                        <input type="checkbox" name="job_categories[]" value="national"
                            class="rounded border-slate-700 bg-slate-950">
                        <span>Transport național</span>
                    </label>

                    <label class="inline-flex items-center gap-2">
                        <input type="checkbox" name="job_categories[]" value="regional"
                            class="rounded border-slate-700 bg-slate-950">
                        <span>Regional (2–3 țări / zonă)</span>
                    </label>

                    <label class="inline-flex items-center gap-2">
                        <input type="checkbox" name="job_categories[]" value="local_distribution"
                            class="rounded border-slate-700 bg-slate-950">
                        <span>Distribuție locală / urbană</span>
                    </label>

                    <label class="inline-flex items-center gap-2">
                        <input type="checkbox" name="job_categories[]" value="shuttle"
                            class="rounded border-slate-700 bg-slate-950">
                        <span>Shuttle / tur-retur fix</span>
                    </label>

                    <label class="inline-flex items-center gap-2">
                        <input type="checkbox" name="job_categories[]" value="team_driving"
                            class="rounded border-slate-700 bg-slate-950">
                        <span>Echipaj (2 șoferi)</span>
                    </label>

                    <label class="inline-flex items-center gap-2 sm:col-span-2 md:col-span-3">
                        <input type="checkbox" name="job_categories[]" value="other"
                            class="rounded border-slate-700 bg-slate-950">
                        <span>Alt tip (se detaliază la cerințe)</span>
                    </label>
                </div>
            </div>

            <!-- TIPURI CAMIOANE / FLOTA -->
            <div class="space-y-3">
                <h3 class="text-sm font-semibold text-emerald-400">Tipuri camioane / flotă *</h3>
                <p class="text-xs text-slate-400">
                    Bifează tipurile principale de camioane / semiremorci folosite.
                </p>

                <div class="grid sm:grid-cols-2 md:grid-cols-3 gap-2 text-sm">
                    <label class="inline-flex items-center gap-2">
                        <input type="checkbox" name="truck_types[]" value="dry_van"
                            class="rounded border-slate-700 bg-slate-950">
                        <span>Prelată / box (dry van)</span>
                    </label>

                    <label class="inline-flex items-center gap-2">
                        <input type="checkbox" name="truck_types[]" value="reefer"
                            class="rounded border-slate-700 bg-slate-950">
                        <span>Frigorific (reefer)</span>
                    </label>

                    <label class="inline-flex items-center gap-2">
                        <input type="checkbox" name="truck_types[]" value="flatbed"
                            class="rounded border-slate-700 bg-slate-950">
                        <span>Platformă / flatbed</span>
                    </label>

                    <label class="inline-flex items-center gap-2">
                        <input type="checkbox" name="truck_types[]" value="tautliner"
                            class="rounded border-slate-700 bg-slate-950">
                        <span>Tautliner / curtain side</span>
                    </label>

                    <label class="inline-flex items-center gap-2">
                        <input type="checkbox" name="truck_types[]" value="container"
                            class="rounded border-slate-700 bg-slate-950">
                        <span>Container</span>
                    </label>

                    <label class="inline-flex items-center gap-2">
                        <input type="checkbox" name="truck_types[]" value="tanker"
                            class="rounded border-slate-700 bg-slate-950">
                        <span>Cisternă (lichide / gaze)</span>
                    </label>

                    <label class="inline-flex items-center gap-2">
                        <input type="checkbox" name="truck_types[]" value="bulk"
                            class="rounded border-slate-700 bg-slate-950">
                        <span>Siloz / vrac (cereale, pulberi)</span>
                    </label>

                    <label class="inline-flex items-center gap-2">
                        <input type="checkbox" name="truck_types[]" value="dump"
                            class="rounded border-slate-700 bg-slate-950">
                        <span>Benă / basculantă</span>
                    </label>

                    <label class="inline-flex items-center gap-2">
                        <input type="checkbox" name="truck_types[]" value="auto_carrier"
                            class="rounded border-slate-700 bg-slate-950">
                        <span>Autotransportor (transport auto)</span>
                    </label>

                    <label class="inline-flex items-center gap-2">
                        <input type="checkbox" name="truck_types[]" value="box_truck"
                            class="rounded border-slate-700 bg-slate-950">
                        <span>Camion distribuție (7.5t / 12t)</span>
                    </label>

                    <label class="flex items-center gap-3 sm:col-span-2 md:col-span-3">
                    <!-- Checkbox -->
                        <input type="checkbox" name="truck_types[]" value="other"
                            class="rounded border-slate-700 bg-slate-950">

                        <!-- Câmp text pentru specificare -->
                        <input type="text" name="truck_types_other"
                            placeholder="Alt tip camion (se specifică aici)"
                            class="flex-1 px-3 py-2 rounded-lg bg-slate-950 border border-slate-700 text-slate-100
                                    focus:outline-none focus:border-emerald-400">
                    </label>
                </div>
            </div>

            <!-- EXPERIENȚĂ + PERMIS / CALIFICĂRI -->
           <div class="space-y-4">
                <h3 class="text-sm font-semibold text-emerald-400">Experiență & calificări</h3>

                <div class="grid md:grid-cols-2 gap-4">
                    <!-- EXPERIENȚĂ MINIMĂ -->
                    <div>
                        <label class="block mb-1">Experiență minimă necesară (ani) *</label>

                        <div class="relative inline-flex w-full items-center border border-slate-700 rounded-lg bg-slate-950">

                            <!-- Buton minus -->
                            <button type="button"
                                    onclick="changeExp(-1)"
                                    class="px-4 py-2 text-slate-200 hover:bg-slate-800 border-r border-slate-700 rounded-l-lg">
                                −
                            </button>

                            <!-- INPUT -->
                            <input
                                type="number"
                                id="min_experience"
                                name="min_experience"
                                min="0"
                                step="1"
                                required
                                class="w-full px-3 py-2 text-center bg-transparent text-slate-100 focus:outline-none"
                                placeholder="0"
                            >

                            <!-- Buton plus -->
                            <button type="button"
                                    onclick="changeExp(1)"
                                    class="px-4 py-2 text-slate-200 hover:bg-slate-800 border-l border-slate-700 rounded-r-lg">
                                +
                            </button>

                        </div>
                    </div>


                    <!-- PERMIS & CALIFICĂRI (CHECKBOX-URI) -->
                    <div>
                        <label class="block mb-2">Permis & calificări (bifează tot ce este necesar)</label>

                        <div class="grid sm:grid-cols-2 gap-2 text-sm">
                            <!-- Categorii permis camion -->
                            <label class="inline-flex items-center gap-2">
                                <input type="checkbox" name="licenses[]" value="C"
                                    class="rounded border-slate-700 bg-slate-950">
                                <span>C</span>
                            </label>

                            <label class="inline-flex items-center gap-2">
                                <input type="checkbox" name="licenses[]" value="CE"
                                    class="rounded border-slate-700 bg-slate-950">
                                <span>C+E (TIR / ansamblu)</span>
                            </label>

                            <label class="inline-flex items-center gap-2">
                                <input type="checkbox" name="licenses[]" value="C1"
                                    class="rounded border-slate-700 bg-slate-950">
                                <span>C1 (3.5–7.5 t)</span>
                            </label>

                            <label class="inline-flex items-center gap-2">
                                <input type="checkbox" name="licenses[]" value="C1E"
                                    class="rounded border-slate-700 bg-slate-950">
                                <span>C1E</span>
                            </label>

                            <!-- Atestate & card tahograf -->
                            <label class="inline-flex items-center gap-2">
                                <input type="checkbox" name="licenses[]" value="atestat_marfuri_generale"
                                    class="rounded border-slate-700 bg-slate-950">
                                <span>Atestat marfuri generale</span>
                            </label>

                            <label class="inline-flex items-center gap-2">
                                <input type="checkbox" name="licenses[]" value="atestat_perisabile"
                                    class="rounded border-slate-700 bg-slate-950">
                                <span>Atestat perisabile (frigo)</span>
                            </label>

                            <label class="inline-flex items-center gap-2">
                                <input type="checkbox" name="licenses[]" value="atestat_agabaritic"
                                    class="rounded border-slate-700 bg-slate-950">
                                <span>Atestat agabaritic / special</span>
                            </label>

                            <label class="inline-flex items-center gap-2">
                                <input type="checkbox" name="licenses[]" value="card_tahograf"
                                    class="rounded border-slate-700 bg-slate-950">
                                <span>Card tahograf</span>
                            </label>

                            <!-- ADR -->
                            <label class="inline-flex items-center gap-2">
                                <input type="checkbox" name="licenses[]" value="ADR"
                                    class="rounded border-slate-700 bg-slate-950">
                                <span>ADR (general)</span>
                            </label>

                            <label class="inline-flex items-center gap-2">
                                <input type="checkbox" name="licenses[]" value="ADR_cisterne"
                                    class="rounded border-slate-700 bg-slate-950">
                                <span>ADR – cisterne</span>
                            </label>

                            <!-- Extra / alte calificări -->
                            <label class="inline-flex items-center gap-2 sm:col-span-2">
                                <input type="checkbox" name="licenses[]" value="other"
                                    class="rounded border-slate-700 bg-slate-950">
                                <span>Alte calificări (detaliate mai jos)</span>
                            </label>
                        </div>

                        <!-- Text liber pentru detalii suplimentare -->
                        <input type="text" name="licenses_other"
                            placeholder="Ex: transport animale vii, utilaje, etc."
                            class="mt-2 w-full px-3 py-2 rounded-lg bg-slate-950 border border-slate-700 text-slate-100
                                    focus:outline-none focus:border-emerald-400">
                    </div>
                </div>
            </div>

            <!-- CERINȚE DETALIATE -->
            <div class="space-y-2">
                <h3 class="text-sm font-semibold text-emerald-400">Cerințe detaliate pentru șoferi</h3>
                <textarea name="requirements" rows="4"
                        class="w-full px-3 py-2 rounded-lg bg-slate-950 border border-slate-700 text-slate-100
                                focus:outline-none focus:border-emerald-400"
                        placeholder="Ex: min. 2 ani exp., C+E, ADR, engleză nivel mediu, program 3/1, se oferă diurnă, cazare, etc."></textarea>
            </div>

            <!-- BUTON TRIMITERE -->
            <div class="pt-2">
                <button type="submit"
                        class="w-full md:w-auto mt-2 inline-flex items-center justify-center px-8 py-2.5
                            rounded-full bg-emerald-500 text-slate-950 font-semibold
                            hover:bg-emerald-400 transition">
                    Trimite cererea
                </button>
            </div>

        </form>

         <?php if (!empty($successMessage)): ?>
            <div class="mt-6 p-4 rounded-xl bg-emerald-500/10 border border-emerald-500 text-emerald-300 text-sm">
                <?= htmlspecialchars($successMessage) ?>
            </div>
        <?php endif; ?>

        <?php if (!empty($errors)): ?>
            <div class="mt-4 p-4 rounded-xl bg-red-500/10 border border-red-600 text-red-300 text-sm space-y-1">
                <?php foreach ($errors as $err): ?>
                    <div><?= htmlspecialchars($err) ?></div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>


    </div>
</main>

<style>
input[type=number]::-webkit-inner-spin-button,
input[type=number]::-webkit-outer-spin-button {
    -webkit-appearance: none;
    margin: 0;
}
input[type=number] {
    -moz-appearance: textfield; /* Firefox */
}
</style>

<script>
function changeExp(delta) {
    const input = document.getElementById('min_experience');
    let current = parseInt(input.value) || 0;

    current += delta;
    if (current < 0) current = 0;

    input.value = current;
}
</script>


<?php include 'footer.php'; ?>
</body>
