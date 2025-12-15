<?php
require_once '../config.php';

$statusCode = 0;
$statusMsg = '';


use Aws\DynamoDb\Exception\DynamoDbException;



// CSRF Protection
$token = filter_var($_POST['CSRF_TOKEN'], FILTER_DEFAULT);
if (!$token || $token !== $_SESSION['CSRF_TOKEN']) {
    echo '<p class="error">Error: invalid form submission</p>';
    header($_SERVER['SERVER_PROTOCOL'] . ' 405 Method Not Allowed');
    exit;
}

// // Geting data
// $country = filter_var($_POST['country'], FILTER_DEFAULT);
// $city = filter_var($_POST['city'], FILTER_DEFAULT);


// $tableName = 'medpro-country-city';

// $key = [
//     'country' => ['S' => $country],
//     'city' => ['S' => $city],// Replace with the primary key value of the item to update
// ];

// $params = [
//     'TableName' => $tableName,
//     'Key' => $key
// ];


// try {
//     // Attempt to delete the item
//     $result = $dynamoDb->deleteItem($params);
//    // echo 'Item deleted successfully.'; // Output success message
// } catch (DynamoDbException $e) {
//     // echo 'Unable to delete item: ' . $e->getMessage(); // Output error message
// }


$txtCountry = filter_var($_POST['txtCountry'], FILTER_DEFAULT);
$txtCity = filter_var($_POST['txtCity'], FILTER_DEFAULT);
$jsonValue = "[" .  $txtCity . "]";

//Data Insert
$putClinicInfo = [
    'TableName' => 'medpro-country-city',
    'Item' => [
        'country' => ['S' => $txtCountry],
        'city' => ['S' => $jsonValue],

    ],
];

//Data Insert
try {

    $result = $dynamoDb->putItem($putClinicInfo);

    $statusCode = 200;
    $statusMsg = "success";
} catch (DynamoDbException $e) {
    $statusCode = 500;
    $statusMsg = $e->getMessage();
}

$responce = new stdClass();
$responce->code = $statusCode;
$responce->message = $statusMsg;

print_r(json_encode($responce, true));