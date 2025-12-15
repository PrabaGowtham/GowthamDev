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
$txtPassword = filter_var($_POST['txtNewPassword'], FILTER_DEFAULT);
$hashPassword = password_hash($txtPassword, PASSWORD_BCRYPT);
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
        $userId = $userRetrieve['id']['S'];

        //Data Update
        $updateExpression = 'SET password = :val';
        $expressionAttributeValues = [
            ':val' => ['S' => $hashPassword]
        ];

        $putUserInfo = [
            'TableName' => 'medpro-users',
            'Key' => [
                'id' => ['S' => $userId],
            ],
            'UpdateExpression' => $updateExpression,
            'ExpressionAttributeValues' => $expressionAttributeValues
        ];
        //Data Update
        $putResult = $dynamoDb->updateItem($putUserInfo);

        $userName = $userRetrieve['firstName']['S'];

        $emailBody = "<!DOCTYPE html>
                        <html lang='en'>
                        <head>
                            <meta charset='UTF-8'>
                            <title>Password Changed</title>
                        </head>
                        <body>
                            <p>Hello $userName,</p>
                            
                            <p>This email is to confirm that your password for MedicalPro has been changed successfully.</p>
                            
                            <p>If you did not make this change, please contact our support team immediately.</p>
                            
                            <p>Thank you,</p>
                            <p>The MedicalPro Team</p>
                        </body>
                        </html>";

        $emailReturn = sendEmail($emailBody, 'Password Successfully Changed on MedicalPro', $txtEmail);

        $statusCode = 200;
        $statusMsg = "success";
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
