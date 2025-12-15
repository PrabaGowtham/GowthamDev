
<?php
require_once '../config.php';

use Aws\S3\Exception\S3Exception;
// Print the file data

// Use the file data as needed

$image = filter_var($_POST['images'], FILTER_DEFAULT);
$txtId = randomCode(10);

try {
    $s3 = new Aws\S3\S3Client([
        'version' => 'latest',
        'region' => 'ap-southeast-1',
        'credentials' => [
            'key' => DB_KEY,
            'secret' => DB_SC_KEY,
        ],
    ]);

    $bucket = 'static.medicalprosoftware.com';

    $result = $s3->putObject([
        'Bucket' => $bucket,
        'Key' => 'admin-media/' . $txtId . '.png',
        //'ContentType' => 'application/pdf',
        'SourceFile' => $image,
    ]);
  
} catch (S3Exception $e) {
    echo 'Error uploading content to S3: ' . $e->getMessage();
} catch (\Exception $e) {
    echo 'Error uploading content to S3: ' . $e->getMessage();
}

?>