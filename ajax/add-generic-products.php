<?php
require_once '../config.php';
$statusCode = 0;
$statusMsg = '';

// Getting Data
$txtDefaultFieldName = filter_var($_POST['txtDefaultFieldName'], FILTER_DEFAULT);
$dropDefaultFieldType = "genericProducts"; // Set As Default as Generic Products Type
$defaultField = filter_var($_POST['defaultField'], FILTER_DEFAULT);

// Getting Data

$hashId = md5($txtDefaultFieldName . date('dmYHis'));

try {
    $countStmt = $db->prepare("SELECT COUNT(*) FROM tbl_default_diagnostic");
    $countStmt->execute();
    $countFinalData = $countStmt->fetchColumn();
    $finalOrderNo = $countFinalData + 1;

    $stmt = $db->prepare("INSERT INTO tbl_default_diagnostic ( orderNo, fieldName, fieldType, `default`, removeDoctorId) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([$finalOrderNo, $txtDefaultFieldName, $dropDefaultFieldType, $defaultField, '']);
    
    $statusCode = 200;
    $statusMsg = 'Success';
} catch (PDOException $e) {
    $statusCode = 500;
    echo $e->getMessage();
}

$response = new stdClass();
$response->code = $statusCode;
$response->message = $statusMsg;

print_r(json_encode($response, true));
