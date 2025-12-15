<?php
require_once '../config.php';
$statusCode = 0;
$statusMsg = '';

use Aws\DynamoDb\Exception\DynamoDbException;




//Geting Data
$txtFName = filter_var($_POST['txtFName'], FILTER_DEFAULT);
$empid = filter_var($_POST['empid'], FILTER_DEFAULT);
$txtLastName = filter_var($_POST['txtLastName'], FILTER_DEFAULT);
$txtEmail = filter_var($_POST['txtEmail'], FILTER_DEFAULT);
$txtPhone = filter_var($_POST['txtPhone'], FILTER_DEFAULT);
$txtCountry = filter_var($_POST['txtCountry'], FILTER_DEFAULT);
$txtCity = filter_var($_POST['txtCity'], FILTER_DEFAULT);
$txtAddress = filter_var($_POST['txtAddress'], FILTER_DEFAULT);
$accounttype = filter_var($_POST['accounttype'], FILTER_DEFAULT);
//Geting Data

if($txtCity == ''){
    $txtCity = ' ';
}

$userInfo = [
    'TableName' => 'medpro-users',
    'FilterExpression' => 'id = :id',
    'ExpressionAttributeValues' => [
        ':id' => ['S' => $empid],
    ],
];

$newuserInfo = [
    'TableName' => 'medpro-users',
    'FilterExpression' => 'email = :email',
    'ExpressionAttributeValues' => [
        ':email' => ['S' => $txtEmail],
    ],
];

$newresult = $dynamoDb->scan($newuserInfo);
if (isset($newresult['Items'])) {
    $newuserRetrieve = $newresult['Items'];
} else {
    $newuserRetrieve = array();
}

$result = $dynamoDb->scan($userInfo);
if (isset($result['Items'])) {
    $userRetrieve = $result['Items'];
} else {
    $userRetrieve = array();
}

$userRetrieve = $userRetrieve[0];

$key = [
    'id' => ['S' => $empid], // Replace with the primary key value of the item to update
];

$updateExpression = 'set #attrfirstName = :firstNameValue, #attrlastName = :lastNameValue, #attremail = :emailValue , #attrphone = :phoneValue,  #attraddress = :addressValue ,  #attrcountry = :countryValue ,  #attrcity = :cityValue ,  #attruserType = :userTypeValue'; // Replace with your update expression
$expressionAttributeNames = [
    '#attrfirstName' => 'firstName',
    '#attrlastName' => 'lastName',
    '#attremail' => 'email',
    '#attrphone' => 'phone',
    '#attraddress' => 'address',
    '#attrcountry' => 'country',
    '#attrcity' => 'city',
    '#attruserType' => 'userType'

];
$expressionAttributeValues = [
    ':firstNameValue' => ['S' => $txtFName],
    ':lastNameValue' => ['S' => $txtLastName],
    ':emailValue' => ['S' => $txtEmail],
    ':phoneValue' => ['S' => $txtPhone],
    ':addressValue' => ['S' => $txtAddress],
    ':countryValue' => ['S' => $txtCountry],
    ':cityValue' => ['S' => $txtCity],
    ':userTypeValue' => ['S' => $accounttype],

];


$params = [
    'TableName' => 'medpro-users',
    'Key' => $key,
    'UpdateExpression' => $updateExpression,
    'ExpressionAttributeNames' => $expressionAttributeNames,
    'ExpressionAttributeValues' => $expressionAttributeValues,
    'ReturnValues' => 'ALL_NEW' // Replace with the desired return values
];


try {
    if ($userRetrieve['email']['S'] == $txtEmail) {
        $result = $dynamoDb->updateItem($params);
        $statusCode = 200;
    }else if (count($newuserRetrieve) > 0) {

        $statusCode = 505;
        $statusMsg = 'already registred';
    } else {
        $result = $dynamoDb->updateItem($params);
        $statusCode = 200;
    }

   


    $statusMsg = "success";
} catch (DynamoDbException $e) {
    $statusCode = 500;
    $statusMsg = $e->getMessage();
}

$responce = new stdClass();
$responce->code = $statusCode;
$responce->message = $statusMsg;

print_r(json_encode($responce, true));
