<div class="card shadow">
    <div class="card-header fw-bold text-light bg-primary text-uppercase">
        Manage Doctor
    </div>
    <div class="card-body">
        <div class="row mt-3">
            <div class="col-12 d-flex justify-content-end">
                <a class="btn btn-primary btn-sm" data-bs-toggle="collapse" href="#collapseExample" role="button"
                    aria-expanded="false" aria-controls="collapseExample">
                    <i class="bi bi-funnel"></i> Filter
                </a>
            </div>
            <div class="col-12 mt-3">
                <div class="collapse" id="collapseExample">
                    <div class="card card-body">
                        <br>
                        <label for="" class="d-flex justify-content-center"><strong>Filter Options</strong></label>
                        <br>
                        <div class="row">
                            <div class="col-4">
                                <div class="row">
                                    <div class="col-3">
                                        <label for="" class="pt-1">Status </label>
                                    </div>
                                    <div class="col-9">
                                        <select id="txtStatusFill" class="form-control">
                                            <option value="">All</option>
                                            <option value="Account verified">Account verified</option>
                                            <option value="Not verified">Not verified</option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <div class="col-4">
                                <div class="row">
                                    <div class="col-5">
                                        <label for="" class="pt-1">Account Type </label>
                                    </div>
                                    <div class="col-7">
                                        <select id="accounttype" class="form-control">
                                            <option value="">All</option>
                                            <option value="Trial">Trial</option>
                                            <option value="Paid">Paid</option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <div class="col-4">
                                <div class="row">
                                    <div class="col-4">
                                        <label for="" class="pt-1">Country </label>
                                    </div>
                                    <div class="col-8">
                                        <input type='text' id='txtCountry' class='form-control countrySelectornew'
                                            autocomplete='off' placeholder='Country'>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row pt-5">
                            <div class="col-4">
                                <div class="row">
                                    <div class="col-4 pt-1">
                                        <label for="">Category </label>
                                    </div>
                                    <div class="col-8">
                                        <?php
                                        echo '<select id="specializationfilter" name="select" class="form-control">';

                                        $dirCatPath = 'json/dircatfilter.json';
                                        $dirCatFile = fopen($dirCatPath, 'r');
                                        $dirCat = fread($dirCatFile, filesize($dirCatPath));
                                        fclose($dirCatFile);
                                        $dirCatJson = json_decode($dirCat, true);

                                        foreach ($dirCatJson as $cat) {
                                            $catogery = $cat['catName'];
                                            if ($catogery == '') {
                                                echo "<option value='' >All</option>";
                                            } else {
                                                echo "<option value='$catogery' >$catogery</option>";
                                            }
                                        }

                                        echo '</select>';
                                        ?>
                                    </div>
                                </div>
                            </div>
                            <div class="col-8">
                                <div class="row">
                                    <div class="col">
                                        <div class="row">
                                            <div class="col">
                                                <label for="" class="pt-1">From :</label>
                                            </div>
                                            <div class="col">
                                                <input type="date" id="fromdate" class="form-control">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col">
                                        <div class="row">
                                            <div class="col">
                                                <label for="" class="pt-1">To :</label>
                                            </div>
                                            <div class="col">
                                                <input type="date" id="todate" class="form-control ">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <br>
        <table class="table table-striped ver-center-table" id="managedoctor" style="width: 100%;">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Show/Hide Directories</th>
                    <th>First Name</th>
                    <th>Last Name</th>
                    <th>Phone</th>
                    <th>Specialization</th>
                    <th>Country</th>
                    <th>Email Address</th>
                    <th>Date</th>
                    <th>Account Type</th>
                    <th>Status</th>
                    <th></th>
                </tr>
            </thead>
            <tbody id="myTable" style="height: 100px;">
                <?php
                $a = 1;
                $stmt = $db->prepare("SELECT * FROM tbl_users WHERE userType = ? ORDER BY CASE WHEN pinStatus = 'YES' THEN 0 ELSE 1 END");
                $stmt->execute(['Doctor']);
                $items = $stmt->fetchAll(PDO::FETCH_ASSOC);


                foreach ($items as $item) {

                    $id = $item['id'];
                    $firstName = $item['firstName'];
                    $lastName = $item['lastName'];
                    $phone = $item['phone'];
                    $practiceLocation = $item['practiceLocation'];
                    $postalCode = $item['postalCode'];
                    $address = $item['address'];
                    $country = $item['country'];
                    $city = $item['city'];
                    $activationStatus = $item['activationStatus'];
                    $userType = $item['userType'];
                    $subSpecialization = $item['subSpecialization'];
                    $mainSpecialization = $item['mainSpecialization'];
                    $email = $item['email'];
                    $registerDate = $item['registerDate'];

                    if (isset($item['shownDirectories'])) {
                        $shownDirectories = $item['shownDirectories'];
                        if ($shownDirectories == 1) {
                            $show = 'checked';
                        } else {
                            $show = '';
                        }
                    } else {
                        $show = 'checked';
                    }

                    if ($item['emailverified'] == 1) {
                        $emailstatus = "Account verified";
                    } else if ($item['emailverified'] == 0) {
                        $emailstatus = "Suspend";
                    } else {
                        $emailstatus = "Not verified";
                    }

                    $dateTime = DateTime::createFromFormat('d-m-Y H:i:s', $registerDate);
                    if (!$dateTime) {
                        $dateTime = DateTime::createFromFormat('Y-m-d H:i:s', $registerDate);
                    }
                    $dateWithoutTime = $dateTime ? $dateTime->format('Y-m-d') : $registerDate;


                    $newStr = str_replace('"', "", $mainSpecialization);
                    $mainspecial = str_replace(']', "", $newStr);
                    $finalmainspecial = str_replace('[', "", $mainspecial);

                    echo '<tr>';
                    echo '<td>' . $a++ . '</td>';
                    echo '<td  >';
                    echo "
                    <div class='form-check form-switch'>
                     <input class='form-control ' type='hidden' id='docId' value='$id'>
                        <input class='form-check-input check' type='checkbox' docId='$id' id='$id'  $show>
                    </div>";
                    echo '</td>';
                    if (isset($item['pinStatus'])) {
                        if ($item['pinStatus'] == 'YES') {
                            echo '<td><i class="fas fa-thumbtack" style="color:#db5e5e"></i>' . $item['firstName'] . '</td>';
                        } else {
                            echo '<td>' . $item['firstName'] . '</td>';
                        }
                    } else {
                        echo '<td>' . $item['firstName'] . '</td>';
                    }

                    echo '<td>' . $item['lastName'] . '</td>';
                    echo '<td>' . $item['phone'] . '</td>';
                    echo '<td>' . $finalmainspecial . '</td>';
                    echo '<td>' . $item['country'] . '</td>';
                    echo '<td>' . $email . '</td>';
                    echo '<td>' . $dateWithoutTime . '</td>';
                    echo '<td>' . $item['activationStatus'] . '</td>';
                    echo '<td>' . $emailstatus . '</td>';
                    echo "<td class='text-center'>";

                    if ($item['emailverified'] == 1) {
                        //test

                        if ($SESS_USER_TYPE == "superAdmin") {
                            echo "<div class='dropdown'>
    <button class='btn btn-primary  dropdown-toggle' type='button' id='dropdownMenuButton1' data-bs-toggle='dropdown' aria-expanded='false'>
        Action
    </button>";
                            echo "<div class='dropdown-menu'>";
                            echo " <li><a class='dropdown-item editdoctor' href='index.php?page=edit-doctor&id=$id'>Edit</a></li>";
                            echo "<li><a class='dropdown-item suspentaccount' href='#' id='$id'>Suspend Account</a></li>";
                            // // echo "<li><a class='dropdown-item ' href='#' data-bs-toggle='modal' data-bs-target='#viewactivation' >View Activation Email</a></li>";
                            // echo "<li><a class='dropdown-item ' href='#' id='$id'>Practice Location</a></li>";
                            echo "<li><a class='dropdown-item btnDeleteDoctor' href='#' id='$id'>Delete</a></li>";
                            if (isset($item['pinStatus'])) {
                                if ($item['pinStatus'] == 'YES') {
                                    echo "<li><a class='dropdown-item btnunpindoctor' href='#' id='$id'>Unpin</a></li>";
                                } else {
                                    echo "<li><a class='dropdown-item btnpindoctor' href='#' id='$id'>Pin</a></li>";
                                }
                            } else {
                                echo "<li><a class='dropdown-item btnpindoctor' href='#' id='$id'>Pin</a></li>";
                            }
                            echo '</div>';
                            echo '</div>';
                        }
                         else if ($SESS_USER_TYPE == "staffAdmin") {

                            $tableNameper = 'medpro-admin-permission';
                            // Set up the parameters for the DynamoDB getItem operation
                            $paramss = [
                                'TableName' => $tableNameper,
                                'Key' => [
                                    'userid' => ['S' => $SESS_USER_ID],
                                ],
                            ];

                            $result = $dynamoDb->getItem($paramss);
                            $item = $result['Item'];
                            $permissionss = $item['permission']['S'];
                            $edit_per = substr_count($permissionss, 'Edit');
                            $delete_per = substr_count($permissionss, 'Delete');
                            $View_per = substr_count($permissionss, 'View');

                            if ($View_per == 1 && $delete_per == 0 && $edit_per == 0) {
                            } else if ($edit_per == 1 && $delete_per == 0 && $View_per == 0) {
                                echo "<div class='dropdown'>
    <button class='btn btn-primary  dropdown-toggle' type='button' id='dropdownMenuButton1' data-bs-toggle='dropdown' aria-expanded='false'>
        Action
    </button>";
                                echo "<div class='dropdown-menu'>";
                                echo "<li><a class='dropdown-item suspentaccount' href='#' id='$id'>Suspend Account</a></li>";
                                // echo "<li><a class='dropdown-item ' href='#' data-bs-toggle='modal' data-bs-target='#viewactivation' >View Activation Email</a></li>";
                                echo " <li><a class='dropdown-item editdoctor' href='index.php?page=edit-doctor&id=$id&address=$address&city=$city&country=$country&firstName=$firstName&lastName=$lastName&phone=$phone&postalCode=$postalCode&practiceLocation=$practiceLocation&subSpecialization=$subSpecialization&mainSpecialization=$mainSpecialization&email=$email'>Edit</a></li>";
                                if (array_key_exists('pinStatus', $item)) {
                                    if ($item['pinStatus']['S'] == 'YES') {
                                        echo "<li><a class='dropdown-item btnunpindoctor' href='#' id='$id'>Unpin</a></li>";
                                    } else {
                                        echo "<li><a class='dropdown-item btnpindoctor' href='#' id='$id'>Pin</a></li>";
                                    }
                                } else {
                                    echo "<li><a class='dropdown-item btnpindoctor' href='#' id='$id'>Pin</a></li>";
                                }
                                echo '</div>';
                                echo '</div>';
                            } else if ($delete_per == 1 && $View_per == 0 && $edit_per == 0) {
                                echo "<div class='dropdown'>
    <button class='btn btn-primary  dropdown-toggle' type='button' id='dropdownMenuButton1' data-bs-toggle='dropdown' aria-expanded='false'>
        Action
    </button>";
                                echo "<div class='dropdown-menu'>";

                                echo "<li><a class='dropdown-item suspentaccount' href='#' id='$id'>Suspend Account</a></li>";
                                // echo "<li><a class='dropdown-item ' href='#' data-bs-toggle='modal' data-bs-target='#viewactivation' >View Activation Email</a></li>";
                                // echo "<li><a class='dropdown-item ' href='#' id='$id'>Practice Location</a></li>";
                                echo "<li><a class='dropdown-item btnDeleteDoctor' href='#' id='$id'>Delete</a></li>";
                                if (array_key_exists('pinStatus', $item)) {
                                    if ($item['pinStatus']['S'] == 'YES') {
                                        echo "<li><a class='dropdown-item btnunpindoctor' href='#' id='$id'>Unpin</a></li>";
                                    } else {
                                        echo "<li><a class='dropdown-item btnpindoctor' href='#' id='$id'>Pin</a></li>";
                                    }
                                } else {
                                    echo "<li><a class='dropdown-item btnpindoctor' href='#' id='$id'>Pin</a></li>";
                                }
                                echo '</div>';
                                echo '</div>';
                            } else if ($View_per == 1 && $edit_per == 1 && $delete_per == 0) {
                                echo "<div class='dropdown'>
    <button class='btn btn-primary  dropdown-toggle' type='button' id='dropdownMenuButton1' data-bs-toggle='dropdown' aria-expanded='false'>
        Action
    </button>";
                                echo "<div class='dropdown-menu'>";
                                echo " <li><a class='dropdown-item editdoctor' href='index.php?page=edit-doctor&id=$id&address=$address&city=$city&country=$country&firstName=$firstName&lastName=$lastName&phone=$phone&postalCode=$postalCode&practiceLocation=$practiceLocation&subSpecialization=$subSpecialization'>Edit</a></li>";
                                echo "<li><a class='dropdown-item suspentaccount' href='#' id='$id'>Suspend Account</a></li>";
                                // echo "<li><a class='dropdown-item ' href='#' data-bs-toggle='modal' data-bs-target='#viewactivation' >View Activation Email</a></li>";
                                echo '</div>';
                                echo '</div>';
                            } else if ($View_per == 1 && $delete_per == 1 && $edit_per == 0) {
                                echo "<div class='dropdown'>
    <button class='btn btn-primary  dropdown-toggle' type='button' id='dropdownMenuButton1' data-bs-toggle='dropdown' aria-expanded='false'>
        Action
    </button>";
                                echo "<div class='dropdown-menu'>";
                                echo "<li><a class='dropdown-item suspentaccount' href='#' id='$id'>Suspend Account</a></li>";
                                echo "<li><a class='dropdown-item btnDeleteDoctor' href='#' id='$id'>Delete</a></li>";
                                if (array_key_exists('pinStatus', $item)) {
                                    if ($item['pinStatus']['S'] == 'YES') {
                                        echo "<li><a class='dropdown-item btnunpindoctor' href='#' id='$id'>Unpin</a></li>";
                                    } else {
                                        echo "<li><a class='dropdown-item btnpindoctor' href='#' id='$id'>Pin</a></li>";
                                    }
                                } else {
                                    echo "<li><a class='dropdown-item btnpindoctor' href='#' id='$id'>Pin</a></li>";
                                }
                                echo '</div>';
                                echo '</div>';
                            } else {
                                echo "<div class='dropdown'>
    <button class='btn btn-primary  dropdown-toggle' type='button' id='dropdownMenuButton1' data-bs-toggle='dropdown' aria-expanded='false'>
        Action
    </button>";
                                echo "<div class='dropdown-menu'>";
                                echo " <li><a class='dropdown-item editdoctor' href='index.php?page=edit-doctor&id=$id&address=$address&city=$city&country=$country&firstName=$firstName&lastName=$lastName&phone=$phone&postalCode=$postalCode&practiceLocation=$practiceLocation&subSpecialization=$subSpecialization'>Edit</a></li>";
                                echo "<li><a class='dropdown-item suspentaccount' href='#' id='$id'>Suspend Account</a></li>";
                                // echo "<li><a class='dropdown-item ' href='#' data-bs-toggle='modal' data-bs-target='#viewactivation' >View Activation Email</a></li>";
                                // echo "<li><a class='dropdown-item ' href='#' id='$id'>Practice Location</a></li>";
                                echo "<li><a class='dropdown-item btnDeleteDoctor' href='#' id='$id'>Delete</a></li>";
                                if (array_key_exists('pinStatus', $item)) {
                                    if ($item['pinStatus']['S'] == 'YES') {
                                        echo "<li><a class='dropdown-item btnunpindoctor' href='#' id='$id'>Unpin</a></li>";
                                    } else {
                                        echo "<li><a class='dropdown-item btnpindoctor' href='#' id='$id'>Pin</a></li>";
                                    }
                                } else {
                                    echo "<li><a class='dropdown-item btnpindoctor' href='#' id='$id'>Pin</a></li>";
                                }
                                echo '</div>';
                                echo '</div>';
                            }
                        } else {

                            $tableNameper = 'medpro-admin-permission';
                            // Set up the parameters for the DynamoDB getItem operation
                            $paramss = [
                                'TableName' => $tableNameper,
                                'Key' => [
                                    'userid' => ['S' => $SESS_USER_ID],
                                ],
                            ];

                            $result = $dynamoDb->getItem($paramss);
                            $item = $result['Item'];
                            $permissionss = $item['permission']['S'];
                            $edit_per = substr_count($permissionss, 'Edit');
                            $delete_per = substr_count($permissionss, 'Delete');
                            $View_per = substr_count($permissionss, 'View');

                            if ($View_per == 1 && $delete_per == 0 && $edit_per == 0) {
                            } else if ($edit_per == 1 && $delete_per == 0 && $View_per == 0) {
                                echo "<div class='dropdown'>
    <button class='btn btn-primary  dropdown-toggle' type='button' id='dropdownMenuButton1' data-bs-toggle='dropdown' aria-expanded='false'>
        Action
    </button>";
                                echo "<div class='dropdown-menu'>";
                                echo "<li><a class='dropdown-item suspentaccount' href='#' id='$id'>Suspend Account</a></li>";
                                // echo "<li><a class='dropdown-item ' href='#' data-bs-toggle='modal' data-bs-target='#viewactivation' >View Activation Email</a></li>";
                                echo " <li><a class='dropdown-item editdoctor' href='index.php?page=edit-doctor&id=$id&address=$address&city=$city&country=$country&firstName=$firstName&lastName=$lastName&phone=$phone&postalCode=$postalCode&practiceLocation=$practiceLocation&subSpecialization=$subSpecialization&mainSpecialization=$mainSpecialization&email=$email'>Edit</a></li>";
                                if (array_key_exists('pinStatus', $item)) {
                                    if ($item['pinStatus']['S'] == 'YES') {
                                        echo "<li><a class='dropdown-item btnunpindoctor' href='#' id='$id'>Unpin</a></li>";
                                    } else {
                                        echo "<li><a class='dropdown-item btnpindoctor' href='#' id='$id'>Pin</a></li>";
                                    }
                                } else {
                                    echo "<li><a class='dropdown-item btnpindoctor' href='#' id='$id'>Pin</a></li>";
                                }
                                echo '</div>';
                                echo '</div>';
                            } else if ($delete_per == 1 && $edit_per == 0 && $View_per == 0) {
                                echo "<div class='dropdown'>
    <button class='btn btn-primary  dropdown-toggle' type='button' id='dropdownMenuButton1' data-bs-toggle='dropdown' aria-expanded='false'>
        Action
    </button>";
                                echo "<div class='dropdown-menu'>";

                                echo "<li><a class='dropdown-item suspentaccount' href='#' id='$id'>Suspend Account</a></li>";
                                // echo "<li><a class='dropdown-item ' href='#' data-bs-toggle='modal' data-bs-target='#viewactivation' >View Activation Email</a></li>";
                                // echo "<li><a class='dropdown-item ' href='#' id='$id'>Practice Location</a></li>";
                                echo "<li><a class='dropdown-item btnDeleteDoctor' href='#' id='$id'>Delete</a></li>";
                                if (array_key_exists('pinStatus', $item)) {
                                    if ($item['pinStatus']['S'] == 'YES') {
                                        echo "<li><a class='dropdown-item btnunpindoctor' href='#' id='$id'>Unpin</a></li>";
                                    } else {
                                        echo "<li><a class='dropdown-item btnpindoctor' href='#' id='$id'>Pin</a></li>";
                                    }
                                } else {
                                    echo "<li><a class='dropdown-item btnpindoctor' href='#' id='$id'>Pin</a></li>";
                                }
                                echo '</div>';
                                echo '</div>';
                            } else if ($View_per == 1 && $edit_per == 1 && $delete_per == 0) {
                                echo "<div class='dropdown'>
    <button class='btn btn-primary  dropdown-toggle' type='button' id='dropdownMenuButton1' data-bs-toggle='dropdown' aria-expanded='false'>
        Action
    </button>";
                                echo "<div class='dropdown-menu'>";
                                echo " <li><a class='dropdown-item editdoctor' href='index.php?page=edit-doctor&id=$id&address=$address&city=$city&country=$country&firstName=$firstName&lastName=$lastName&phone=$phone&postalCode=$postalCode&practiceLocation=$practiceLocation&subSpecialization=$subSpecialization&mainSpecialization=$mainSpecialization&email=$email'>Edit</a></li>";
                                echo "<li><a class='dropdown-item suspentaccount' href='#' id='$id'>Suspend Account</a></li>";
                                // echo "<li><a class='dropdown-item ' href='#' data-bs-toggle='modal' data-bs-target='#viewactivation' >View Activation Email</a></li>";
                                echo '</div>';
                                echo '</div>';
                            } else if ($View_per == 1 && $delete_per == 1 && $edit_per == 0) {
                                echo "<div class='dropdown'>
    <button class='btn btn-primary  dropdown-toggle' type='button' id='dropdownMenuButton1' data-bs-toggle='dropdown' aria-expanded='false'>
        Action
    </button>";
                                echo "<div class='dropdown-menu'>";
                                echo "<li><a class='dropdown-item suspentaccount' href='#' id='$id'>Suspend Account</a></li>";
                                // echo "<li><a class='dropdown-item ' href='#' data-bs-toggle='modal' data-bs-target='#viewactivation' >View Activation Email</a></li>";
                                echo "<li><a class='dropdown-item btnDeleteDoctor' href='#' id='$id'>Delete</a></li>";
                                if (array_key_exists('pinStatus', $item)) {
                                    if ($item['pinStatus']['S'] == 'YES') {
                                        echo "<li><a class='dropdown-item btnunpindoctor' href='#' id='$id'>Unpin</a></li>";
                                    } else {
                                        echo "<li><a class='dropdown-item btnpindoctor' href='#' id='$id'>Pin</a></li>";
                                    }
                                } else {
                                    echo "<li><a class='dropdown-item btnpindoctor' href='#' id='$id'>Pin</a></li>";
                                }
                                echo '</div>';
                                echo '</div>';
                            } else {
                                echo "<div class='dropdown'>
    <button class='btn btn-primary  dropdown-toggle' type='button' id='dropdownMenuButton1' data-bs-toggle='dropdown' aria-expanded='false'>
        Action
    </button>";
                                echo "<div class='dropdown-menu'>";
                                echo " <li><a class='dropdown-item editdoctor' href='index.php?page=edit-doctor&id=$id&address=$address&city=$city&country=$country&firstName=$firstName&lastName=$lastName&phone=$phone&postalCode=$postalCode&practiceLocation=$practiceLocation&subSpecialization=$subSpecialization&mainSpecialization=$mainSpecialization&email=$email'>Edit</a></li>";
                                echo "<li><a class='dropdown-item suspentaccount' href='#' id='$id'>Suspend Account</a></li>";
                                // echo "<li><a class='dropdown-item ' href='#' data-bs-toggle='modal' data-bs-target='#viewactivation' >View Activation Email</a></li>";
                                // echo "<li><a class='dropdown-item ' href='#' id='$id'>Practice Location</a></li>";
                                echo "<li><a class='dropdown-item btnDeleteDoctor' href='#' id='$id'>Delete</a></li>";
                                if (array_key_exists('pinStatus', $item)) {
                                    if ($item['pinStatus']['S'] == 'YES') {
                                        echo "<li><a class='dropdown-item btnunpindoctor' href='#' id='$id'>Unpin</a></li>";
                                    } else {
                                        echo "<li><a class='dropdown-item btnpindoctor' href='#' id='$id'>Pin</a></li>";
                                    }
                                } else {
                                    echo "<li><a class='dropdown-item btnpindoctor' href='#' id='$id'>Pin</a></li>";
                                }

                                echo '</div>';
                                echo '</div>';
                            }
                        }


                        //test    

                    } else if ($item['emailverified'] == 0) {

                        //test


                        if ($SESS_USER_TYPE == "superAdmin") {


                            echo
                            "<div class='dropdown'>
  <button class='btn btn-primary  dropdown-toggle' type='button' id='dropdownMenuButton1' data-bs-toggle='dropdown' aria-expanded='false'>
        Action
    </button>";
                            echo "<div class='dropdown-menu'>";
                            echo " <li><a class='dropdown-item' href='index.php?page=edit-doctor&id=$id'>Edit</a></li>";
                            echo "<li><a class='dropdown-item activateaccount' href='#' id='$id'>Activate Account</a></li>";
                            //echo "<li><a class='dropdown-item ' href='#'>Practice Location</a></li>";
                            echo "<li><a class='dropdown-item btnDeleteDoctor' href='#' id='$id'>Delete</a></li>";

                            echo '</div>';
                            echo '
                </div>';
                        } else if ($SESS_USER_TYPE == "staffAdmin") {

                            $tableNameper = 'medpro-admin-permission';
                            // Set up the parameters for the DynamoDB getItem operation
                            $paramss = [
                                'TableName' => $tableNameper,
                                'Key' => [
                                    'userid' => ['S' => $SESS_USER_ID],
                                ],
                            ];

                            $result = $dynamoDb->getItem($paramss);
                            $item = $result['Item'];
                            $permissionss = $item['permission']['S'];
                            $edit_per = substr_count($permissionss, 'Edit');
                            $delete_per = substr_count($permissionss, 'Delete');
                            $View_per = substr_count($permissionss, 'View');

                            if ($View_per == 1 && $delete_per == 0 && $edit_per == 0) {
                            } else if ($edit_per == 1 && $View_per == 0 && $delete_per == 0) {

                                echo
                                "<div class='dropdown'>
     <button class='btn btn-primary  dropdown-toggle' type='button' id='dropdownMenuButton1' data-bs-toggle='dropdown' aria-expanded='false'>
        Action
    </button>";
                                echo "<div class='dropdown-menu'>";
                                echo " <li><a class='dropdown-item' href='index.php?page=edit-doctor&id=$id&address=$address&city=$city&country=$country&firstName=$firstName&lastName=$lastName&phone=$phone&postalCode=$postalCode&practiceLocation=$practiceLocation&subSpecialization=$subSpecialization&mainSpecialization=$mainSpecialization&email=$email'>Edit</a></li>";
                                echo "<li><a class='dropdown-item activateaccount' href='#' id='$id'>Activate Account</a></li>";

                                echo '</div>';
                                echo '
                </div>';
                            } else if ($delete_per == 1 && $edit_per == 0 && $View_per == 0) {

                                echo
                                "<div class='dropdown'>
  <button class='btn btn-primary  dropdown-toggle' type='button' id='dropdownMenuButton1' data-bs-toggle='dropdown' aria-expanded='false'>
        Action
    </button>";
                                echo "<div class='dropdown-menu'>";
                                echo "<li><a class='dropdown-item activateaccount' href='#' id='$id'>Activate Account</a></li>";
                                echo "<li><a class='dropdown-item btnDeleteDoctor' href='#' id='$id'>Delete</a></li>";

                                echo '</div>';
                                echo '
                </div>';
                            } else if ($View_per == 1 && $edit_per == 1 && $delete_per == 0) {


                                echo
                                "<div class='dropdown'>
    <button class='btn btn-primary  dropdown-toggle' type='button' id='dropdownMenuButton1' data-bs-toggle='dropdown' aria-expanded='false'>
        Action
    </button>";
                                echo "<div class='dropdown-menu'>";
                                echo " <li><a class='dropdown-item' href='index.php?page=edit-doctor&id=$id&address=$address&city=$city&country=$country&firstName=$firstName&lastName=$lastName&phone=$phone&postalCode=$postalCode&practiceLocation=$practiceLocation&subSpecialization=$subSpecialization&mainSpecialization=$mainSpecialization&email=$email'>Edit</a></li>";
                                echo "<li><a class='dropdown-item activateaccount' href='#' id='$id'>Activate Account</a></li>";

                                echo '</div>';
                                echo '
                </div>';
                            } else if ($View_per == 1 && $delete_per == 1 && $edit_per == 0) {


                                echo
                                "<div class='dropdown'>
  <button class='btn btn-primary  dropdown-toggle' type='button' id='dropdownMenuButton1' data-bs-toggle='dropdown' aria-expanded='false'>
        Action
    </button>";
                                echo "<div class='dropdown-menu'>";
                                echo "<li><a class='dropdown-item activateaccount' href='#' id='$id'>Activate Account</a></li>";
                                echo "<li><a class='dropdown-item btnDeleteDoctor' href='#' id='$id'>Delete</a></li>";

                                echo '</div>';
                                echo '
                </div>';
                            } else {

                                echo
                                "<div class='dropdown'>
   <button class='btn btn-primary  dropdown-toggle' type='button' id='dropdownMenuButton1' data-bs-toggle='dropdown' aria-expanded='false'>
        Action
    </button>";
                                echo "<div class='dropdown-menu'>";
                                echo " <li><a class='dropdown-item' href='index.php?page=edit-doctor&id=$id&address=$address&city=$city&country=$country&firstName=$firstName&lastName=$lastName&phone=$phone&postalCode=$postalCode&practiceLocation=$practiceLocation&subSpecialization=$subSpecialization&mainSpecialization=$mainSpecialization&email=$email'>Edit</a></li>";
                                echo "<li><a class='dropdown-item activateaccount' href='#' id='$id'>Activate Account</a></li>";
                                //echo "<li><a class='dropdown-item ' href='#'>Practice Location</a></li>";
                                echo "<li><a class='dropdown-item btnDeleteDoctor' href='#' id='$id'>Delete</a></li>";

                                echo '</div>';
                                echo '
                </div>';
                            }
                        } else {

                            $tableNameper = 'medpro-admin-permission';
                            // Set up the parameters for the DynamoDB getItem operation
                            $paramss = [
                                'TableName' => $tableNameper,
                                'Key' => [
                                    'userid' => ['S' => $SESS_USER_ID],
                                ],
                            ];

                            $result = $dynamoDb->getItem($paramss);
                            $item = $result['Item'];
                            $permissionss = $item['permission']['S'];
                            $edit_per = substr_count($permissionss, 'Edit');
                            $delete_per = substr_count($permissionss, 'Delete');
                            $View_per = substr_count($permissionss, 'View');

                            if ($View_per == 1 && $delete_per == 0 && $edit_per == 0) {
                            } else if ($edit_per == 1 && $View_per == 0 && $delete_per == 0) {

                                echo
                                "<div class='dropdown'>
    <button class='btn btn-primary  dropdown-toggle' type='button' id='dropdownMenuButton1' data-bs-toggle='dropdown' aria-expanded='false'>
        Action
    </button>";
                                echo "<div class='dropdown-menu'>";
                                echo " <li><a class='dropdown-item' href='index.php?page=edit-doctor&id=$id&address=$address&city=$city&country=$country&firstName=$firstName&lastName=$lastName&phone=$phone&postalCode=$postalCode&practiceLocation=$practiceLocation&subSpecialization=$subSpecialization&mainSpecialization=$mainSpecialization&email=$email'>Edit</a></li>";
                                echo "<li><a class='dropdown-item activateaccount' href='#' id='$id'>Activate Account</a></li>";

                                echo '</div>';
                                echo '
                </div>';
                            } else if ($delete_per == 1 && $edit_per == 0 && $View_per == 0) {

                                echo
                                "<div class='dropdown'>
  <button class='btn btn-primary  dropdown-toggle' type='button' id='dropdownMenuButton1' data-bs-toggle='dropdown' aria-expanded='false'>
        Action
    </button>";
                                echo "<div class='dropdown-menu'>";
                                echo "<li><a class='dropdown-item activateaccount' href='#' id='$id'>Activate Account</a></li>";
                                echo "<li><a class='dropdown-item btnDeleteDoctor' href='#' id='$id'>Delete</a></li>";

                                echo '</div>';
                                echo '
                </div>';
                            } else if ($View_per == 1 && $edit_per == 1 && $delete_per == 0) {


                                echo
                                "<div class='dropdown'>
  <button class='btn btn-primary  dropdown-toggle' type='button' id='dropdownMenuButton1' data-bs-toggle='dropdown' aria-expanded='false'>
        Action
    </button>";
                                echo "<div class='dropdown-menu'>";
                                echo " <li><a class='dropdown-item' href='index.php?page=edit-doctor&id=$id&address=$address&city=$city&country=$country&firstName=$firstName&lastName=$lastName&phone=$phone&postalCode=$postalCode&practiceLocation=$practiceLocation&subSpecialization=$subSpecialization&mainSpecialization=$mainSpecialization&email=$email'>Edit</a></li>";
                                echo "<li><a class='dropdown-item activateaccount' href='#' id='$id'>Activate Account</a></li>";

                                echo '</div>';
                                echo '
                </div>';
                            } else if ($View_per == 1 && $delete_per == 1 && $edit_per == 0) {


                                echo
                                "<div class='dropdown'>
    <button class='btn btn-primary  dropdown-toggle' type='button' id='dropdownMenuButton1' data-bs-toggle='dropdown' aria-expanded='false'>
        Action
    </button>";
                                echo "<div class='dropdown-menu'>";
                                echo "<li><a class='dropdown-item activateaccount' href='#' id='$id'>Activate Account</a></li>";
                                echo "<li><a class='dropdown-item btnDeleteDoctor' href='#' id='$id'>Delete</a></li>";

                                echo '</div>';
                                echo '
                </div>';
                            } else {

                                echo
                                "<div class='dropdown'>
    <button class='btn btn-primary  dropdown-toggle' type='button' id='dropdownMenuButton1' data-bs-toggle='dropdown' aria-expanded='false'>
        Action
    </button>";
                                echo "<div class='dropdown-menu'>";
                                echo " <li><a class='dropdown-item' href='index.php?page=edit-doctor&id=$id&address=$address&city=$city&country=$country&firstName=$firstName&lastName=$lastName&phone=$phone&postalCode=$postalCode&practiceLocation=$practiceLocation&subSpecialization=$subSpecialization&mainSpecialization=$mainSpecialization&email=$email'>Edit</a></li>";
                                echo "<li><a class='dropdown-item activateaccount' href='#' id='$id'>Activate Account</a></li>";
                                //echo "<li><a class='dropdown-item ' href='#'>Practice Location</a></li>";
                                echo "<li><a class='dropdown-item btnDeleteDoctor' href='#' id='$id'>Delete</a></li>";

                                echo '</div>';
                                echo '
                </div>';
                            }
                        }


                        //test



                    } else {

                        if ($SESS_USER_TYPE == "superAdmin") {


                            echo
                            "<div class='dropdown'>
    <button class='btn btn-primary  dropdown-toggle' type='button' id='dropdownMenuButton1' data-bs-toggle='dropdown' aria-expanded='false'>
        Action
    </button>";
                            echo "<div class='dropdown-menu'>";
                            echo " <li><a class='dropdown-item' href='index.php?page=edit-doctor&id=$id&address=$address&city=$city&country=$country&firstName=$firstName&lastName=$lastName&phone=$phone&postalCode=$postalCode&practiceLocation=$practiceLocation&subSpecialization=$subSpecialization&mainSpecialization=$mainSpecialization&email=$email'>Edit</a></li>";
                            echo "<li><a class='dropdown-item verifyaccount' href='#' id='$id' firstName='$firstName' lastName='$lastName' email='$email'>Resend Activation Email</a></li>";
                            //echo "<li><a class='dropdown-item ' href='#'>Practice Location</a></li>";
                            echo "<li><a class='dropdown-item btnDeleteDoctor' href='#' id='$id'>Delete</a></li>";

                            echo '</div>';
                            echo '
                </div>';
                        } else if ($SESS_USER_TYPE == "staffAdmin") {

                            $tableNameper = 'medpro-admin-permission';
                            // Set up the parameters for the DynamoDB getItem operation
                            $paramss = [
                                'TableName' => $tableNameper,
                                'Key' => [
                                    'userid' => ['S' => $SESS_USER_ID],
                                ],
                            ];

                            $result = $dynamoDb->getItem($paramss);
                            $item = $result['Item'];
                            $permissionss = $item['permission']['S'];
                            $edit_per = substr_count($permissionss, 'Edit');
                            $delete_per = substr_count($permissionss, 'Delete');
                            $View_per = substr_count($permissionss, 'View');

                            if ($View_per == 1 && $delete_per == 0 && $edit_per == 0) {
                            } else if ($edit_per == 1 && $View_per == 0 && $delete_per == 0) {

                                echo
                                "<div class='dropdown'>
  <button class='btn btn-primary  dropdown-toggle' type='button' id='dropdownMenuButton1' data-bs-toggle='dropdown' aria-expanded='false'>
        Action
    </button>";
                                echo "<div class='dropdown-menu'>";
                                echo " <li><a class='dropdown-item' href='index.php?page=edit-doctor&id=$id&address=$address&city=$city&country=$country&firstName=$firstName&lastName=$lastName&phone=$phone&postalCode=$postalCode&practiceLocation=$practiceLocation&subSpecialization=$subSpecialization&mainSpecialization=$mainSpecialization&email=$email'>Edit</a></li>";
                                echo "<li><a class='dropdown-item verifyaccount' href='#' id='$id' firstName='$firstName' lastName='$lastName' email='$email'>Resend Activation Email</a></li>";

                                echo '</div>';
                                echo '
                </div>';
                            } else if ($delete_per == 1 && $edit_per == 0 && $View_per == 0) {

                                echo
                                "<div class='dropdown'>
    <button class='btn btn-primary  dropdown-toggle' type='button' id='dropdownMenuButton1' data-bs-toggle='dropdown' aria-expanded='false'>
        Action
    </button>";
                                echo "<div class='dropdown-menu'>";
                                echo "<li><a class='dropdown-item verifyaccount' href='#' id='$id' firstName='$firstName' lastName='$lastName' email='$email'>Resend Activation Email</a></li>";
                                echo "<li><a class='dropdown-item btnDeleteDoctor' href='#' id='$id'>Delete</a></li>";

                                echo '</div>';
                                echo '
                </div>';
                            } else if ($View_per == 1 && $edit_per == 1 && $delete_per == 0) {


                                echo
                                "<div class='dropdown'>
  <button class='btn btn-primary  dropdown-toggle' type='button' id='dropdownMenuButton1' data-bs-toggle='dropdown' aria-expanded='false'>
        Action
    </button>";
                                echo "<div class='dropdown-menu'>";
                                echo " <li><a class='dropdown-item' href='index.php?page=edit-doctor&id=$id&address=$address&city=$city&country=$country&firstName=$firstName&lastName=$lastName&phone=$phone&postalCode=$postalCode&practiceLocation=$practiceLocation&subSpecialization=$subSpecialization&mainSpecialization=$mainSpecialization&email=$email'>Edit</a></li>";
                                echo "<li><a class='dropdown-item verifyaccount' href='#' id='$id' firstName='$firstName' lastName='$lastName' email='$email'>Resend Activation Email</a></li>";

                                echo '</div>';
                                echo '
                </div>';
                            } else if ($View_per == 1 && $delete_per == 1 && $edit_per == 0) {


                                echo
                                "<div class='dropdown'>
   <button class='btn btn-primary  dropdown-toggle' type='button' id='dropdownMenuButton1' data-bs-toggle='dropdown' aria-expanded='false'>
        Action
    </button>";
                                echo "<div class='dropdown-menu'>";
                                echo "<li><a class='dropdown-item ' href='#'>waiting</a></li>";
                                echo "<li><a class='dropdown-item btnDeleteDoctor' href='#' id='$id'>Delete</a></li>";

                                echo '</div>';
                                echo '
                </div>';
                            } else {

                                echo
                                "<div class='dropdown'>
  <button class='btn btn-primary  dropdown-toggle' type='button' id='dropdownMenuButton1' data-bs-toggle='dropdown' aria-expanded='false'>
        Action
    </button>";
                                echo "<div class='dropdown-menu'>";
                                echo " <li><a class='dropdown-item' href='index.php?page=edit-doctor&id=$id&address=$address&city=$city&country=$country&firstName=$firstName&lastName=$lastName&phone=$phone&postalCode=$postalCode&practiceLocation=$practiceLocation&subSpecialization=$subSpecialization&mainSpecialization=$mainSpecialization&email=$email'>Edit</a></li>";
                                echo "<li><a class='dropdown-item verifyaccount' href='#' id='$id' firstName='$firstName' lastName='$lastName' email='$email'>Resend Activation Email</a></li>";
                                //echo "<li><a class='dropdown-item ' href='#'>Practice Location</a></li>";
                                echo "<li><a class='dropdown-item btnDeleteDoctor' href='#' id='$id'>Delete</a></li>";

                                echo '</div>';
                                echo '
                </div>';
                            }
                        } else {

                            $tableNameper = 'medpro-admin-permission';
                            // Set up the parameters for the DynamoDB getItem operation
                            $paramss = [
                                'TableName' => $tableNameper,
                                'Key' => [
                                    'userid' => ['S' => $SESS_USER_ID],
                                ],
                            ];

                            $result = $dynamoDb->getItem($paramss);
                            $item = $result['Item'];
                            $permissionss = $item['permission']['S'];
                            $edit_per = substr_count($permissionss, 'Edit');
                            $delete_per = substr_count($permissionss, 'Delete');
                            $View_per = substr_count($permissionss, 'View');

                            if ($View_per == 1 && $delete_per == 0 && $edit_per == 0) {
                            } else if ($edit_per == 1 && $View_per == 0 && $delete_per == 0) {

                                echo
                                "<div class='dropdown'>
  <button class='btn btn-primary  dropdown-toggle' type='button' id='dropdownMenuButton1' data-bs-toggle='dropdown' aria-expanded='false'>
        Action
    </button>";
                                echo "<div class='dropdown-menu'>";
                                echo " <li><a class='dropdown-item' href='index.php?page=edit-doctor&id=$id&address=$address&city=$city&country=$country&firstName=$firstName&lastName=$lastName&phone=$phone&postalCode=$postalCode&practiceLocation=$practiceLocation&subSpecialization=$subSpecialization&mainSpecialization=$mainSpecialization&email=$email'>Edit</a></li>";
                                echo "<li><a class='dropdown-item verifyaccount' href='#' id='$id' firstName='$firstName' lastName='$lastName' email='$email'>Resend Activation Email</a></li>";

                                echo '</div>';
                                echo '
                </div>';
                            } else if ($delete_per == 1 && $edit_per == 0 && $View_per == 0) {

                                echo
                                "<div class='dropdown'>
     <button class='btn btn-primary  dropdown-toggle' type='button' id='dropdownMenuButton1' data-bs-toggle='dropdown' aria-expanded='false'>
        Action
    </button>";
                                echo "<div class='dropdown-menu'>";
                                echo "<li><a class='dropdown-item verifyaccount' href='#' id='$id' firstName='$firstName' lastName='$lastName' email='$email'>Resend Activation Email</a></li>";
                                echo "<li><a class='dropdown-item btnDeleteDoctor' href='#' id='$id'>Delete</a></li>";

                                echo '</div>';
                                echo '
                </div>';
                            } else if ($View_per == 1 && $edit_per == 1 && $delete_per == 0) {


                                echo
                                "<div class='dropdown'>
  <button class='btn btn-primary  dropdown-toggle' type='button' id='dropdownMenuButton1' data-bs-toggle='dropdown' aria-expanded='false'>
        Action
    </button>";
                                echo "<div class='dropdown-menu'>";
                                echo " <li><a class='dropdown-item' href='index.php?page=edit-doctor&id=$id&address=$address&city=$city&country=$country&firstName=$firstName&lastName=$lastName&phone=$phone&postalCode=$postalCode&practiceLocation=$practiceLocation&subSpecialization=$subSpecialization&mainSpecialization=$mainSpecialization&email=$email'>Edit</a></li>";
                                echo "<li><a class='dropdown-item activateaccount' href='#' id='$id'>Activate Account</a></li>";

                                echo '</div>';
                                echo '
                </div>';
                            } else if ($View_per == 1 && $delete_per == 1 && $edit_per == 0) {


                                echo
                                "<div class='dropdown'>
      <button class='btn btn-primary  dropdown-toggle' type='button' id='dropdownMenuButton1' data-bs-toggle='dropdown' aria-expanded='false'>
        Action
    </button>";
                                echo "<div class='dropdown-menu'>";
                                echo "<li><a class='dropdown-item verifyaccount' href='#' id='$id' firstName='$firstName' lastName='$lastName' email='$email'>Resend Activation Email</a></li>";
                                echo "<li><a class='dropdown-item btnDeleteDoctor' href='#' id='$id'>Delete</a></li>";

                                echo '</div>';
                                echo '
                </div>';
                            } else {

                                echo
                                "<div class='dropdown'>
  <button class='btn btn-primary  dropdown-toggle' type='button' id='dropdownMenuButton1' data-bs-toggle='dropdown' aria-expanded='false'>
        Action
    </button>";
                                echo "<div class='dropdown-menu'>";
                                echo " <li><a class='dropdown-item' href='index.php?page=edit-doctor&id=$id&address=$address&city=$city&country=$country&firstName=$firstName&lastName=$lastName&phone=$phone&postalCode=$postalCode&practiceLocation=$practiceLocation&subSpecialization=$subSpecialization&mainSpecialization=$mainSpecialization&email=$email'>Edit</a></li>";
                                echo "<li><a class='dropdown-item verifyaccount' href='#' id='$id' firstName='$firstName' lastName='$lastName' email='$email'>Resend Activation Email</a></li>";
                                //echo "<li><a class='dropdown-item ' href='#'>Practice Location</a></li>";
                                echo "<li><a class='dropdown-item btnDeleteDoctor' href='#' id='$id'>Delete</a></li>";

                                echo '</div>';
                                echo '
                </div>';
                            }
                        }
                    }
                    echo "</td>";

                    echo '</tr>';
                }
                ?>
            </tbody>
        </table>
    </div>
</div>





<!-- Modal -->
<div class="modal fade" id="viewactivation" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
    aria-labelledby="cropImageModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="staticBackdropLabel">Information</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-0">

                <?php

                $hashCode = otprandomCode(10);
                $currentUrl = "https";
                $currentUrl .= "://" . $_SERVER['HTTP_HOST']  . "/activation.php?key=$hashCode&id=$id";

                $emailBody = "<!DOCTYPE html>
        <html>
        <head>
            <meta charset='UTF-8'>
            <title>Welcome to MedicalPro!</title>
            <style>
            /* CSS styles for email body */
            body {
                font-family: Arial, sans-serif;
                font-size: 16px;
                line-height: 1.5;
            }
            h1 {
                font-size: 24px;
                margin-top: 0;
                margin-left: 5px;
                text-align: center;
            }
            p {
                margin-bottom: 20px;
                margin-left: 30px;
                   text-align: justify;
                   margin-right: 30px;
            }
            .button {
                display: inline-block;
                background-color: #007bff;
                color: #fff !important;
                padding: 10px 20px;
                border: none;
                margin-left: 30px;
                border-radius: 5px;
                font-size: 16px;
                cursor: pointer;
                text-decoration: none;
            }
            </style>
        </head>
        <body>
            <h1>Welcome to MedicalPro!</h1>
            <p>Thank you for creating your MedicalPro Doctors Account! We're excited to have you join us and can't wait for you to start exploring all the features we have to offer.</p>
            <p>Before you get started, please activate your account by clicking the button below:</p>
            <a class='button' href='$currentUrl' target='_blank'>Activate My Account</a>
            <br>
            <p>If you have any questions or need assistance, please don't hesitate to reach out to our support team. We're here to help!</p>
            <p>Best regards,</p>
            <br>
            <br>

            <p>
            MedicalPro Support Team
            <br>
            <a href='https://medicalproasia.com/' target='_blank'>www.medicalproasia.com</a>
            </p>
        </body>
        </html>
        ";

                echo "<h1 id='firstName'></h1>$emailBody";

                ?>

            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>

            </div>
        </div>
    </div>
</div>
<!-- Modal -->


<!-- Custom JS -->
<script src='js/custom/manage-doctors.js?v=<?= $cashClear ?>'></script>
<!-- Custom JS -->