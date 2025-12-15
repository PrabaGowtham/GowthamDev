<?php
require_once '../config.php';
$statusCode = 0;
$statusMsg = '';

use Aws\DynamoDb\Exception\DynamoDbException;



//Geting Data
$txtFName = filter_var($_POST['txtFName'], FILTER_DEFAULT);
$txtLastName = filter_var($_POST['txtLastName'], FILTER_DEFAULT);
$txtEmail = filter_var($_POST['txtEmail'], FILTER_DEFAULT);
$txtPhone = filter_var($_POST['txtPhone'], FILTER_DEFAULT);
$txtCountry = filter_var($_POST['txtCountry'], FILTER_DEFAULT);
$txtCity = filter_var($_POST['txtCity'], FILTER_DEFAULT);
$txtAddress = filter_var($_POST['txtAddress'], FILTER_DEFAULT);
$txtPassword = filter_var($_POST['txtPassword'], FILTER_DEFAULT);
$chapterid = filter_var($_POST['chapterid'], FILTER_DEFAULT);
$txtPosition = filter_var($_POST['txtPosition'], FILTER_DEFAULT);
//Get Data

if ($txtPhone == '') {
    $txtPhone = '';
}

if ($txtCountry == '') {
    $txtCountry = '';
}

if ($txtCity == '') {
    $txtCity = '';
}

if ($txtAddress == '') {
    $txtAddress = '';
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
        'emailverified' => ['S' => '1'],
        'userType' => ['S' => 'chapterAdmin'],
        'lastLogin' => ['S' => ''],
        'mainSpecialization' => ['S' => '[]'],
        'subSpecialization' => ['S' => ''],
        'registerDate' => ['S' => $currDateTime],
        'activationStatus' => ['S' => 'Trial'],
        'practiceLocation' => ['S' => '[]'],
        'associations' => ['S' => '[]'],
        'chapters' => ['S' => '[]'],
        'chapterid' => ['S' => $chapterid],
        'userPosition' => ['S' => $txtPosition],
        'sliderSlides' => ['S' => '[]'],
        'socialMedia' => ['S' => '{"facebook":"","twitter":"","instagram":"","linkdin":""}']
    ],
];


$tableName_update = 'medpro-chapters';

$key = [
    'id' => ['S' => $chapterid], // Replace with the primary key value of the item to update
];

$updateExpression = 'set #attrName = :attrValue, #attraemail = :attraemailValue '; // Replace with your update expression
$expressionAttributeNames = [
    // '#attrid' => 'id',
    '#attrName' => 'accountstatus',
    '#attraemail' => 'accountemail'
];
$expressionAttributeValues = [
    // ':attridValue' => ['S' => $txtId],
    ':attrValue' => ['S' => '1'],
    ':attraemailValue' => ['S' => $txtEmail]
];


$params = [
    'TableName' => $tableName_update,
    'Key' => $key,
    'UpdateExpression' => $updateExpression,
    'ExpressionAttributeNames' => $expressionAttributeNames,
    'ExpressionAttributeValues' => $expressionAttributeValues,
    'ReturnValues' => 'ALL_NEW' // Replace with the desired return values
];



try {

    $user_params = [
        'TableName' => 'medpro-users',
        'FilterExpression' => 'email = :value',
        'ExpressionAttributeValues' => [
            ':value' => ['S' => $txtEmail],
        ],
    ];

    $user_result = $dynamoDb->scan($user_params);

    if ($user_result['Count'] > 0) {
        $statusCode = 400;
        $statusMsg = 'exit';
    } else {
        $result = $dynamoDb->putItem($putClinicInfo);
        $result = $dynamoDb->updateItem($params);

        $statusCode = 200;
        $statusMsg = "success";
    }

   
} catch (DynamoDbException $e) {
    $statusCode = 500;
    $statusMsg = $e->getMessage();
}

$responce = new stdClass();
$responce->code = $statusCode;
$responce->message = $statusMsg;
print_r(json_encode($responce, true));