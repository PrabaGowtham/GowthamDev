<?php
require_once '../config.php';

$statusCode = 0;
$statusMsg = '';


use Aws\DynamoDb\Exception\DynamoDbException;



// Geting data
$assid = filter_var($_POST['assid'], FILTER_DEFAULT);
$category = filter_var($_POST['catname'], FILTER_DEFAULT);


// Define your table name
$tableName = 'medpro-association';

// Query or Scan with Key Conditions
$searchparams = [
    'TableName' => $tableName,
    'KeyConditionExpression' => '#partitionKey = :partitionValue',
    'ExpressionAttributeNames' => [
        '#partitionKey' => 'id', // Replace 'YourPartitionKey' with the actual name of your partition key attribute
    ],
    'ExpressionAttributeValues' => [
        ':partitionValue' => ['S' => $assid], // Replace 'YourPartitionKeyValue' with the value you want to filter on
    ],
];

$searchresult = $dynamoDb->query($searchparams);

foreach ($searchresult['Items'] as $item) {
    $dbcategory = $item['category']['S'];
    $newdbcat = json_decode($dbcategory, true);

    $filteredData = array_filter($newdbcat, function ($item) use ($category) {
        return $item !== $category;
    });

    $filteredData = array_values($filteredData);

    $finalasignarray = json_encode($filteredData, true);
    echo $finalasignarray;
}

$key = [
    'id' => ['S' => $assid], // Replace with the primary key value of the item to update
];

$updateExpression = 'set #attrbody = :attrcatValue'; // Replace with your update expression
$expressionAttributeNames = [
    '#attrbody' => 'category',

];
$expressionAttributeValues = [
    ':attrcatValue' => ['S' => $finalasignarray],

];


$params = [
    'TableName' => 'medpro-association',
    'Key' => $key,
    'UpdateExpression' => $updateExpression,
    'ExpressionAttributeNames' => $expressionAttributeNames,
    'ExpressionAttributeValues' => $expressionAttributeValues,
    'ReturnValues' => 'ALL_NEW' // Replace with the desired return values
];

$result = $dynamoDb->updateItem($params);
