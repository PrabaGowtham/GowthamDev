<?php
require_once '../config.php';
$statusCode = 0;
$statusMsg = '';
$SESS_USER_ID = $_SESSION['SESS_USER_ID'];
// CSRF Protection
if (!isset($_POST['CSRF_TOKEN']) || !isset($_SESSION['CSRF_TOKEN']) || ($_POST['CSRF_TOKEN'] <> $_SESSION['CSRF_TOKEN'])) {
    echo '<p class="error">Error: invalid form submission</p>';
    header($_SERVER['SERVER_PROTOCOL'] . ' 405 Method Not Allowed');
    exit;
}
// CSRF Protection

//Geting Data
$txtFirstName = filter_var($_POST['txtFirstName'], FILTER_DEFAULT);
$txtLastName = filter_var($_POST['txtLastName'], FILTER_DEFAULT);
$txtPhone = filter_var($_POST['txtPhone'], FILTER_DEFAULT);
$txtAddress = filter_var($_POST['txtAddress'], FILTER_DEFAULT);
$txtCountry = filter_var($_POST['txtCountry'], FILTER_DEFAULT);
$txtCity = filter_var($_POST['txtCity'], FILTER_DEFAULT);
$txtPostCode = filter_var($_POST['txtPostCode'], FILTER_DEFAULT);
$patientId = filter_var($_POST['patientId'], FILTER_DEFAULT);

// $txtOverview = str_replace('.png', '.webp', $txtOverview);

//Geting Data

//Data Update
try {
    $sql = "UPDATE tbl_users SET firstName = :firstName, lastName = :lastName, phone = :phone, address = :address, country = :country, city = :city, postalCode = :postalCode WHERE id = :id";
    
    $stmt = $db->prepare($sql);
    $stmt->bindParam(':firstName', $txtFirstName);
    $stmt->bindParam(':lastName', $txtLastName);
    $stmt->bindParam(':phone', $txtPhone);
    $stmt->bindParam(':address', $txtAddress);
    $stmt->bindParam(':country', $txtCountry);
    $stmt->bindParam(':city', $txtCity);
    $stmt->bindParam(':postalCode', $txtPostCode);
    $stmt->bindParam(':id', $patientId);
    
    $stmt->execute();
    
    if ($stmt->rowCount() > 0) {
        $statusCode = 200;
        $statusMsg = "success";
    } else {
        $statusCode = 404;
        $statusMsg = "No user found with the given ID";
    }
    
} catch (PDOException $e) {
    $statusCode = 500;
    $statusMsg = $e->getMessage();
}

$responce = new stdClass();
$responce->code = $statusCode;
$responce->message = $statusMsg;

print_r(json_encode($responce, true));
