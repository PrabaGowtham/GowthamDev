<?php
if (!isset($_GET['subpage'])) {
    $subpage = 'manage-company';
} else {
    $subpage = filter_var($_GET['subpage'], FILTER_SANITIZE_URL);
}

$subPageTitle = ucwords(str_replace('-', ' ', $subpage));
?>

<ol class="breadcrumb">
    <li class="breadcrumb-item"><a href="index.php?page=dashboard"><i class="bi bi-house-door"></i></a></li>
    <li class="breadcrumb-item">Business Settings</li>
    <li class="breadcrumb-item active"><?= $subPageTitle ?></li>
</ol>

<div class="card shadow bs-company-info">
    <div class="card-body table-responsive">
        <table class="table table-borderless align-middle">
            <?php
            try {
                $sql = "SELECT * FROM tbl_company ORDER BY companyId DESC LIMIT 1";
                $stmt = $db->prepare($sql);
                $stmt->execute();
                while ($row = $stmt->fetchObject()) {
                    $companyId = $row->companyId;

                    echo "<tr>";

                    echo "<td>";
                    echo "<img src='upload/system/logo.png' alt='LOGO' class='img-fluid img-thumbnail company-logo'>";
                    echo "</td>";

                    echo "<td>";
                    echo "<span class='col-title'>COMPANY NAME</span><br>";
                    echo $row->companyName;
                    echo "</td>";

                    echo "<td>";
                    echo "<span class='col-title'>ADDRESS</span><br>";
                    echo $row->address;
                    echo "</td>";

                    echo "<td>";
                    echo "<span class='col-title'>EMAIL </span><br>";
                    echo $row->email;
                    echo "</td>";

                    echo "<td>";
                    echo "<a href='#' class='btn btn-secondary'><i class='fas fa-pen-square'></i> Edit</a>";
                    echo "</td>";

                    echo "</tr>";
                }
            } catch (PDOException $e) {
                echo $e->getMessage();
            }
            ?>
        </table>
    </div>
</div>

<div class="row">
    <div class="col-lg-3 col-md-4 col-sm-12 mb-2">
        <div class="list-group shadow bs-sub-menu">

            <a href="index.php?page=business-settings&subpage=manage-company" class="list-group-item list-group-item-action <?= bsSubMenuSelector(['manage-company']) ?>">
                Manage Company <i class="fas fa-chevron-right float-end mt-1"></i>
            </a>

            <a href='index.php?page=business-settings&subpage=manage-mfa' class="list-group-item list-group-item-action <?= bsSubMenuSelector(['manage-mfa']) ?>">
                Enable MFA <i class="fas fa-chevron-right float-end mt-1"></i>
            </a>

            <a href='index.php?page=business-settings&subpage=qrcode' class="list-group-item list-group-item-action <?= bsSubMenuSelector(['qrcode']) ?>">
                QR CODE <i class="fas fa-chevron-right float-end mt-1"></i>
            </a>

            <a href='index.php?page=business-settings&subpage=sms-settings' class="list-group-item list-group-item-action <?= bsSubMenuSelector(['sms-settings']) ?>">
                SMS Settings <i class="fas fa-chevron-right float-end mt-1"></i>
            </a>

            <a href='/index.php?page=sms-usage-report' class="list-group-item list-group-item-action <?= bsSubMenuSelector(['sms-usage-report']) ?>">
                SMS Credits <i class="fas fa-chevron-right float-end mt-1"></i>
            </a>

            <a href='index.php?page=business-settings&subpage=whatsapp-settings' class="list-group-item list-group-item-action <?= bsSubMenuSelector(['whatsapp-settings']) ?>">
                WhatsApp <i class="fas fa-chevron-right float-end mt-1"></i>
            </a>

            <a href='index.php?page=business-settings&subpage=telegram' class="list-group-item list-group-item-action <?= bsSubMenuSelector(['telegram']) ?>">
                Telegram <i class="fas fa-chevron-right float-end mt-1"></i>
            </a>

            <a href='index.php?page=business-settings&subpage=message-templates' class="list-group-item list-group-item-action <?= bsSubMenuSelector(['message-templates']) ?>">
                Message Template <i class="fas fa-chevron-right float-end mt-1"></i>
            </a>

            <a href='index.php?page=manage-permission' class="list-group-item list-group-item-action <?= bsSubMenuSelector(['manage-permission']) ?>">
                Manage Permission <i class="fas fa-chevron-right float-end mt-1"></i>
            </a>

            <a href='index.php?page=business-settings&subpage=sysconfig' class="list-group-item list-group-item-action <?= bsSubMenuSelector(['sysconfig']) ?>">
                System Configuration <i class="fas fa-chevron-right float-end mt-1"></i>
            </a>

            <a href='index.php?page=business-settings&subpage=commprofile-sales' class="list-group-item list-group-item-action <?= bsSubMenuSelector(['commprofile-sales']) ?>">
                Commission Profile (Sales) <i class="fas fa-chevron-right float-end mt-1"></i>
            </a>

            <a href='index.php?page=business-settings&subpage=commprofile-session' class="list-group-item list-group-item-action <?= bsSubMenuSelector(['commprofile-session']) ?>">
                Commission Profile (Session) <i class="fas fa-chevron-right float-end mt-1"></i>
            </a>

            <a href='index.php?page=business-settings&subpage=payment-method' class="list-group-item list-group-item-action <?= bsSubMenuSelector(['payment-method']) ?>">
                Payment Methods <i class="fas fa-chevron-right float-end mt-1"></i>
            </a>

            <a href='index.php?page=business-settings&subpage=prefix-setting' class="list-group-item list-group-item-action <?= bsSubMenuSelector(['prefix-setting']) ?>">
                Prefix Setting <i class="fas fa-chevron-right float-end mt-1"></i>
            </a>

            <a href='index.php?page=business-settings&subpage=business-hours' class="list-group-item list-group-item-action <?= bsSubMenuSelector(['business-hours']) ?>">
                Business Hours <i class="fas fa-chevron-right float-end mt-1"></i>
            </a>

            <a href='index.php?page=business-settings&subpage=theme-color' class="list-group-item list-group-item-action <?= bsSubMenuSelector(['theme-color']) ?>">
                Theme Color <i class="fas fa-chevron-right float-end mt-1"></i>
            </a>

            <a href='index.php?page=business-settings&subpage=social-media' class="list-group-item list-group-item-action <?= bsSubMenuSelector(['social-media']) ?>">
                Social Media <i class="fas fa-chevron-right float-end mt-1"></i>
            </a>

            <a href='index.php?page=business-settings&subpage=spa-coin' class="list-group-item list-group-item-action <?= bsSubMenuSelector(['spa-coin']) ?>">
                Spa Coin <i class="fas fa-chevron-right float-end mt-1"></i>
            </a>

            <a href='index.php?page=business-settings&subpage=system-language' class="list-group-item list-group-item-action <?= bsSubMenuSelector(['system-language']) ?>">
                System Language <i class="fas fa-chevron-right float-end mt-1"></i>
            </a>

        </div>
    </div>

    <div class="col-lg-9 col-md-8 col-sm-12">
        <!-- place content based on side menu bar clisk -->
        <?php
        if (file_exists("pages/business-settings/$subpage.php")) {
            include "pages/business-settings/$subpage.php";
        } else {
            include '404.php';
        }
        ?>
        <!-- place content based on side menu bar clisk -->
    </div>
</div>

<?php
function bsSubMenuSelector($menuArray)
{
    if (!isset($_GET['subpage'])) {
        $subpage = 'manage-company';
    } else {
        $subpage = filter_var($_GET['subpage'], FILTER_SANITIZE_URL);
    }

    if (in_array($subpage, $menuArray)) {
        return 'active';
    } else {
        return '';
    }
}
?>