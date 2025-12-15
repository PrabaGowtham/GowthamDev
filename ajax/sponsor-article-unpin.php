<?php
require_once '../config.php';

$statusCode = 0;
$statusMsg = '';


use Aws\DynamoDb\Exception\DynamoDbException;



// Geting data
$id = filter_var($_POST['id'], FILTER_DEFAULT);

$tableName = 'medpro-sponsor-article';

$key = [
    'id' => ['S' => $id], // Replace with the primary key value of the item to update
];

$updateExpression = 'set #attrpinstatus = :attrpinstatusValue'; // Replace with your update expression
$expressionAttributeNames = [
    '#attrpinstatus' => 'pinStatus'
];
$expressionAttributeValues = [
    ':attrpinstatusValue' => ['S' => 'NO'],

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
