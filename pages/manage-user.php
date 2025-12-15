<div class="card shadow">
<div class="card-header background-primary fw-bold">
        <i class="fa fa-tasks" ></i> Manage Users
    </div>
    <div class="card-body pt-3">
        <div class="d-flex justify-content-end">
            <a href="index.php?page=create-manage-user">
                <button class="btn btn-primary btn-theme"><i class="fa fa-plus"></i> Create</button>
            </a>
        </div>
        <br>
        <table class="table table-striped ver-center-table" id="usermanage">
            <thead>
                <tr>
                    <th>#</th>
                    <th>First Name</th>
                    <th>Last Name</th>
                    <th>Email</th>
                    <th>Type</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                <?php
                $a = 1;
                $sql = "SELECT * FROM tbl_users WHERE userType IN ('superAdmin', 'staffAdmin')";
                $stmt = $db->prepare($sql);
                $stmt->execute();
                $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
                
                foreach ($result as $item) {
                    $fname = $item['firstName'];
                    $userId = $item['id'];
                    $lname = $item['lastName'];
                    $phone = $item['phone'];
                    $country = $item['country'];
                    $city = $item['city'];
                    $address = $item['address'];
                    $email = $item['email'];
                    $type = $item['userType'];
                    echo '<tr>';
                    echo "<td>$a</td>";
                    echo "<td>$fname</td>";
                    echo "<td>$lname</td>";
                    echo "<td>$email</td>";
                    echo "<td>$type</td>";
                    echo "<td>";
                    echo "<div class='dropdown'>
                            <button class='btn btn-primary  dropdown-toggle' type='button' id='dropdownMenuButton1' data-bs-toggle='dropdown' aria-expanded='false'>
                                Action
                            </button>";
                    echo "<div class='dropdown-menu'>";
                    echo "<li><a class='dropdown-item ' href='index.php?page=edit-manage-user&id=$userId'>Edit</a></li>";
                    echo "<li><a class='dropdown-item btnDeleteUser' href='#' id='$userId'>Delete</a></li>";
                    echo "<li><a  class='dropdown-item btn  resetuserpassword' data-bs-toggle='modal' data-bs-target='#resetpasswordmodal' id=$userId>Reset Password</a></li>";
                    echo '</div>';
                    echo '</div>';
                    echo "</td>";
                    echo '</tr>';
                    $a++;
                }

                ?>
            </tbody>
        </table>
    </div>
</div>


<!-- chapter reset password -->
<div class="modal fade" id="resetpasswordmodal" aria-hidden="true" aria-labelledby="associationLabel" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="associationLabel">Reset Password</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <input type="hidden" id="userid" class="form-control">
              
                <br>
                <div class="row">
                    <div class="col">
                        <label for="" class="col-md-12 pl-0 pt-2 strong">
                            New Password
                        </label>
                    </div>
                    <div class="col input-group">
                        <input type="password" id="newpassword" class="form-control" autocomplete="off" placeholder="Password">
                        <span class="input-group-text passwordVisibility" data-visibility='0' data-target='#newpassword'>
                            <i class="material-icons fas fa-eye-slash"></i>
                        </span>
                    </div>
                </div>
                <br>
                <div class="row">
                    <div class="col">
                        <label for="" class="col-md-12 pl-0 pt-2 strong">
                            Re-Type Password
                        </label>
                    </div>
                    <div class="col input-group">
                        <input type="password" id="retypepassword" class="form-control" autocomplete="off" placeholder="Password">
                        <span class="input-group-text passwordVisibility" data-visibility='0' data-target='#retypepassword'>
                            <i class="material-icons fas fa-eye-slash"></i>
                        </span>
                    </div>
                </div>



            </div>
            <div class="modal-footer">

                <!-- add button -->
                <a href="#">
                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <button class="btn btn-primary me-md-2" id="userresetpassword" type="button">Reset Password</button>
                    </div>
                </a>
                <a class="btn btn-secondary" data-bs-toggle="modal" href="#practicelocation" role="button">Cancel</a>
            </div>

        </div>

    </div>
</div>



<!-- Create user modal-->
<div class="modal fade" id="usermangemodel" aria-hidden="true" aria-labelledby="userLabel" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="userLabel">Add New User</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row pt-3">
                    <div class="col">
                        <div class="row">
                            <div class="col">
                                <label for="txtFName" class="col-md-12 pl-0 pt-2 strong">
                                    First Name: <span class="text-danger">*</span>
                                </label>
                            </div>
                            <div class="col">
                                <input type='text' id='txtFName' class='form-control' autocomplete='off' placeholder='First Name'>
                            </div>
                        </div>
                    </div>

                </div>
                <div class="row pt-3">
                    <div class="col">
                        <div class="row">
                            <div class="col">
                                <label for="txtLastName" class="col-md-12 pl-0 pt-2 strong">
                                    Last Name: <span class="text-danger">*</span>
                                </label>
                            </div>
                            <div class="col">
                                <input type='text' id='txtLastName' class='form-control' autocomplete='off' placeholder='Lastname'>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row pt-3">
                    <div class="col">
                        <div class="row">
                            <div class="col">
                                <label for="txtEmail" class="col-md-12 pl-0 pt-2 strong">
                                    Email <span class="text-danger">*</span>
                                </label>
                            </div>
                            <div class="col">
                                <input type="email" id="txtEmail" class="form-control no-space" autocomplete="off" placeholder="Email">
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row pt-3">
                    <div class="col">
                        <div class="row">
                            <div class="col">
                                <label for="txtPhone" class="col-md-12 pl-0 pt-2 strong">
                                    Phone
                                </label>
                            </div>
                            <div class="col">
                                <input type="text" id="txtPhone" class="form-control teleSelector" autocomplete="off">
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row pt-3">
                    <div class="col">
                        <div class="row">
                            <div class="col">
                                <label for="txtCountry" class="col-md-12 pl-0 pt-2 strong">
                                    Country
                                </label>
                            </div>
                            <div class="col">
                                <input type="text" id="txtCountry" class="form-control countrySelector" autocomplete="off">
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row pt-3">
                    <div class="col">
                        <div class="row">
                            <div class="col">
                                <label for="txtFName" class="col-md-12 pl-0 pt-2 strong">
                                    City / Location
                                </label>
                            </div>
                            <div class="col">
                                <select type="text" id="txtCity" class="form-control">
                                </select>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row pt-3">
                    <div class="col">
                        <div class="row">
                            <div class="col">
                                <label for="" class="col-md-12 pl-0 pt-2 strong">
                                    Address
                                </label>
                            </div>
                            <div class="col">
                                <input type="text" id="txtAddress" class="form-control" autocomplete="off" placeholder="Address">
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row pt-5">
                    <div class="row">
                        <div class="col">
                            <label for="" class="col-md-12 pl-0 pt-2 strong">
                                Type
                            </label>
                        </div>
                        <div class="col">
                            <select name="" id="accounttype" class="form-control">
                                <option value="superAdmin">superAdmin</option>
                                <option value="staffAdmin">staffAdmin</option>
                                <option value="associateAdmin">associateAdmin</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">

                <!-- add button -->
                <a href="#">
                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <button class="btn btn-primary btn-theme" id="usercreate"><i class="fa fa-plus"></i> Create user</button>
                    </div>
                </a>
                <a class="btn btn-secondary" data-bs-toggle="modal" href="#practicelocation" role="button">Cancel</a>
            </div>

        </div>
    </div>
</div>

<!-- Custom JS -->
<script src='js/custom/manage-user.js?v=<?= $cashClear ?>'></script>
<!-- Custom JS -->