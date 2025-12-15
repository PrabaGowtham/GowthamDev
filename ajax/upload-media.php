<?php
// require '../config.php';
// $userId = $_SESSION['SESS_USER_ID'];

// use Aws\S3\Exception\S3Exception;

// try {
//     $s3 = new Aws\S3\S3Client([
//         'version' => 'latest',
//         'region' => 'ap-southeast-1',
//         'credentials' => [
//               'key' => DB_KEY,
            // 'secret' => DB_SC_KEY,
//         ],
//     ]);

//     $bucket = 'medproasia-public';
//     $data = $_POST["formFile"];
//     $imageArray1 = explode(";", $data);
//     $imageArray2 = explode(",", $imageArray1[1]);
//     $imgData = base64_decode($imageArray2[1]);
//     $tmpFile = tempnam(sys_get_temp_dir(), 'png');
//     file_put_contents($tmpFile, $imgData);
//     $filename = $formFile . '.png';

//     $result = $s3->putObject([
//         'Bucket' => $bucket,
//         'Key' => 'admin-media/' . $filename,
//         'SourceFile' => $tmpFile,
//         'ContentType' => 'image/png',
//     ]);
//     unlink($tmpFile);
// } catch (S3Exception $e) {
//     echo 'Error uploading content to S3: ' . $e->getMessage();
// } catch (\Exception $e) {
//     echo 'Error uploading content to S3: ' . $e->getMessage();
// }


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

$bloggerhead = filter_var($_POST['bloggerhead'], FILTER_DEFAULT);
$contents = filter_var($_POST['contents'], FILTER_DEFAULT);



$txtId = randomCode(10);
//Data Insert
$putClinicInfo = [
    'TableName' => 'medpro-blogger',
    'Item' => [
        'id' => ['S' => $txtId],
        'bloggerhead' => ['S' => $bloggerhead],
        'bloggerdetails' => ['S' => $contents],
    ],
];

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
