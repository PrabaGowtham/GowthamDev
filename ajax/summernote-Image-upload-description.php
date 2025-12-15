<?php
require_once '../config.php';
$statusCode = 0;
$statusMsg = '';
$imageUrl = '';

use Aws\DynamoDb\Exception\DynamoDbException;
use Aws\S3\Exception\S3Exception;


$hashcode = randomText(10);
//Geting Data
$tempFileLocation = $_FILES['image']['tmp_name'];
//Geting Data
$s3 = new Aws\S3\S3Client([
    'version' => 'latest',
    'region' => 'ap-southeast-1',
    'credentials' => [
        'key' => DB_KEY,
        'secret' => DB_SC_KEY,
    ],
]);

try {

    $bucket = "medproasia-public";

    $result = $s3->putObject([
        'Bucket' => $bucket,
        'Key' => 'summernote-images/' . $hashcode . '.png',  
        'SourceFile' => $tempFileLocation,
    ]);
} catch (S3Exception $e) {
    // $logger->error($e->getMessage());
} catch (\Exception $e) {
 // $logger->error($e->getMessage());
}
$imageUrl .= "https://medproasia-public.s3.ap-southeast-1.amazonaws.com/summernote-images/" .$hashcode.".png";

//Data Insert

try {
    $statusCode = 200;
    $statusMsg = "success";
} catch (DynamoDbException $e) {
    $statusCode = 500;
    // $logger->error($e->getMessage());
}

$responce = new stdClass();
$responce->code = $statusCode;
$responce->message = $statusMsg;
$responce->imageUrl = $imageUrl;
print_r(json_encode($responce, true));


   
