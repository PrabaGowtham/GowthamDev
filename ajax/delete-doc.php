<?php
require_once '../config.php'; // Require the AWS SDK for PHP

use Aws\DynamoDb\DynamoDbClient;
use Aws\DynamoDb\Exception\DynamoDbException;


try {


    $tableName = 'medpro-users';
    $a = 1;

    // AND #dateAttr BETWEEN :startDate AND :endDate

    $result = $dynamoDb->scan([
        'TableName' => $tableName,
        'FilterExpression' => '#attr = :val and #verifyattr <> :val1',
        'ExpressionAttributeNames' => [
            '#attr' => 'userType',
            // '#dateAttr' => 'registerDate' 
            '#verifyattr' => 'emailverified'
        ],
        'ExpressionAttributeValues' => [
            ':val' => ['S' => 'Doctor'],
            ':val1' => ['S' => '1'],
            // ':startDate' => ['S' => '10-05-2023'], 
            // ':endDate' => ['S' => '20-05-2023'] 
        ],
    ]);




    foreach ($result['Items'] as $item) {
        $id = $item['id']['S'];
        // Specify the name of the DynamoDB table to delete from

        // Specify the key to delete
        $key = [
            'id' => ['S' => $id], // Replace with your desired key value
        ];

        // Define the parameters for the delete operation
        $params = [
            'TableName' => 'medpro-users',
            'Key' => $key
        ];


        // Attempt to delete the item
        $result = $dynamoDb->deleteItem($params);

    }




    echo 'Item deleted successfully.'; // Output success message
} catch (DynamoDbException $e) {
    echo 'Unable to delete item: ' . $e->getMessage(); // Output error message
}
