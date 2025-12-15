<?php
require_once '../config.php';
$statusCode = 0;
$statusMsg = '';

$country = filter_var($_POST['country'], FILTER_DEFAULT);
$cityVal = filter_var($_POST['city'], FILTER_DEFAULT);
//Get City Info
$cityOption = "<option value='' disabled>---Select---</option>";
try {
    $stmt = $db->prepare("SELECT city FROM tbl_country_city WHERE country = ?");
    $stmt->execute([$country]);
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($result) {
        $cityArray = json_decode($result['city']);
        foreach ($cityArray as $city) {
            if($cityVal == $city){
                $cityOption .= "<option value='$city' selected>$city</option>";
            }else{
                $cityOption .= "<option value='$city'>$city</option>";
            }
        }
    } else {
        $cityOption = "<option value=''>City not found.</option>";
    }
} catch (PDOException $e) {
    $cityOption = "<option value=''>City not found.</option>";
}
//Get City Info


$responce = new stdClass();
$responce->code = $statusCode;
$responce->message = $statusMsg;
$responce->cityOption = $cityOption;

print_r(json_encode($responce, true));
