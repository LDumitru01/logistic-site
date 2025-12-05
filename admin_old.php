<?php
require_once 'config.php';
session_start();

$is_logged_in = isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login_admin'])) {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {
        $error = 'Completează numele de utilizator și parola.';
    } else {
        $stmt = $pdo->prepare("SELECT id, username, password_hash FROM admin_users WHERE username = ?");
        $stmt->execute([$username]);
        $admin = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($admin && password_verify($password, $admin['password_hash'])) {
            $_SESSION['admin_logged_in'] = true;
            $_SESSION['admin_id'] = $admin['id'];
            $_SESSION['admin_username'] = $admin['username'];

            header('Location: admin_matching.php');
            exit;
        } else {
            $error = 'Nume utilizator sau parolă incorectă';
        }
    }
}

if (isset($_GET['logout'])) {
    session_destroy();
    header('Location: admin_matching.php');
    exit;
}

/* 🔽🔽🔽 AICI VINE BLOCUL DE GESTIONARE ADMINI 🔽🔽🔽 */

if ($is_logged_in && $_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['admin_users_action'])) {
    $action = $_POST['admin_users_action'];

    if ($action === 'create') {
        $newUsername = trim($_POST['new_username'] ?? '');
        $newPassword = $_POST['new_password'] ?? '';

        if ($newUsername !== '' && $newPassword !== '') {
            $hash = password_hash($newPassword, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO admin_users (username, password_hash) VALUES (?, ?)");
            try {
                $stmt->execute([$newUsername, $hash]);
                $admin_users_message = 'Admin nou creat.';
            } catch (PDOException $e) {
                $admin_users_error = 'Nu am putut crea adminul (posibil nume deja folosit).';
            }
        } else {
            $admin_users_error = 'Completează numele și parola pentru noul admin.';
        }
    }

    if ($action === 'update') {
        $id = (int)($_POST['id'] ?? 0);
        $username = trim($_POST['username'] ?? '');
        $newPassword = $_POST['new_password'] ?? '';

        if ($id > 0 && $username !== '') {
            if ($newPassword !== '') {
                $hash = password_hash($newPassword, PASSWORD_DEFAULT);
                $stmt = $pdo->prepare("UPDATE admin_users SET username = ?, password_hash = ? WHERE id = ?");
                $stmt->execute([$username, $hash, $id]);
                $admin_users_message = 'Admin actualizat (nume + parolă).';
            } else {
                $stmt = $pdo->prepare("UPDATE admin_users SET username = ? WHERE id = ?");
                $stmt->execute([$username, $id]);
                $admin_users_message = 'Admin actualizat (nume).';
            }

            if (isset($_SESSION['admin_id']) && $_SESSION['admin_id'] == $id) {
                $_SESSION['admin_username'] = $username;
            }
        } else {
            $admin_users_error = 'Date invalide pentru actualizare.';
        }
    }

    if ($action === 'delete') {
        $id = (int)($_POST['id'] ?? 0);

        if ($id > 0) {
            if (isset($_SESSION['admin_id']) && $_SESSION['admin_id'] == $id) {
                $admin_users_error = 'Nu poți șterge contul cu care ești logat.';
            } else {
                $stmt = $pdo->prepare("DELETE FROM admin_users WHERE id = ?");
                $stmt->execute([$id]);
                $admin_users_message = 'Admin șters.';
            }
        } else {
            $admin_users_error = 'ID invalid pentru ștergere.';
        }
    }
}

// lista adminilor pentru tab-ul "Admini"
$adminUsers = [];
if ($is_logged_in) {
    $adminUsers = $pdo->query("SELECT id, username, created_at FROM admin_users ORDER BY id ASC")
                      ->fetchAll(PDO::FETCH_ASSOC);
}

/* 🔼🔼🔼 PÂNĂ AICI BLOCUL DE GESTIONARE ADMINI 🔼🔼🔼 */

// Create matches table if not exists
$createTableSQL = "
CREATE TABLE IF NOT EXISTS matches (
    id INT AUTO_INCREMENT PRIMARY KEY,
    company_id INT NOT NULL,
    driver_id INT NOT NULL,
    score INT DEFAULT 0,
    status ENUM('pending', 'accepted', 'rejected') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (company_id) REFERENCES companies(id) ON DELETE CASCADE,
    FOREIGN KEY (driver_id) REFERENCES drivers(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
";
try {
    $pdo->exec($createTableSQL);
} catch (PDOException $e) {
    // table may already exist, ignore
}

// Fetch data
$companies = $pdo->query("SELECT id, company_name, contact_person, email, phone, company_notes AS location, truck_types_other AS truck_types, requirements, created_at FROM companies ORDER BY created_at DESC")->fetchAll();
$drivers = $pdo->query("SELECT id, full_name, email, phone, home_location AS location, driver_experience AS experience_years, licenses_other AS license_categories, about AS preferences, created_at FROM drivers ORDER BY created_at DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="ro" class="scroll-smooth">
<?php include 'head.php'; ?>
<body class="bg-slate-950 text-white">
    <!-- Admin Top Bar -->

<main class="relative w-full pt-28 pb-20">
    <div class="max-w-7xl mx-auto px-4 w-full">
        <?php if (!$is_logged_in): ?>
            <!-- Login form -->
            <div class="max-w-md mx-auto bg-slate-900/70 border border-slate-800 rounded-2xl p-10">
                <h1 class="text-3xl font-bold mb-6 text-center bg-gradient-to-r from-emerald-400 to-cyan-400 text-transparent bg-clip-text">
                    Admin Login
                </h1>
                <?php if (isset($error)): ?>
                    <div class="mb-4 p-3 bg-red-900/50 border border-red-700 rounded-lg text-red-300">
                        <?= htmlspecialchars($error) ?>
                    </div>
                <?php endif; ?>
                <form method="POST" class="space-y-6">
                    <input type="hidden" name="login_admin" value="1">

                    <div>
                        <label class="block mb-2">Nume utilizator</label>
                        <input type="text" name="username" required
                            class="w-full px-4 py-3 rounded-lg bg-slate-950 border border-slate-700 focus:outline-none focus:border-emerald-400">
                    </div>

                    <div>
                        <label class="block mb-2">Parolă</label>
                        <input type="password" name="password" required
                            class="w-full px-4 py-3 rounded-lg bg-slate-950 border border-slate-700 focus:outline-none focus:border-emerald-400">
                    </div>

                    <button type="submit"
                            class="w-full py-3 rounded-full bg-emerald-500 text-slate-950 font-semibold hover:bg-emerald-400 transition">
                        Autentificare
                    </button>
                </form>
            </div>
        <?php else: ?>
            
            <!-- Admin Dashboard -->
            <div class="flex flex-col md:flex-row md:justify-between md:items-center gap-4 mb-10">
                <h1 class="text-4xl md:text-5xl font-extrabold bg-gradient-to-r from-emerald-400 to-cyan-400 text-transparent bg-clip-text">
                    Panou Admin
                </h1>

                <div class="flex flex-col md:flex-row md:items-center md:justify-end gap-3 w-full md:w-auto">
                    <!-- Buton Înapoi la site -->
                    <a href="/logistic-site"
                    class="w-full md:w-auto text-center px-4 py-2 rounded-full
                            bg-indigo-500 hover:bg-indigo-400 text-white text-sm md:text-base font-medium">
                        ⬅ Înapoi la site
                    </a>

                    <!-- Logout -->
                    <a href="?logout=1"
                    class="w-full md:w-auto text-center px-4 py-2 rounded-full
                            bg-red-600 hover:bg-red-700 text-white text-sm md:text-base font-semibold">
                        Logout
                    </a>
                </div>
            </div>

            <!-- Tabs -->
            <div class="border-b border-slate-800 mb-8">
                <nav class="flex space-x-8">
                    <a href="#companies" class="tab-link active py-3 px-1 border-b-2 border-emerald-400 text-emerald-400 font-semibold">
                        Cereri Companii
                    </a>
                    <a href="#drivers" class="tab-link py-3 px-1 text-slate-400 hover:text-white">
                        Cereri Șoferi
                    </a>
                    <a href="#matching" class="tab-link py-3 px-1 text-slate-400 hover:text-white">
                        Potrivire
                    </a>
                    <a href="#matches" class="tab-link py-3 px-1 text-slate-400 hover:text-white">
                        Potriviri Salvate
                    </a>
                    <a href="#admin-users" class="tab-link py-3 px-1 text-slate-400 hover:text-white">
                        Admini
                    </a>
                </nav>
            </div>

            <!-- Content -->
            <div id="companies" class="tab-content">
                <h2 class="text-2xl font-bold mb-6">Toate cererile companiilor</h2>
                <?php if (count($companies) > 0): ?>
                <div class="overflow-x-auto rounded-xl border border-slate-800">
                    <table class="min-w-full divide-y divide-slate-800">
                        <thead class="bg-slate-900/80">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-slate-300 uppercase">ID</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-slate-300 uppercase">Nume Companie</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-slate-300 uppercase">Persoană Contact</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-slate-300 uppercase">Email</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-slate-300 uppercase">Telefon</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-slate-300 uppercase">Locație</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-slate-300 uppercase">Tipuri Camioane</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-slate-300 uppercase">Cerințe</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-slate-300 uppercase">Data</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-800">
                            <?php foreach ($companies as $company): ?>
                            <tr class="hover:bg-slate-900/60">
                                <td class="px-6 py-4 whitespace-nowrap text-sm"><?= htmlspecialchars($company['id']) ?></td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium"><?= htmlspecialchars($company['company_name']) ?></td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm"><?= htmlspecialchars($company['contact_person']) ?></td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm"><?= htmlspecialchars($company['email']) ?></td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm"><?= htmlspecialchars($company['phone']) ?></td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm"><?= htmlspecialchars($company['location']) ?></td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm"><?= htmlspecialchars($company['truck_types']) ?></td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm max-w-xs truncate"><?= htmlspecialchars($company['requirements']) ?></td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm"><?= $company['created_at'] ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <?php else: ?>
                    <p class="text-slate-400">Nu există cereri de la companii.</p>
                <?php endif; ?>
            </div>

            <div id="drivers" class="tab-content hidden">
                <h2 class="text-2xl font-bold mb-6">Toate aplicațiile șoferilor</h2>
                <?php if (count($drivers) > 0): ?>
                <div class="overflow-x-auto rounded-xl border border-slate-800">
                    <table class="min-w-full divide-y divide-slate-800">
                        <thead class="bg-slate-900/80">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-slate-300 uppercase">ID</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-slate-300 uppercase">Nume</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-slate-300 uppercase">Email</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-slate-300 uppercase">Telefon</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-slate-300 uppercase">Locație</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-slate-300 uppercase">Experiență (ani)</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-slate-300 uppercase">Categorii Permis</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-slate-300 uppercase">Preferințe</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-slate-300 uppercase">Data</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-800">
                            <?php foreach ($drivers as $driver): ?>
                            <tr class="hover:bg-slate-900/60">
                                <td class="px-6 py-4 whitespace-nowrap text-sm"><?= htmlspecialchars($driver['id']) ?></td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium"><?= htmlspecialchars($driver['full_name']) ?></td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm"><?= htmlspecialchars($driver['email']) ?></td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm"><?= htmlspecialchars($driver['phone']) ?></td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm"><?= htmlspecialchars($driver['location']) ?></td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm"><?= htmlspecialchars($driver['experience_years']) ?></td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm"><?= htmlspecialchars($driver['license_categories']) ?></td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm max-w-xs truncate"><?= htmlspecialchars($driver['preferences']) ?></td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm"><?= $driver['created_at'] ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <?php else: ?>
                    <p class="text-slate-400">Nu există aplicații de la șoferi.</p>
                <?php endif; ?>
            </div>

            <div id="matching" class="tab-content hidden">
                <h2 class="text-2xl font-bold mb-6">Potrivire Șoferi - Companii</h2>
                <p class="text-slate-400 mb-8">Selectează o companie pentru a vedea șoferii potriviți, de la cel mai mult la cel mai puțin.</p>
                <div class="grid md:grid-cols-3 gap-8">
                    <!-- Left column: company list -->
                    <div class="bg-slate-900/60 border border-slate-800 rounded-2xl p-6">
                        <h3 class="text-xl font-semibold mb-4">Lista companiilor</h3>
                        <div class="space-y-4">
                            <label class="block mb-2">Alege o companie:</label>
                            <select id="companySelect" class="w-full px-4 py-2 rounded-lg bg-slate-950 border border-slate-700">
                                <option value="">-- Selectează compania --</option>
                                <?php foreach ($companies as $c): ?>
                                    <option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['company_name']) ?> (<?= $c['location'] ?>)</option>
                                <?php endforeach; ?>
                            </select>
                            <button id="loadMatchesBtn" onclick="loadCompanyMatches()" class="w-full py-3 rounded-full bg-cyan-500 text-slate-950 font-semibold hover:bg-cyan-400">
                                Încarcă potrivirile
                            </button>
                        </div>
                        <div class="mt-6">
                            <h4 class="font-semibold mb-2">Detalii companie selectată:</h4>
                            <div id="companyDetails" class="text-slate-300 text-sm">
                                Selectează o companie pentru a vedea detaliile.
                            </div>
                        </div>
                    </div>

                    <!-- Right column: driver matches -->
                    <div class="md:col-span-2 bg-slate-900/60 border border-slate-800 rounded-2xl p-6">
                        <h3 class="text-xl font-semibold mb-4">Șoferi potriviți</h3>
                        <p class="text-slate-400 mb-4">Lista este ordonată după scorul de potrivire (de la cel mai mare la cel mai mic).</p>
                        <div id="matchesContainer">
                            <p class="text-slate-500">Selectează o companie și apasă "Încarcă potrivirile".</p>
                        </div>
                        <div class="overflow-x-auto rounded-xl border border-slate-800 mt-6">
                            <table class="min-w-full divide-y divide-slate-800">
                                <thead class="bg-slate-900/80">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-semibold text-slate-300 uppercase">Nume</th>
                                        <th class="px-6 py-3 text-left text-xs font-semibold text-slate-300 uppercase">Locație</th>
                                        <th class="px-6 py-3 text-left text-xs font-semibold text-slate-300 uppercase">Experiență (ani)</th>
                                        <th class="px-6 py-3 text-left text-xs font-semibold text-slate-300 uppercase">Categorii Permis</th>
                                        <th class="px-6 py-3 text-left text-xs font-semibold text-slate-300 uppercase">Scor</th>
                                        <th class="px-6 py-3 text-left text-xs font-semibold text-slate-300 uppercase">Acțiuni</th>
                                    </tr>
                                </thead>
                                <tbody id="driverMatchesTableBody">
                                    <!-- loaded via AJAX -->
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <div id="matches" class="tab-content hidden">
                <h2 class="text-2xl font-bold mb-6">Potriviri Salvate</h2>
                <p class="text-slate-400 mb-8">Lista potrivirilor salvate. Poți modifica statusul (acceptat/respins).</p>
                <div class="overflow-x-auto rounded-xl border border-slate-800">
                    <table class="min-w-full divide-y divide-slate-800">
                        <thead class="bg-slate-900/80">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-slate-300 uppercase">ID</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-slate-300 uppercase">Companie</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-slate-300 uppercase">Șofer</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-slate-300 uppercase">Scor</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-slate-300 uppercase">Status</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-slate-300 uppercase">Data</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-slate-300 uppercase">Acțiuni</th>
                            </tr>
                        </thead>
                        <tbody id="matchesTableBody">
                            <!-- loaded via AJAX -->
                        </tbody>
                    </table>
                </div>
                <div class="mt-4 text-center">
                    <button onclick="loadMatches()" class="px-4 py-2 rounded-full bg-emerald-500 text-white hover:bg-emerald-600">Reîncarcă</button>
                </div>
            </div>
            <div id="admin-users" class="tab-content hidden">
                <h2 class="text-2xl font-bold mb-4">Administratori</h2>
                <p class="text-slate-400 mb-4">Aici poți adăuga, edita sau șterge utilizatorii admin.</p>

                <?php if (!empty($admin_users_message)): ?>
                    <div class="mb-4 p-3 bg-emerald-900/40 border border-emerald-600 rounded-lg text-emerald-300">
                        <?= htmlspecialchars($admin_users_message) ?>
                    </div>
                <?php endif; ?>

                <?php if (!empty($admin_users_error)): ?>
                    <div class="mb-4 p-3 bg-red-900/40 border border-red-600 rounded-lg text-red-300">
                        <?= htmlspecialchars($admin_users_error) ?>
                    </div>
                <?php endif; ?>

                <!-- Formular: adăugare admin nou -->
                <div class="mb-8 bg-slate-900/60 border border-slate-800 rounded-2xl p-6">
                    <h3 class="text-xl font-semibold mb-4">Adaugă admin nou</h3>
                    <form method="POST" class="grid md:grid-cols-3 gap-4 items-end">
                        <input type="hidden" name="admin_users_action" value="create">

                        <div>
                            <label class="block mb-1 text-sm text-slate-300">Nume utilizator</label>
                            <input type="text" name="new_username" required
                                class="w-full px-4 py-2 rounded-lg bg-slate-950 border border-slate-700 focus:outline-none focus:border-emerald-400">
                        </div>

                        <div>
                            <label class="block mb-1 text-sm text-slate-300">Parolă</label>
                            <input type="password" name="new_password" required
                                class="w-full px-4 py-2 rounded-lg bg-slate-950 border border-slate-700 focus:outline-none focus:border-emerald-400">
                        </div>

                        <div>
                            <button type="submit"
                                    class="w-full py-2 rounded-full bg-emerald-500 text-slate-950 font-semibold hover:bg-emerald-400">
                                Adaugă
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Lista adminilor existenți -->
                <div class="overflow-x-auto rounded-xl border border-slate-800">
                    <table class="min-w-full divide-y divide-slate-800">
                        <thead class="bg-slate-900/80">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-slate-300 uppercase">ID</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-slate-300 uppercase">Nume utilizator</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-slate-300 uppercase">Creat la</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-slate-300 uppercase">Acțiuni</th>
                        </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-800">
                        <?php if (count($adminUsers) === 0): ?>
                            <tr>
                                <td colspan="4" class="px-6 py-4 text-center text-slate-400">
                                    Nu există administratori definiți.
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($adminUsers as $admin): ?>
                                <tr class="hover:bg-slate-900/60">
                                    <td class="px-6 py-4 whitespace-nowrap text-sm"><?= $admin['id'] ?></td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                        <form method="POST" class="flex gap-2 items-center">
                                            <input type="hidden" name="admin_users_action" value="update">
                                            <input type="hidden" name="id" value="<?= $admin['id'] ?>">

                                            <input type="text" name="username"
                                                value="<?= htmlspecialchars($admin['username']) ?>"
                                                class="px-3 py-1 rounded-lg bg-slate-950 border border-slate-700 text-sm">

                                            <input type="password" name="new_password"
                                                placeholder="Parolă nouă (opțional)"
                                                class="px-3 py-1 rounded-lg bg-slate-950 border border-slate-700 text-sm">

                                            <button type="submit"
                                                    class="px-3 py-1 rounded-full bg-cyan-500 text-slate-950 text-xs font-semibold hover:bg-cyan-400">
                                                Salvează
                                            </button>
                                        </form>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm">
                                        <?= htmlspecialchars($admin['created_at']) ?>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm">
                                        <form method="POST" onsubmit="return confirm('Sigur vrei să ștergi acest admin?');" class="inline-block">
                                            <input type="hidden" name="admin_users_action" value="delete">
                                            <input type="hidden" name="id" value="<?= $admin['id'] ?>">
                                            <button type="submit"
                                                    class="px-3 py-1 rounded-full bg-red-600 text-white text-xs font-semibold hover:bg-red-700">
                                                Șterge
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

        <?php endif; ?>
    </div>
</main>


<script>
    // Tab switching
    document.querySelectorAll('.tab-link').forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            const target = this.getAttribute('href').substring(1);
            document.querySelectorAll('.tab-content').forEach(content => {
                content.classList.add('hidden');
            });
            document.querySelectorAll('.tab-link').forEach(tab => {
                tab.classList.remove('active', 'border-b-2', 'border-emerald-400', 'text-emerald-400');
                tab.classList.add('text-slate-400');
            });
            this.classList.add('active', 'border-b-2', 'border-emerald-400', 'text-emerald-400');
            this.classList.remove('text-slate-400');
            document.getElementById(target).classList.remove('hidden');
        });
    });

    let lastMatchData = null;

    // Calculate match (dummy algorithm)
    function calculateMatch() {
        const companySelect = document.querySelector('select[name="company_id"]');
        const driverSelect = document.querySelector('select[name="driver_id"]');
        const companyId = companySelect.value;
        const driverId = driverSelect.value;

        // For now, just a random score
        const score = Math.floor(Math.random() * 100);

        lastMatchData = {
            company_id: companyId,
            driver_id: driverId,
            score: score
        };

        document.getElementById('matchScore').innerHTML = `<strong>Scor potrivire: ${score}/100</strong>`;
        document.getElementById('matchDetails').innerHTML = 'Aceasta este o estimare bazată pe locație, experiență și cerințe.';

        const resultBox = document.getElementById('matchResult');
        const saveBtn = document.getElementById('saveMatchBtn');

        resultBox.classList.remove('hidden');
        saveBtn.classList.remove('hidden');
    }

    // Salvează potrivirea curentă
    function saveMatch() {
        if (!lastMatchData) {
            alert('Calculează mai întâi scorul de potrivire.');
            return;
        }

        const params = new URLSearchParams();
        params.append('company_id', lastMatchData.company_id);
        params.append('driver_id', lastMatchData.driver_id);
        params.append('score', lastMatchData.score);

        fetch('admin_ajax.php?action=save_match', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded'
            },
            body: params.toString()
        })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('Potrivire salvată cu succes.');
                    loadMatches();
                } else {
                    alert(data.message || 'A apărut o eroare la salvare.');
                }
            })
            .catch(err => {
                console.error(err);
                alert('Eroare de rețea la salvarea potrivirii.');
            });
    }

    // Load suggestions
    function loadSuggestions() {
        fetch('admin_ajax.php?action=suggestions')
            .then(response => response.json())
            .then(data => {
                const container = document.getElementById('suggestions');
                if (!data || data.length === 0) {
                    container.innerHTML = '<p class="text-slate-500">Nicio sugestie disponibilă.</p>';
                    return;
                }
                let html = '<div class="space-y-4">';
                data.forEach(pair => {
                    html += `
                        <div class="p-4 bg-slate-800/50 rounded-xl">
                            <div class="flex justify-between items-center">
                                <div>
                                    <strong>${pair.company_name}</strong> ↔ <strong>${pair.driver_name}</strong>
                                </div>
                                <span class="px-3 py-1 rounded-full bg-emerald-500/20 text-emerald-300">${pair.score}%</span>
                            </div>
                            <p class="text-sm text-slate-400 mt-2">${pair.reason || ''}</p>
                        </div>
                    `;
                });
                html += '</div>';
                container.innerHTML = html;
            })
            .catch(err => {
                console.error(err);
                document.getElementById('suggestions').innerHTML = '<p class="text-red-400">Eroare la încărcare.</p>';
            });
    }

    // Load matches for selected company
    function loadCompanyMatches() {
        const companySelect = document.getElementById('companySelect');
        const companyId = companySelect.value;
        if (!companyId) {
            alert('Selectează o companie mai întâi.');
            return;
        }

        // Update company details
        const selectedOption = companySelect.options[companySelect.selectedIndex];
        const companyName = selectedOption.text;
        const companyDetails = document.getElementById('companyDetails');
        companyDetails.innerHTML = `<strong>${companyName}</strong><br>Se încarcă potrivirile...`;

        fetch(`admin_ajax.php?action=company_matches&company_id=${companyId}`)
            .then(response => response.json())
            .then(data => {
                if (!data.success || !data.matches || data.matches.length === 0) {
                    document.getElementById('driverMatchesTableBody').innerHTML = `
                        <tr>
                            <td colspan="6" class="px-6 py-4 text-center text-slate-400">
                                Nu s-au găsit șoferi potriviți pentru această companie.
                            </td>
                        </tr>
                    `;
                    companyDetails.innerHTML = `<strong>${companyName}</strong><br>Nicio potrivire găsită.`;
                    return;
                }

                const matches = data.matches;
                let html = '';
                matches.forEach(driver => {
                    html += `
                        <tr class="hover:bg-slate-900/60">
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">${driver.full_name}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm">${driver.location}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm">${driver.experience_years}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm">${driver.license_categories}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm">
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold
                                    ${driver.score >= 80 ? 'bg-emerald-500/20 text-emerald-300' :
                                      driver.score >= 60 ? 'bg-cyan-500/20 text-cyan-300' :
                                      driver.score >= 40 ? 'bg-yellow-500/20 text-yellow-300' :
                                      'bg-red-500/20 text-red-300'}">
                                    ${driver.score}%
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm space-x-2">
                                <button type="button"
                                    class="px-3 py-1 rounded-full bg-emerald-500 text-slate-950 text-xs font-semibold hover:bg-emerald-400"
                                    onclick="sendDriver(${driver.id}, ${companyId}, ${driver.score})">
                                    Trimite
                                </button>
                            </td>
                        </tr>
                    `;
                });
                document.getElementById('driverMatchesTableBody').innerHTML = html;
                companyDetails.innerHTML = `<strong>${companyName}</strong><br>${matches.length} șoferi potriviți găsiți.`;
            })
            .catch(err => {
                console.error(err);
                document.getElementById('driverMatchesTableBody').innerHTML = `
                    <tr>
                        <td colspan="6" class="px-6 py-4 text-center text-red-400">
                            Eroare la încărcarea potrivirilor.
                        </td>
                    </tr>
                `;
                companyDetails.innerHTML = `<strong>${companyName}</strong><br>Eroare de rețea.`;
            });
    }

    // Send driver to company (save match with status accepted)
    function sendDriver(driverId, companyId, score = 0) {
        if (!confirm(`Sigur vrei să trimiți acest șofer către companie?`)) {
            return;
        }

        const params = new URLSearchParams();
        params.append('company_id', companyId);
        params.append('driver_id', driverId);
        params.append('score', score);
        params.append('status', 'accepted');

        fetch('admin_ajax.php?action=save_match', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded'
            },
            body: params.toString()
        })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('Șoferul a fost trimis cu succes către companie.');
                    loadMatches(); // refresh saved matches list
                } else {
                    alert(data.message || 'A apărut o eroare la trimitere.');
                }
            })
            .catch(err => {
                console.error(err);
                alert('Eroare de rețea la trimitere.');
            });
    }

    // Load saved matches
    function loadMatches() {
        fetch('admin_ajax.php?action=matches')
            .then(response => response.json())
            .then(data => {
                const tbody = document.getElementById('matchesTableBody');
                tbody.innerHTML = '';

                if (!data || data.length === 0) {
                    tbody.innerHTML = `
                        <tr>
                            <td colspan="7" class="px-6 py-4 text-center text-slate-400">
                                Nicio potrivire salvată.
                            </td>
                        </tr>
                    `;
                    return;
                }

                data.forEach(match => {
                    const tr = document.createElement('tr');
                    tr.className = 'hover:bg-slate-900/60';

                    tr.innerHTML = `
                        <td class="px-6 py-4 whitespace-nowrap text-sm">${match.id}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">${match.company_name}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">${match.driver_name}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm">${match.score}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm">
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold
                                ${match.status === 'accepted' ? 'bg-emerald-500/20 text-emerald-300' :
                                  match.status === 'rejected' ? 'bg-red-500/20 text-red-300' :
                                  'bg-slate-500/20 text-slate-300'}">
                                ${match.status}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm">${match.created_at}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm space-x-2">
                            <button type="button"
                                class="px-3 py-1 rounded-full bg-emerald-500 text-slate-950 text-xs font-semibold hover:bg-emerald-400"
                                onclick="updateMatchStatus(${match.id}, 'accepted')">
                                Acceptă
                            </button>
                            <button type="button"
                                class="px-3 py-1 rounded-full bg-red-600 text-white text-xs font-semibold hover:bg-red-700"
                                onclick="updateMatchStatus(${match.id}, 'rejected')">
                                Respinge
                            </button>
                        </td>
                    `;
                    tbody.appendChild(tr);
                });
            })
            .catch(err => {
                console.error(err);
                const tbody = document.getElementById('matchesTableBody');
                tbody.innerHTML = `
                    <tr>
                        <td colspan="7" class="px-6 py-4 text-center text-red-400">
                            Eroare la încărcarea potrivirilor.
                        </td>
                    </tr>
                `;
            });
    }

    // Update match status
    function updateMatchStatus(matchId, newStatus) {
        const params = new URLSearchParams();
        params.append('id', matchId);
        params.append('status', newStatus);

        fetch('admin_ajax.php?action=update_status', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded'
            },
            body: params.toString()
        })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    loadMatches();
                } else {
                    alert(data.message || 'Nu s-a putut actualiza statusul.');
                }
            })
            .catch(err => {
                console.error(err);
                alert('Eroare de rețea la actualizarea statusului.');
            });
    }

    // On page load
    document.addEventListener('DOMContentLoaded', function () {
        <?php if ($is_logged_in): ?>
        loadMatches();
        <?php endif; ?>
    });
</script>

</body>
</html>
