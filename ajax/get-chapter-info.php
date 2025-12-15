<?php
require_once '../config.php';
$statusCode = 0;
$statusMsg = '';
$SESS_USER_ID = $_SESSION['SESS_USER_ID'];

use Aws\DynamoDb\Exception\DynamoDbException;
use Aws\Exception\AwsException;

$chapterid = filter_var($GET['chapterid'], FILTER_DEFAULT);
//Data Retrive
$userInfo = [
    'TableName' => 'medpro-chapters',
    'Key' => [
        'id' => ['S' => $chapterid]
    ]
];
//Data Retrive

//Get Doctor Info
try {
    $result = $dynamoDb->getItem($userInfo);
    $userRetrieve = $result['Item'];
    $statusCode = 200;
    $statusMsg = 'Success';
} catch (DynamoDbException $e) {
    $statusCode = 500;
    $statusMsg = $e->getMessage();
    $userRetrieve = array();
    $docCountry = 'Singapore';
    $mainSpecialization = array();
}
//Get Doctor Info

$responce = new stdClass();
$responce->code = $statusCode;
$responce->message = $statusMsg;
$responce->userData = json_encode($userRetrieve);

print_r(json_encode($responce, true));
