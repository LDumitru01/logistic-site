<?php
header('Content-Type: application/json');
require_once '../config.php';
require_once '../admin_matching_functions.php';

$response = ['success' => false, 'message' => ''];

try {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        throw new Exception('Metoda nepermisă.');
    }

    $input = json_decode(file_get_contents('php://input'), true);
    if (!$input) {
        $input = $_POST;
    }

    $required = ['company_id', 'driver_id', 'status'];
    foreach ($required as $field) {
        if (!isset($input[$field]) || $input[$field] === '') {
            throw new Exception('Câmpuri lipsă: ' . $field);
        }
    }

    $companyId = (int)$input['company_id'];
    $driverId = (int)$input['driver_id'];
    $status = trim($input['status']);
    $notes = $input['notes'] ?? '';

    $allowedStatuses = ['new', 'contacted', 'interview_planned', 'accepted', 'rejected'];
    if (!in_array($status, $allowedStatuses)) {
        throw new Exception('Status invalid.');
    }

    $updated = updateMatchStatus($companyId, $driverId, $status, $notes);
    if ($updated) {
        $response['success'] = true;
        $response['message'] = 'Status actualizat cu succes.';
    } else {
        throw new Exception('Actualizarea a eșuat.');
    }
} catch (Exception $e) {
    $response['message'] = $e->getMessage();
}

echo json_encode($response, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);