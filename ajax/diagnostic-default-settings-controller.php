<?php
require_once '../config.php';
$statusCode = 0;
$statusMsg = '';

//Geting Data
$txtDefaultFieldName = filter_var($_POST['txtDefaultFieldName'], FILTER_DEFAULT);
$dropDefaultFieldType = filter_var($_POST['dropDefaultFieldType'], FILTER_DEFAULT);
$defaultField = filter_var($_POST['defaultField'], FILTER_DEFAULT);
$checkBoxFormData = filter_var($_POST['checkBoxFormData'], FILTER_DEFAULT);
$dropDownFormData = filter_var($_POST['dropDownFormData'], FILTER_DEFAULT);
//Geting Data

$hashId = md5($txtDefaultFieldName . date('dmYHis'));

try {
    $countStmt = $db->prepare("SELECT COUNT(*) FROM tbl_default_diagnostic");
    $countStmt->execute();
    $countFinalData = $countStmt->fetchColumn();
    $finalOrderNo = $countFinalData + 1;
    
    $stmt = $db->prepare("INSERT INTO tbl_default_diagnostic ( orderNo, fieldName, fieldType, `default`, checkBoxData, dropDownData, removeDoctorId) VALUES ( ?, ?, ?, ?, ?, ?, ?)");
    $stmt->execute([ $finalOrderNo, $txtDefaultFieldName, $dropDefaultFieldType, $defaultField, $checkBoxFormData, $dropDownFormData, '']);
    
    $statusCode = 200;
    $statusMsg = 'Success';
} catch (PDOException $e) {
    $statusCode = 500;
    echo $e->getMessage();
}



$responce = new stdClass();
$responce->code = $statusCode;
$responce->message = $statusMsg;

print_r(json_encode($responce, true));
