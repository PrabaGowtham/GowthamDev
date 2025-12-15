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

// Getting Data
$keyCategory = filter_var($_POST['keyCategory'], FILTER_DEFAULT);

$systemConfigurationData = filter_var($_POST['systemConfigurationData'], FILTER_DEFAULT);

try {
    $hashId = md5($keyCategory . $systemConfigurationData . date('dmYHis'));

    $putClinicInfo = [
        'TableName' => 'medpro-systemconf',
        'Item' => [
            'categoryName' => ['S' => $keyCategory],
            'id' => ['S' => $hashId],
            'systemConfigurationData' => ['S' => $systemConfigurationData],
        ],
    ];

    $result = $dynamoDb->putItem($putClinicInfo);

    $statusCode = 200;
    $statusMsg = "success";
} catch (DynamoDbException $e) {
    $statusCode = 500;
    $statusMsg = $e->getMessage();
}

$response = new stdClass();
$response->code = $statusCode;
$response->message = $statusMsg;

echo json_encode($response);
