<?php
$id = $_GET['id'];
$sql = "SELECT * FROM tbl_users WHERE id = :id";
$stmt = $db->prepare($sql);
$stmt->execute([':id' => $id]);
$userInfo = $stmt->fetch(PDO::FETCH_ASSOC);

$firstName = $userInfo['firstName'];
$lastName = $userInfo['lastName'];
$email = $userInfo['email'];
$phone = $userInfo['phone'];
$country = $userInfo['country'];
$city = $userInfo['city'];
$address = $userInfo['address'];
$type = $userInfo['userType'];
?>

<div class="card shadow">
    <div class="card-header">
        <i class="fas fa-user-plus"></i> Update User
    </div>
    <div class="card-body pt-4">
        <input type='hidden' id='empid' class='form-control' autocomplete='off' placeholder='First Name' value="<?php echo $id; ?>">
        <div class="row">
            <div class="col">
                <div class="row">
                    <div class="col">
                        <label for="txtFName" class="col-md-12 pl-0 pt-2 strong">
                            First Name: <span class="text-danger">*</span>
                        </label>
                    </div>
                    <div class="col">
                        <input type='text' id='txtFName' class='form-control' autocomplete='off' placeholder='First Name' value="<?php echo $firstName; ?>">
                    </div>
                </div>
            </div>
            <div class="col">
                <div class="row">
                    <div class="col">
                        <label for="txtLastName" class="col-md-12 pl-0 pt-2 strong">
                            Last Name: <span class="text-danger">*</span>
                        </label>
                    </div>
                    <div class="col">
                        <input type='text' id='txtLastName' class='form-control' autocomplete='off' placeholder='Last Name' value="<?php echo $lastName; ?>">
                    </div>
                </div>
            </div>
        </div>

        <div class="row pt-4">
            <div class="col">
                <div class="row">
                    <div class="col">
                        <label for="txtEmail" class="col-md-12 pl-0 pt-2 strong">
                            Email <span class="text-danger">*</span>
                        </label>
                    </div>
                    <div class="col">
                        <input type="email" id="txtEmail" class="form-control no-space" autocomplete="off" placeholder="Email" value="<?php echo $email; ?>">
                    </div>
                </div>
            </div>
            <div class="col">
                <div class="row">
                    <div class="col">
                        <label for="txtPhone" class="col-md-12 pl-0 pt-2 strong">
                            Phone
                        </label>
                    </div>
                    <div class="col">
                        <input type="text" id="txtPhone" class="form-control teleSelector" autocomplete="off" value="<?php echo $phone; ?>">
                    </div>
                </div>
            </div>
        </div>

        <div class="row pt-4">
            <div class="col">
                <div class="row">
                    <div class="col">
                        <label for="txtCountry" class="col-md-12 pl-0 pt-2 strong">
                            Country
                        </label>
                    </div>
                    <div class="col">
                        <input type="text" id="txtCountry" data-city="<?= $city ?>" class="form-control countrySelector" autocomplete="off" value="<?php echo $country; ?>">
                    </div>
                </div>
            </div>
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

        <div class="row pt-4">
            <div class="col">
                <div class="row">
                    <div class="col">
                        <label for="" class="col-md-12 pl-0 pt-2 strong">
                            Address
                        </label>
                    </div>
                    <div class="col">
                        <input type="text" id="txtAddress" class="form-control" autocomplete="off" placeholder="Address" value="<?php echo $address; ?>">
                    </div>
                </div>
            </div>
            <div class="col">
                <div class="row">
                    <div class="col">
                        <label for="" class="col-md-12 pl-0 pt-2 strong">
                            Type
                        </label>
                    </div>
                    <div class="col">
                        <select name="" id="accounttype" class="form-control">
                            <?php
                            if ($type == 'superAdmin') {
                                echo " <option value='superAdmin' selected>superAdmin</option>";
                                echo "<option value='staffAdmin' >staffAdmin</option>";
                            } else if ($type == 'staffAdmin') {
                                echo " <option value='superAdmin' >superAdmin</option>";
                                echo "<option value='staffAdmin' selected>staffAdmin</option>";
                            }
                            ?>
                            <!-- <option value="associateAdmin">associateAdmin</option> -->
                        </select>
                    </div>
                </div>

            </div>
        </div>



        <div class="row pt-4">

            <div class="col">
                <div class="row">
                    <div class="d-flex justify-content-end">
                        <button class="btn btn-primary btn-theme" id="userupdate">Update</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Custom JS -->
<script src='js/custom/manage-user-edit.js?v=<?= $cashClear ?>'></script>
<!-- Custom JS -->