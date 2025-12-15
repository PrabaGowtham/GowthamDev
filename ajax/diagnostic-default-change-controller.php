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


//Getting Data
$changeOrderField = filter_var($_POST['changeOrderField'], FILTER_DEFAULT);
//Getting Data
try {
    $changeOrderDecode = json_decode($changeOrderField, true);
    
    $stmt = $db->prepare("UPDATE tbl_default_diagnostic SET orderNo = ? WHERE id = ?");
    
    foreach ($changeOrderDecode as $key => $value) {
        $stmt->execute([$value, $key]);
    }
    
    $statusCode = 200;
    $statusMsg = 'Success';
} catch (PDOException $e) {
    $statusCode = 500;
    $statusMsg = $e->getMessage();
}
//Data Insert


$responce = new stdClass();
$responce->code = $statusCode;
$responce->message = $statusMsg;

print_r(json_encode($responce, true));
