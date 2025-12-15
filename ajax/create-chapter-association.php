<?php
require_once '../config.php';
$statusCode = 0;
$statusMsg = '';




//Geting Data
$txtCountry = filter_var($_POST['txtCountry'], FILTER_DEFAULT);
$associationname = filter_var($_POST['associationname'], FILTER_DEFAULT);
$address = filter_var($_POST['address'], FILTER_DEFAULT);
$email = filter_var($_POST['email'], FILTER_DEFAULT);
$personname = filter_var($_POST['personname'], FILTER_DEFAULT);
$contactLastName = filter_var($_POST['contactLastName'], FILTER_DEFAULT);
$contactphonenumber = filter_var($_POST['contactphonenumber'], FILTER_DEFAULT);
$chaptername = filter_var($_POST['chaptername'], FILTER_DEFAULT);
$regionname = filter_var($_POST['regionname'], FILTER_DEFAULT);
//Geting Data
$txtId = randomCode(10);



try {
    $stmt = $db->prepare("INSERT INTO tbl_chapters ( country, associationid, address, email, personName, contactLastName, contactphonenumber, chaptername, accountstatus, accountemail, regionname) VALUES (  ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->execute([$txtCountry, $associationname, $address, $email, $personname, $contactLastName, $contactphonenumber, $chaptername, '0', '', $regionname]);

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
