<?php
require_once '../config.php';
$statusCode = 0;
$statusMsg = '';
$SESS_USER_ID = $_SESSION['SESS_USER_ID'];


// CSRF Protection
if (!isset($_POST['CSRF_TOKEN']) || !isset($_SESSION['CSRF_TOKEN']) || ($_POST['CSRF_TOKEN'] <> $_SESSION['CSRF_TOKEN'])) {
    echo '<p class="error">Error: invalid form submission</p>';
    header($_SERVER['SERVER_PROTOCOL'] . ' 405 Method Not Allowed');
    exit;
}
// CSRF Protection

//Data
$id = filter_var($_POST['id'], FILTER_DEFAULT);

try {
    $stmt = $db->prepare("DELETE FROM tbl_default_diagnostic WHERE id = ?");
    $stmt->execute([$id]);
    $statusCode = 200;
    $statusMsg = "success";
} catch (PDOException $e) {
    $statusCode = 500;
    $statusMsg = $e->getMessage();
}
