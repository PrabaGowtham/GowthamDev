<?php
require_once '../config.php';

$statusCode = 0;
$statusMsg = '';




// Geting data
$txtid = filter_var($_POST['txtid'], FILTER_DEFAULT);
$txtFName = filter_var($_POST['txtFName'], FILTER_DEFAULT);
$city = filter_var($_POST['txtCity'], FILTER_DEFAULT);
$address = filter_var($_POST['txtAddress'], FILTER_DEFAULT);
$txtPhone = filter_var($_POST['txtPhone'], FILTER_DEFAULT);
$txtCountry = filter_var($_POST['txtCountry'], FILTER_DEFAULT);
$txtPostalCode = filter_var($_POST['txtPostalCode'], FILTER_DEFAULT);
$txtLastName = filter_var($_POST['txtLastName'], FILTER_DEFAULT);
$txtSubSpec = filter_var($_POST['txtSubSpec'], FILTER_DEFAULT);
// $country_code = filter_var($_POST['country_code'], FILTER_DEFAULT);
$txtMainSpec = filter_var($_POST['txtMainSpec'], FILTER_DEFAULT);
$email = filter_var($_POST['email'], FILTER_DEFAULT);

if($city == ''){
    $city = ' ';
}
if ($address == '') {
    $address = ' ';
}
if ($txtPhone == '') {
    $txtPhone = ' ';
}
if ($txtPostalCode == '') {
    $txtPostalCode = ' ';
}
if ($txtSubSpec == '') {
    $txtSubSpec = ' ';
}



try {
    // Get current user by ID
    $stmt = $db->prepare("SELECT email FROM tbl_users WHERE id = ?");
    $stmt->execute([$txtid]);
    $currentUser = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$currentUser) {
        $statusCode = 404;
        $statusMsg = 'User not found';
    } else {
        // Check if email is being changed and if new email already exists
        if ($currentUser['email'] != $email) {
            $stmt = $db->prepare("SELECT id FROM tbl_users WHERE email = ? AND id != ?");
            $stmt->execute([$email, $txtid]);
            if ($stmt->fetch()) {
                $statusCode = 505;
                $statusMsg = 'already registred';
            } else {
                // Update user
                $stmt = $db->prepare("UPDATE tbl_users SET firstName = ?, lastName = ?, email = ?, address = ?, city = ?, country = ?, postalCode = ?, phone = ?, subSpecialization = ?, mainSpecialization = ? WHERE id = ?");
                $stmt->execute([$txtFName, $txtLastName, $email, $address, $city, $txtCountry, $txtPostalCode, $txtPhone, $txtSubSpec, $txtMainSpec, $txtid]);
                $statusCode = 200;
                $statusMsg = 'success';
            }
        } else {
            // Email not changed, just update other fields
            $stmt = $db->prepare("UPDATE tbl_users SET firstName = ?, lastName = ?, address = ?, city = ?, country = ?, postalCode = ?, phone = ?, subSpecialization = ?, mainSpecialization = ? WHERE id = ?");
            $stmt->execute([$txtFName, $txtLastName, $address, $city, $txtCountry, $txtPostalCode, $txtPhone, $txtSubSpec, $txtMainSpec, $txtid]);
            $statusCode = 200;
            $statusMsg = 'success';
        }
    }
} catch (PDOException $e) {
    $statusCode = 500;
    $statusMsg = $e->getMessage();
}

$responce = new stdClass();
$responce->code = $statusCode;
$responce->message = $statusMsg;
print_r(json_encode($responce, true));

//test



