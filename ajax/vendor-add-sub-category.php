<?php
require_once '../config.php';
$statusCode = 0;
$statusMsg = '';

use Aws\DynamoDb\Exception\DynamoDbException;


// CSRF Protection
if (!isset($_POST['CSRF_TOKEN']) || !isset($_SESSION['CSRF_TOKEN']) || ($_POST['CSRF_TOKEN'] <> $_SESSION['CSRF_TOKEN'])) {
    echo '<p class="error">Error: invalid form submission</p>';
    header($_SERVER['SERVER_PROTOCOL'] . ' 405 Method Not Allowed');
    exit;
}
// CSRF Protection


//Geting Data
$categoryId = filter_var($_POST['categoryId'], FILTER_DEFAULT);
$subCategoryName = filter_var($_POST['subCategoryName'], FILTER_DEFAULT);
//Geting Data
$txtId = randomCode(12);

//Data Insert
$putClinicInfo = [
    'TableName' => 'medpro-vendor-subcategory',
    'Item' => [
        'id' => ['S' => $txtId],
        'categoryId' => ['S' => $categoryId],
        'subCatName' => ['S' => $subCategoryName],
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
