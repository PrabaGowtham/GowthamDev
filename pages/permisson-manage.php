<style>
/* Set a default width for the country list responsive issue*/
.country-list {
    width: 240px !important;
}

@media (max-width: 768px) {
    .country-list {
        width: 100% !important;
    }
}

@media (max-width: 480px) {
    .country-list {
        width: 200px !important
    }
}
</style>


<?php
if ($SESS_USER_TYPE == "superAdmin") {
    include("pages/manage-doctors.php");
} else if ($SESS_USER_TYPE == "staffAdmin") {

    $stmt = $db->prepare("SELECT managedoctor FROM tbl_admin_permission WHERE userid = ?");
    $stmt->execute([$SESS_USER_ID]);
    $userRetrieve = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($userRetrieve && $userRetrieve['managedoctor'] == 1) {
        include("pages/manage-doctors.php");
    } else {
        include("403.php");
    }
} else {
    $stmt = $db->prepare("SELECT managedoctor FROM tbl_admin_permission WHERE userid = ?");
    $stmt->execute([$SESS_USER_ID]);
    $userRetrieve = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($userRetrieve && $userRetrieve['managedoctor'] == 1) {
        include("pages/manage-doctors.php");
    } else {
        include("403.php");
    }
}