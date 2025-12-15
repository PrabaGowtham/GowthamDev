<?php
require_once '../config.php';
$statusCode = 0;
$statusMsg = '';


// CSRF Protection
$token = filter_var($_POST['CSRF_TOKEN'], FILTER_DEFAULT);
if (!$token || $token !== $_SESSION['CSRF_TOKEN']) {
    echo '<p class="error">Error: invalid form submission</p>';
    header($_SERVER['SERVER_PROTOCOL'] . ' 405 Method Not Allowed');
    exit;
}
// CSRF Protection

//Geting Data

$txtName = filter_var($_POST['txtName'], FILTER_DEFAULT);
$txtAddress = filter_var($_POST['txtAddress'], FILTER_DEFAULT);
$txtCity = filter_var($_POST['txtCity'], FILTER_DEFAULT);
$txtCountry = filter_var($_POST['txtCountry'], FILTER_DEFAULT);
$txtPostalCode = filter_var($_POST['txtPostalCode'], FILTER_DEFAULT);
$txtLatitude = filter_var($_POST['txtLatitude'], FILTER_DEFAULT);
$txtLongitude = filter_var($_POST['txtLongitude'], FILTER_DEFAULT);


$txtId = randomCode(10);

try {
    $sql = "INSERT INTO tbl_clinic (id, name, address, city, country, postalCode, latitude, longitude) 
            VALUES (:id, :name, :address, :city, :country, :postalCode, :latitude, :longitude)";
    
    $stmt = $db->prepare($sql);
    $stmt->bindParam(':id', $txtId);
    $stmt->bindParam(':name', $txtName);
    $stmt->bindParam(':address', $txtAddress);
    $stmt->bindParam(':city', $txtCity);
    $stmt->bindParam(':country', $txtCountry);
    $stmt->bindParam(':postalCode', $txtPostalCode);
    $stmt->bindParam(':latitude', $txtLatitude);
    $stmt->bindParam(':longitude', $txtLongitude);
    
    $stmt->execute();
    
    $statusCode = 200;
    $statusMsg = "success";
} catch (PDOException $e) {
    $statusCode = 500;
    $statusMsg = $e->getMessage();
}

$responce = new stdClass();
$responce->code = $statusCode;
$responce->message = $statusMsg;

print_r(json_encode($responce, true));