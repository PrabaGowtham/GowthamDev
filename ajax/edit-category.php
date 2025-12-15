<?php
require_once '../config.php'; // must define $db (PDO) and session_start()

header('Content-Type: application/json');

$statusCode = 0;
$statusMsg  = '';

// --- CSRF Protection ---
$token = filter_input(INPUT_POST, 'CSRF_TOKEN', FILTER_DEFAULT);
if (!$token || !isset($_SESSION['CSRF_TOKEN']) || $token !== $_SESSION['CSRF_TOKEN']) {
    http_response_code(403);
    echo json_encode(['code' => 403, 'message' => 'Invalid form submission']);
    exit;
}

// --- Get & validate data ---
$id          = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
$categoryname= trim(filter_input(INPUT_POST, 'categoryname', FILTER_SANITIZE_STRING));
$icons       = trim(filter_input(INPUT_POST, 'icons', FILTER_SANITIZE_STRING));

if (!$id || !$categoryname || !$icons) {
    http_response_code(400);
    echo json_encode(['code' => 400, 'message' => 'Missing or invalid fields']);
    exit;
}

// --- Update record ---
try {
    $stmt = $db->prepare(
        "UPDATE tbl_categories 
         SET catName = :name, faIcon = :icon 
         WHERE id = :id"
    );
    $stmt->execute([
        ':name' => $categoryname,
        ':icon' => $icons,
        ':id'   => $id
    ]);

    if ($stmt->rowCount() > 0) {
        $statusCode = 200;
        $statusMsg  = 'success';
    } else {
        // No rows affected: maybe same data or invalid id
        $statusCode = 204;
        $statusMsg  = 'No changes made or category not found';
    }
} catch (PDOException $e) {
    $statusCode = 500;
    $statusMsg  = $e->getMessage();
}

// --- JSON response ---
echo json_encode([
    'code'    => $statusCode,
    'message' => $statusMsg
]);
