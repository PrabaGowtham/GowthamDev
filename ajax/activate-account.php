<?php
require_once '../config.php';

$statusCode = 0;
$statusMsg = '';

// CSRF Protection
$token = filter_var($_POST['CSRF_TOKEN'], FILTER_DEFAULT);
if (!$token || $token !== $_SESSION['CSRF_TOKEN']) {
    echo '<p class="error">Error: invalid form submission</p>';
    header($_SERVER['SERVER_PROTOCOL'] . ' 405 Method Not Allowed');
    exit;
}

// Getting data
$txtid = filter_var($_POST['id'], FILTER_DEFAULT);
$mailverify = 1;

try {
    $sql = "UPDATE tbl_users SET emailverified = :emailverified WHERE id = :id";
    $stmt = $db->prepare($sql);
    $stmt->bindParam(':emailverified', $mailverify, PDO::PARAM_INT);
    $stmt->bindParam(':id', $txtid, PDO::PARAM_STR);
    
    $result = $stmt->execute();
    
    if ($result && $stmt->rowCount() > 0) {
        $statusCode = 1;
        $statusMsg = 'Account activated successfully';
    } else {
        $statusCode = 0;
        $statusMsg = 'Failed to activate account or account not found';
    }
} catch (PDOException $e) {
    $statusCode = 0;
    $statusMsg = 'Database error: ' . $e->getMessage();
}

echo json_encode(['status' => $statusCode, 'message' => $statusMsg]);
