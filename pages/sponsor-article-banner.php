<?php

$id = $_GET['id'];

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
    $image_key = 'sponsor-articles/' . $id . '.png';

    $bucket = 'medproasia-public';
    $image_object = $s3->getObject([
        'Bucket' => $bucket,
        'Key' => 'sponsor-articles/' . $id . '.png',
    ]);
    $url = $s3->getObjectUrl($bucket, $image_key);
    echo "
    <div class='card shadow'>
    <div class ='card-body'>
    <img src=\"$url\" class='rounded mx-auto d-block'  width='40%' 
    height='30%' style='margin-top:20px;'>
    <br>
    <div>
        <div class='row'>
                <div class='col'>
                        <input class='form-control' type='file' name='file' id='fileupload' accept='.png,.jpeg,.jpg'>
                </div>

        </div>
        <div class='d-grid gap-2 d-md-flex justify-content-md-center' style='margin-top:20px;'>
        <button class='btn btn-primary me-md-2 reuploadimage' id=$id type='button'>Upload</button>
</div>
</div>
    </div>
    </div>
    ";
} catch (S3Exception $e) {
    echo 'Error uploading content to S3: ' . $e->getMessage();
} catch (\Exception $e) {
    echo 'Error uploading content to S3: ' . $e->getMessage();
}
?>

<!-- custom -->
<script src='js/custom/sponsor-article-update.js?v=<?= $cashClear ?>'></script>