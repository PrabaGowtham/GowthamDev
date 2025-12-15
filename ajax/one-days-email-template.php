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
$subject = filter_var($_POST['txt1DaysSubject'], FILTER_DEFAULT);
$body = filter_var($_POST['txt1DaysEmailBody'], FILTER_DEFAULT);
$txt1DaysDefaultNote = filter_var($_POST['txt1DaysDefaultNote'], FILTER_DEFAULT);

//Data Insert
$putClinicInfo = [
    'TableName' => 'medpro-reminder-template',
    'Item' => [
        'templateName' => ['S' => '1-days-renewal-reminder'],
        'subject' => ['S' => $subject],
        'body' => ['S' => $body],
        'alertDays' => ['S' => '1'],
        'defaultNote' => ['S' => $txt1DaysDefaultNote]
    ],
];
//Data Insert

//Data Update
$updateExpression = 'SET  subject = :subject, body = :body, alertDays = :alertDays, defaultNote = :defaultNote';
$expressionAttributeValues = [
    ':subject' => ['S' => $subject],
    ':body' => ['S' => $body],
    ':alertDays' => ['S' => '1'],
    ':defaultNote' => ['S' => $txt1DaysDefaultNote]
];

$updateInfo = [
    'TableName' => 'medpro-reminder-template',
    'Key' => [
        'templateName' => ['S' => '1-days-renewal-reminder'],
    ],
    'UpdateExpression' => $updateExpression,
    'ExpressionAttributeValues' => $expressionAttributeValues
];


//Data Update

$resultReminder = $dynamoDb->getItem([
    'TableName' => 'medpro-reminder-template',
    'Key' => [
        'templateName' => ['S' => '1-days-renewal-reminder']
    ]
]);

try {
    if (isset($resultReminder['Item'])) {
        $userRetrieve = $resultReminder['Item'];
    } else {
        $userRetrieve = array();
    }

    if (count($userRetrieve) > 0) {
        $dynamoDb->updateItem($updateInfo);
    } else {
        $dynamoDb->putItem($putClinicInfo);
    }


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
