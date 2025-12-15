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
// CSRF Protection

//Geting Data
$icons = filter_var($_POST['icons'], FILTER_DEFAULT);
$id = filter_var($_POST['id'], FILTER_DEFAULT);
$categoryname = filter_var($_POST['categoryname'], FILTER_DEFAULT);




//Data Insert
$putClinicInfo = [
    'TableName' => 'medpro-vendor-category',
    'Item' => [
        'catId' => ['S' => $id],
        'catName' => ['S' => $categoryname],
        'faIcon' => ['S' => $icons],
    ],
];
//Data Insert

try {

    $putResult = $dynamoDb->putItem($putClinicInfo);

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
