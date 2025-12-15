<?php
include_once 'vendor/sonata-project/google-authenticator/src/FixedBitNotation.php';
include_once 'vendor/sonata-project/google-authenticator/src/GoogleAuthenticatorInterface.php';
include_once 'vendor/sonata-project/google-authenticator/src/GoogleAuthenticator.php';
include_once 'vendor/sonata-project/google-authenticator/src/GoogleQrUrl.php';

$base = $_SERVER['HTTP_HOST'];

$baseUrl = str_replace("http://", "", $base);
$baseUrl = str_replace("https://", "", $baseUrl);

$userId = $_SESSION['SESS_USER_ID'];
$userName = $_SESSION['SESS_USER_NAME'];


$stmt = $db->prepare("SELECT mfa, mfasecretKey FROM tbl_users WHERE id = ?");
$stmt->execute([$userId]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

$virtualMfa = $user['mfa'] ?? 0;
$mfaSecret = $user['mfasecretKey'] ?? '';




$googleAuthentictor = new \Google\Authenticator\GoogleAuthenticator();

if ($virtualMfa == 1) {
    $virtualChecked = ' checked';
    $mfaActived = '';
    $savedQrCode = $googleAuthentictor->getURL($userName, $baseUrl, $mfaSecret);
} else {
    $virtualChecked = '';
    $mfaActived = ' hidden';
    $savedQrCode = '';
}

$secretKey = $googleAuthentictor->generateSecret();
$qrCode = $googleAuthentictor->getURL($userName, $baseUrl, $secretKey);

?>

<input type="hidden" id="virtualMfaSecretKey" value="<?= $secretKey ?>">

<div class="card">
    <div class="card-body">
        <!--Enable Form-->
        <br>
        <div class="text-center">
            <h4>MULTI FACTOR AUTHENTICATOR</h4>
        </div>
        <hr>
        <table>
            <tr>
                <td>
                    <strong>Enable Virtual MFA &nbsp;</strong>
                </td>
                <td>
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" role="switch" id="checkVirtualMfa" <?= $virtualChecked ?> />
                        <label class="form-check-label" for="flexSwitchCheckChecked"></label>
                    </div>

                </td>
            </tr>
        </table>
        <!--Enable Form-->

        <!--Virtual MFA-->
        <div class="border rounded p-2 mt-2 hidden" id='divVirtualMfaActive'>
            <h5 class="text-center">Set Up Authenticator</h5>
            <ul>
                <li>
                    Get the Authenticator app from
                    <a href="https://play.google.com/store/apps/details?id=com.google.android.apps.authenticator2">
                        Google Play
                    </a>
                    /
                    <a href="https://apps.apple.com/us/app/google-authenticator/id388497605">
                        App Store
                    </a>
                </li>
                <li>In the App select <strong>Set Up Account</strong> </li>
                <li>Choose <strong>Scan Barcode</strong> </li>
            </ul>
            <div class="text-center">
                <img src="<?= $qrCode ?>" alt="QR Code" class="img-thumbnail">
            </div>
        </div>
        <!--Virtual MFA-->

        <!--Virtual MFA ENABLED-->
        <div class="p-2 mt-2 text-center <?= $mfaActived ?>" id='divMfaActived'>
            <img src="images/mfa-checked.png" alt="Enabled" class="w-10">
            <br> <br>
            <h5>MFA Enabled</h5>
            <br>

            <button type="button" class="btn btn-link" data-bs-toggle="modal" data-bs-target="#qrCodeViewModal">
                Click to view QR CODE
            </button>
        </div>
        <!--Virtual MFA ENABLED-->
    </div>
</div>



<!-- Modal - Add Address -->
<div class="modal fade" id="qrCodeViewModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">

            <div class="modal-body">
                <div class="d-flex justify-content-end">
                    <button type="button" class="btn-close " data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="p-2 mt-2">
                    <h5 class="text-center">Set Up Authenticator</h5>
                    <ul>
                        <li>
                            Get the Authenticator app from
                            <a href="https://play.google.com/store/apps/details?id=com.google.android.apps.authenticator2">
                                Google Play
                            </a>
                            /
                            <a href="https://apps.apple.com/us/app/google-authenticator/id388497605">
                                App Store
                            </a>
                        </li>
                        <li>In the App select <strong>Set Up Account</strong> </li>
                        <li>Choose <strong>Scan Barcode</strong> </li>
                    </ul>
                    <div class="text-center">
                        <img src="<?= $savedQrCode ?>" alt="QR Code" class="img-thumbnail">
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Custom JS -->
<script src='js/custom/enable-mfa.js?v=<?= $cashClear ?>'></script>
<!-- Custom JS -->