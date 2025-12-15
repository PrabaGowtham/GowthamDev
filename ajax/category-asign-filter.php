<?php
require_once '../config.php';

$statusCode = 0;
$statusMsg = '';


use Aws\DynamoDb\Exception\DynamoDbException;



// Geting data
$assid = filter_var($_POST['asid'], FILTER_DEFAULT);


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



try {

    $searchresult = $dynamoDb->query($searchparams);
    $totalcategory = '';
    foreach ($searchresult['Items'] as $item) {
        $dbcategory = $item['category']['S'];

        if($dbcategory == ' '){
            $totalcategory = '';
        }else{
            $newdbcat = json_decode($dbcategory, true);
            // Using a foreach loop
   
            foreach ($newdbcat as $item) {
                $totalcategory .= "
                <table class='table table-striped'>
                <tr>
                <td>$item</td>
                <td align='center'>
                <button class='btn btn-danger deletecat' id='$item'><i class='fa fa-trash' aria-hidden='true'></i></button>
                </td>
                </tr>
                </table>
               ";
                $statusCode = 200;
            }
       
        }

     
    }



} catch (DynamoDbException $e) {
    $statusCode = 500;
    $statusMsg = $e->getMessage();
}



$responce = new stdClass();
$responce->code = $statusCode;
$responce->category = $totalcategory;
$responce->message = $statusMsg;

print_r(json_encode($responce, true));
?>
