<?php
require_once '../config.php'; // Require the AWS SDK for PHP

use Aws\DynamoDb\DynamoDbClient;
use Aws\DynamoDb\Exception\DynamoDbException;




$id = filter_var($_POST['id'], FILTER_DEFAULT);
$email = filter_var($_POST['email'], FILTER_DEFAULT);

//Data Retrive
$userInfo = [
    'TableName' => 'medpro-users',
    'FilterExpression' => 'chapterid = :chapterid',
    'ExpressionAttributeValues' => [
        ':chapterid' => ['S' => $id],
    ],
];

//Data Retrive

try {

    // Specify the name of the DynamoDB table to delete from
    $tableName = 'medpro-chapters';

    // Specify the key to delete
    $key = [
        'id' => ['S' => $id], // Replace with your desired key value
    ];

    // Define the parameters for the delete operation
    $params = [
        'TableName' => $tableName,
        'Key' => $key
    ];

    $result = $dynamoDb->scan($userInfo);
    if (isset($result['Items'])) {
        $userRetrieve = $result['Items'];
    } else {
        $userRetrieve = array();
    }

    if (count($userRetrieve) > 0) {
        $userRetrieve = $userRetrieve[0];

        $userid = $userRetrieve['id']['S'];

        // Specify the key to delete
        $user_key = [
            'id' => ['S' => $userid], // Replace with your desired key value
        ];

        // Define the parameters for the delete operation
        $delete_params = [
            'TableName' => 'medpro-users',
            'Key' => $user_key
        ];

        $blogger_tableName = 'medpro-blogger';
        $chapter_result = $dynamoDb->scan([
                'TableName' => $blogger_tableName,
                'FilterExpression' => '#attr = :val ',
                'ExpressionAttributeNames' => [
                    '#attr' => 'Type',

                ],
                'ExpressionAttributeValues' => [
                    ':val' => ['S' => 'association'],

                ],
            ]);

        foreach ($chapter_result['Items'] as $chapter_item) {
            if (array_key_exists('chapterid', $chapter_item)) {
                $chapterid = $chapter_item['chapterid']['S'];
                $ass_id = $chapter_item['id']['S'];
              
                if($chapterid == $id){
                    $delete_chapterkey = [
                        'id' => ['S' => $ass_id], // Replace with your desired key value
                      
                    ];
                    echo $ass_id;
                    // Define the parameters for the delete operation
                    $deletechapter_params = [
                        'TableName' => 'medpro-blogger',
                        'Key' => $delete_chapterkey
                    ];
                    $deletechapter = $dynamoDb->deleteItem($deletechapter_params);
                }else{

                }
            }
        }

        $delete = $dynamoDb->deleteItem($delete_params);
        // Attempt to delete the item
        $result = $dynamoDb->deleteItem($params);
        
    }else{
        $result = $dynamoDb->deleteItem($params);
    }
  

   
  


    echo 'Item deleted successfully.'; // Output success message
} catch (DynamoDbException $e) {
    echo 'Unable to delete item: ' . $e->getMessage(); // Output error message
}
