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
$txtCountry = filter_var($_POST['txtCountry'], FILTER_DEFAULT);
$catname = filter_var($_POST['catname'], FILTER_DEFAULT);
// $associationname = filter_var($_POST['associationname'], FILTER_DEFAULT);
$address = filter_var($_POST['address'], FILTER_DEFAULT);
$email = filter_var($_POST['email'], FILTER_DEFAULT);
$personname = filter_var($_POST['personname'], FILTER_DEFAULT);
$contactphonenumber = filter_var($_POST['contactphonenumber'], FILTER_DEFAULT);
$chaptername = filter_var($_POST['chaptername'], FILTER_DEFAULT);
$chapterid = filter_var($_POST['chapterid'], FILTER_DEFAULT);




$tableName = 'medpro-chapters';

$key = [
    'id' => ['S' => $chapterid], // Replace with the primary key value of the item to update
];

$updateExpression = 'set #attrcountry = :attrValue , #attrcategory = :attrcategoryValue, #attraddress = :attraddressValue, #attremail = :attremailValue, #attrpersonName = :attrpersonNameValue, #attrcontactphonenumber = :attrcontactphonenumberValue, #attrchaptername = :attrchapternameValue'; // Replace with your update expression
$expressionAttributeNames = [
    // '#attrid' => 'id',
    '#attrcountry' => 'country',
    '#attrcategory' => 'category',
    '#attraddress' => 'address',
    '#attremail' => 'email',
    '#attrpersonName' => 'personName',
    '#attrcontactphonenumber' => 'contactphonenumber',
    '#attrchaptername' => 'chaptername' // Replace with the attribute name to update
];
$expressionAttributeValues = [
    // ':attridValue' => ['S' => $txtId],
    ':attrValue' => ['S' => $txtCountry],
    ':attrcategoryValue' => ['S' => $catname],
    ':attraddressValue' => ['S' => $address],
    ':attremailValue' => ['S' => $email],
    ':attrpersonNameValue' => ['S' => $personname],
    ':attrcontactphonenumberValue' => ['S' => $contactphonenumber],
    ':attrchapternameValue' => ['S' => $chaptername],
    // Replace with the new value
];


$params = [
    'TableName' => $tableName,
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
