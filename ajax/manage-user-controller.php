<?php
require_once '../config.php';
$statusCode = 0;
$statusMsg = '';

use Aws\DynamoDb\Exception\DynamoDbException;



//Geting Data
$txtFName = trim(filter_var($_POST['txtFName'], FILTER_DEFAULT));
$txtLastName = trim(filter_var($_POST['txtLastName'], FILTER_DEFAULT));
$txtEmail = trim(filter_var($_POST['txtEmail'], FILTER_DEFAULT));
$txtPhone = trim(filter_var($_POST['txtPhone'], FILTER_DEFAULT));
$txtCountry = trim(filter_var($_POST['txtCountry'], FILTER_DEFAULT));
$txtCity = trim(filter_var($_POST['txtCity'], FILTER_DEFAULT));
$txtAddress = trim(filter_var($_POST['txtAddress'], FILTER_DEFAULT));
$accounttype = trim(filter_var($_POST['accounttype'], FILTER_DEFAULT));
$txtPassword = trim(filter_var($_POST['txtPassword'], FILTER_DEFAULT));

if ($txtPhone == '') {
    $txtPhone = ' ';
}

if ($txtCountry == '') {
    $txtCountry = ' ';
}

if ($txtCity == '') {
    $txtCity = ' ';
}

if ($txtAddress == '') {
    $txtAddress = ' ';
}

$hashCode = numberrandomCode(10);
$hashPassword = password_hash($txtPassword, PASSWORD_BCRYPT);
$currDateTime = date('d-m-Y H:i:s');
$hashId = md5($txtEmail . date('dmYHis'));

$putClinicInfo = [
    'TableName' => 'medpro-users',
    'Item' => [
        'id' => ['S' => $hashId],
        'firstName' => ['S' => $txtFName],
        'lastName' => ['S' => $txtLastName],
        'email' => ['S' => $txtEmail],
        'webSite' => ['S' => ''],
        'overview' => ['S' => ''],
        'phone' => ['S' => $txtPhone],
        'address' => ['S' => $txtAddress],
        'country' => ['S' => $txtCountry],
        'city' => ['S' => $txtCity],
        'postalCode' => ['S' => ''],
        'password' => ['S' => $hashPassword],
        'emailverified' => ['S' => $hashCode],
        'userType' => ['S' => $accounttype],
        'lastLogin' => ['S' => ''],
        'mainSpecialization' => ['S' => '[]'],
        'subSpecialization' => ['S' => ''],
        'registerDate' => ['S' => $currDateTime],
        'activationStatus' => ['S' => 'Trial'],
        'practiceLocation' => ['S' => '[]'],
        'associations' => ['S' => '[]'],
        'sliderSlides' => ['S' => '[]'],
        'socialMedia' => ['S' => '{"facebook":"","twitter":"","instagram":"","linkdin":""}']
    ],
];



try {
    $result = $dynamoDb->putItem($putClinicInfo);
    $statusCode = 200;
    $statusMsg = "success";
} catch (DynamoDbException $e) {
    $statusCode = 500;
    $statusMsg = $e->getMessage();
}


echo json_encode([
    'statusCode' => $statusCode,
    'statusMsg' => $statusMsg,
]);
