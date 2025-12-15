<?php
require_once '../config.php';


use Aws\DynamoDb\Exception\DynamoDbException;


$id = filter_var($_POST['id'], FILTER_DEFAULT);

$tableName = 'medpro-sponsor-article';
$key = [
    'id' => ['S' => $id]
];

$updateExpression = 'set pinStatus = :val1';
$expressionAttributeValues = [
    ':val1' => ['S' => 'YES'],
];

$params = [
    'TableName' => $tableName,
    'Key' => $key,
    'UpdateExpression' => $updateExpression,
    'ExpressionAttributeValues' => $expressionAttributeValues
];

try {
    $result = $dynamoDb->updateItem($params);
    echo "Item updated successfully.\n";
} catch (DynamoDbException $e) {
    echo "Error updating item: " . $e->getMessage() . "\n";
}
