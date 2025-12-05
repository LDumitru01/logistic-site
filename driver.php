<?php
// driver.php

// DEBUG (poți scoate în producție)
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once __DIR__ . '/config.php';

$successMessage = '';
$errors = [];

// helper pentru checkbox-uri
function getPostArray(string $key): array {
    if (!isset($_POST[$key]) || !is_array($_POST[$key])) {
        return [];
    }
    return array_values(
        array_unique(
            array_filter($_POST[$key], fn($v) => $v !== '' && $v !== null)
        )
    );
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // 1. Date din formular
    $fullName      = trim($_POST['full_name'] ?? '');
    $email         = trim($_POST['email'] ?? '');
    $phone         = trim($_POST['phone'] ?? '');
    $homeLocation  = trim($_POST['home_location'] ?? '');
    $availableFrom = $_POST['available_from'] ?? null;
    $languages     = trim($_POST['languages'] ?? '');

    $driverExp     = (int)($_POST['driver_experience'] ?? 0);
    $licensesOther = trim($_POST['licenses_other'] ?? '');
    $truckOther    = trim($_POST['truck_types_other'] ?? '');
    $about         = trim($_POST['about'] ?? '');

    $workCountries = getPostArray('work_countries');
    $jobCategories = getPostArray('job_categories');
    $truckTypes    = getPostArray('truck_types');
    $licenses      = getPostArray('licenses');

    // 2. Validare simplă
    if ($fullName === '')     $errors[] = 'Numele este obligatoriu.';
    if ($email === '')        $errors[] = 'Email este obligatoriu.';
    if ($phone === '')        $errors[] = 'Telefon este obligatoriu.';
    if ($homeLocation === '') $errors[] = 'Țara / orașul de reședință este obligatoriu.';
    if ($driverExp < 0)       $driverExp = 0;

    if (empty($errors)) {
        try {
            $pdo->beginTransaction();

            // 3. INSERT în drivers
            $sql = "
                INSERT INTO drivers
                    (full_name, email, phone, home_location,
                     available_from, languages, driver_experience,
                     licenses_other, truck_types_other, about)
                VALUES
                    (:full_name, :email, :phone, :home_location,
                     :available_from, :languages, :driver_experience,
                     :licenses_other, :truck_types_other, :about)
            ";

            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':full_name'         => $fullName,
                ':email'             => $email,
                ':phone'             => $phone,
                ':home_location'     => $homeLocation,
                ':available_from'    => $availableFrom ?: null,
                ':languages'         => $languages,
                ':driver_experience' => $driverExp,
                ':licenses_other'    => $licensesOther,
                ':truck_types_other' => $truckOther,
                ':about'             => $about,
            ]);

            $driverId = (int)$pdo->lastInsertId();

            // 4. Pivot: țări
            if (!empty($workCountries)) {
                $stmtCountry = $pdo->prepare("
                    INSERT INTO driver_work_countries (driver_id, country_code)
                    VALUES (:driver_id, :country_code)
                ");
                foreach ($workCountries as $code) {
                    $stmtCountry->execute([
                        ':driver_id'    => $driverId,
                        ':country_code' => $code,
                    ]);
                }
            }

            // Pivot: job categories
            if (!empty($jobCategories)) {
                $stmtJob = $pdo->prepare("
                    INSERT INTO driver_job_categories (driver_id, job_category_code)
                    VALUES (:driver_id, :job_category_code)
                ");
                foreach ($jobCategories as $code) {
                    $stmtJob->execute([
                        ':driver_id'         => $driverId,
                        ':job_category_code' => $code,
                    ]);
                }
            }

            // Pivot: truck types
            if (!empty($truckTypes)) {
                $stmtTruck = $pdo->prepare("
                    INSERT INTO driver_truck_types (driver_id, truck_type_code)
                    VALUES (:driver_id, :truck_type_code)
                ");
                foreach ($truckTypes as $code) {
                    $stmtTruck->execute([
                        ':driver_id'       => $driverId,
                        ':truck_type_code' => $code,
                    ]);
                }
            }

            // Pivot: licenses
            if (!empty($licenses)) {
                $stmtLic = $pdo->prepare("
                    INSERT INTO driver_licenses (driver_id, license_code)
                    VALUES (:driver_id, :license_code)
                ");
                foreach ($licenses as $code) {
                    $stmtLic->execute([
                        ':driver_id'    => $driverId,
                        ':license_code' => $code,
                    ]);
                }
            }

            $pdo->commit();
            $successMessage = 'Aplicația ta a fost trimisă cu succes!';
            $_POST = []; // goli formularul

        } catch (Exception $e) {
            $pdo->rollBack();
            $errors[] = 'A apărut o eroare la salvarea aplicației. Încearcă din nou.';
            // poți loga $e->getMessage() în fișier
        }
    }
}
?>

<?php include 'head.php'; ?>
<body class="bg-slate-950 text-white">
<?php include 'header.php'; ?>

<main class="relative w-full pt-28 pb-20">
    <div class="max-w-6xl mx-auto px-4 w-full">


        <!-- TITLU PAGINĂ -->
        <h1 class="text-center text-4xl md:text-5xl font-extrabold mb-4 bg-gradient-to-r from-emerald-400 to-cyan-400 text-transparent bg-clip-text drop-shadow-xl">
            Colaborări TruckJobs.md
        </h1>

        <p class="text-center text-slate-400 max-w-2xl mx-auto mb-16 text-base">
            Dacă activezi în domeniul transporturilor, logisticii sau serviciilor conexe, putem colabora.
        </p>

        <!-- CARDURI INFO -->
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

        <!-- CARDURI MICI -->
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
            <div class="w-24 h-1 mx-auto mb-6 bg-gradient-to-r from-emerald-400 to-cyan-400 rounded-full shadow-lg shadow-emerald-400/30"></div>
            <p class="text-slate-300 text-base max-w-2xl mx-auto leading-relaxed">
                Completează formularul cu datele tale. Informațiile tale rămân confidențiale
                și vor fi folosite pentru a te potrivi cu cele mai bune oportunități din domeniul transportului.
            </p>
        </div>

        <!-- FORMULARUL -->
        <form method="POST"
              class="bg-slate-900/70 border border-slate-800 rounded-2xl p-8 grid gap-8 text-sm">

            <!-- TITLU FORMULAR -->
            <div class="space-y-1">
                <h2 class="text-lg font-semibold text-white">Aplică ca șofer de camion</h2>
                <p class="text-xs text-slate-400">
                    Completează datele tale și preferințele de lucru. Informațiile vor fi folosite pentru potrivirea cu ofertele de la companii.
                </p>
            </div>

            <!-- DATE PERSONALE -->
            <div class="space-y-4">
                <h3 class="text-sm font-semibold text-emerald-400">Date personale</h3>

                <div class="grid md:grid-cols-2 gap-4">
                    <div>
                        <label class="block mb-1">Nume și prenume *</label>
                        <input type="text" name="full_name" required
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
                        <label class="block mb-1">Țară / oraș de reședință *</label>
                        <input type="text" name="home_location" required
                               placeholder="Ex: Chișinău, Republica Moldova"
                               class="w-full px-3 py-2 rounded-lg bg-slate-950 border border-slate-700 text-slate-100
                                      focus:outline-none focus:border-emerald-400">
                    </div>
                </div>

                <div class="grid md:grid-cols-2 gap-4">
                    <div>
                        <label class="block mb-1">Data disponibilității</label>
                        <input type="date" name="available_from"
                               class="w-full px-3 py-2 rounded-lg bg-slate-950 border border-slate-700 text-slate-100
                                      focus:outline-none focus:border-emerald-400">
                    </div>
                    <div>
                        <label class="block mb-1">Limbi vorbite</label>
                        <input type="text" name="languages"
                               placeholder="Ex: română, rusă, engleză..."
                               class="w-full px-3 py-2 rounded-lg bg-slate-950 border border-slate-700 text-slate-100
                                      focus:outline-none focus:border-emerald-400">
                    </div>
                </div>
            </div>

            <!-- ZONE / ȚĂRI -->
            <div class="space-y-3">
                <h3 class="text-sm font-semibold text-emerald-400">Zone / țări în care poți lucra *</h3>
                <p class="text-xs text-slate-400">
                    Bifează toate zonele / țările unde ești dispus să faci curse.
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
                <h3 class="text-sm font-semibold text-emerald-400">Tip traseu / tip job preferat *</h3>
                <p class="text-xs text-slate-400">
                    Bifează tipurile de curse pentru care ești interesat.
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
                        <span>Alt tip (detaliază mai jos la „Despre tine”)</span>
                    </label>
                </div>
            </div>

            <!-- TIPURI CAMIOANE -->
            <div class="space-y-3">
                <h3 class="text-sm font-semibold text-emerald-400">Tipuri camioane / semiremorci conduse *</h3>
                <p class="text-xs text-slate-400">
                    Bifează tipurile pentru care ai experiență reală de condus.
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
                        <input type="checkbox" name="truck_types[]" value="other"
                               class="rounded border-slate-700 bg-slate-950">
                        <input type="text" name="truck_types_other"
                               placeholder="Alt tip camion (se specifică aici)"
                               class="flex-1 px-3 py-2 rounded-lg bg-slate-950 border border-slate-700 text-slate-100
                                      focus:outline-none focus:border-emerald-400">
                    </label>
                </div>
            </div>

            <!-- EXPERIENȚĂ & CALIFICĂRI -->
            <div class="space-y-4">
                <h3 class="text-sm font-semibold text-emerald-400">Experiență & calificări</h3>

                <div class="grid md:grid-cols-2 gap-4">
                    <!-- EXPERIENTA -->
                    <div>
                        <label class="block mb-1">Experiență totală ca șofer profesionist (ani) *</label>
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

                    <!-- PERMISURI -->
                    <div>
                        <label class="block mb-2">Permis & calificări (bifează tot ce deții) *</label>

                        <div class="grid sm:grid-cols-2 gap-2 text-sm">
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

                            <label class="inline-flex items-center gap-2 sm:col-span-2">
                                <input type="checkbox" name="licenses[]" value="other"
                                       class="rounded border-slate-700 bg-slate-950">
                                <span>Alte calificări (detaliază mai jos)</span>
                            </label>
                        </div>

                        <input type="text" name="licenses_other"
                               placeholder="Ex: transport animale vii, utilaje, escortă, etc."
                               class="mt-2 w-full px-3 py-2 rounded-lg bg-slate-950 border border-slate-700 text-slate-100
                                      focus:outline-none focus:border-emerald-400">
                    </div>
                </div>
            </div>

            <!-- DESPRE TINE -->
            <div class="space-y-2">
                <h3 class="text-sm font-semibold text-emerald-400">Despre tine / detalii suplimentare</h3>
                <textarea name="about" rows="4"
                          class="w-full px-3 py-2 rounded-lg bg-slate-950 border border-slate-700 text-slate-100
                                 focus:outline-none focus:border-emerald-400"
                          placeholder="Ex: tip program dorit (3/1, 6/2), tip curse preferate, experiență suplimentară, așteptări salariale, etc."></textarea>
            </div>

            <!-- BUTON -->
            <div class="pt-2">
                <button type="submit"
                        class="w-full md:w-auto mt-2 inline-flex items-center justify-center px-8 py-2.5
                               rounded-full bg-emerald-500 text-slate-950 font-semibold
                               hover:bg-emerald-400 transition">
                    Trimite aplicația
                </button>
            </div>

        </form>

        <!-- MESAJ SUCCES / ERORI -->
        <?php if (!empty($successMessage)): ?>
            <div class="mt-4 p-4 rounded-lg bg-emerald-900/60 border border-emerald-500 text-emerald-100 text-sm">
                <?= htmlspecialchars($successMessage) ?>
            </div>
        <?php endif; ?>

        <?php if (!empty($errors)): ?>
            <div class="mt-4 p-4 rounded-lg bg-red-900/60 border border-red-500 text-red-100 text-sm">
                <p class="font-semibold">Au apărut câteva probleme:</p>
                <ul class="list-disc list-inside">
                    <?php foreach ($errors as $err): ?>
                        <li><?= htmlspecialchars($err) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

    </div>
</main>

<?php include 'footer.php'; ?>

<style>
input[type=number]::-webkit-inner-spin-button,
input[type=number]::-webkit-outer-spin-button {
    -webkit-appearance: none;
    margin: 0;
}
input[type=number] {
    -moz-appearance: textfield;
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
</body>
