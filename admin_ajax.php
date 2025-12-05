<?php
require_once 'config.php';
session_start();

header('Content-Type: application/json');

// verificăm autentificarea adminului
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    http_response_code(401);
    echo json_encode(['success' => false, 'error' => 'Not authenticated']);
    exit;
}

$action = $_GET['action'] ?? '';

// 1) SUGESTII AUTOMATE
if ($action === 'suggestions') {
    // Simple matching algorithm: pentru fiecare companie, găsim șoferi cu locație/experiență similare
    $companies = $pdo->query("SELECT id, company_name, contact_person, email, phone, company_notes AS location, truck_types_other AS truck_types, requirements, created_at FROM companies")->fetchAll(PDO::FETCH_ASSOC);
    $drivers   = $pdo->query("SELECT id, full_name, email, phone, home_location AS location, driver_experience AS experience_years, licenses_other AS license_categories, about AS preferences, created_at FROM drivers")->fetchAll(PDO::FETCH_ASSOC);

    $suggestions = [];

    foreach ($companies as $company) {
        foreach ($drivers as $driver) {
            $score   = 0;
            $reasons = [];

            // 1. Locație (string contains)
            if (!empty($company['location']) && !empty($driver['location'])) {
                if (
                    stripos($company['location'], $driver['location']) !== false ||
                    stripos($driver['location'], $company['location']) !== false
                ) {
                    $score += 30;
                    $reasons[] = 'Locație similară';
                }
            }

            // 2. Experiență (căutăm "X ani" în cerințele companiei)
            if (!empty($company['requirements']) &&
                preg_match('/\b(\d+)\s*ani?\b/i', $company['requirements'], $matches)) {

                $requiredYears = (int)$matches[1];
                if ((int)$driver['experience_years'] >= $requiredYears) {
                    $score += 40;
                    $reasons[] = 'Experiență suficientă';
                }
            }

            // 3. Categorii permis (simplu: textul categoriilor să apară în requirements)
            if (!empty($company['requirements']) && !empty($driver['license_categories'])) {
                if (stripos($company['requirements'], $driver['license_categories']) !== false) {
                    $score += 20;
                    $reasons[] = 'Categorii permis potrivite';
                }
            }

            // 4. Tip camion (preferences șofer vs truck_types companie)
            if (!empty($company['truck_types']) && !empty($driver['preferences'])) {
                if (stripos($driver['preferences'], $company['truck_types']) !== false) {
                    $score += 10;
                    $reasons[] = 'Tip camion potrivit';
                }
            }

            if ($score > 50) {
                $suggestions[] = [
                    'company_id'   => $company['id'],
                    'company_name' => $company['company_name'],
                    'driver_id'    => $driver['id'],
                    'driver_name'  => $driver['full_name'],
                    'score'        => min($score, 100),
                    'reason'       => implode(', ', $reasons),
                ];
            }
        }
    }

    // sortăm descrescător după scor
    usort($suggestions, function ($a, $b) {
        return $b['score'] <=> $a['score'];
    });

    // limităm la TOP 5
    $suggestions = array_slice($suggestions, 0, 5);

    echo json_encode($suggestions);
    exit;
}

// 5) MATCHES FOR A SPECIFIC COMPANY
if ($action === 'company_matches') {
    $company_id = (int)($_GET['company_id'] ?? 0);
    if (!$company_id) {
        echo json_encode(['success' => false, 'error' => 'Missing company_id']);
        exit;
    }

    $company = $pdo->prepare("SELECT id, company_name, contact_person, email, phone, company_notes AS location, truck_types_other AS truck_types, requirements, created_at FROM companies WHERE id = ?");
    $company->execute([$company_id]);
    $company = $company->fetch(PDO::FETCH_ASSOC);
    if (!$company) {
        echo json_encode(['success' => false, 'error' => 'Company not found']);
        exit;
    }

    $drivers = $pdo->query("SELECT id, full_name, email, phone, home_location AS location, driver_experience AS experience_years, licenses_other AS license_categories, about AS preferences, created_at FROM drivers")->fetchAll(PDO::FETCH_ASSOC);
    $matches = [];

    foreach ($drivers as $driver) {
        $score = 0;
        $reasons = [];

        // 1. Location match
        if (!empty($company['location']) && !empty($driver['location'])) {
            if (
                stripos($company['location'], $driver['location']) !== false ||
                stripos($driver['location'], $company['location']) !== false
            ) {
                $score += 30;
                $reasons[] = 'Locație similară';
            }
        }

        // 2. Experience match
        if (!empty($company['requirements']) &&
            preg_match('/\b(\d+)\s*ani?\b/i', $company['requirements'], $matches_req)) {
            $requiredYears = (int)$matches_req[1];
            if ((int)$driver['experience_years'] >= $requiredYears) {
                $score += 40;
                $reasons[] = 'Experiență suficientă';
            }
        }

        // 3. License categories match
        if (!empty($company['requirements']) && !empty($driver['license_categories'])) {
            if (stripos($company['requirements'], $driver['license_categories']) !== false) {
                $score += 20;
                $reasons[] = 'Categorii permis potrivite';
            }
        }

        // 4. Truck type match
        if (!empty($company['truck_types']) && !empty($driver['preferences'])) {
            if (stripos($driver['preferences'], $company['truck_types']) !== false) {
                $score += 10;
                $reasons[] = 'Tip camion potrivit';
            }
        }

        $matches[] = [
            'id' => $driver['id'],
            'full_name' => $driver['full_name'],
            'location' => $driver['location'],
            'experience_years' => $driver['experience_years'],
            'license_categories' => $driver['license_categories'],
            'preferences' => $driver['preferences'],
            'score' => $score,
            'reasons' => implode(', ', $reasons),
        ];
    }

    // Sort by score descending
    usort($matches, function ($a, $b) {
        return $b['score'] <=> $a['score'];
    });

    echo json_encode(['success' => true, 'matches' => $matches]);
    exit;
}

// 2) SALVARE POTRIVIRE
if ($action === 'save_match') {
    $company_id = (int)($_POST['company_id'] ?? 0);
    $driver_id  = (int)($_POST['driver_id'] ?? 0);
    $score      = (int)($_POST['score'] ?? 0);
    $status     = $_POST['status'] ?? 'pending';

    if ($company_id && $driver_id) {

        // opțional: dacă vrei ca (company_id, driver_id) să fie unic,
        // adaugă în SQL-ul tabelului:
        // UNIQUE KEY unique_match (company_id, driver_id)
        $stmt = $pdo->prepare("
            INSERT INTO matches (company_id, driver_id, score, status)
            VALUES (?, ?, ?, ?)
            ON DUPLICATE KEY UPDATE score = VALUES(score), status = VALUES(status)
        ");
        $stmt->execute([$company_id, $driver_id, $score, $status]);

        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'error' => 'Invalid data']);
    }
    exit;
}

// 3) LISTA POTRIVIRI (pentru tab-ul „Potriviri Salvate”)
if ($action === 'matches') {
    $stmt = $pdo->query("
        SELECT
            m.*,
            c.company_name,
            d.full_name AS driver_name
        FROM matches m
        JOIN companies c ON m.company_id = c.id
        JOIN drivers d ON m.driver_id = d.id
        ORDER BY m.created_at DESC, m.score DESC
    ");

    $matches = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo json_encode($matches);
    exit;
}

// 4) UPDATE STATUS (acceptat / respins / pending)
if ($action === 'update_status') {
    $match_id = (int)($_POST['id'] ?? 0);      // ATENȚIE: „id”, nu „match_id”
    $status   = $_POST['status'] ?? '';

    if ($match_id && in_array($status, ['pending', 'accepted', 'rejected'], true)) {
        $stmt = $pdo->prepare("UPDATE matches SET status = ? WHERE id = ?");
        $stmt->execute([$status, $match_id]);

        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'error' => 'Invalid data']);
    }
    exit;
}

// fallback
echo json_encode(['success' => false, 'error' => 'Unknown action']);
