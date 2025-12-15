<?php
require_once '../config.php';

$statusCode = 0;
$statusMsg = '';

try {
    // CSRF Protection
    $token = filter_var($_POST['CSRF_TOKEN'], FILTER_DEFAULT);
    if (!$token || $token !== $_SESSION['CSRF_TOKEN']) {
        echo '<p class="error">Error: invalid form submission</p>';
        header($_SERVER['SERVER_PROTOCOL'] . ' 405 Method Not Allowed');
        exit;
    }

    // Getting data
    $txtId = filter_var($_POST['updateid'], FILTER_DEFAULT);
    $txtName = filter_var($_POST['updatetxtName'], FILTER_DEFAULT);
    $txtAddress = filter_var($_POST['updatetxtAddress'], FILTER_DEFAULT);
    $txtCity = filter_var($_POST['updatetxtCity'], FILTER_DEFAULT);
    $txtCountry = filter_var($_POST['updatetxtCountry'], FILTER_DEFAULT);
    $txtPostalCode = filter_var($_POST['updatetxtPostalCode'], FILTER_DEFAULT);
    $txtLatitude = filter_var($_POST['updatetxtLatitude'], FILTER_DEFAULT);
    $txtLongitude = filter_var($_POST['updatetxtLongitude'], FILTER_DEFAULT);

    $sql = "UPDATE tbl_clinic SET 
            name = :name, 
            address = :address, 
            city = :city, 
            country = :country, 
            postalCode = :postalCode, 
            latitude = :latitude, 
            longitude = :longitude 
            WHERE id = :id";

    $stmt = $db->prepare($sql);
    $result = $stmt->execute([
        ':id' => $txtId,
        ':name' => $txtName,
        ':address' => $txtAddress,
        ':city' => $txtCity,
        ':country' => $txtCountry,
        ':postalCode' => $txtPostalCode,
        ':latitude' => $txtLatitude,
        ':longitude' => $txtLongitude
    ]);

    if ($result) {
        $statusCode = 1;
        $statusMsg = 'Clinic updated successfully';
    } else {
        $statusCode = 0;
        $statusMsg = 'Failed to update clinic';
    }

} catch (PDOException $e) {
    $statusCode = 0;
    $statusMsg = 'Database error: ' . $e->getMessage();
}

echo json_encode(['status' => $statusCode, 'message' => $statusMsg]);

