<?php

use Aws\DynamoDb\Exception\DynamoDbException;

//Geting Data
$id = filter_var($_GET['id'], FILTER_DEFAULT);
try {
    $result = $dynamoDb->getItem([
        'TableName' => 'medpro-sponsor-article',
        'Key' => [
            'id' => ['S' => $id]
        ]
    ]);
    $blogger = $result['Item'];
} catch (DynamoDbException $e) {
    echo $e->getMessage();
    $blogger = array();
}
//Geting Data

$bloggerImg = "https://medproasia-public.s3.ap-southeast-1.amazonaws.com/sponsor-articles/$id.png";
$file_headers = @get_headers($bloggerImg);
if ($file_headers[0] == 'HTTP/1.1 404 Not Found' || $file_headers[0] == 'HTTP/1.1 403 Forbidden') {
    $bloggerImg = "images/artical.jpg";
}

$date = $blogger['date']['S'];
    $timestamp = strtotime($date);
    $blogDate = date('d F Y', $timestamp);
?>

<br>
<div class="card shadow   h-100">
<img src='<?= $bloggerImg ?>' class='rounded mx-auto d-block card-img-top' >
    <div class="card-body">

        <div class="row mt-3">
            <h3 class="card-title-align"><strong><?= $blogger['title']['S'] ?></strong></h3>
        </div>
        <div class="row mt-1">
            <p><?= $blogDate ?></p>
        </div>
        <hr>
        <div class="row mt-3">
            <p><?=  $blogger['body']['S'] ?></p>
        </div>
        <hr>
    </div>
</div>