<?php
require_once '../config.php';
$statusCode = 0;
$statusMsg = '';

use Aws\DynamoDb\Exception\DynamoDbException;
use Aws\Exception\AwsException;


$country = filter_var($_POST['country'], FILTER_DEFAULT);
$txtGetCity = filter_var($_POST['txtGetCity'], FILTER_DEFAULT);
//Get City Info
$cityOption = "<option value='' disabled>---Select---</option>";
try {
    $result = $dynamoDb->getItem([
        'TableName' => 'medpro-country-city',
        'Key' => [
            'country' => ['S' => $country]
        ]
    ]);
    if (isset($result['Item'])) {
        $dataRetrieve = $result['Item']['city']['S'];
        $cityArray = json_decode($dataRetrieve);
        foreach ($cityArray as $city) {
            if($txtGetCity == $city){
                $cityOption .= "<option value='$city' selected>$city</option>";
            }else{
                $cityOption .= "<option value='$city'>$city</option>";
            }
        }
    } else {
        $cityOption = "<option value=''>City not found.</option>";
    }
} catch (DynamoDbException $e) {
    $cityOption = "<option value=''>City not found.</option>";
}
//Get City Info


$responce = new stdClass();
$responce->code = $statusCode;
$responce->message = $statusMsg;
$responce->cityOption = $cityOption;

print_r(json_encode($responce, true));
