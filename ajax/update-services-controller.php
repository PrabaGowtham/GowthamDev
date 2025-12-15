<?php
require_once '../config.php';
$statusCode = 0;
$statusMsg = '';

//Geting Data
$category = filter_var($_POST['category'], FILTER_DEFAULT);
$servicename = filter_var($_POST['servicename'], FILTER_DEFAULT);
$serviceid = filter_var($_POST['serviceid'], FILTER_DEFAULT);
//Geting Data


try {
    $sql = "UPDATE tbl_services SET serviceName = :serviceName, category = :category WHERE id = :id";
    $stmt = $db->prepare($sql);
    $stmt->execute([
        ':serviceName' => $servicename,
        ':category' => $category,
        ':id' => $serviceid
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
