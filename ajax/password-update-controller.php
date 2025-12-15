<?php
require_once '../config.php';
$statusCode = 0;
$statusMsg = '';
$SESS_USER_ID = $_SESSION['SESS_USER_ID'];

use Aws\DynamoDb\Exception\DynamoDbException;

// CSRF Protection
$token = filter_var($_POST['CSRF_TOKEN'], FILTER_DEFAULT);
if (!$token || $token !== $_SESSION['CSRF_TOKEN']) {
    header($_SERVER['SERVER_PROTOCOL'] . ' 405 Method Not Allowed');
    exit;
}
// CSRF Protection

//Geting Data
$txtCurrentPassword = filter_var($_POST['txtCurrentPassword'], FILTER_DEFAULT);
$txtNewPassword = filter_var($_POST['txtNewPassword'], FILTER_DEFAULT);
$hashPassword = password_hash($txtNewPassword, PASSWORD_BCRYPT);
//Geting Data

//Data Retrive
$userInfo = [
    'TableName' => 'medpro-users',
    'Key' => [
        'id' => ['S' => $SESS_USER_ID]
    ]
];
//Data Retrive

//Get Doctor Info
try {
    $result = $dynamoDb->getItem($userInfo);
    $userRetrieve = $result['Item'];
} catch (DynamoDbException $e) {
    $statusCode = 500;
    $statusMsg = $e->getMessage();
    $userRetrieve = array();
}
//Get Doctor Info

//Data Update
$updateExpression = 'SET password = :password';
$expressionAttributeValues = [
    ':password' => ['S' => $hashPassword]
];

$putUserInfo = [
    'TableName' => 'medpro-users',
    'Key' => [
        'id' => ['S' => $SESS_USER_ID],
    ],
    'UpdateExpression' => $updateExpression,
    'ExpressionAttributeValues' => $expressionAttributeValues
];
//Data Update




if (count($userRetrieve) > 0) {
    $encryptPassword = $userRetrieve['password']['S'];
    if (password_verify($txtCurrentPassword, $encryptPassword)) {
        try {
            $dynamoDb->updateItem($putUserInfo);
            $statusCode = 200;
            $statusMsg = "success";
        } catch (DynamoDbException $e) {
            $statusCode = 500;
            $statusMsg = $e->getMessage();
        }
    } else {
        $statusCode = 401;
        $statusMsg = 'wrong password';
    }
} else {
    $statusCode = 404;
    $statusMsg = 'user not found';
}

$responce = new stdClass();
$responce->code = $statusCode;
$responce->message = $statusMsg;
print_r(json_encode($responce, true));
