<?php
require_once '../config.php';
$statusCode = 0;
$statusMsg  = '';

session_start(); // ensure session for CSRF token

// CSRF Protection
$token = filter_var($_POST['CSRF_TOKEN'] ?? '', FILTER_DEFAULT);
if (!$token || $token !== ($_SESSION['CSRF_TOKEN'] ?? '')) {
    http_response_code(405);
    echo json_encode(['code' => 405, 'message' => 'Error: invalid form submission']);
    exit;
}

$txtCountry = trim(filter_var($_POST['txtCountry'] ?? '', FILTER_SANITIZE_STRING));
$txtCity    = trim(filter_var($_POST['txtCity'] ?? '', FILTER_SANITIZE_STRING));

if ($txtCountry === '' || $txtCity === '') {
    http_response_code(400);
    echo json_encode(['code' => 400, 'message' => 'Missing country or city']);
    exit;
}

try {
    // Check if country already exists
    $stmt = $db->prepare("SELECT city FROM tbl_country_city WHERE country = ?");
    $stmt->execute([$txtCountry]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($row) {
        // Country exists: append new city if not duplicate
        $cities = json_decode($row['city'], true) ?: [];
        if (!in_array($txtCity, $cities, true)) {
            $cities[] = $txtCity;
        }
        $jsonData = json_encode($cities);

        $update = $db->prepare("UPDATE tbl_country_city SET city = ? WHERE country = ?");
        $update->execute([$jsonData, $txtCountry]);
    } else {
        // Country not found: insert new row
        $jsonData = json_encode([$txtCity]);
        $insert = $db->prepare("INSERT INTO tbl_country_city (country, city) VALUES (?, ?)");
        $insert->execute([$txtCountry, $jsonData]);
    }

    $statusCode = 200;
    $statusMsg  = "success";
} catch (PDOException $e) {
    $statusCode = 500;
    $statusMsg  = $e->getMessage();
}

// JSON response
echo json_encode([
    'code'    => $statusCode,
    'message' => $statusMsg
]);
