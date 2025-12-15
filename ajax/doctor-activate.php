<?php
require_once '../config.php';
$statusCode = 0;
$statusMsg = '';

use Aws\DynamoDb\Exception\DynamoDbException;




//Geting Data
$id = filter_var($_POST['id'], FILTER_DEFAULT);
$firstName = filter_var($_POST['firstName'], FILTER_DEFAULT);
$lastName = filter_var($_POST['lastName'], FILTER_DEFAULT);
$txtEmail = filter_var($_POST['email'], FILTER_DEFAULT);
$hashCode = otprandomCode(10);

$tableName = 'medpro-users';

$key = [
    'id' => ['S' => $id], // Replace with the primary key value of the item to update
];

$updateExpression = 'set #attrmailverify = :attrmailverifyValue'; // Replace with your update expression
$expressionAttributeNames = [
    '#attrmailverify' => 'emailverified',
];

$expressionAttributeValues = [
    // ':attridValue' => ['S' => $txtId],
    ':attrmailverifyValue' => ['S' => $hashCode],
];


$params = [
    'TableName' => $tableName,
    'Key' => $key,
    'UpdateExpression' => $updateExpression,
    'ExpressionAttributeNames' => $expressionAttributeNames,
    'ExpressionAttributeValues' => $expressionAttributeValues,
    'ReturnValues' => 'ALL_NEW' // Replace with the desired return values
];



$currentUrl = "https";
$currentUrl .= "://" . $_SERVER['HTTP_HOST']  . "/activation.php?key=$hashCode&id=$id";

try {

    $result = $dynamoDb->updateItem($params);

    $emailBody = "<!DOCTYPE html>
        <html>
        <head>
            <meta charset='UTF-8'>
            <title>Welcome to MedicalPro!</title>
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
            .button {
                display: inline-block;
                background-color: #007bff;
                color: #fff !important;
                padding: 10px 20px;
                border: none;
                border-radius: 5px;
                font-size: 16px;
                cursor: pointer;
                text-decoration: none;
            }
            </style>
        </head>
        <body>
            <h1>Welcome to MedicalPro!</h1>
            <p>Dear $firstName $lastName,</p>
            <p>Thank you for creating your MedicalPro Doctors Account! We're excited to have you join us and can't wait for you to start exploring all the features we have to offer.</p>
            <p>Before you get started, please activate your account by clicking the button below:</p>
            <a class='button' href='$currentUrl' target='_blank'>Activate My Account</a>
            <br>
            <p>If you have any questions or need assistance, please don't hesitate to reach out to our support team. We're here to help!</p>
            <p>Best regards,</p>
            <br>
            <br>

            <p>
            MedicalPro Support Team
            <br>
            <a href='https://medicalproasia.com/' target='_blank'>www.medicalproasia.com</a>
            </p>
        </body>
        </html>
        ";
    $emailReturn = sendEmail($emailBody, 'Get Started on MedicalPro: Activate Your Account Today', $txtEmail);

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
