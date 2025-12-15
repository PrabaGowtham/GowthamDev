<?php
require_once '../config.php'; // Require the AWS SDK for PHP

use Aws\DynamoDb\DynamoDbClient;
use Aws\DynamoDb\Exception\DynamoDbException;




// Specify the name of the DynamoDB table to delete from
$tableName = 'medpro-email-template';

$id = filter_var($_POST['id'], FILTER_DEFAULT);




// Specify the key to delete
$key = [
    'templateName' => ['S' => $id]// Replace with your desired key value
];

// Define the parameters for the delete operation
$params = [
    'TableName' => $tableName,
    'Key' => $key
];

try {
    // Attempt to delete the item
    $result = $dynamoDb->deleteItem($params);
    echo 'Item deleted successfully.'; // Output success message
} catch (DynamoDbException $e) {
    echo 'Unable to delete item: ' . $e->getMessage(); // Output error message
}