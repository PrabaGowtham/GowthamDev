<?php
require_once '../config.php';

$id = filter_var($_POST['id'], FILTER_DEFAULT);
$image = filter_var($_POST['fileupload'], FILTER_DEFAULT);
use Aws\S3\Exception\S3Exception;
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

    $deleteresult = $s3->deleteObject([
        'Bucket' => $bucket,
        'Key' => 'blog-updates/' . $id.'.png'
    ]);

} catch (S3Exception $e) {
    echo 'Error uploading content to S3: ' . $e->getMessage();
} catch (\Exception $e) {
    echo 'Error uploading content to S3: ' . $e->getMessage();
}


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
        'Key' => 'blog-updates/' . $id.'.png',
        'SourceFile' => $image,
    ]);
} catch (S3Exception $e) {
    echo 'Error uploading content to S3: ' . $e->getMessage();
} catch (\Exception $e) {
    echo 'Error uploading content to S3: ' . $e->getMessage();
}

?>