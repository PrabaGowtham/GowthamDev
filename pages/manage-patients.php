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
<div class="card shadow">
    <div class="card-header text-bg-primary fw-bold">
        Manage Patients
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
                            <div class="col-6">
                                <div class="row">
                                    <div class="col-3">
                                        <label for="" class="pt-1">Status </label>
                                    </div>
                                    <div class="col-9">
                                        <select id="filterSelect" class="form-control">
                                            <option value="">All</option>
                                            <option value="Active">Active</option>
                                            <option value="Registered">Registered</option>
                                            <option value="Invited">Invited</option>
                                            <option value="Record">Record</option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <div class="col-6">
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
                            <div class="col-8">
                                <div class="row">
                                    <div class="col">
                                        <div class="row">
                                            <div class="col">
                                                <label for="" class="pt-1">From :</label>
                                            </div>
                                            <div class="col">
                                                <input type="date" id="fromdatePatient" class="form-control">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col">
                                        <div class="row">
                                            <div class="col">
                                                <label for="" class="pt-1">To :</label>
                                            </div>
                                            <div class="col">

                                                <input type="date" id="todatePatient" class="form-control ">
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
        <table class="table table-striped ver-center-table" id="managePatients" style="width: 100%;">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Date</th>
                    <th>First Name</th>
                    <th>Last Name</th>
                    <th>Phone</th>
                    <th>Country</th>
                    <!-- <th>City</th> -->
                    <!-- <th>Email Address</th> -->
                    <th>Status</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                <?php
                $a = 1;
                
                try {
                    // Get users with userType = 'Patient'
                    $userType = 'Patient';
                    $sql = "SELECT * FROM tbl_users WHERE userType = :userType ORDER BY registerDate DESC";
                    $stmt = $db->prepare($sql);
                    $stmt->bindParam(':userType',$userType , PDO::PARAM_STR);
                    $stmt->execute();
                    $users = $stmt->fetchAll(PDO::FETCH_ASSOC);

                    foreach ($users as $user) {
                        $id = $user['id'];
                        $firstName = $user['firstName'];
                        $lastName = $user['lastName'];
                        $phone = $user['phone'];
                        $country = $user['country'];
                        $city = $user['city'];
                        $registerDate = $user['registerDate'];
                        $dateTime = DateTime::createFromFormat('d-m-Y H:i:s', $registerDate);
                        $dateWithoutTime = $dateTime ? $dateTime->format('d-m-Y') : $registerDate;
                        $email = $user['email'];
                        $emailverified = $user['emailverified'];
                        
                        if ($emailverified == 1) {
                            $status = '<span class="badge rounded-pill bg-success text-light">Active</span>';
                        } else {
                            $status = '<span class="badge rounded-pill bg-warning text-light">Registered</span>';
                        }
                        
                        echo "<tr>";
                        echo "<td>$a</td>";
                        echo "<td>$dateWithoutTime</td>";
                        echo "<td>$firstName</td>";
                        echo "<td>$lastName</td>";
                        echo "<td>$phone</td>";
                        echo "<td>$country</td>";
                        echo "<td>$status</td>";
                        echo "<td>";
                        echo "<button class='btn btn-primary btn-sm dropdown-toggle' type='button' data-bs-toggle='dropdown'>
                                        Action
                                </button>";
                        echo "<div class='dropdown-menu'>";
                        echo "<li><a class='dropdown-item' href='index.php?page=update-user-patients&id=$id'>Edit</a></li>";
                        echo "<li><a class='dropdown-item deletePatient' href='#' table-name='tbl_users' data-id='$id'>Delete</a></li>";
                        echo "</div>";
                        echo "</td>";
                        echo "</tr>";
                        $a++;
                    }

                    // Get patients from patients table
                    $sql2 = "SELECT * FROM tbl_patient ORDER BY registerDate DESC";
                    $stmt2 = $db->prepare($sql2);
                    $stmt2->execute();
                    $patients = $stmt2->fetchAll(PDO::FETCH_ASSOC);
                    
                    foreach ($patients as $patient) {
                        $id = $patient['id'];
                        $firstName = $patient['firstName'];
                        $lastName = $patient['lastName'];
                        $phone = $patient['phone'];
                        $postalCode = $patient['postalCode'];
                        $address = $patient['address'];
                        $country = $patient['country'];
                        $city = $patient['city'];
                        $email = $patient['email'];
                        $registerDate = $patient['registerDate'];
                        $dateTime = DateTime::createFromFormat('d-m-Y H:i:s', $registerDate);
                        $dateWithoutTime = $dateTime ? $dateTime->format('Y-m-d') : $registerDate;
                        $dummy = $patient['dummy'];
                        
                        if ($dummy == 1) {
                            $status = '<span class="badge rounded-pill bg-primary text-light">Record</span>';
                        } else {
                            $status = '<span class="badge rounded-pill bg-info text-light">Invited</span>';
                        }
                        
                        echo "<tr>";
                        echo "<td>$a</td>";
                        echo "<td>$dateWithoutTime</td>";
                        echo "<td>$firstName</td>";
                        echo "<td>$lastName</td>";
                        echo "<td>$phone</td>";
                        echo "<td>$country</td>";
                        echo "<td>$status</td>";
                        echo "<td>";
                        echo "<button class='btn btn-primary btn-sm dropdown-toggle' type='button' data-bs-toggle='dropdown'>
                                        Action
                                </button>";
                        echo "<div class='dropdown-menu'>";
                        echo "<li><a class='dropdown-item' href='index.php?page=update-patients&id=$id'>Edit</a></li>";
                        echo "<li><a class='dropdown-item deletePatient' href='#' data-id='$id' table-name='tbl_patient'>Delete</a></li>";
                        echo "</div>";
                        echo "</td>";
                        echo "</tr>";
                        $a++;
                    }
                } catch (PDOException $e) {
                    echo "<tr><td colspan='8'>Error: " . $e->getMessage() . "</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</div>


<!-- Custom JS -->
<script src='js/custom/manage-patients.js?v=<?= $cashClear ?>'></script>
<!-- Custom JS -->