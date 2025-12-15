<?php
require_once '../config.php';
$statusCode = 0;
$statusMsg = '';

use Aws\DynamoDb\Exception\DynamoDbException;

$emailExists = false;
// CSRF Protection
// $token = filter_var($_POST['CSRF_TOKEN'], FILTER_DEFAULT);
// if (!$token || $token !== $_SESSION['CSRF_TOKEN']) {
//     echo '<p class="error">Error: invalid form submission</p>';
//     header($_SERVER['SERVER_PROTOCOL'] . ' 405 Method Not Allowed');
//     exit;
// }
// CSRF Protection


$emailToCheck = filter_var(trim($_POST['txtEmail']), FILTER_SANITIZE_EMAIL);
$accessUserTypes = ['superAdmin', 'staffAdmin'];

try {
    $result = $dynamoDb->scan([
        'TableName' => 'medpro-users',
        'FilterExpression' => 'email = :emailVal',
        'ExpressionAttributeValues' => [
            ':emailVal' => ['S' => $emailToCheck]
        ],
        'ProjectionExpression' => 'email, userType'
    ]);

    if (!empty($result['Items'])) {
        foreach ($result['Items'] as $userRetrieve) {
            if (isset($userRetrieve['userType']['S']) && in_array($userRetrieve['userType']['S'], $accessUserTypes)) {
                $emailExists = true;
                $statusMsg = "Email already exists for specified user type.";
                break;
            }
        }

        if (!$emailExists) {
            $statusMsg = "Email exists but not for an allowed user type.";
        }
    } else {
        $statusMsg = "Email is available.";
    }

    $statusCode = 200;
} catch (DynamoDbException $e) {
    $statusCode = 500;
    $statusMsg = "DynamoDB error: " . $e->getMessage();
}

echo json_encode([
    'statusCode' => $statusCode,
    'message' => $statusMsg,
    'exists' => $emailExists
]);