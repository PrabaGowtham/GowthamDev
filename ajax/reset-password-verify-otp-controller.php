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
$txtEmail = filter_var($_POST['txtForgotEmail'], FILTER_DEFAULT);
$txtOtp = filter_var($_POST['txtVerifyOtp'], FILTER_DEFAULT);
//Geting Data

//Data Retrive
$userInfo = [
    'TableName' => 'medpro-users',
    'FilterExpression' => 'email = :email',
    'ExpressionAttributeValues' => [
        ':email' => ['S' => $txtEmail],
    ],
];
//Data Retrive

try {
    $result = $dynamoDb->scan($userInfo);
    if (isset($result['Items'])) {
        $userRetrieve = $result['Items'];
    } else {
        $userRetrieve = array();
    }

    if (count($userRetrieve) > 0) {
        $userRetrieve = $userRetrieve[0];
        $dbOtp = $userRetrieve['passwordResetOtp']['S'];

        if ($dbOtp == $txtOtp) {
            $statusMsg = "success";
        } else {
            $statusMsg = "fail";
        }

        $statusCode = 200;
    } else {
        $statusCode = 404;
        $statusMsg = 'user not found';
    }
} catch (DynamoDbException $e) {
    $statusCode = 500;
    $statusMsg = $e->getMessage();
}

$responce = new stdClass();
$responce->code = $statusCode;
$responce->message = $statusMsg;

print_r(json_encode($responce, true));
