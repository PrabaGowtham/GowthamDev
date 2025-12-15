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
    <div class="card-header background-primary fw-bold">
        <i class="fa fa-tasks"></i> Manage Vendors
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
                                                <input type="date" id="fromdateVendor" class="form-control">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col">
                                        <div class="row">
                                            <div class="col">
                                                <label for="" class="pt-1">To :</label>
                                            </div>
                                            <div class="col">

                                                <input type="date" id="todateVendor" class="form-control ">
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
        <table class="table table-striped ver-center-table" id="manageVendors" style="width: 100%;">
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
                $tableName = 'medpro-vendor-users';
                $a = 1;
                $result = $dynamoDb->scan([
                    'TableName' => $tableName,

                ]);

                foreach ($result['Items'] as $item) {
                    $id = $item['id']['S'];
                    $firstName = $item['firstName']['S'];
                    $lastName = $item['lastName']['S'];
                    $phone = $item['phone']['S'];
                    $country = $item['country']['S'];
                    $city = $item['city']['S'];
                    $email = $item['email']['S'];
                    $registerDate = $item['registerDate']['S'];
                    $dateTime = DateTime::createFromFormat('d-m-Y H:i:s', $registerDate);
                    $dateWithoutTime = $dateTime->format('d-m-Y');
                    $emailverified = $item['emailverified']['S'];
                    if ($emailverified == 1) {
                        $status = '<span class="badge rounded-pill bg-success text-light">Active</span>';
                    } else {
                        $status = '<span class="badge rounded-pill bg-warning text-light ">Registered</span>';
                    }
                    echo "<tr>";
                    echo "<td>$a</td>";
                    echo "<td>$dateWithoutTime</td>";
                    echo "<td>$firstName</td>";
                    echo "<td>$lastName</td>";
                    echo "<td>$phone</td>";
                    echo "<td>$country</td>";
                    // echo "<td>$city</td>";
                    // echo "<td>$email</td>";
                    echo "<td>$status</td>";
                    echo "<td>";
                ?>
                    <div class='dropdown'>
                        <button class='btn btn-primary btn-sm  dropdown-toggle' type='button' id='dropdownMenuButton1'
                            data-bs-toggle='dropdown' aria-expanded='false'>
                            Action
                        </button>
                        <div class='dropdown-menu'>
                            <li><a class='dropdown-item' href='index.php?page=update-vendor&id=<?= $id ?>'>Edit</a></li>
                            <li><a class='dropdown-item btnDeleteVendor' href='#' data-id='<?= $id ?>'>Delete</a></li>
                        </div>
                    </div>
                <?php
                    echo "</td>";
                    echo "</tr>";
                    $a++;
                }

                ?>
            </tbody>
        </table>
    </div>
</div>


<!-- Custom JS -->
<script src='js/custom/manage-vendor.js?v=<?= $cashClear ?>'></script>
<!-- Custom JS -->