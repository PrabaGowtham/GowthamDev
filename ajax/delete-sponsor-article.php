<?php
require_once '../config.php'; // Require the AWS SDK for PHP

use Aws\DynamoDb\DynamoDbClient;
use Aws\DynamoDb\Exception\DynamoDbException;
use Aws\S3\Exception\S3Exception;



// Specify the name of the DynamoDB table to delete from
$tableName = 'medpro-sponsor-article';

$id = filter_var($_POST['id'], FILTER_DEFAULT);




// Specify the key to delete
$key = [
    'id' => ['S' => $id], // Replace with your desired key value
];

// Define the parameters for the delete operation
$params = [
    'TableName' => $tableName,
    'Key' => $key
];

try {
    // Attempt to delete the item
    $result = $dynamoDb->deleteItem($params);
    echo 'Item deleted successfully.'; // Output success message
} catch (DynamoDbException $e) {
    echo 'Unable to delete item: ' . $e->getMessage(); // Output error message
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

    $result = $s3->deleteObject([
        'Bucket' => $bucket,
        'Key' => 'sponsor-articles/' . $id . '.png'
    ]);
} catch (S3Exception $e) {
    echo 'Error uploading content to S3: ' . $e->getMessage();
} catch (\Exception $e) {
    echo 'Error uploading content to S3: ' . $e->getMessage();
}
