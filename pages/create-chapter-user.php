<?php
$id = $_GET['id'];
//Data Retrive
$userInfo = [
    'TableName' => 'medpro-chapters',
    'Key' => [
        'id' => ['S' => $id]
    ]
];
//Data Retrivee

$result = $dynamoDb->getItem($userInfo);
$userRetrieve = $result['Item'];

$personName = $userRetrieve['personName']['S'];
$address = $userRetrieve['address']['S'];
$contactphonenumber = $userRetrieve['contactphonenumber']['S'];
$country = $userRetrieve['country']['S'];
$email = $userRetrieve['email']['S'];

if ($contactphonenumber == '') {
    $contactphonenumber == '';
} else {
    $contactphonenumber = "+" . $contactphonenumber;
    $contactphonenumber = str_replace(' ', '', $contactphonenumber);
}

$chapterid = $userRetrieve['id']['S']
?>
<div class="card shadow">
    <div class="card-header background-primary">
        Create Association Account
    </div>
    <div class="card-body pt-4">
        <div class="row">
            <div class="col">
                <div class="row">
                    <div class="col">
                        <label for="txtFName" class="col-md-12 pl-0 pt-2 strong">
                            First Name: <span class="text-danger">*</span>
                        </label>
                    </div>
                    <input type='hidden' id='chapterid' class='form-control' autocomplete='off' value="<?php echo $chapterid ?>">
                    <div class="col">
                        <input type='text' id='txtFName' class='form-control' autocomplete='off' placeholder='First Name' value="<?php echo $personName ?>">
                    </div>
                </div>
            </div>
            <div class="col">
                <div class="row">
                    <div class="col">
                        <label for="txtLastName" class="col-md-12 pl-0 pt-2 strong">
                            Last Name:
                        </label>
                    </div>
                    <div class="col">
                        <input type='text' id='txtLastName' class='form-control' autocomplete='off' placeholder='Last Name' >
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
                        <input type="email" id="txtEmail" class="form-control no-space" autocomplete="off" placeholder="Email" value="<?php echo $email ?>">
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
                        <input type="text" id="txtPhone" class="form-control teleSelector" autocomplete="off" value="<?php echo $contactphonenumber ?>">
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
                        <input type="text" id="txtCountry" class="form-control countrySelector" autocomplete="off" value="<?php echo "$country" ?>">
                    </div>
                </div>
            </div>
            <div class="col">
                <div class="row">
                    <div class="col">
                        <label for="txtFName" class="col-md-12 pl-0 pt-2 strong">
                            City 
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
            <div class="col-sm-12 col-md-6 mt-3">
                <div class="row">
                    <div class="col">
                        <label for="" class="col-md-12 pl-0 pt-2 strong">
                            Address
                        </label>
                    </div>
                    <div class="col">
                        <textarea name="" id="txtAddress" class="form-control" placeholder="Address"><?php echo $address ?></textarea>
                        <!-- <input type="text" id="txtAddress" class="form-control" autocomplete="off" placeholder="Address" value="<?php echo $address ?>"> -->
                    </div>
                </div>
            </div>
            <div class="col-sm-12 col-md-6 mt-3">
                <div class="row">
                    <div class="col">
                        <label for="txtPosition" class="col-md-12 pl-0 pt-2 strong">
                            Position
                        </label>
                    </div>
                    <div class="col">
                        <input type="text" id="txtPosition" class="form-control" autocomplete="off">
                    </div>
                </div>
            </div>
            <div class="col-sm-12 col-md-6 mt-3">
                <div class="row">
                    <div class="col">
                        <label for="" class="col-md-12 pl-0 pt-2 strong">
                            Password
                        </label>
                    </div>
                    <div class="col input-group">
                        <input type="password" id="txtPassword" class="form-control" autocomplete="off" placeholder="Password">
                        <span class="input-group-text passwordVisibility" data-visibility='0' data-target='#txtPassword'>
                            <i class="material-icons fas fa-eye-slash"></i>
                        </span>
                    </div>
                </div>
            </div>
            <div class="col-sm-12 col-md-6 mt-3">
                <div class="row">
                    <div class="col">
                        <label for="" class="col-md-12 pl-0 pt-2 strong">
                            Retype Password
                        </label>
                    </div>
                    <div class="col input-group">
                        <input type="password" id="txtRePassword" class="form-control" autocomplete="off" placeholder="Password">
                        <span class="input-group-text passwordVisibility" data-visibility='0' data-target='#txtRePassword'>
                            <i class="material-icons fas fa-eye-slash"></i>
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <div class="row pt-4">

            <div class="col">
                <div class="row">
                    <div class="d-flex justify-content-end">
                        <button class="btn btn-primary btn-theme" id="chaptercreate"><i class="fa fa-plus"></i> Create</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Custom JS -->
<script src='js/custom/association.js?v=<?= $cashClear ?>'></script>
<script src='js/custom/manage-user.js?v=<?= $cashClear ?>'></script>
<!-- Custom JS -->