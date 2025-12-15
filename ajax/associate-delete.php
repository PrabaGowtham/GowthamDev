<?php
require_once '../config.php'; // Require the AWS SDK for PHP

use Aws\DynamoDb\DynamoDbClient;
use Aws\DynamoDb\Exception\DynamoDbException;


try {

    // Specify the name of the DynamoDB table to delete from
    $tableName = 'medpro-association';
    $id = filter_var($_POST['id'], FILTER_DEFAULT);

    // Specify the key to delete
    $key = [
        'id' => ['S' => $id], // Replace with your desired key value
    ];

    // Define the parameters for the delete operation
    $params = [
        'TableName' => $tableName,
        'Key' => $key
    ];

    //chapter delete 

    // Specify the table name
    $chapter_tableName = 'medpro-chapters';

    // Specify the filter expression
    $filterExpression = 'associationid = :val1';

    // Specify the attribute values for the filter expression
    $expressionAttributeValues = [
        ':val1' => ['S' => $id]
    ];

    // Specify the scan parameters
    $chapter_params = [
        'TableName' => $chapter_tableName,
        'FilterExpression' => $filterExpression,
        'ExpressionAttributeValues' => $expressionAttributeValues
    ];

//end chapter delete

    // Attempt to delete the item
    $result = $dynamoDb->deleteItem($params);
    $chapter_result = $dynamoDb->scan($chapter_params);

    //chapter delete function
    foreach ($chapter_result['Items'] as $item) {
        $chapter_id = $item['id']['S'];
        $chapter_key = [
            'id' => ['S' => $chapter_id], // Replace with your desired key value
        ];
        $delete_params = [
            'TableName' => $chapter_tableName,
            'Key' => $chapter_key
        ];
        $delete = $dynamoDb->deleteItem($delete_params);
    }
    //end chapter delete function

  
    echo 'Item deleted successfully.'; // Output success message
} catch (DynamoDbException $e) {
    echo 'Unable to delete item: ' . $e->getMessage(); // Output error message
}