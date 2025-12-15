<?php
require_once '../config.php';
$statusCode = 0;
$statusMsg = '';

use Aws\DynamoDb\Exception\DynamoDbException;


// CSRF Protection
$token = filter_var($_POST['CSRF_TOKEN'], FILTER_DEFAULT);
if (!$token || $token !== $_SESSION['CSRF_TOKEN']) {
    echo '<p class="error">Error: invalid form submission</p>';
    header($_SERVER['SERVER_PROTOCOL'] . ' 405 Method Not Allowed');
    exit;
}
// CSRF Protection

//Geting Data
$subject = filter_var($_POST['emailsubject'], FILTER_DEFAULT);
$body = filter_var($_POST['contents'], FILTER_DEFAULT);
$signupemail = filter_var($_POST['signupemail'], FILTER_DEFAULT);


//Data Insert
$putClinicInfo = [
    'TableName' => 'medpro-email-template',
    'Item' => [
        'templateName' => ['S' => $signupemail],
        'subject' => ['S' => $subject],
        'body' => ['S' => $body],
    ],
];
//Data Insert

try {

    $putResult = $dynamoDb->putItem($putClinicInfo);

    $statusCode = 200;
    $statusMsg = "success";
} catch (DynamoDbException $e) {
    $statusCode = 500;
    $statusMsg = $e->getMessage();
}

$responce = new stdClass();
$responce->code = $statusCode;
$responce->message = $statusMsg;

print_r(json_encode($responce, true));