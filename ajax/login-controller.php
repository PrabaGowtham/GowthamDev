<?php
require_once '../config.php';

$statusCode = 0;
$statusMsg = '';
$email = '';

// CSRF Protection
if (!isset($_POST['CSRF_TOKEN']) || !isset($_SESSION['CSRF_TOKEN']) || ($_POST['CSRF_TOKEN'] <> $_SESSION['CSRF_TOKEN'])) {
    http_response_code(405);
    $responce = new stdClass();
    $responce->code = 405;
    $responce->message = 'Invalid form submission';
    $responce->email = '';
    echo json_encode($responce);
    exit;
}

//Getting Data
$userEmail = trim(strtolower(filter_var($_POST['txtLoginEmail'], FILTER_VALIDATE_EMAIL)));
$password = filter_var($_POST['txtLoginPassword'], FILTER_DEFAULT);

try {
    if (!$db) {
        $statusCode = 500;
        $statusMsg = 'Database connection failed';
        throw new Exception('No database connection');
    }

    $sql = 'SELECT * FROM `tbl_users` WHERE `email` = :userEmail';
    $stmt = $db->prepare($sql);
    $stmt->bindParam(':userEmail', $userEmail);
    $stmt->execute();

    if ($stmt->rowCount() > 0) {
        $userRetrieve = $stmt->fetch(PDO::FETCH_ASSOC);

        if (password_verify($password, $userRetrieve['password'])) {
            // Debug: Check emailverified value
            if ($userRetrieve['emailverified'] == 1 || $userRetrieve['emailverified'] == '1') {
                $accessUserTypes = ['superAdmin'];
                if (in_array($userRetrieve['userType'], $accessUserTypes)) {
                    session_regenerate_id();

                    $_SESSION['SESS_USER_ID'] = $userRetrieve['id'];
                    $_SESSION['SESS_USER_NAME'] = $userRetrieve['firstName'];
                    $_SESSION['SESS_USER_LAST_NAME'] = $userRetrieve['lastName'];
                    $_SESSION['SESS_USER_EMAIL'] = $userRetrieve['email'];
                    $_SESSION['SESS_USER_TYPE'] = $userRetrieve['userType'];
                    $_SESSION['SESS_USER_ADDRESS'] = $userRetrieve['address'];
                    $_SESSION['SESS_USER_PHONE'] = $userRetrieve['phone'];
                    $_SESSION['SESS_PASSKEY'] = $userRetrieve['password'];
                            $_SESSION['SESS_USER_MFA'] = $userRetrieve['mfasecretKey'] ?? '0';

                    // Update last login
                    $lastLogin = date('Y-m-d H:i:s');
                    $sqlUpdate = 'UPDATE `tbl_users` SET `lastLogin` = :lastLogin WHERE `id` = :id';
                    $stmtUpdate = $db->prepare($sqlUpdate);
                    $stmtUpdate->bindParam(':id', $userRetrieve['id']);
                    $stmtUpdate->bindParam(':lastLogin', $lastLogin);
                    $stmtUpdate->execute();

                    // if ($userRetrieve['userType'] == 'Doctor') {
                    //     $email = 'D|' . $userRetrieve['email'];
                    // } else {
                    //     $email = 'P|' . $userRetrieve['email'];
                    // }

                    $statusCode = 200;
                    $statusMsg = 'login success';
                } else {
                    $statusCode = 505;
                    $statusMsg = 'not authorized';
                }
            } else {
                $statusCode = 408;
                $statusMsg = 'not actived';
            }
        } else {
            $statusCode = 401;
            $statusMsg = 'wrong password';
        }
    } else {
        $statusCode = 404;
        $statusMsg = 'user not found';
    }
} catch (PDOException $e) {
    $statusCode = 500;
    $statusMsg = 'Database error: ' . $e->getMessage();
} catch (Exception $e) {
    $statusCode = 500;
    $statusMsg = 'Error: ' . $e->getMessage();
}

$responce = new stdClass();
$responce->code = $statusCode;
$responce->message = $statusMsg;
// $responce->email = $email;
echo json_encode($responce);
