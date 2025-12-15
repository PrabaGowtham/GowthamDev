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
$otpCode = randomCode(6);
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
        $updateExpression = 'SET passwordResetOtp = :val';
        $expressionAttributeValues = [
            ':val' => ['S' => $otpCode]
        ];
        $putUserInfo = [
            'TableName' => 'medpro-users',
            'Key' => [
                'id' => ['S' => $userId],
            ],
            'UpdateExpression' => $updateExpression,
            'ExpressionAttributeValues' => $expressionAttributeValues,
        ];
        $putResult = $dynamoDb->updateItem($putUserInfo);
        //Data Update

        $userName = $userRetrieve['firstName']['S'];

        $emailBody = "<!DOCTYPE html>
                        <html>
                        <head>
                            <meta charset='UTF-8'>
                            <title>Reset Your Password</title>
                            <style>
                            /* CSS styles for email body */
                            body {
                                font-family: Arial, sans-serif;
                                font-size: 16px;
                                line-height: 1.5;
                            }
                            h1 {
                                font-size: 24px;
                                margin-top: 0;
                            }
                            p {
                                margin-bottom: 20px;
                            }
                            button {
                                display: inline-block;
                                background-color: #007bff;
                                color: #fff;
                                padding: 10px 20px;
                                border: none;
                                border-radius: 5px;
                                font-size: 16px;
                                cursor: pointer;
                            }
                            </style>
                        </head>
                        <body>
                            <h1>Reset Your Password</h1>
                            <p>Dear $userName,</p>
                            <p>You recently requested to reset your password on our platform. To complete the process, please use the following One-Time Password (OTP) code:</p>
                            <h2 style='font-size: 32px; margin-top: 0; margin-bottom: 20px;'>$otpCode</h2>
                            <p>Please enter this code on the password reset page to create a new password. This code will expire in 30 minutes for security purposes, so be sure to use it promptly.</p>
                            <p>If you didn't request a password reset, please ignore this email or contact our support team for assistance.</p>
                            <p>Best regards,</p>
                            <p>The MedicalPro Team</p>
                        </body>
                        </html>";

        $emailReturn = sendEmail($emailBody, 'Reset Your Password on MedicalPro - Use the OTP Code', $txtEmail);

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
