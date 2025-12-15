<?php
require_once '../config.php';   // gives you $db (PDO) and session_start()
$statusCode = 0;
$statusMsg  = '';

header('Content-Type: application/json');

// CSRF Protection
$token = filter_input(INPUT_POST, 'CSRF_TOKEN', FILTER_DEFAULT);
if (!$token || !isset($_SESSION['CSRF_TOKEN']) || $token !== $_SESSION['CSRF_TOKEN']) {
    http_response_code(405);
    echo json_encode(['code' => 405, 'message' => 'Error: invalid form submission']);
    exit;
}

// Getting Data
$icons        = filter_input(INPUT_POST, 'icons', FILTER_DEFAULT);
$categoryname = filter_input(INPUT_POST, 'categoryname', FILTER_DEFAULT);


try {
    $stmt = $db->prepare(
        "INSERT INTO tbl_categories (catName, faIcon) VALUES (:name, :icon)"
    );
    $stmt->execute([
        ':name' => $categoryname,
        ':icon' => $icons
    ]);

    $statusCode = 200;
    $statusMsg  = "success";
} catch (PDOException $e) {
    $statusCode = 500;
    $statusMsg  = $e->getMessage();
}

echo json_encode([
    'code'    => $statusCode,
    'message' => $statusMsg
]);
