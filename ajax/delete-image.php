<?php
require_once '../config.php'; // Require the AWS SDK for PHP

;

$s3 = new Aws\S3\S3Client([
    'version' => 'latest',
    'region' => 'ap-southeast-1',
    'credentials' => [
        'key' => DB_KEY,
        'secret' => DB_SC_KEY,
    ],
]);

$bucket = 'static.medicalprosoftware.com';
$imageKey = filter_var($_POST['image'], FILTER_DEFAULT);
$new_string = str_replace('https://s3.ap-southeast-1.amazonaws.com/static.medicalprosoftware.com/admin-media/', '', $imageKey); 

// Delete the image from the bucket
$s3->deleteObject([
    'Bucket' => $bucket,
    'Key'    => 'admin-media/' . $new_string,
]);
?>