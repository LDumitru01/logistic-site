<?php
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $company_name   = $_POST['company_name'] ?? '';
    $contact_person = $_POST['contact_person'] ?? '';
    $email          = $_POST['email'] ?? '';
    $phone          = $_POST['phone'] ?? '';
    $location       = $_POST['location'] ?? '';
    $truck_types    = $_POST['truck_types'] ?? '';
    $requirements   = $_POST['requirements'] ?? '';

    $stmt = $pdo->prepare("
        INSERT INTO company_requests 
        (company_name, contact_person, email, phone, location, truck_types, requirements)
        VALUES (?, ?, ?, ?, ?, ?, ?)
    ");

    $stmt->execute([
        $company_name,
        $contact_person,
        $email,
        $phone,
        $location,
        $truck_types,
        $requirements
    ]);

    header("Location: company.php?success=1");
    exit;
} else {
    header("Location: company.php");
    exit;
}
