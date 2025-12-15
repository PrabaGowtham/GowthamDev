<?php
set_time_limit(5000); //increase the execution timeout in php
require_once '../config.php';
$statusCode = 0;
$statusMsg = '';

use Aws\DynamoDb\Exception\DynamoDbException;


try {

    $tableName = 'medpro-users';
    $i = 1;

    $result = $dynamoDb->scan([
        'TableName' => $tableName,
        'FilterExpression' => '#attr = :val ',
        'ExpressionAttributeNames' => [
            '#attr' => 'userType',
        ],
        'ExpressionAttributeValues' => [
            ':val' => ['S' => 'Doctor'],
        ],
    ]);

    foreach ($result['Items'] as $item) {
        $id = $item['id']['S'];
        $email = $item['email']['S'];
        $firstName = $item['firstName']['S'];
        $lastName = $item['lastName']['S'];


        $url = BREVO_URL;

        $data = array(
            "email" => $email,
            'attributes' => [['FIRSTNAME' => $firstName, 'LASTNAME' => $lastName]], 
            "listIds" => [BREVO_LIST_ID]
        );

        $headers = array(
            "Content-Type: application/json",
            "Accept: application/json",
            "api-key: " . BREVO_API_KEY
        );

        // Initialize cURL session
        $ch = curl_init();

        // Set cURL options
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);


        $response = curl_exec($ch);


        if (curl_errno($ch)) {
            echo 'cURL error: ' . curl_error($ch);
        }


        curl_close($ch);


        echo $response;

        $responseArray = json_decode($response, true); // Decoding JSON into an associative array


        if ($responseArray !== null) {
            if (isset($responseArray['message'])) {
                $message = $responseArray['message'];
               if($message == 'Contact already exist'){


               }else{

                    //update User DB
                    $key = [
                        'id' => ['S' => $id], // Replace with the primary key value of the item to update
                    ];

                    $updateExpression = 'set #attrbrevo = :attrbrevoValue'; // Replace with your update expression
                    $expressionAttributeNames = [
                        '#attrbrevo' => 'brevo'

                    ];
                    $expressionAttributeValues = [
                        ':attrbrevoValue' => ['S' => '1']

                    ];


                    $params = [
                        'TableName' => 'medpro-users',
                        'Key' => $key,
                        'UpdateExpression' => $updateExpression,
                        'ExpressionAttributeNames' => $expressionAttributeNames,
                        'ExpressionAttributeValues' => $expressionAttributeValues,
                        'ReturnValues' => 'ALL_NEW' // Replace with the desired return values
                    ];



                    $result = $dynamoDb->updateItem($params);
//update User DB
               }
            } else {
                echo "Message not found in the response.";
            }
        } else {
            echo "Invalid JSON response.";
        }


    }


} catch (DynamoDbException $e) {
    $statusCode = 500;
    $statusMsg = $e->getMessage();
}

