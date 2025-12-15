<?php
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
$firstnameoption = filter_var($_POST['firstnameoption'], FILTER_DEFAULT);
$lastnameoption = filter_var($_POST['lastnameoption'], FILTER_DEFAULT);
$emailoption = filter_var($_POST['emailoption'], FILTER_DEFAULT);
$Main_Specializationoption = filter_var($_POST['Main_Specializationoption'], FILTER_DEFAULT);
$phoneoption = filter_var($_POST['phoneoption'], FILTER_DEFAULT);
$countryoption = filter_var($_POST['countryoption'], FILTER_DEFAULT);
$cityoption = filter_var($_POST['cityoption'], FILTER_DEFAULT);
$PostalCodeoption = filter_var($_POST['PostalCodeoption'], FILTER_DEFAULT);
$Addressoption = filter_var($_POST['Addressoption'], FILTER_DEFAULT);
$Sub_Specializationoption = filter_var($_POST['Sub_Specializationoption'], FILTER_DEFAULT);




$csvFile = $_FILES["csvFile"]["tmp_name"];

// Open the file for reading
$handle = fopen($csvFile, "r");

// Read the first row, which contains the column headers
$headers = fgetcsv($handle);


// Loop through the remaining rows
while (($data = fgetcsv($handle)) !== FALSE) {
    // Loop through each column in the row

    $firstname = '';
    $lastname = '';
    $email = '';
    $mainspecialization = '';
    $phonenumber = ' ';
    $country = ' ';
    $city = ' ';
    $postalcode = '';
    $address = '';
    $subspecializtion = '';

    foreach ($data as $index => $value) {
        // Get the header for this column
        $header = $headers[$index];


        // Do something with the value
        // echo "Value in column '$header': $value\n";
        if ($header == $firstnameoption) {
            $firstname = $value;
        } else if ($header == $lastnameoption) {
            $lastname = $value;
        } else if ($header == $emailoption) {
            $email = $value;
        } else if ($header == $Main_Specializationoption) {
            $mainspecialization = $value;
        } else if ($header == $Sub_Specializationoption) {
            $subspecializtion = $value;
        } else if ($header == $phoneoption) {
            $phonenumber = $value;
        } else if ($header == $countryoption) {
            $country = $value;
        } else if ($header == $cityoption) {
            $city = $value;
        } else if ($header == $PostalCodeoption) {
            $postalcode = $value;
        } else if ($header == $Addressoption) {
            $address = $value;
        }
    }


  

    $data_array = explode(",", $mainspecialization);
    $main = json_encode($data_array);

    $hashCode = numberrandomCode(10);
    $pass = randomCode(10);
    $hashPassword = password_hash($pass, PASSWORD_BCRYPT);
    $currDateTime = date('d-m-Y H:i:s');
    
    $hashId = md5($emailoption . date('dmYHis'));

    $putClinicInfo = [
        'TableName' => 'medpro-users',
        'Item' => [
            'id' => ['S' => $hashId],
            'firstName' => ['S' => $firstname],
            'lastName' => ['S' => $lastname],
            'email' => ['S' => $email],
            'webSite' => ['S' => ''],
            'overview' => ['S' => ''],
            'phone' => ['S' => $phonenumber],
            'address' => ['S' => $address],
            'country' => ['S' => $country],
            'city' => ['S' => $city],
            'postalCode' => ['S' => $postalcode],
            'password' => ['S' => $hashPassword],
            'emailverified' => ['S' => $hashCode],
            'userType' => ['S' => 'Doctor'],
            'lastLogin' => ['S' => ''],
            'mainSpecialization' => ['S' => $main],
            'subSpecialization' => ['S' => $subspecializtion],
            'registerDate' => ['S' => $currDateTime],
            'activationStatus' => ['S' => 'Trial'],
            'practiceLocation' => ['S' => '[]'],
            'associations' => ['S' => '[]'],
            'sliderSlides' => ['S' => '[]'],
            'socialMedia' => ['S' => '{"facebook":"","twitter":"","instagram":"","linkdin":""}']
        ],
    ];

$currentUrl = "https";
$currentUrl .= "://" . $_SERVER['HTTP_HOST']  . "/activation.php?key=$hashCode&id=$hashId";


    try {

        $result = $dynamoDb->putItem($putClinicInfo);

        $emailTemp = $dynamoDb->getItem([
            'TableName' => 'medpro-email-template',
            'Key' => [
                'templateName' => ['S' => 'doctor-bulk-signup-email']
            ]
        ]);
        $emailTempRetrieve = $emailTemp['Item'];

        $emailBody = $emailTempRetrieve['body']['S'];
        $emailSubject = $emailTempRetrieve['subject']['S'];

        $emailBody = str_replace('{{DOCTOR_NAME}}', $firstname, $emailBody);
        $emailBody = str_replace('{{CURRENT_URL}}', $currentUrl, $emailBody);
        $emailBody = str_replace('{{PASSWORD}}', $pass, $emailBody);

        sendEmail($emailBody, $emailSubject, $email);

        $statusCode = 200;
        $statusMsg = "success";
    } catch (DynamoDbException $e) {
        $statusCode = 500;
        $statusMsg = $e->getMessage();
    }
}

// Close the file handle
fclose($handle);
