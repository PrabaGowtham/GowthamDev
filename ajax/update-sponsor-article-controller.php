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
$bloggerhead = filter_var($_POST['bloggerhead'], FILTER_DEFAULT);
$bloggerbody = filter_var($_POST['contents'], FILTER_DEFAULT);
$Category = filter_var($_POST['Category'], FILTER_DEFAULT);
$id = filter_var($_POST['id'], FILTER_DEFAULT);
$current_date = date("Y-m-d");


$tableName = 'medpro-sponsor-article';

$key = [
    'id' => ['S' => $id], // Replace with the primary key value of the item to update
];

$updateExpression = 'set #attrbody = :attrbodyValue , #attrcategory = :attrcategoryValue, #attrdate = :attrdateValue, #attrtitle = :attrtitleValue'; // Replace with your update expression
$expressionAttributeNames = [
    '#attrbody' => 'body',
    '#attrcategory' => 'category',
    '#attrdate' => 'date',
    '#attrtitle' => 'title',
];
$expressionAttributeValues = [
    // ':attridValue' => ['S' => $txtId],
    ':attrbodyValue' => ['S' => $bloggerbody],
    ':attrcategoryValue' => ['S' => $Category],
    ':attrdateValue' => ['S' => $current_date],
    ':attrtitleValue' => ['S' => $bloggerhead],
];


$params = [
    'TableName' => $tableName,
    'Key' => $key,
    'UpdateExpression' => $updateExpression,
    'ExpressionAttributeNames' => $expressionAttributeNames,
    'ExpressionAttributeValues' => $expressionAttributeValues,
    'ReturnValues' => 'ALL_NEW' // Replace with the desired return values
];

$result = $dynamoDb->updateItem($params);
