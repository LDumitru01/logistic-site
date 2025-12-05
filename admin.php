
<?php
session_start();
require_once 'config.php';
require_once 'admin_matching_functions.php';

// Handle logout
if (isset($_GET['logout'])) {
    session_destroy();
    header('Location: admin.php');
    exit;
}

// Check if admin is logged in
$is_logged_in = isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true;

// Handle login POST
$login_error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login_admin'])) {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {
        $login_error = 'Completează numele de utilizator și parola.';
    } else {
        $stmt = $pdo->prepare("SELECT id, username, password_hash FROM admin_users WHERE username = ?");
        $stmt->execute([$username]);
        $admin = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($admin && password_verify($password, $admin['password_hash'])) {
            $_SESSION['admin_logged_in'] = true;
            $_SESSION['admin_id'] = $admin['id'];
            $_SESSION['admin_username'] = $admin['username'];
            $is_logged_in = true;
            // Redirect to self to avoid POST resubmission
            header('Location: admin.php');
            exit;
        } else {
            $login_error = 'Nume utilizator sau parolă incorectă';
        }
    }
}

// If not logged in, show login form and stop execution
if (!$is_logged_in) {
    ?>
<!DOCTYPE html>
<html lang="ro">
<head>
    <?php include 'head.php'; ?>
    <style>
        .login-container {
            max-width: 28rem;
            margin: 0 auto;
            padding-top: 6rem;
        }
        .login-card {
            background: linear-gradient(145deg, #0f172a, #1e293b);
            border: 1px solid #334155;
            border-radius: 1.5rem;
            padding: 2.5rem;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
        }
        .login-title {
            font-size: 2.25rem;
            font-weight: 800;
            background: linear-gradient(to right, #10b981, #3b82f6);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 0.5rem;
        }
        .login-subtitle {
            color: #94a3b8;
            margin-bottom: 2rem;
        }
        .login-input {
            width: 100%;
            padding: 0.875rem 1rem;
            background-color: #0f172a;
            border: 1px solid #475569;
            border-radius: 0.75rem;
            color: #10b981 !important;
            -webkit-text-fill-color: #10b981;
            font-size: 1rem;
            transition: border-color 0.2s;
        }
        .login-input:focus {
            outline: none;
            border-color: #10b981;
        }
        .login-input::placeholder {
            color: #94a3b8;
        }
        .login-btn {
            width: 100%;
            padding: 0.875rem;
            background: linear-gradient(to right, #10b981, #3b82f6);
            color: white;
            font-weight: 600;
            border-radius: 0.75rem;
            border: none;
            cursor: pointer;
            transition: opacity 0.2s;
        }
        .login-btn:hover {
            opacity: 0.9;
        }
        .error-box {
            background-color: rgba(239, 68, 68, 0.1);
            border: 1px solid #ef4444;
            color: #fca5a5;
            padding: 1rem;
            border-radius: 0.75rem;
            margin-bottom: 1.5rem;
        }
    </style>
</head>
<body class="bg-slate-950 text-white">
    <?php include 'header.php'; ?>
    <main class="login-container">
        <div class="login-card">
            <h1 class="login-title">Admin Login</h1>
            <p class="login-subtitle">Introdu credențialele pentru a accesa panoul de administrare.</p>
            <?php if ($login_error): ?>
                <div class="error-box"><?= htmlspecialchars($login_error) ?></div>
            <?php endif; ?>
            <form method="POST">
                <input type="hidden" name="login_admin" value="1">
                <div class="space-y-4">
                    <div>
                        <label class="block mb-2 text-sm font-medium text-slate-300">Nume utilizator</label>
                        <input type="text" name="username" required class="login-input" placeholder="Username">
                    </div>
                    <div>
                        <label class="block mb-2 text-sm font-medium text-slate-300">Parolă</label>
                        <input type="password" name="password" required class="login-input" placeholder="password">
                    </div>
                    <button type="submit" class="login-btn">Autentificare</button>
                </div>
            </form>
        </div>
    </main>
</body>
</html>
    <?php
    exit; // Stop further execution
}

// --- User is logged in from here ---

// Admin users management (same as in admin.php)
$admin_users_message = '';
$admin_users_error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['admin_users_action'])) {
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

// Fetch admin users list
$adminUsers = [];
$adminUsers = $pdo->query("SELECT id, username, created_at FROM admin_users ORDER BY id ASC")
                  ->fetchAll(PDO::FETCH_ASSOC);

// Ensure table exists (optional)
ensureMatchingTable();

// Get all companies for the left sidebar
$companies = getAllCompanies();
?>
<!DOCTYPE html>
<html lang="ro">
<head>
    <?php include 'head.php'; ?>
    <style>
        .company-item {
            transition: background-color 0.2s;
        }
        .company-item:hover {
            background-color: #1e293b;
        }
        .company-item.active {
            background-color: #0f766e;
            color: white;
        }
        .driver-card {
            border-left: 4px solid;
            cursor: pointer;
            transition: transform 0.2s, box-shadow 0.2s;
        }
        .driver-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.3);
        }
        .driver-card.match-high {
            border-left-color: #10b981;
        }
        .driver-card.match-medium {
            border-left-color: #f59e0b;
        }
        .driver-card.match-low {
            border-left-color: #ef4444;
        }
        .status-badge {
            display: inline-block;
            padding: 0.25rem 0.75rem;
            border-radius: 9999px;
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
        }
        .status-new { background-color: #6b7280; color: white; }
        .status-contacted { background-color: #3b82f6; color: white; }
        .status-interview_planned { background-color: #8b5cf6; color: white; }
        .status-accepted { background-color: #10b981; color: white; }
        .status-rejected { background-color: #ef4444; color: white; }

        /* Modal */
        .modal-overlay {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: rgba(0, 0, 0, 0.8);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 9999;
            padding: 1rem;
        }
        .modal-content {
            background: linear-gradient(145deg, #0f172a, #1e293b);
            border: 1px solid #334155;
            border-radius: 1.5rem;
            max-width: 800px;
            width: 100%;
            max-height: 90vh;
            overflow-y: auto;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
        }
        .modal-header {
            padding: 1.5rem 2rem;
            border-bottom: 1px solid #334155;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .modal-body {
            padding: 2rem;
        }
        .modal-footer {
            padding: 1.5rem 2rem;
            border-top: 1px solid #334155;
            display: flex;
            justify-content: flex-end;
            gap: 1rem;
        }
        .contact-actions {
            display: flex;
            gap: 0.75rem;
            flex-wrap: wrap;
        }
        .contact-btn {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.75rem 1.5rem;
            border-radius: 0.75rem;
            font-weight: 600;
            transition: all 0.2s;
        }
        .contact-btn.call {
            background-color: #10b981;
            color: white;
        }
        .contact-btn.call:hover {
            background-color: #0da271;
        }
        .contact-btn.email {
            background-color: #3b82f6;
            color: white;
        }
        .contact-btn.email:hover {
            background-color: #2563eb;
        }
        .contact-btn.sms {
            background-color: #8b5cf6;
            color: white;
        }
        .contact-btn.sms:hover {
            background-color: #7c3aed;
        }
        .contact-btn.whatsapp {
            background-color: #22c55e;
            color: white;
        }
        .contact-btn.whatsapp:hover {
            background-color: #16a34a;
        }
        .send-btn {
            background-color: #8b5cf6;
            color: white;
            border: none;
            border-radius: 0.5rem;
            padding: 0.5rem 1rem;
            font-size: 0.875rem;
            font-weight: 600;
            cursor: pointer;
            transition: background-color 0.2s;
            display: inline-flex;
            align-items: center;
            gap: 0.25rem;
        }
        .send-btn:hover {
            background-color: #7c3aed;
        }
        .detail-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            margin-top: 1.5rem;
        }
        .detail-item {
            background-color: #1e293b;
            border-radius: 0.75rem;
            padding: 1.25rem;
        }
        .detail-label {
            font-size: 0.875rem;
            color: #94a3b8;
            margin-bottom: 0.5rem;
        }
        .detail-value {
            font-size: 1rem;
            color: #f1f5f9;
        }
        .capabilities-list {
            display: flex;
            flex-wrap: wrap;
            gap: 0.5rem;
            margin-top: 0.5rem;
        }
        .capability-tag {
            background-color: #334155;
            color: #cbd5e1;
            padding: 0.25rem 0.75rem;
            border-radius: 9999px;
            font-size: 0.75rem;
        }
        /* Tabs */
        .tab-button {
            transition: all 0.2s;
        }
        .tab-content {
            display: block;
        }
        .tab-content.hidden {
            display: none;
        }
        /* Table */
        table {
            border-collapse: separate;
            border-spacing: 0;
        }
        th {
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }
        td, th {
            border-bottom: 1px solid #334155;
        }
        tr:hover td {
            background-color: #1e293b;
        }
    </style>
</head>
<body class="bg-slate-950 text-white">
    <?php include 'header.php'; ?>

    <main class="pt-28 pb-20 px-4 max-w-7xl mx-auto">
        <!-- Admin navigation buttons -->
        <div class="flex flex-wrap gap-4 mb-6 justify-end">
            <button onclick="switchTab('admin')" class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg font-semibold transition cursor-pointer">
                <svg class="w-5 h-5 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                Gestiune Admini
            </button>
            <a href="index.php" class="px-4 py-2 bg-slate-700 hover:bg-slate-600 text-white rounded-lg font-semibold transition">
                <svg class="w-5 h-5 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                </svg>
                Înapoi la site
            </a>
            <a href="admin.php?logout=1" class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white rounded-lg font-semibold transition">
                <svg class="w-5 h-5 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                </svg>
                Logout
            </a>
        </div>

        <div class="mb-10">
            <h1 class="text-4xl md:text-5xl font-extrabold bg-gradient-to-r from-emerald-400 to-cyan-400 text-transparent bg-clip-text">
                Admin – Potrivire Companii & Șoferi
            </h1>
            <p class="text-slate-400 mt-2">
                Selectează o companie pentru a vedea șoferii potriviți, ordonați după scor. Click pe un șofer pentru detalii și contact.
            </p>
        </div>

        <!-- Tabs -->
        <div class="mb-8 border-b border-slate-800">
            <div class="flex space-x-8">
                <button id="tab-matching" class="tab-button py-3 px-1 text-lg font-semibold border-b-2 border-emerald-500 text-emerald-300" onclick="switchTab('matching')">
                    Potrivire companii
                </button>
                <button id="tab-drivers" class="tab-button py-3 px-1 text-lg font-semibold border-b-2 border-transparent text-slate-400 hover:text-white" onclick="switchTab('drivers')">
                    Gestiune șoferi
                </button>
            </div>
        </div>

        <!-- Tab content: Matching -->
        <div id="tab-content-matching" class="tab-content">
            <div class="grid lg:grid-cols-4 gap-8">
                <!-- LEFT SIDEBAR: Lista companii -->
                <div class="lg:col-span-1 bg-slate-900/50 border border-slate-800 rounded-2xl p-6 h-fit">
                    <h2 class="text-xl font-semibold mb-4 text-emerald-300">Companii</h2>
                    <div class="space-y-2 max-h-[calc(100vh-300px)] overflow-y-auto">
                        <?php if (empty($companies)): ?>
                            <p class="text-slate-400 text-sm">Nicio companie înregistrată.</p>
                        <?php else: ?>
                            <?php foreach ($companies as $company): ?>
                                <button
                                    class="company-item w-full text-left p-3 rounded-lg border border-slate-800 hover:border-slate-600"
                                    data-company-id="<?= htmlspecialchars($company['id']) ?>"
                                    onclick="selectCompany(<?= htmlspecialchars($company['id']) ?>, '<?= htmlspecialchars(addslashes($company['company_name'])) ?>')">
                                    <div class="font-medium"><?= htmlspecialchars($company['company_name']) ?></div>
                                    <div class="text-sm text-slate-400"><?= htmlspecialchars($company['contact_person']) ?></div>
                                    <div class="text-xs text-slate-500">Experiență minimă: <?= htmlspecialchars($company['min_experience']) ?> ani</div>
                                </button>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- RIGHT PANEL: Detalii companie și lista șoferi -->
                <div class="lg:col-span-3">
                    <!-- Selected company info -->
                    <div id="selected-company-info" class="bg-slate-900/50 border border-slate-800 rounded-2xl p-6 mb-6 hidden">
                        <div class="flex justify-between items-start">
                            <div>
                                <h2 class="text-2xl font-bold" id="selected-company-name">Nume companie</h2>
                                <div class="text-slate-300 mt-2" id="selected-company-details">
                                    <!-- details will be filled via JS -->
                                </div>
                            </div>
                            <div class="text-right">
                                <div class="text-sm text-slate-400">Total șoferi potriviți: <span id="total-drivers" class="font-bold">0</span></div>
                                <div class="text-sm text-slate-400">Scor mediu: <span id="average-score" class="font-bold">0</span></div>
                            </div>
                        </div>
                    </div>

                    <!-- Loading indicator -->
                    <div id="loading" class="hidden text-center py-12">
                        <div class="inline-block animate-spin rounded-full h-12 w-12 border-t-2 border-b-2 border-emerald-500"></div>
                        <p class="mt-4 text-slate-400">Se încarcă potrivirile...</p>
                    </div>

                    <!-- Drivers list -->
                    <div id="drivers-container" class="space-y-6">
                        <div class="text-center py-12 text-slate-500">
                            Selectează o companie pentru a vedea șoferii potriviți.
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tab content: Drivers management -->
        <div id="tab-content-drivers" class="tab-content hidden">
            <div class="bg-slate-900/50 border border-slate-800 rounded-2xl p-6">
                <div class="flex justify-between items-center mb-6">
                    <h2 class="text-2xl font-bold text-emerald-300">Lista șoferi</h2>
                    <div class="flex items-center space-x-4">
                        <label class="text-slate-300">Filtrează după status:</label>
                        <select id="status-filter" class="bg-slate-800 border border-slate-700 rounded-lg px-4 py-2 text-sm" onchange="loadDriversWithStatus()">
                            <option value="">Toți</option>
                            <option value="new">Nou</option>
                            <option value="contacted">Contactat</option>
                            <option value="interview_planned">Interviu planificat</option>
                            <option value="accepted">Acceptat</option>
                            <option value="rejected">Respins</option>
                        </select>
                    </div>
                </div>

                <!-- Loading indicator -->
                <div id="drivers-loading" class="hidden text-center py-12">
                    <div class="inline-block animate-spin rounded-full h-12 w-12 border-t-2 border-b-2 border-emerald-500"></div>
                    <p class="mt-4 text-slate-400">Se încarcă șoferii...</p>
                </div>

                <!-- Drivers table -->
                <div id="drivers-table-container" class="overflow-x-auto">
                    <table class="w-full text-sm text-left text-slate-300">
                        <thead class="text-xs uppercase bg-slate-800/50">
                            <tr>
                                <th class="px-6 py-3">Nume</th>
                                <th class="px-6 py-3">Locație</th>
                                <th class="px-6 py-3">Experiență (ani)</th>
                                <th class="px-6 py-3">Disponibil din</th>
                                <th class="px-6 py-3">Status</th>
                                <th class="px-6 py-3">Capacități</th>
                                <th class="px-6 py-3">Acțiuni</th>
                            </tr>
                        </thead>
                        <tbody id="drivers-table-body">
                            <!-- Filled via JS -->
                        </tbody>
                    </table>
                </div>

                <div id="drivers-empty" class="text-center py-12 text-slate-500">
                    Nu există șoferi care să corespundă filtrului.
                </div>
            </div>
        </div>

        <!-- Tab content: Admin management -->
        <div id="tab-content-admin" class="tab-content hidden">
            <div class="bg-slate-900/50 border border-slate-800 rounded-2xl p-6">
                <h2 class="text-2xl font-bold text-emerald-300 mb-6">Gestiune Administratori</h2>
                <p class="text-slate-400 mb-6">Aici poți adăuga, edita sau șterge utilizatorii admin.</p>

                <?php if (!empty($admin_users_message)): ?>
                    <div class="mb-6 p-4 bg-emerald-900/40 border border-emerald-600 rounded-lg text-emerald-300">
                        <?= htmlspecialchars($admin_users_message) ?>
                    </div>
                <?php endif; ?>

                <?php if (!empty($admin_users_error)): ?>
                    <div class="mb-6 p-4 bg-red-900/40 border border-red-600 rounded-lg text-red-300">
                        <?= htmlspecialchars($admin_users_error) ?>
                    </div>
                <?php endif; ?>

                <!-- Formular: adăugare admin nou -->
                <div class="mb-10 bg-slate-900/60 border border-slate-800 rounded-2xl p-6">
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
        </div>
    </main>

    <!-- Modal pentru detalii șofer -->
    <div id="driver-modal" class="modal-overlay hidden">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="text-2xl font-bold" id="modal-driver-name">Nume șofer</h2>
                <button onclick="closeDriverModal()" class="text-slate-400 hover:text-white text-2xl">&times;</button>
            </div>
            <div class="modal-body">
                <div class="flex flex-col lg:flex-row gap-8">
                    <div class="lg:w-2/3">
                        <div class="detail-grid">
                            <div class="detail-item">
                                <div class="detail-label">Email</div>
                                <div class="detail-value" id="modal-email">-</div>
                            </div>
                            <div class="detail-item">
                                <div class="detail-label">Telefon</div>
                                <div class="detail-value" id="modal-phone">-</div>
                            </div>
                            <div class="detail-item">
                                <div class="detail-label">Locație</div>
                                <div class="detail-value" id="modal-location">-</div>
                            </div>
                            <div class="detail-item">
                                <div class="detail-label">Experiență (ani)</div>
                                <div class="detail-value" id="modal-experience">-</div>
                            </div>
                            <div class="detail-item">
                                <div class="detail-label">Disponibil din</div>
                                <div class="detail-value" id="modal-available">-</div>
                            </div>
                            <div class="detail-item">
                                <div class="detail-label">Limbi vorbite</div>
                                <div class="detail-value" id="modal-languages">-</div>
                            </div>
                        </div>
                        <div class="mt-8">
                            <h3 class="text-lg font-semibold mb-4">Despre șofer</h3>
                            <p class="text-slate-300" id="modal-about">-</p>
                        </div>
                    </div>
                    <div class="lg:w-1/3">
                        <div class="detail-item">
                            <div class="detail-label">Scor potrivire</div>
                            <div class="detail-value text-4xl font-bold text-emerald-400" id="modal-score">0</div>
                            <div id="modal-score-note" class="text-sm text-slate-400 mt-1"></div>
                        </div>
                        <div class="detail-item mt-6">
                            <div class="detail-label">Status</div>
                            <div class="detail-value">
                                <span id="modal-status-badge" class="status-badge status-new">Nou</span>
                            </div>
                            <div class="mt-4">
                                <label class="detail-label">Schimbă status</label>
                                <select id="modal-status-select" class="w-full bg-slate-800 border border-slate-700 rounded-lg px-3 py-2 text-sm">
                                    <option value="new">Nou</option>
                                   

                                    <option value="contacted">Contactat</option>
                                    <option value="interview_planned">Interviu planificat</option>
                                    <option value="accepted">Acceptat</option>
                                    <option value="rejected">Respins</option>
                                </select>
                            </div>
                        </div>
                        <div class="detail-item mt-6">
                            <div class="detail-label">Note</div>
                            <textarea id="modal-notes" class="w-full bg-slate-800 border border-slate-700 rounded-lg px-3 py-2 text-sm" rows="3" placeholder="Adaugă note..."></textarea>
                            <button onclick="saveNotes()" class="mt-2 w-full bg-slate-700 hover:bg-slate-600 text-white py-2 rounded-lg">Salvează note</button>
                        </div>
                    </div>
                </div>
                <div class="mt-8">
                    <h3 class="text-lg font-semibold mb-4">Capacități</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <div class="detail-label">Categorii job</div>
                            <div class="capabilities-list" id="modal-job-categories"></div>
                        </div>
                        <div>
                            <div class="detail-label">Permise</div>
                            <div class="capabilities-list" id="modal-licenses"></div>
                        </div>
                        <div>
                            <div class="detail-label">Tipuri camioane</div>
                            <div class="capabilities-list" id="modal-truck-types"></div>
                        </div>
                        <div>
                            <div class="detail-label">Țări de lucru</div>
                            <div class="capabilities-list" id="modal-countries"></div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <div class="contact-actions">
                    <button class="contact-btn call" onclick="contactDriver('call')">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                        Sună
                    </button>
                    <button class="contact-btn email" onclick="contactDriver('email')">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                        Trimite email
                    </button>
                    <button class="contact-btn sms" onclick="contactDriver('sms')">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                        Trimite SMS
                    </button>
                    <button class="contact-btn whatsapp" onclick="contactDriver('whatsapp')">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 11.5a8.38 8.38 0 01-.9 3.8 8.5 8.5 0 01-7.6 4.7 8.38 8.38 0 01-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 01-.9-3.8 8.5 8.5 0 014.7-7.6 8.38 8.38 0 013.8-.9h.5a8.48 8.48 0 018 8v.5z"/></svg>
                        WhatsApp
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
        let currentCompanyId = null;
        let currentDriverId = null;
        let currentCompanyEmail = null;

        function selectCompany(companyId, companyName) {
            currentCompanyId = companyId;
            // Highlight active company
            document.querySelectorAll('.company-item').forEach(el => el.classList.remove('active'));
            event.target.closest('.company-item').classList.add('active');

            // Show selected company info
            document.getElementById('selected-company-info').classList.remove('hidden');
            document.getElementById('selected-company-name').textContent = companyName;
            document.getElementById('selected-company-details').innerHTML = `
                <div class="text-sm">ID: ${companyId}</div>
            `;

            // Show loading
            document.getElementById('loading').classList.remove('hidden');
            document.getElementById('drivers-container').innerHTML = '';

            // Fetch matches
            fetch(`ajax/get_company_matches.php?company_id=${companyId}`)
                .then(response => response.json())
                .then(data => {
                    document.getElementById('loading').classList.add('hidden');
                    if (data.success) {
                        // Store company email
                        currentCompanyEmail = data.company?.email || null;
                        // Update selected company details
                        const company = data.company;
                        document.getElementById('selected-company-details').innerHTML = `
                            <div class="text-sm">Contact: ${company.contact_person}</div>
                            <div class="text-sm">Email: ${company.email}</div>
                            <div class="text-sm">Telefon: ${company.phone}</div>
                        `;
                        renderDrivers(data.drivers);
                        document.getElementById('total-drivers').textContent = data.drivers.length;
                        const avg = data.drivers.reduce((sum, d) => sum + d.match_score, 0) / data.drivers.length;
                        document.getElementById('average-score').textContent = avg.toFixed(1);
                    } else {
                        document.getElementById('drivers-container').innerHTML = `
                            <div class="text-center py-12 text-red-400">
                                ${data.message || 'Eroare la încărcare.'}
                            </div>
                        `;
                    }
                })
                .catch(error => {
                    console.error(error);
                    document.getElementById('loading').classList.add('hidden');
                    document.getElementById('drivers-container').innerHTML = `
                        <div class="text-center py-12 text-red-400">
                            Eroare de rețea.
                        </div>
                    `;
                });
        }

        function renderDrivers(drivers) {
            const container = document.getElementById('drivers-container');
            container.innerHTML = '';
            drivers.forEach(driver => {
                const card = document.createElement('div');
                card.className = `driver-card match-${driver.match_level} bg-slate-900/70 border border-slate-800 rounded-2xl p-6`;
                card.setAttribute('data-driver-id', driver.id);
                card.onclick = () => openDriverModal(driver.id);
                card.innerHTML = `
                    <div class="flex justify-between items-start">
                        <div>
                            <h3 class="text-xl font-bold">${driver.full_name}</h3>
                            <div class="text-slate-300 mt-1">${driver.location}</div>
                            <div class="text-slate-400 text-sm mt-2">${driver.experience} ani experiență • Disponibil din ${driver.available_from}</div>
                        </div>
                        <div class="text-right">
                            <div class="text-3xl font-bold text-emerald-400">${driver.match_score}</div>
                            <div class="text-sm text-slate-400">scor</div>
                            <div class="mt-2">
                                <span class="status-badge status-${driver.match_status}">${driver.match_status_label}</span>
                            </div>
                            <div class="mt-3">
                                <button class="send-btn" onclick="event.stopPropagation(); sendToCompany(${driver.id}, '${driver.full_name.replace(/'/g, "\\'")}')">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                    </svg>
                                    Trimite către companie
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="mt-4 flex flex-wrap gap-2">
                        ${driver.capabilities.map(cap => `<span class="capability-tag">${cap}</span>`).join('')}
                    </div>
                `;
                container.appendChild(card);
            });
        }

        function openDriverModal(driverId) {
            currentDriverId = driverId;
            fetch(`ajax/get_driver_details.php?driver_id=${driverId}&company_id=${currentCompanyId}`)
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        const d = data.driver;
                        document.getElementById('modal-driver-name').textContent = d.full_name;
                        document.getElementById('modal-email').textContent = d.email;
                        document.getElementById('modal-phone').textContent = d.phone;
                        document.getElementById('modal-location').textContent = d.location;
                        document.getElementById('modal-experience').textContent = d.experience;
                        document.getElementById('modal-available').textContent = d.available_from;
                        document.getElementById('modal-languages').textContent = d.languages;
                        document.getElementById('modal-about').textContent = d.about || '-';
                        document.getElementById('modal-score').textContent = d.match_score;
                        // Update score note
                        const noteEl = document.getElementById('modal-score-note');
                        if (d.max_match_company_name) {
                            if (d.match_score === d.max_match_score) {
                                noteEl.textContent = `Scor maxim cu ${d.max_match_company_name}`;
                            } else {
                                noteEl.textContent = `Scor maxim: ${d.max_match_score} cu ${d.max_match_company_name}`;
                            }
                        } else {
                            noteEl.textContent = '';
                        }
                        document.getElementById('modal-status-badge').className = `status-badge status-${d.match_status}`;
                        document.getElementById('modal-status-badge').textContent = d.match_status_label;
                        document.getElementById('modal-status-select').value = d.match_status;
                        document.getElementById('modal-notes').value = d.notes || '';

                        // capabilities
                        renderCapabilities('modal-job-categories', d.job_categories);
                        renderCapabilities('modal-licenses', d.licenses);
                        renderCapabilities('modal-truck-types', d.truck_types);
                        renderCapabilities('modal-countries', d.countries);

                        // Show modal
                        document.getElementById('driver-modal').classList.remove('hidden');
                    } else {
                        alert('Eroare la încărcarea detaliilor șoferului.');
                    }
                })
                .catch(error => {
                    console.error(error);
                    alert('Eroare de rețea.');
                });
        }

        function renderCapabilities(elementId, items) {
            const container = document.getElementById(elementId);
            container.innerHTML = '';
            items.forEach(item => {
                const tag = document.createElement('span');
                tag.className = 'capability-tag';
                tag.textContent = item;
                container.appendChild(tag);
            });
        }

        function closeDriverModal() {
            document.getElementById('driver-modal').classList.add('hidden');
        }

        function contactDriver(method) {
            if (!currentDriverId) return;
            const driverName = document.getElementById('modal-driver-name').textContent;
            const phone = document.getElementById('modal-phone').textContent;
            const email = document.getElementById('modal-email').textContent;
            switch (method) {
                case 'call':
                    window.open(`tel:${phone}`);
                    break;
                case 'email':
                    window.open(`mailto:${email}`);
                    break;
                case 'sms':
                    window.open(`sms:${phone}`);
                    break;
                case 'whatsapp':
                    window.open(`https://wa.me/${phone.replace(/[^0-9]/g, '')}`);
                    break;
            }
        }

        function sendToCompany(driverId, driverName) {
            if (!currentCompanyEmail) {
                alert('Nu există adresă de email pentru compania selectată.');
                return;
            }
            // Fetch driver details for email body
            fetch(`ajax/get_driver_details.php?driver_id=${driverId}&company_id=${currentCompanyId}`)
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        const d = data.driver;
                        const subject = `Recomandare șofer: ${driverName}`;
                        const body = `
Bună ziua,

Vă recomand șoferul ${driverName} pentru oportunitățile dvs.

Detalii șofer:
- Nume: ${d.full_name}
- Email: ${d.email}
- Telefon: ${d.phone}
- Locație: ${d.location}
- Experiență: ${d.experience} ani
- Disponibil din: ${d.available_from}
- Limbi vorbite: ${d.languages}
- Scor potrivire: ${d.match_score}

Capacități:
- Categorii job: ${d.job_categories.join(', ')}
- Permise: ${d.licenses.join(', ')}
- Tipuri camioane: ${d.truck_types.join(', ')}
- Țări de lucru: ${d.countries.join(', ')}

Detalii suplimentare:
${d.about || 'Niciun comentariu.'}

Vă rugăm să luați legătura direct cu șoferul pentru discuții ulterioare.

Cu respect,
Echipa Logistică
                        `.trim();
                        const mailtoLink = `mailto:${currentCompanyEmail}?subject=${encodeURIComponent(subject)}&body=${encodeURIComponent(body)}`;
                        window.open(mailtoLink);
                    } else {
                        alert('Nu s-au putut încărca detaliile șoferului.');
                    }
                })
                .catch(error => {
                    console.error(error);
                    alert('Eroare de rețea.');
                });
        }

        function saveNotes() {
            if (!currentDriverId || !currentCompanyId) return;
            const notes = document.getElementById('modal-notes').value;
            const status = document.getElementById('modal-status-select').value;
            fetch('ajax/update_match_status.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({
                    company_id: currentCompanyId,
                    driver_id: currentDriverId,
                    status: status,
                    notes: notes
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('Note și status actualizate.');
                    // Update badge
                    document.getElementById('modal-status-badge').className = `status-badge status-${status}`;
                    document.getElementById('modal-status-badge').textContent = {
                        new: 'Nou',
                        contacted: 'Contactat',
                        interview_planned: 'Interviu planificat',
                        accepted: 'Acceptat',
                        rejected: 'Respins'
                    }[status];
                } else {
                    alert('Eroare la salvare.');
                }
            })
            .catch(error => {
                console.error(error);
                alert('Eroare de rețea.');
            });
        }

        // Tab switching
        function switchTab(tab) {
            // List of all tabs
            const tabs = ['matching', 'drivers', 'admin'];
            // Update tab buttons
            tabs.forEach(t => {
                const btn = document.getElementById(`tab-${t}`);
                if (btn) {
                    btn.classList.remove('border-emerald-500', 'text-emerald-300');
                    btn.classList.add('border-transparent', 'text-slate-400');
                }
            });
            // Activate clicked tab
            const activeBtn = document.getElementById(`tab-${tab}`);
            if (activeBtn) {
                activeBtn.classList.add('border-emerald-500', 'text-emerald-300');
                activeBtn.classList.remove('border-transparent', 'text-slate-400');
            }

            // Hide all tab contents
            tabs.forEach(t => {
                const content = document.getElementById(`tab-content-${t}`);
                if (content) content.classList.add('hidden');
            });
            // Show selected tab content
            const activeContent = document.getElementById(`tab-content-${tab}`);
            if (activeContent) activeContent.classList.remove('hidden');

            // If switching to drivers tab, load drivers
            if (tab === 'drivers') {
                loadDriversWithStatus();
            }
        }

        // Load drivers with status filter
        function loadDriversWithStatus() {
            const status = document.getElementById('status-filter').value;
            const container = document.getElementById('drivers-table-body');
            const emptyMsg = document.getElementById('drivers-empty');
            const loading = document.getElementById('drivers-loading');
            const tableContainer = document.getElementById('drivers-table-container');

            container.innerHTML = '';
            emptyMsg.classList.add('hidden');
            tableContainer.classList.add('hidden');
            loading.classList.remove('hidden');

            let url = 'ajax/get_drivers_with_status.php';
            if (status) {
                url += `?status=${encodeURIComponent(status)}`;
            }

            fetch(url)
                .then(response => response.json())
                .then(data => {
                    loading.classList.add('hidden');
                    if (data.success) {
                        const drivers = data.drivers;
                        if (drivers.length === 0) {
                            emptyMsg.classList.remove('hidden');
                            return;
                        }
                        tableContainer.classList.remove('hidden');
                        drivers.forEach(driver => {
                            const row = document.createElement('tr');
                            row.className = 'border-b border-slate-800 hover:bg-slate-800/30';
                            row.innerHTML = `
                                <td class="px-6 py-4 font-medium">${driver.full_name}</td>
                                <td class="px-6 py-4">${driver.home_location}</td>
                                <td class="px-6 py-4">${driver.driver_experience}</td>
                                <td class="px-6 py-4">${driver.available_from}</td>
                                <td class="px-6 py-4">
                                    <span class="status-badge status-${driver.global_status}">${driver.global_status_label}</span>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex flex-wrap gap-1">
                                        ${driver.capabilities.slice(0, 3).map(cap => `<span class="capability-tag">${cap}</span>`).join('')}
                                        ${driver.capabilities.length > 3 ? `<span class="text-xs text-slate-500">+${driver.capabilities.length - 3}</span>` : ''}
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <button class="text-emerald-400 hover:text-emerald-300 mr-3" onclick="openDriverModal(${driver.id})">Detalii</button>
                                    <button class="text-cyan-400 hover:text-cyan-300" onclick="contactDriverFromTable('${driver.phone}', '${driver.email}')">Contact</button>
                                </td>
                            `;
                            container.appendChild(row);
                        });
                    } else {
                        emptyMsg.innerHTML = `<div class="text-red-400">${data.message || 'Eroare la încărcare.'}</div>`;
                        emptyMsg.classList.remove('hidden');
                    }
                })
                .catch(error => {
                    console.error(error);
                    loading.classList.add('hidden');
                    emptyMsg.innerHTML = '<div class="text-red-400">Eroare de rețea.</div>';
                    emptyMsg.classList.remove('hidden');
                });
        }

        // Contact driver from table (simplified)
        function contactDriverFromTable(phone, email) {
            if (confirm('Vrei să contactezi șoferul?')) {
                window.open(`mailto:${email}`);
            }
        }

        // On page load, ensure matching tab is active
        document.addEventListener('DOMContentLoaded', function() {
            // default tab is matching, already active
        });
    </script>

</body>
</html>