<?php
header('Content-Type: application/json');
require_once '../config.php';
require_once '../admin_matching_functions.php';

$response = ['success' => false, 'message' => '', 'driver' => null];

try {
    if (!isset($_GET['driver_id']) || !is_numeric($_GET['driver_id'])) {
        throw new Exception('ID șofer invalid.');
    }
    $driverId = (int)$_GET['driver_id'];
    $companyId = isset($_GET['company_id']) && is_numeric($_GET['company_id']) ? (int)$_GET['company_id'] : null;

    global $pdo;
    $stmt = $pdo->prepare("
        SELECT id, full_name, email, phone, home_location, available_from,
               languages, driver_experience, licenses_other, truck_types_other, about, created_at
        FROM drivers
        WHERE id = ?
    ");
    $stmt->execute([$driverId]);
    $driver = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$driver) {
        throw new Exception('Șoferul nu a fost găsit.');
    }

    // Map fields to frontend keys
    $driver['experience'] = $driver['driver_experience'];
    $driver['location'] = $driver['home_location'];

    // Get driver capabilities arrays
    $capabilities = getDriverCapabilities($driverId);
    $driver['job_categories'] = $capabilities['job_categories'];
    $driver['licenses'] = $capabilities['licenses'];
    $driver['truck_types'] = $capabilities['truck_types'];
    $driver['countries'] = $capabilities['countries'];

    // Determine match score and status
    $driver['match_score'] = 0;
    $driver['match_status'] = 'new';
    $driver['match_status_label'] = 'Nou';
    $driver['max_match_score'] = 0;
    $driver['max_match_company_name'] = null;

    // Fetch the highest match score across all companies
    $stmtMax = $pdo->prepare("
        SELECT m.match_score, c.company_name
        FROM company_driver_matches m
        LEFT JOIN companies c ON c.id = m.company_id
        WHERE m.driver_id = ?
        ORDER BY m.match_score DESC
        LIMIT 1
    ");
    $stmtMax->execute([$driverId]);
    $maxMatch = $stmtMax->fetch(PDO::FETCH_ASSOC);
    if ($maxMatch) {
        $driver['max_match_score'] = (int)$maxMatch['match_score'];
        $driver['max_match_company_name'] = $maxMatch['company_name'];
    }

    // If company_id provided, compute match score and status for that company
    if ($companyId) {
        $matchDetails = getMatchDetails($companyId, $driverId);
        if ($matchDetails) {
            $driver['match_score'] = (int)$matchDetails['match_score'];
            $driver['match_status'] = $matchDetails['status'];
        } else {
            // Compute score and insert
            $driver['match_score'] = calculateMatchScore($companyId, $driverId);
            $driver['match_status'] = 'new';
            // Optionally insert into DB (optional)
            $stmt = $pdo->prepare("
                INSERT INTO company_driver_matches (company_id, driver_id, match_score, status, notes)
                VALUES (?, ?, ?, ?, '')
                ON DUPLICATE KEY UPDATE match_score = VALUES(match_score)
            ");
            $stmt->execute([$companyId, $driverId, $driver['match_score'], $driver['match_status']]);
        }
        // Provide label for status
        $statusLabels = [
            'new' => 'Nou',
            'contacted' => 'Contactat',
            'interview_planned' => 'Interviu planificat',
            'accepted' => 'Acceptat',
            'rejected' => 'Respins'
        ];
        $driver['match_status_label'] = $statusLabels[$driver['match_status']] ?? 'Nou';
    } else {
        // No company selected: use max match score as the displayed score
        $driver['match_score'] = $driver['max_match_score'];
        $driver['match_status'] = 'new';
        $driver['match_status_label'] = 'Nou';
    }

    $response['success'] = true;
    $response['driver'] = $driver;
} catch (Exception $e) {
    $response['message'] = $e->getMessage();
}

echo json_encode($response, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);