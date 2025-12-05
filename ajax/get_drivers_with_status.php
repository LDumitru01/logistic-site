<?php
header('Content-Type: application/json');
require_once '../config.php';
require_once '../admin_matching_functions.php';

$response = ['success' => false, 'message' => '', 'drivers' => []];

try {
    $status = isset($_GET['status']) ? $_GET['status'] : null;
    // Validate status if provided
    $allowed = ['new', 'contacted', 'interview_planned', 'accepted', 'rejected', null];
    if ($status !== null && !in_array($status, $allowed)) {
        throw new Exception('Status invalid.');
    }

    $drivers = getDriversWithStatus($status);
    $response['success'] = true;
    $response['drivers'] = $drivers;
} catch (Exception $e) {
    $response['message'] = $e->getMessage();
}

echo json_encode($response, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);