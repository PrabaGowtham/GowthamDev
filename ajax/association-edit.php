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
$txtFirstName = filter_var($_POST['txtFirstName'], FILTER_DEFAULT);
$txtLastName = filter_var($_POST['txtLastName'], FILTER_DEFAULT);
$txtEmail = filter_var($_POST['txtEmail'], FILTER_DEFAULT);
$txtPhone = filter_var($_POST['txtPhone'], FILTER_DEFAULT);
$txtCountry = filter_var($_POST['txtCountry'], FILTER_DEFAULT);
$txtCity = filter_var($_POST['txtCity'], FILTER_DEFAULT);
$txtPostCode = filter_var($_POST['txtPostCode'], FILTER_DEFAULT);
$txtAddress = filter_var($_POST['txtAddress'], FILTER_DEFAULT);
$catname = ' ';
$associationname = filter_var($_POST['associationname'], FILTER_DEFAULT);
$id = filter_var($_POST['id'], FILTER_DEFAULT);
//Geting Data

$result = $dynamoDb->getItem([
    'TableName' => 'medpro-association',
    'Key' => [
        'id' => ['S' => $id]
    ]
]);
if (isset($result['Item'])) {
    $category = $result['Item']['category']['S'];
} else {
    $category = '';
}

//Data Retrive
$userInfo = [
    'TableName' => 'medpro-association',
    'FilterExpression' => 'email = :email',
    'ExpressionAttributeValues' => [
        ':email' => ['S' => $txtEmail],
    ],
];
//Data Retrive

$result = $dynamoDb->scan($userInfo);
if (isset($result['Items'])) {
    $userRetrieve = $result['Items'];
} else {
    $userRetrieve = array();
}


$key = [
    'id' => ['S' => $id],
];

$updateExpression = 'set #associationName = :attrassociationNameValue, 
 #firstName = :firstNameValue, #lastName = :lastNameValue, #email = :emailValue, #phone = :phoneValue, #city = :cityValue,
 #postCode = :postCodeValue, #address = :addressValue,  #category = :categoryValue,  #country = :countryValue';
$expressionAttributeNames = [
    '#associationName' => 'associationName',
    '#firstName' => 'firstName',
    '#lastName' => 'lastName',
    '#email' => 'email',
    '#phone' => 'phone',
    '#city' => 'city',
    '#postCode' => 'postCode',
    '#address' => 'address',
    '#category' => 'category',
    '#country' => 'country',
];
$expressionAttributeValues = [
    ':attrassociationNameValue' => ['S' => $associationname],
    ':firstNameValue' => ['S' => $txtFirstName],
    ':lastNameValue' => ['S' => $txtLastName],
    ':emailValue' => ['S' => $txtEmail],
    ':phoneValue' => ['S' => $txtPhone],
    ':cityValue' => ['S' => $txtCity],
    ':postCodeValue' => ['S' => $txtPostCode],
    ':addressValue' => ['S' => $txtAddress],
    ':categoryValue' => ['S' => $category],
    ':countryValue' => ['S' => $txtCountry],
];


$params = [
    'TableName' => 'medpro-association',
    'Key' => $key,
    'UpdateExpression' => $updateExpression,
    'ExpressionAttributeNames' => $expressionAttributeNames,
    'ExpressionAttributeValues' => $expressionAttributeValues,
    'ReturnValues' => 'ALL_NEW' // Replace with the desired return values
];



try {
    $result = $dynamoDb->updateItem($params);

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
