<?php
require_once '../config.php';
$statusCode = 0;
$statusMsg = '';
$SESS_USER_ID = $_SESSION['SESS_USER_ID'];

//Get Doctor Info
try {
    $stmt = $db->prepare("SELECT * FROM tbl_users WHERE id = ?");
    $stmt->execute([$SESS_USER_ID]);
    $userRetrieve = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($userRetrieve) {
        $statusCode = 200;
        $statusMsg = 'Success';
        $docCountry = $userRetrieve['country'];
    } else {
        $statusCode = 404;
        $statusMsg = 'User not found';
        $userRetrieve = array();
        $docCountry = 'Singapore';
    }
} catch (PDOException $e) {
    $statusCode = 500;
    $statusMsg = $e->getMessage();
    $userRetrieve = array();
    $docCountry = 'Singapore';
}
//Get Doctor Info

//Get Practice Locations
$locationOptions = ' ';
try {
    $stmt = $db->prepare("SELECT id, name, city FROM tbl_clinic WHERE country = ?");
    $stmt->execute([$docCountry]);
    $locations = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    foreach ($locations as $location) {
        $locationId = $location['id'];
        $locationName = $location['name'];
        $cityName = $location['city'];

        if ($cityName == '-' || $cityName == '') {
            $cityName = '';
        } else {
            $cityName = " - $cityName";
        }

        $locationOptions .= "<option value='$locationId'>$locationName $cityName</option>";
    }
} catch (PDOException $e) {
    //echo 'Error: ' . $e->getMessage();
}
//Get Practice Locations

$responce = new stdClass();
$responce->code = $statusCode;
$responce->message = $statusMsg;
$responce->locationOptions = $locationOptions;
$responce->userData = json_encode($userRetrieve);

print_r(json_encode($responce, true));
