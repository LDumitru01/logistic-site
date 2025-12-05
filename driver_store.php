<?php
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name          = $_POST['full_name'] ?? '';
    $email              = $_POST['email'] ?? '';
    $phone              = $_POST['phone'] ?? '';
    $location           = $_POST['location'] ?? '';
    $experience_years   = $_POST['experience_years'] ?: 0;
    $license_categories = $_POST['license_categories'] ?? '';
    $preferences        = $_POST['preferences'] ?? '';

    $stmt = $pdo->prepare("
        INSERT INTO driver_applications
        (full_name, email, phone, location, experience_years, license_categories, preferences)
        VALUES (?, ?, ?, ?, ?, ?, ?)
    ");

    $stmt->execute([
        $full_name,
        $email,
        $phone,
        $location,
        $experience_years,
        $license_categories,
        $preferences
    ]);

    header("Location: driver.php?success=1");
    exit;
} else {
    header("Location: driver.php");
    exit;
}
