<?php
require_once '../config.php';

$statusCode = 0;
$statusMsg = '';


use Aws\DynamoDb\Exception\DynamoDbException;

//GETTING DATA 
$id = filter_var($_POST['vendorId'], FILTER_DEFAULT);
//GETTING DATA 

$tableName = 'medpro-vendor-users';

// Specify the key to delete
$key = [
    'id' => ['S' => $id] // Replace with your desired key value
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
    echo $e->getMessage();
}
