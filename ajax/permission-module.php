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

$userid = filter_var($_POST['userid'], FILTER_DEFAULT);
$managedoctor = filter_var($_POST['managedoctor'], FILTER_DEFAULT);
$managelocation = filter_var($_POST['managelocation'], FILTER_DEFAULT);
$multi_select = filter_var($_POST['multi-select'], FILTER_DEFAULT);


//Data Insert
$putClinicInfo = [
    'TableName' => 'medpro-admin-permission',
    'Item' => [
        'userid' => ['S' => $userid],
        'managedoctor' => ['S' => $managedoctor],
        'managelocation' => ['S' => $managelocation],
        'permission' => ['S' => $multi_select],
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
