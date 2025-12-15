<?php
require_once '../config.php';
$statusCode = 0;
$statusMsg = '';

use Aws\DynamoDb\Exception\DynamoDbException;

//Geting Data
$newpassword = filter_var($_POST['newpassword'], FILTER_DEFAULT);
$retypepassword = filter_var($_POST['retypepassword'], FILTER_DEFAULT);
$userid = filter_var($_POST['userid'], FILTER_DEFAULT);
//Geting Data





try {

            $hashPassword = password_hash($newpassword, PASSWORD_BCRYPT);

            $tableName_update = 'medpro-users';

            $key = [
                'id' => ['S' => $userid], // Replace with the primary key value of the item to update
            ];

            $updateExpression = 'set #attrpassword = :attrpasswordValue '; // Replace with your update expression
            $expressionAttributeNames = [
                // '#attrid' => 'id',
                '#attrpassword' => 'password'
            ];
            $expressionAttributeValues = [
                // ':attridValue' => ['S' => $txtId],
                ':attrpasswordValue' => ['S' => $hashPassword]
            ];


            $params = [
                'TableName' => $tableName_update,
                'Key' => $key,
                'UpdateExpression' => $updateExpression,
                'ExpressionAttributeNames' => $expressionAttributeNames,
                'ExpressionAttributeValues' => $expressionAttributeValues,
                'ReturnValues' => 'ALL_NEW' // Replace with the desired return values
            ];

            $result = $dynamoDb->updateItem($params);
            $statusCode = 200;
      
    
} catch (DynamoDbException $e) {
    $statusCode = 500;
    $statusMsg = $e->getMessage();
}



$responce = new stdClass();
$responce->code = $statusCode;
$responce->message = $statusMsg;

print_r(json_encode($responce, true));
