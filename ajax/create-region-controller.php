<?php
require_once '../config.php';
$statusCode = 0;
$statusMsg = '';




//Geting Data

$txtCountry = filter_var($_POST['txtCountry'], FILTER_DEFAULT);
$txtAssociation = filter_var($_POST['txtAssociation'], FILTER_DEFAULT);
$txtRegion = filter_var($_POST['txtRegion'], FILTER_DEFAULT);

$txtId = randomCode(10);



try {
  $stmt = $db->prepare("INSERT INTO tbl_regions ( country, association, region) VALUES ( ?,  ?, ?)");
        $stmt->execute([ $txtCountry, $txtAssociation, $txtRegion]);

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
