<?php
require_once '../config.php';   // your DB credentials, etc.

// Sanitize input
$country  = trim(filter_var($_POST['country']  ?? '', FILTER_SANITIZE_STRING));
$cityName = trim(filter_var($_POST['cityName'] ?? '', FILTER_SANITIZE_STRING));

if ($country === '' || $cityName === '') {
    http_response_code(400);
    echo json_encode(['code' => 400, 'message' => 'Country and city are required']);
    exit;
}



try {
    // Fetch current city list for the given country
    $stmt = $db->prepare("SELECT city FROM tbl_country_city WHERE country = ?");
    $stmt->execute([$country]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$row) {
        echo json_encode(['code' => 404, 'message' => 'Country not found']);
        exit;
    }

    $cityArray = json_decode($row['city'], true) ?: [];

    // Remove the requested city if it exists
    $key = array_search($cityName, $cityArray, true);
    if ($key !== false) {
        unset($cityArray[$key]);
        $cityArray = array_values($cityArray); // reindex
    }

    // Update database with the new list
    $newJson = json_encode($cityArray);
    $update  = $db->prepare("UPDATE tbl_country_city SET city = ? WHERE country = ?");
    $update->execute([$newJson, $country]);

    echo json_encode(['code' => 200, 'message' => 'success']);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['code' => 500, 'message' => $e->getMessage()]);
}
