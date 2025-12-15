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

// Geting data
$emailTemplateName = filter_var($_POST['emailTemplateName'], FILTER_DEFAULT);
$emailsubject = filter_var($_POST['emailsubject'], FILTER_DEFAULT);
$emailbody = filter_var($_POST['contents'], FILTER_DEFAULT);



$tableName = 'medpro-email-template';

$key = [
    'templateName' => ['S' => $emailTemplateName], // Replace with the primary key value of the item to update
];

$updateExpression = 'set #attremailsubject = :attrValue , #attremailbody = :attremailbodyValue'; // Replace with your update expression
$expressionAttributeNames = [
    '#attremailsubject' => 'subject',
    '#attremailbody' => 'body',

];
$expressionAttributeValues = [
    ':attrValue' => ['S' => $emailsubject],
    ':attremailbodyValue' => ['S' => $emailbody],
    // Replace with the new value
];


$params = [
    'TableName' => $tableName,
    'Key' => $key,
    'UpdateExpression' => $updateExpression,
    'ExpressionAttributeNames' => $expressionAttributeNames,
    'ExpressionAttributeValues' => $expressionAttributeValues,
    'ReturnValues' => 'ALL_NEW' // Replace with the desired return values
];

try {
    $result = $dynamoDb->updateItem($params);

    $statusCode = 200;
    $statusMsg = "success";
} catch (DynamoDbException $e) {
    $statusCode = 500;
    $statusMsg = $e->getMessage();
}

