<aside id="sidebar" class="sidebar">
    <ul class="sidebar-nav" id="sidebar-nav">

        <li class="nav-item">
            <div class="row d-flex justify-content-center">
                <img src="../images/medprologo.png" alt="" height="100px" width="60px">
            </div>
        </li>

        <li class="nav-item">
            <a class="nav-link-dashboard " href="index.php?page=dashboard">
                <i class="fa fa-home"></i> Dashboard
            </a>
        </li>

        <li class="nav-item  mt-3 ">
            <a href="#" data-bs-target="#collapseMange" data-bs-toggle="collapse">
                <div class="row">
                    <div class="col-2 ">
                        <img src="../images/manage.png" class="">
                    </div>
                    <div class="col fw-bold heder-text top-bar-text">
                        Management
                    </div>
                </div>
            </a>

            <ul id="collapseMange" class="nav-content collapse" data-bs-parent="#sidebar-nav">
                <a href="index.php?page=permisson-manage" class="nav-link mt-1 <?= activeBar(['permisson-manage']) ?>">
                    <li class="heder-text "><img src="../images/circle.png" height="10px" width="10px"> Doctors</li>
                </a>
                <a href="index.php?page=manage-vendor" class="nav-link mt-1 <?= activeBar(['manage-vendor']) ?>">
                    <li class="heder-text"><img src="../images/circle.png" height="10px" width="10px"> Vendors</li>
                </a>
                <a href="index.php?page=manage-association" class="nav-link mt-1 <?= activeBar(['manage-association']) ?>">
                    <li class="heder-text"><img src="../images/circle.png" height="10px" width="10px"> Associations</li>
                </a>
                <a href="index.php?page=manage-patients" class="nav-link mt-1 <?= activeBar(['manage-patients']) ?>">
                    <li class="heder-text"><img src="../images/circle.png" height="10px" width="10px"> Patients</li>
                </a>
            </ul>
        </li>


        <li class="nav-item  mt-3 ">
            <a href="#" data-bs-target="#collapsePublish" data-bs-toggle="collapse">
                <div class="row">
                    <div class="col-2 ">
                        <img src="../images/publisher.png" class="">
                    </div>
                    <div class="col fw-bold heder-text top-bar-text">
                        publishing
                    </div>
                </div>
            </a>

            <ul id="collapsePublish" class="nav-content collapse" data-bs-parent="#sidebar-nav">
                <a href="index.php?page=view-all-publish" class="nav-link mt-1 <?= activeBar(['view-all-publish']) ?>">
                    <li class="heder-text "><img src="../images/circle.png" height="10px" width="10px"> View All</li>
                </a>
                <a href="index.php?page=blogger-tools" class="nav-link mt-1 <?= activeBar(['blogger-tools']) ?>">
                    <li class="heder-text"><img src="../images/circle.png" height="10px" width="10px"> Updates</li>
                </a>
                <a href="index.php?page=articles" class="nav-link mt-1 <?= activeBar(['articles']) ?>">
                    <li class="heder-text"><img src="../images/circle.png" height="10px" width="10px"> Articles</li>
                </a>
                <a href="index.php?page=sponsor-article" class="nav-link mt-1 <?= activeBar(['sponsor-article']) ?>">
                    <li class="heder-text"><img src="../images/circle.png" height="10px" width="10px"> Sponsored Articles</li>
                </a>
                <a href="index.php?page=add-content" class="nav-link mt-1 <?= activeBar(['add-content']) ?>">
                    <li class="heder-text"><img src="../images/circle.png" height="10px" width="10px"> Add Content</li>
                </a>
            </ul>
        </li>

        <li class="nav-item  mt-3 ">
            <a href="#" data-bs-target="#collapseReports" data-bs-toggle="collapse">
                <div class="row">
                    <div class="col-2 ">
                        <img src="../images/report.png" class="">
                    </div>
                    <div class="col fw-bold heder-text top-bar-text">
                        reports
                    </div>
                </div>
            </a>

            <ul id="collapseReports" class="nav-content collapse" data-bs-parent="#sidebar-nav">
                <a href="#" class="nav-link mt-1 <?= activeBar(['']) ?>">
                    <li class="heder-text "><img src="../images/circle.png" height="10px" width="10px"> View All</li>
                </a>
                <a href="#" class="nav-link mt-1 <?= activeBar(['']) ?>">
                    <li class="heder-text "><img src="../images/circle.png" height="10px" width="10px"> Doctors</li>
                </a>
                <a href="#" class="nav-link mt-1 <?= activeBar(['']) ?>">
                    <li class="heder-text"><img src="../images/circle.png" height="10px" width="10px"> Vendors</li>
                </a>
                <a href="#" class="nav-link mt-1 <?= activeBar(['manage-association']) ?>">
                    <li class="heder-text"><img src="../images/circle.png" height="10px" width="10px"> Associations</li>
                </a>
                <a href="#" class="nav-link mt-1 <?= activeBar(['']) ?>">
                    <li class="heder-text"><img src="../images/circle.png" height="10px" width="10px"> Patients</li>
                </a>
            </ul>
        </li>

        <li class="nav-item  mt-3 ">
            <a href="#" data-bs-target="#collapseSetting" data-bs-toggle="collapse">
                <div class="row">
                    <div class="col-2 ">
                        <img src="../images/settings.png" class="">
                    </div>
                    <div class="col fw-bold heder-text top-bar-text">
                        settings
                    </div>
                </div>
            </a>

            <ul id="collapseSetting" class="nav-content collapse" data-bs-parent="#sidebar-nav">
                <a href="index.php?page=permission-module" class="nav-link mt-1 <?= activeBar(['permission-module']) ?>">
                    <li class="heder-text "><img src="../images/circle.png" height="10px" width="10px"> Manage Permission</li>
                </a>
                <a href="index.php?page=manage-category" class="nav-link mt-1 <?= activeBar(['manage-category']) ?>">
                    <li class="heder-text "><img src="../images/circle.png" height="10px" width="10px"> Manage Doctor Category </li>
                </a>
                <a href="index.php?page=manage-vendor-category" class="nav-link mt-1 <?= activeBar(['manage-vendor-category']) ?>">
                    <li class="heder-text "><img src="../images/circle.png" height="10px" width="10px"> Manage Vendor Category </li>
                </a>
                <a href="index.php?page=manage-user" class="nav-link mt-1 <?= activeBar(['manage-user']) ?>">
                    <li class="heder-text"><img src="../images/circle.png" height="10px" width="10px"> Manage Users</li>
                </a>
                <a href="index.php?page=show-manage-services" class="nav-link mt-1 <?= activeBar(['show-manage-services']) ?>">
                    <li class="heder-text"><img src="../images/circle.png" height="10px" width="10px"> Manage Services</li>
                </a>
                <a href="index.php?page=add-country-city" class="nav-link mt-1 <?= activeBar(['add-country-city']) ?>">
                    <li class="heder-text"><img src="../images/circle.png" height="10px" width="10px"> Manage City</li>
                </a>
                <a href="index.php?page=bulk-upload" class="nav-link mt-1 <?= activeBar(['bulk-upload', 'doctor-bulk-upload', 'patient-bulk-upload']) ?>">
                    <li class="heder-text"><img src="../images/circle.png" height="10px" width="10px"> Bulk Upload</li>
                </a>
            </ul>
        </li>

        <hr>
        <li class="mt-3">
            <a href="index.php?page=user-profile">
                <div class="row">
                    <div class="col-2">
                        <img src="../images/userprofile.png" class="">
                    </div>
                    <div class="col fw-bold heder-text top-bar-text">
                        Profile
                    </div>
                </div>
            </a>
        </li>
        <li class="mt-3">
            <a href="logout.php">
                <div class="row">
                    <div class="col-2 ">
                        <img src="../images/logout.png" class="">
                    </div>
                    <div class="col fw-bold heder-text top-bar-text">
                        Logout
                    </div>
                </div>
            </a>
        </li>
        <!-- <li class="nav-item">
            <a class="nav-link collapsed" data-bs-target="#collapseMember" data-bs-toggle="collapse" href="#">
                <i class="bi bi-people-fill"></i> <span>Manage Doctors</span> <i class="bi bi-chevron-down ms-auto"></i>
            </a>

            <ul id="collapseMember" class="nav-content collapse" data-bs-parent="#sidebar-nav">
                <li>
                    <a href="index.php?page=permisson-manage">
                        <i class="bi bi-circle"></i> <span>Manage Doctors</span>
                    </a>
                </li>
            </ul>
        </li> -->

        <!-- <li class="nav-item">
            <a class="nav-link collapsed" href="index.php?page=manage-patients">
                <i class="fa fa-users"></i> Manage Patients
            </a>
        </li>

        <li class="nav-item">
            <a class="nav-link collapsed" href="index.php?page=manage-vendor">
                <i class="fa fa-users"></i> Manage Vendors
            </a>
        </li>

        <li class="nav-item">
            <a class="nav-link collapsed" href="index.php?page=support">
                <i class="ri-customer-service-2-fill"></i> <span>Support</span>
            </a>
        </li> -->

    </ul>
</aside>

<?php
function activeBar($activePages)
{
    if (isset($_GET['page'])) {
        $page = filter_var($_GET['page'], FILTER_SANITIZE_URL);
    } else {
        $page = 'dashboard';
    }

    if (in_array($page, $activePages)) {
        return 'collapsed';
    } else {
        return '';
    }
}
?>