<?php
require_once '../config.php';

$otpCode = filter_var($_POST['otp'], FILTER_DEFAULT);
if (isset($_SESSION['SESS_USER_OTP']) && $_SESSION['SESS_USER_OTP'] == $otpCode) {
    echo 'true';
} else {
    echo 'false';
}
