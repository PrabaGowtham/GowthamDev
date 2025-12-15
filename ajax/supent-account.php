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
$mailverify = "0";

try {
    $stmt = $db->prepare("UPDATE tbl_users SET emailverified = ? WHERE id = ?");
    $result = $stmt->execute([$mailverify, $txtid]);
    
    if ($result) {
        $statusCode = 200;
        $statusMsg = 'Account suspended successfully';
    } else {
        $statusCode = 500;
        $statusMsg = 'Failed to suspend account';
    }
} catch (PDOException $e) {
    $statusCode = 500;
    $statusMsg = $e->getMessage();
}

$response = new stdClass();
$response->code = $statusCode;
$response->message = $statusMsg;
echo json_encode($response);
