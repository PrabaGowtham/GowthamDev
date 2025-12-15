<?php
ob_start();

// session_start();
require_once 'config.php';
include_once 'vendor/sonata-project/google-authenticator/src/FixedBitNotation.php';
include_once 'vendor/sonata-project/google-authenticator/src/GoogleAuthenticatorInterface.php';
include_once 'vendor/sonata-project/google-authenticator/src/GoogleAuthenticator.php';
include_once 'vendor/sonata-project/google-authenticator/src/GoogleQrUrl.php';

if ($_SESSION['SESS_USER_MFA'] == 0) {
    $_SESSION['SESS_MFA_VERIFIED'] = 1;
    header('Location:/index.php');
}
$base = $_SERVER['HTTP_HOST'];
$baseUrl = str_replace("http://", "", $base);
$baseUrl = str_replace("https://", "", $baseUrl);

$userId = $_SESSION['SESS_USER_ID'];

$userinfo = [
    'TableName' => 'medpro-users',
    'IndexName' => 'id-index',
    'KeyConditionExpression' => '#column = :value',
    'ExpressionAttributeNames' => [
        '#column' => 'id'
    ],
    'ExpressionAttributeValues' => [
        ':value' => ['S' => $userId]
    ]
];


$mfaSecret = '';
$userinfo_result = $dynamoDb->query($userinfo);
foreach ($userinfo_result['Items'] as $user) {
    $mfaSecret = $user['mfasecretKey']['S'];
}



if (isset($_POST['btnSubmitAuth'])) {
    $googleAuthentictor = new \Google\Authenticator\GoogleAuthenticator();

    $code = $_POST['txtAuthCode'];

    if ($googleAuthentictor->checkCode($mfaSecret, $code)) {
        $_SESSION['SESS_MFA_VERIFIED'] = 1;
        $_SESSION['SESS_USER_MFA'] = 0;
        header('Location: /index.php');
    } else {
        $notAuthorized = true;
    }
}


?>

<!DOCTYPE html>
<html lang="en">

<head>
    <!-- <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="Maid Agency System">
    <meta name="author" content="Maid Agency System"> -->

    <title>MedicalPro | MFA</title>

    <!-- Custom fonts for this template-->
    <link href="css/googleFonts.css" rel="stylesheet">
    <link href="source/fontawesome-free/css/all.min.css" rel="stylesheet">
    <link href="source/layout/assets/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
    <link href="source/layout/assets/boxicons/css/boxicons.min.css" rel="stylesheet">
    <link href="source/layout/assets/remixicon/remixicon.css" rel="stylesheet">
    <!-- Custom fonts for this template-->

    <!-- Bootsrap CSS -->
    <link href="source/layout/assets/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link href="source/layout/css/style.css" rel="stylesheet">
    <!-- Bootsrap CSS -->

    <!-- Login CSS -->
    <link href="source/login-theme/login-theme.min.css" rel="stylesheet">
    <link href="source/login-theme/login-theme.css" rel="stylesheet">
    <link href="source/login-theme/login-theme-icon.css" rel="stylesheet">
    <!-- Login CSS -->

    <!-- Confirm Js CSS -->
    <link href="source/confirm/confirm.min.css" rel="stylesheet">

    <!--Toastify-->
    <link href="source/toastify/toastify.css" rel="stylesheet">

    <!--WaitMe-->
    <link href="source/waitMe-31/waitMe.css" rel="stylesheet">

    <!--Custom CSS File Add-->
    <link href='css/custom.css?v=<?= $cashClear ?>' rel='stylesheet' />

</head>

<body id="gbsfd-body-wrap" class="nav-fixed bg-light page-5 gbsfd-bg-main gbsfd-dashboard-wrap gbsfd-bg-main gbsfd-have-bg gbsfd_dashboard">
    <div id="layoutAuthentication">
        <div id="layoutAuthentication_content">
            <div class="container mt-4">
                <?php
                if (isset($notAuthorized)) {
                    echo "<div class='alert alert-danger mb-2'>";
                    echo '<strong>Invalid Code!</strong>  Please try again';
                    echo '</div>';
                }
                ?>

                <div class="d-flex align-items-center justify-content-center" id="verificationcard">
                    <div class="card shadow col-4 ">
                        <div class="card-body text-center">
                            <form action="" method="POST">
                                <img src="images/google-authenticator.png" alt="Google Authenticator" class="w-10" id="googleauthlogo">
                                <br>
                                <h5>Authentication code</h5>
                                <div class="form-group">
                                    <input type="number" name="txtAuthCode" class="form-control" placeholder="Enter Authentication Code" autocomplete="OFF" required>
                                </div>
                                <br>
                                <div class="form-action">
                                    <button type="submit" name="btnSubmitAuth" class="btn btn-block btn-primary btn-sm">
                                        Verify
                                    </button>
                                </div>
                                <p class="mt-2 text-justify">
                                    Open the two factor authenticator (TOTP) app on your mobile device to view your
                                    authentication code.
                                </p>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>