<?php

if ($SESS_USER_TYPE == "superAdmin") { 
    include("pages/superadmin-dashboard.php");
} else if ($SESS_USER_TYPE == "staffAdmin") {
    include("pages/staffadmin-dashboard.php");
} else if( $SESS_USER_TYPE == "associateAdmin") {
    include("pages/assosiateadmin-dashboard.php");
}
?>