<?php
require_once '../config.php';
$statusCode = 0;
$statusMsg = '';




//Geting Data

$txtFirstName = filter_var($_POST['txtFirstName'], FILTER_DEFAULT);
$txtLastName = filter_var($_POST['txtLastName'], FILTER_DEFAULT);
$txtEmail = filter_var($_POST['txtEmail'], FILTER_DEFAULT);
$txtPhone = filter_var($_POST['txtPhone'], FILTER_DEFAULT);
$txtCountry = filter_var($_POST['txtCountry'], FILTER_DEFAULT);
$txtCity = filter_var($_POST['txtCity'], FILTER_DEFAULT);
$txtPostCode = filter_var($_POST['txtPostCode'], FILTER_DEFAULT);
$txtAddress = filter_var($_POST['txtAddress'], FILTER_DEFAULT);
$txtCountry = filter_var($_POST['txtCountry'], FILTER_DEFAULT);
$associationname = filter_var($_POST['associationname'], FILTER_DEFAULT);

$txtId = randomCode(10);



try {
    // Check if email already exists
    $stmt = $db->prepare("SELECT COUNT(*) FROM tbl_associations WHERE email = ?");
    $stmt->execute([$txtEmail]);
    $userExists = $stmt->fetchColumn();

    if ($userExists > 0) {
        $statusCode = 404;
        $statusMsg = 'user already exits';
    } else {
        // Insert new association
        $stmt = $db->prepare("INSERT INTO tbl_associations ( firstName, lastName, email, phone, country, city, postCode, address, associationName, status) VALUES ( ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([ $txtFirstName, $txtLastName, $txtEmail, $txtPhone, $txtCountry, $txtCity, $txtPostCode, $txtAddress, $associationname, '0']);

        $statusCode = 200;
        $statusMsg = "success";
    }
} catch (PDOException $e) {
    $statusCode = 500;
    $statusMsg = $e->getMessage();
}

$responce = new stdClass();
$responce->code = $statusCode;
$responce->message = $statusMsg;

print_r(json_encode($responce, true));
