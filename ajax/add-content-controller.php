<?php
require_once '../config.php'; // make sure this contains DB_HOST, DB_NAME, DB_USER, DB_PASS, AWS_KEY, AWS_SECRET
$statusCode = 0;
$statusMsg = '';



// CSRF Protection here if needed

// Getting Data
$bloggerhead = filter_var($_POST['bloggerhead'], FILTER_DEFAULT);
$contents = filter_var($_POST['contents'], FILTER_DEFAULT);
$Category = filter_var($_POST['Category'], FILTER_DEFAULT);
$userCategory = filter_var($_POST['userCategory'], FILTER_DEFAULT);

$data = $_POST["fileupload"];
$imageArray1 = explode(";", $data);
$imageArray2 = explode(",", $imageArray1[1]);
$imgData = base64_decode($imageArray2[1]);
$tmpFile = tempnam(sys_get_temp_dir(), 'png');
file_put_contents($tmpFile, $imgData);

$userCategoryArray = json_decode($userCategory, true);
$arraycategory = json_decode($Category, true);

// AWS S3 Client
require '../vendor/autoload.php';
use Aws\S3\S3Client;
use Aws\Exception\AwsException;

$s3 = new S3Client([
    'version' => 'latest',
    'region' => 'ap-southeast-1',
    'credentials' => [
        'key' => DB_KEY,
        'secret' => DB_SC_KEY,
    ],
]);
$bucket = 'static.medicalprosoftware.com';

foreach ($userCategoryArray as $array) {
    $txtId = randomCode(10);
    $current_date = date("Y-m-d");
    
    // Determine table and folder
    if ($array == 'Updates') {
        $table = 'tbl_blogger';
        $folder = 'blog-updates/';
        $emailTemplate = 'publish-update-email';
    } else if ($array == 'Articles') {
        $table = 'tbl_articles';
        $folder = 'articles/';
        $emailTemplate = 'publish-article-email';
    } else if ($array == 'sponsoredArticles') {
        $table = 'tbl_sponsor_articles';
        $folder = 'sponsor-articles/';
        $emailTemplate = 'publish-sponsor-article-email';
    } else {
        continue;
    }

    // Insert data
    $stmt = $db->prepare("INSERT INTO $table (title, category, body, date, pinStatus, chapterid, Type)
                           VALUES ( :title, :category, :body, :date, 'NO', '', '')");
    $stmt->execute([
        ':title' => $bloggerhead,
        ':category' => json_encode($arraycategory),
        ':body' => $contents,
        ':date' => $current_date
    ]);

    // Upload to S3
    try {
        $s3->putObject([
            'Bucket' => $bucket,
            'Key' => $folder.$txtId.'.png',
            'SourceFile' => $tmpFile,
        ]);
    } catch (AwsException $e) {
        echo 'Error uploading to S3: '.$e->getMessage();
    }

    // Send Emails
    $placeholders = [
        'Updates' => '{{UPDATE_TITLE}}',
        'Articles' => '{{ARTICLE_TITLE}}',
        'sponsoredArticles' => '{{SPONSOR_ARTICLE_TITLE}}'
    ];
    $titlePlaceholder = $placeholders[$array];

    $stmtUsers = $db->prepare("SELECT * FROM tbl_users WHERE userType=:type AND emailverified=1");

    foreach (['Association','Doctor','Chapters','Patient','Vendors','Directory'] as $type) {
        if (in_array($type, $arraycategory)) {
            $stmtUsers->execute([':type'=>$type]);
            $users = $stmtUsers->fetchAll(PDO::FETCH_ASSOC);

            // Get email template
            $stmtTemplate = $db->prepare("SELECT * FROM tbl_email_template WHERE templateName=:template");
            $stmtTemplate->execute([':template'=>$emailTemplate]);
            $template = $stmtTemplate->fetch(PDO::FETCH_ASSOC);

            foreach ($users as $user) {
                $emailBody = str_replace('{{NAME}}', $user['firstName'], $template['body']);
                $emailBody = str_replace($titlePlaceholder, $bloggerhead, $emailBody);

                // sendEmail($emailBody, $bloggerhead, $user['email']); // Uncomment after implementing sendEmail
            }
        }
    }

    $statusCode = 200;
    $statusMsg = 'success';
}

// Response
$response = new stdClass();
$response->code = $statusCode;
$response->message = $statusMsg;
echo json_encode($response, JSON_PRETTY_PRINT);
