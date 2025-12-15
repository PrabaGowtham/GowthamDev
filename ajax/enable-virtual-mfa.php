<?php
require_once '../config.php';
$statusCode = 0;
$statusMsg = '';

//Geting Data
$secretKey = filter_var($_POST['secretKey'], FILTER_DEFAULT);
$userid = $_SESSION['SESS_USER_ID'];
//Geting Data

try {
    $sql = "UPDATE tbl_users SET mfa = :mfa, mfasecretKey = :secretKey WHERE id = :userid";
    $stmt = $db->prepare($sql);
    $stmt->execute([
        ':mfa' => '1',
        ':secretKey' => $secretKey,
        ':userid' => $userid
    ]);

    $statusCode = 200;
    $statusMsg = "success";
} catch (PDOException $e) {
    $statusCode = 500;
    $statusMsg = $e->getMessage();
}

$responce = new stdClass();
$responce->code = $statusCode;
$responce->message = $statusMsg;

print_r(json_encode($responce, true));
