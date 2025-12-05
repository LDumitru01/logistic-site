<?php
// admin_matching_functions.php

/**
 * Ensure the company_driver_matches table exists.
 */
function ensureMatchingTable() {
    global $pdo;
    $sql = "
        CREATE TABLE IF NOT EXISTS company_driver_matches (
            id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            company_id INT UNSIGNED NOT NULL,
            driver_id INT UNSIGNED NOT NULL,
            match_score INT DEFAULT 0,
            status ENUM('new', 'contacted', 'interview_planned', 'accepted', 'rejected') DEFAULT 'new',
            notes TEXT,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            FOREIGN KEY (company_id) REFERENCES companies(id) ON DELETE CASCADE,
            FOREIGN KEY (driver_id) REFERENCES drivers(id) ON DELETE CASCADE,
            UNIQUE KEY unique_match (company_id, driver_id)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
    ";
    try {
        $pdo->exec($sql);
    } catch (PDOException $e) {
        error_log("Failed to create company_driver_matches table: " . $e->getMessage());
    }
}

/**
 * Fetch all companies with basic info.
 */
function getAllCompanies() {
    global $pdo;
    $stmt = $pdo->query("
        SELECT id, company_name, contact_person, email, phone, min_experience
        FROM companies
        ORDER BY company_name
    ");
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

/**
 * Fetch all drivers with basic info.
 */
function getAllDrivers() {
    global $pdo;
    $stmt = $pdo->query("
        SELECT id, full_name, email, phone, home_location, driver_experience, available_from, languages
        FROM drivers
        ORDER BY full_name
    ");
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

/**
 * Get company requirements (arrays of codes).
 */
function getCompanyRequirements($companyId) {
    global $pdo;
    $result = [
        'job_categories' => [],
        'licenses' => [],
        'truck_types' => [],
        'countries' => [],
        'min_experience' => 0,
    ];

    // job categories
    $stmt = $pdo->prepare("SELECT job_category_code FROM company_job_categories WHERE company_id = ?");
    $stmt->execute([$companyId]);
    $result['job_categories'] = $stmt->fetchAll(PDO::FETCH_COLUMN, 0);

    // licenses
    $stmt = $pdo->prepare("SELECT license_code FROM company_licenses WHERE company_id = ?");
    $stmt->execute([$companyId]);
    $result['licenses'] = $stmt->fetchAll(PDO::FETCH_COLUMN, 0);

    // truck types
    $stmt = $pdo->prepare("SELECT truck_type_code FROM company_truck_types WHERE company_id = ?");
    $stmt->execute([$companyId]);
    $result['truck_types'] = $stmt->fetchAll(PDO::FETCH_COLUMN, 0);

    // countries
    $stmt = $pdo->prepare("SELECT country_code FROM company_work_countries WHERE company_id = ?");
    $stmt->execute([$companyId]);
    $result['countries'] = $stmt->fetchAll(PDO::FETCH_COLUMN, 0);

    // min experience
    $stmt = $pdo->prepare("SELECT min_experience FROM companies WHERE id = ?");
    $stmt->execute([$companyId]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    $result['min_experience'] = $row ? (int)$row['min_experience'] : 0;

    return $result;
}

/**
 * Get driver capabilities (arrays of codes).
 */
function getDriverCapabilities($driverId) {
    global $pdo;
    $result = [
        'job_categories' => [],
        'licenses' => [],
        'truck_types' => [],
        'countries' => [],
        'experience' => 0,
    ];

    // job categories
    $stmt = $pdo->prepare("SELECT job_category_code FROM driver_job_categories WHERE driver_id = ?");
    $stmt->execute([$driverId]);
    $result['job_categories'] = $stmt->fetchAll(PDO::FETCH_COLUMN, 0);

    // licenses
    $stmt = $pdo->prepare("SELECT license_code FROM driver_licenses WHERE driver_id = ?");
    $stmt->execute([$driverId]);
    $result['licenses'] = $stmt->fetchAll(PDO::FETCH_COLUMN, 0);

    // truck types
    $stmt = $pdo->prepare("SELECT truck_type_code FROM driver_truck_types WHERE driver_id = ?");
    $stmt->execute([$driverId]);
    $result['truck_types'] = $stmt->fetchAll(PDO::FETCH_COLUMN, 0);

    // countries
    $stmt = $pdo->prepare("SELECT country_code FROM driver_work_countries WHERE driver_id = ?");
    $stmt->execute([$driverId]);
    $result['countries'] = $stmt->fetchAll(PDO::FETCH_COLUMN, 0);

    // experience
    $stmt = $pdo->prepare("SELECT driver_experience FROM drivers WHERE id = ?");
    $stmt->execute([$driverId]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    $result['experience'] = $row ? (int)$row['driver_experience'] : 0;

    return $result;
}

/**
 * Calculate match score between a company and a driver (0-100).
 */
function calculateMatchScore($companyId, $driverId) {
    $company = getCompanyRequirements($companyId);
    $driver = getDriverCapabilities($driverId);

    $totalScore = 0;
    $maxScore = 0;

    // 1. Job categories (weight 30)
    $weightJob = 30;
    $overlapJob = count(array_intersect($company['job_categories'], $driver['job_categories']));
    $totalJob = count($company['job_categories']);
    $scoreJob = $totalJob > 0 ? ($overlapJob / $totalJob) * $weightJob : $weightJob; // if company has no categories, assume perfect match? maybe not.
    $totalScore += $scoreJob;
    $maxScore += $weightJob;

    // 2. Licenses (weight 25)
    $weightLicense = 25;
    $overlapLicense = count(array_intersect($company['licenses'], $driver['licenses']));
    $totalLicense = count($company['licenses']);
    $scoreLicense = $totalLicense > 0 ? ($overlapLicense / $totalLicense) * $weightLicense : $weightLicense;
    $totalScore += $scoreLicense;
    $maxScore += $weightLicense;

    // 3. Truck types (weight 20)
    $weightTruck = 20;
    $overlapTruck = count(array_intersect($company['truck_types'], $driver['truck_types']));
    $totalTruck = count($company['truck_types']);
    $scoreTruck = $totalTruck > 0 ? ($overlapTruck / $totalTruck) * $weightTruck : $weightTruck;
    $totalScore += $scoreTruck;
    $maxScore += $weightTruck;

    // 4. Countries (weight 15)
    $weightCountry = 15;
    $overlapCountry = count(array_intersect($company['countries'], $driver['countries']));
    $totalCountry = count($company['countries']);
    $scoreCountry = $totalCountry > 0 ? ($overlapCountry / $totalCountry) * $weightCountry : $weightCountry;
    $totalScore += $scoreCountry;
    $maxScore += $weightCountry;

    // 5. Experience (weight 10)
    $weightExp = 10;
    $companyExp = $company['min_experience'];
    $driverExp = $driver['experience'];
    $scoreExp = ($driverExp >= $companyExp) ? $weightExp : max(0, ($driverExp / $companyExp) * $weightExp);
    $totalScore += $scoreExp;
    $maxScore += $weightExp;

    // Normalize to 0-100 (but maxScore is 100 anyway)
    $finalScore = round($totalScore);
    return min(100, max(0, $finalScore));
}

/**
 * Get or compute matches for a company.
 * Returns array of drivers with scores and status.
 */
function getMatchesForCompany($companyId) {
    global $pdo;
    ensureMatchingTable();

    // First, get all drivers
    $drivers = getAllDrivers();
    $matches = [];

    foreach ($drivers as $driver) {
        $driverId = $driver['id'];
        // Check if match already exists in DB
        $stmt = $pdo->prepare("
            SELECT match_score, status, notes
            FROM company_driver_matches
            WHERE company_id = ? AND driver_id = ?
        ");
        $stmt->execute([$companyId, $driverId]);
        $existing = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($existing) {
            $score = $existing['match_score'];
            $status = $existing['status'];
            $notes = $existing['notes'];
        } else {
            // Compute score
            $score = calculateMatchScore($companyId, $driverId);
            $status = 'new';
            $notes = '';
            // Insert into DB
            $stmt = $pdo->prepare("
                INSERT INTO company_driver_matches (company_id, driver_id, match_score, status, notes)
                VALUES (?, ?, ?, ?, ?)
                ON DUPLICATE KEY UPDATE match_score = VALUES(match_score)
            ");
            $stmt->execute([$companyId, $driverId, $score, $status, $notes]);
        }

        // Determine match level based on score
        if ($score >= 80) {
            $match_level = 'high';
        } elseif ($score >= 50) {
            $match_level = 'medium';
        } else {
            $match_level = 'low';
        }

        // Status label mapping
        $statusLabels = [
            'new' => 'Nou',
            'contacted' => 'Contactat',
            'interview_planned' => 'Interviu planificat',
            'accepted' => 'Acceptat',
            'rejected' => 'Respins'
        ];
        $match_status_label = $statusLabels[$status] ?? 'Nou';

        // Get driver capabilities (flat array of codes)
        $capabilities = getDriverCapabilities($driverId);
        $flatCapabilities = [];
        foreach (['job_categories', 'licenses', 'truck_types', 'countries'] as $key) {
            foreach ($capabilities[$key] as $code) {
                $flatCapabilities[] = $code;
            }
        }

        $matches[] = [
            'id' => $driverId,
            'full_name' => $driver['full_name'],
            'email' => $driver['email'],
            'phone' => $driver['phone'],
            'location' => $driver['home_location'],
            'experience' => $driver['driver_experience'],
            'available_from' => $driver['available_from'],
            'languages' => $driver['languages'],
            'match_score' => $score,
            'match_level' => $match_level,
            'match_status' => $status,
            'match_status_label' => $match_status_label,
            'capabilities' => $flatCapabilities,
            'notes' => $notes ?? '',
        ];
    }

    // Sort by score descending
    usort($matches, function($a, $b) {
        return $b['match_score'] - $a['match_score'];
    });

    return $matches;
}

/**
 * Update match status.
 */
function updateMatchStatus($companyId, $driverId, $status, $notes = '') {
    global $pdo;
    $stmt = $pdo->prepare("
        UPDATE company_driver_matches
        SET status = ?, notes = ?, updated_at = CURRENT_TIMESTAMP
        WHERE company_id = ? AND driver_id = ?
    ");
    return $stmt->execute([$status, $notes, $companyId, $driverId]);
}

/**
 * Get match details.
 */
function getMatchDetails($companyId, $driverId) {
    global $pdo;
    $stmt = $pdo->prepare("
        SELECT * FROM company_driver_matches
        WHERE company_id = ? AND driver_id = ?
    ");
    $stmt->execute([$companyId, $driverId]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

/**
 * Get drivers with optional status filter.
 * If $status is null, returns all drivers.
 * If $status is provided, returns drivers that have at least one match with that status (any company).
 */
function getDriversWithStatus($status = null) {
    global $pdo;
    $sql = "
        SELECT d.id, d.full_name, d.email, d.phone, d.home_location, d.driver_experience,
               d.available_from, d.languages,
               COALESCE(m.status, 'new') as global_status,
               COALESCE(m.match_score, 0) as match_score,
               COALESCE(m.notes, '') as notes
        FROM drivers d
        LEFT JOIN company_driver_matches m ON d.id = m.driver_id
    ";
    $params = [];
    if ($status !== null) {
        $sql .= " WHERE m.status = ?";
        $params[] = $status;
    }
    $sql .= " ORDER BY d.full_name";
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $drivers = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Deduplicate (if a driver has multiple matches, we get multiple rows)
    $uniqueDrivers = [];
    foreach ($drivers as $driver) {
        $id = $driver['id'];
        if (!isset($uniqueDrivers[$id])) {
            $uniqueDrivers[$id] = $driver;
        }
    }

    // Add capabilities
    $result = [];
    foreach ($uniqueDrivers as $driver) {
        $capabilities = getDriverCapabilities($driver['id']);
        $flatCapabilities = [];
        foreach (['job_categories', 'licenses', 'truck_types', 'countries'] as $key) {
            foreach ($capabilities[$key] as $code) {
                $flatCapabilities[] = $code;
            }
        }
        $statusLabels = [
            'new' => 'Nou',
            'contacted' => 'Contactat',
            'interview_planned' => 'Interviu planificat',
            'accepted' => 'Acceptat',
            'rejected' => 'Respins'
        ];
        $driver['global_status_label'] = $statusLabels[$driver['global_status']] ?? 'Nou';
        $driver['capabilities'] = $flatCapabilities;
        $result[] = $driver;
    }
    return $result;
}