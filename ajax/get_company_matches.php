<?php
header('Content-Type: application/json');
require_once '../config.php';
require_once '../admin_matching_functions.php';

$response = ['success' => false, 'message' => '', 'drivers' => [], 'company' => null];

try {
    if (!isset($_GET['company_id']) || !is_numeric($_GET['company_id'])) {
        throw new Exception('ID companie invalid.');
    }
    $companyId = (int)$_GET['company_id'];

    // Fetch company details
    global $pdo;
    $stmt = $pdo->prepare("SELECT id, company_name, email, contact_person, phone FROM companies WHERE id = ?");
    $stmt->execute([$companyId]);
    $company = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$company) {
        throw new Exception('Compania nu există.');
    }
    $response['company'] = $company;

    $drivers = getMatchesForCompany($companyId);

    $response['success'] = true;
    $response['drivers'] = $drivers;
} catch (Exception $e) {
    $response['message'] = $e->getMessage();
}

echo json_encode($response, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);