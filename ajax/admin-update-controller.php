<?php
require_once '../config.php';
$statusCode = 0;
$statusMsg = '';
$SESS_USER_ID = $_SESSION['SESS_USER_ID'];

use Aws\DynamoDb\Exception\DynamoDbException;
// CSRF Protection
if (!isset($_POST['CSRF_TOKEN']) || !isset($_SESSION['CSRF_TOKEN']) || ($_POST['CSRF_TOKEN'] <> $_SESSION['CSRF_TOKEN'])) {
    echo '<p class="error">Error: invalid form submission</p>';
    header($_SERVER['SERVER_PROTOCOL'] . ' 405 Method Not Allowed');
    exit;
}
// CSRF Protection

//Geting Data
$txtFirstName = filter_var($_POST['txtFirstName'], FILTER_DEFAULT);
$txtLastName = filter_var($_POST['txtLastName'], FILTER_DEFAULT);
$txtWebsite = filter_var($_POST['txtWebsite'], FILTER_DEFAULT);
$txtPhone = filter_var($_POST['txtPhone'], FILTER_DEFAULT);
$txtAddress = filter_var($_POST['txtAddress'], FILTER_DEFAULT);
$txtCountry = filter_var($_POST['txtCountry'], FILTER_DEFAULT);
$txtCity = filter_var($_POST['txtCity'], FILTER_DEFAULT);
$txtPostCode = filter_var($_POST['txtPostCode'], FILTER_DEFAULT);

$txtOverview = filter_var($_POST['txtOverview'], FILTER_DEFAULT);
// $txtOverview = str_replace('.png', '.webp', $txtOverview);

//Geting Data

//Data Update
$updateExpression = 'SET firstName = :firstName, lastName = :lastName, webSite = :webSite, phone = :phone, address = :address, country = :country, city = :city, postalCode = :postalCode, overview = :overview';
$expressionAttributeValues = [
    ':firstName' => ['S' => $txtFirstName],
    ':lastName' => ['S' => $txtLastName],
    ':webSite' => ['S' => $txtWebsite],
    ':overview' => ['S' => $txtOverview],
    ':phone' => ['S' => $txtPhone],
    ':address' => ['S' => $txtAddress],
    ':country' => ['S' => $txtCountry],
    ':city' => ['S' => $txtCity],
    ':postalCode' => ['S' => $txtPostCode],
];

$putUserInfo = [
    'TableName' => 'medpro-users',
    'Key' => [
        'id' => ['S' => $SESS_USER_ID],
    ],
    'UpdateExpression' => $updateExpression,
    'ExpressionAttributeValues' => $expressionAttributeValues
];
//Data Update

try {
    $dynamoDb->updateItem($putUserInfo);
    $statusCode = 200;
    $statusMsg = "success";

    $_SESSION['SESS_USER_NAME'] = $txtFirstName;
    $_SESSION['SESS_USER_LAST_NAME'] = $txtLastName;
} catch (DynamoDbException $e) {
    $statusCode = 500;
    $statusMsg = $e->getMessage();
}

$responce = new stdClass();
$responce->code = $statusCode;
$responce->message = $statusMsg;

print_r(json_encode($responce, true));
