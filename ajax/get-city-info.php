<?php
require_once '../config.php';
header('Content-Type: application/json');

$statusCode = 0;
$statusMsg = '';
$locationOptions = '';

$txtCountry = filter_var($_POST['txtCountry'] ?? '', FILTER_SANITIZE_STRING);
$txtcityName = filter_var($_POST['txtcityName'] ?? '', FILTER_SANITIZE_STRING);

try {
    $stmt = $db->prepare("SELECT city FROM tbl_country_city WHERE country = ?");
    $stmt->execute([$txtCountry]);
    $locations = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($locations && !empty($locations['city'])) {
        $cities = json_decode($locations['city'], true);

        if (is_array($cities)) {
            foreach ($cities as $city) {
                if($txtcityName == $city){
                     $locationOptions .= "<option value='{$city}' selected>{$city}</option>";
                }else{
                    $locationOptions .= "<option value='{$city}'>{$city}</option>";
                }
               
            }
            $statusCode = 200;
            $statusMsg = "Success";
        } else {
            $statusMsg = "Invalid city data";
        }
    } else {
        $statusMsg = "No cities found for selected country";
    }
} catch (PDOException $e) {
    $statusMsg = "Database error: " . $e->getMessage();
}

$response = new stdClass();
$response->code = $statusCode;
$response->message = $statusMsg;
$response->locationOptions = $locationOptions;

echo json_encode($response);
