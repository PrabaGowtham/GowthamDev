<?php
require_once '../config.php';
$statusCode = 0;
$statusMsg = '';

//Geting Data
$category = filter_var($_POST['category'], FILTER_DEFAULT);
$servicename = filter_var($_POST['servicename'], FILTER_DEFAULT);

$hashCode = randomCode(10);

try {
    $sql = "INSERT INTO tbl_services ( category, serviceName) VALUES ( :category, :serviceName)";
    $stmt = $db->prepare($sql);
    $stmt->execute([
        ':category' => $category,
        ':serviceName' => $servicename
    ]);

    $statusCode = 200;
    $statusMsg = "success";
} catch (PDOException $e) {
    $statusCode = 500;
    $statusMsg = $e->getMessage();
}
