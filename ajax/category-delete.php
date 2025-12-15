<?php
require_once '../config.php';   // sets up $db (PDO) and session_start()

header('Content-Type: application/json');

// Allow only POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['code' => 405, 'message' => 'Method Not Allowed']);
    exit;
}

// --- CSRF protection ---
$token = filter_input(INPUT_POST, 'CSRF_TOKEN', FILTER_DEFAULT);
if (!$token || !isset($_SESSION['CSRF_TOKEN']) || $token !== $_SESSION['CSRF_TOKEN']) {
    http_response_code(403);
    echo json_encode(['code' => 403, 'message' => 'Invalid CSRF token']);
    exit;
}

// --- Validate input ---
$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
if (!$id) {
    http_response_code(400);
    echo json_encode(['code' => 400, 'message' => 'Invalid category ID']);
    exit;
}

// --- Delete with PDO ---
try {
    $stmt = $db->prepare("DELETE FROM tbl_categories WHERE id = :id");
    $stmt->bindParam(':id', $id, PDO::PARAM_INT);
    $stmt->execute();

    if ($stmt->rowCount() > 0) {
        echo json_encode(['code' => 200, 'message' => 'Item deleted successfully']);
    } else {
        http_response_code(404);
        echo json_encode(['code' => 404, 'message' => 'Category not found']);
    }
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['code' => 500, 'message' => $e->getMessage()]);
}
