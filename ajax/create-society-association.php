<?php
require_once '../config.php';
$statusCode = 0;
$statusMsg = '';

//Geting Data
$txtCountry = filter_var($_POST['txtCountry'], FILTER_DEFAULT);
$regionname = filter_var($_POST['regionname'], FILTER_DEFAULT);
$associationname = filter_var($_POST['associationname'], FILTER_DEFAULT);
$address = filter_var($_POST['address'], FILTER_DEFAULT);
$email = filter_var($_POST['email'], FILTER_DEFAULT);
$personname = filter_var($_POST['personname'], FILTER_DEFAULT);
$contactLastName = filter_var($_POST['contactLastName'], FILTER_DEFAULT);
$contactphonenumber = filter_var($_POST['contactphonenumber'], FILTER_DEFAULT);
$societyName = filter_var($_POST['societyName'], FILTER_DEFAULT);
//Geting Data
$txtId = randomCode(14);

try {
    $stmt = $db->prepare("INSERT INTO tbl_society ( country, region, associationId, address, email, personName, contactLastName, contactPhoneNumber, societyName, accountStatus, accountEmail) VALUES ( ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->execute([ $txtCountry, $regionname, $associationname, $address, $email, $personname, $contactLastName, $contactphonenumber, $societyName, '0', '']);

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
