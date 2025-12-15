<?php
require_once '../config.php';
$statusCode = 0;
$statusMsg = '';

use Aws\DynamoDb\Exception\DynamoDbException;
use Aws\S3\Exception\S3Exception;


// CSRF Protection

// CSRF Protection

//Geting Data

$bloggerhead = filter_var($_POST['bloggerhead'], FILTER_DEFAULT);
$contents = filter_var($_POST['contents'], FILTER_DEFAULT);
$Category = filter_var($_POST['Category'], FILTER_DEFAULT);
$image = filter_var($_POST['fileupload'], FILTER_DEFAULT);



$txtId = randomCode(10);
$current_date = date("Y-m-d");
//Data Insert
$putClinicInfo = [
    'TableName' => 'medpro-sponsor-article',
    'Item' => [
        'id' => ['S' => $txtId],
        'title' => ['S' => $bloggerhead],
        'category' => ['S' => $Category],
        'body' => ['S' => $contents],
        'date' => ['S' => $current_date],
        'pinStatus' => ['S' => 'NO'],
        'chapterid' => ['S' => ''],
        'Type' => ['S' => ''],
    ],
];



try {
    $s3 = new Aws\S3\S3Client([
        'version' => 'latest',
        'region' => 'ap-southeast-1',
        'credentials' => [
            'key' => DB_KEY,
            'secret' => DB_SC_KEY,
        ],
    ]);

    $bucket = 'medproasia-public';

    $result = $s3->putObject([
        'Bucket' => $bucket,
        'Key' => 'sponsor-articles/' . $txtId . '.png',
        'SourceFile' => $image,
    ]);
} catch (S3Exception $e) {
    echo 'Error uploading content to S3: ' . $e->getMessage();
} catch (\Exception $e) {
    echo 'Error uploading content to S3: ' . $e->getMessage();
}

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
