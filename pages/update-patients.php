<?php
$patientId = $_GET['id'];
//Data Retrive
$userInfo = [
    'TableName' => 'medpro-patient',
    'Key' => [
        'id' => ['S' => $patientId]
    ]
];

$result = $dynamoDb->getItem($userInfo);
$userRetrieve = $result['Item'];

$firstName = $userRetrieve["firstName"]["S"];
$lastName = $userRetrieve["lastName"]["S"];
$phone = $userRetrieve["phone"]["S"];
$country = $userRetrieve["country"]["S"];
$city = $userRetrieve["city"]["S"];
$postalCode = $userRetrieve["postalCode"]["S"];
$address = $userRetrieve["address"]["S"];
//Data Retrive
?>

<div class="card shadow">
    <div class="card-header background-primary fw-bold">
        <i class="bi bi-pencil-square"></i> Update patient information
    </div>
    <div class="card-body">
        <input type="text" id="txtGetCity" class="hidden" value="<?= $city ?>">
        <div class="row">
            <div class="mb-2 col-md-6">
                <label for="txtFirstName" class="col-md-12 pl-0 pt-2 strong">
                    First Name <span class="text-danger">*</span>
                </label>
                <input type="text" id="txtFirstName" class="form-control" autocomplete="off" value="<?= $firstName ?>">
            </div>
            <div class="mb-2 col-md-6">
                <label for="txtLastName" class="col-md-12 pl-0 pt-2 strong">
                    Last Name <span class="text-danger">*</span>
                </label>
                <input type="text" id="txtLastName" class="form-control" autocomplete="off" value="<?= $lastName ?>">
            </div>
            <div class="mb-2 col-md-6">
                <label for="txtPhone" class="col-md-12 pl-0 pt-2 strong">
                    Phone <span class="text-danger">*</span>
                </label>
                <input type="text" id="txtPhone" class="form-control teleSelector" autocomplete="off" value="<?= $phone ?>">
            </div>
            <div class="mb-2 col-md-6">
                <label for="txtCountry" class="col-md-12 pl-0 pt-2 strong">
                    Country
                </label>
                <input type="text" id="txtCountry" class="form-control countrySelector" autocomplete="off" value="<?= $country ?>">
            </div>
            <div class="mb-2 col-md-6">
                <label for="txtCity" class="col-md-12 pl-0 pt-2 strong">
                    City / Location
                </label>
                <select type="text" id="txtCity" class="form-control">
                </select>
            </div>
            <div class="mb-2 col-md-6">
                <label for="txtPostCode" class="col-md-12 pl-0 pt-2 strong">
                    Postal Code
                </label>

                <div class="input-group">
                    <input type="number" id="txtPostCode" class="form-control" autocomplete="off" value="<?= $postalCode ?>">
                    <span class="input-group-text pointer" id="btnSyncSglocate">
                        <i class="fas fa-sync-alt"></i>
                    </span>
                </div>
            </div>
            <div class="mb-2 col-md-6">
                <label for="txtAddress" class="col-md-12 pl-0 pt-2 strong">
                    Address
                </label>
                <input type="text" id="txtAddress" class="form-control" autocomplete="off" value="<?= $address ?>">
            </div>
        </div>
        <div class="row mt-3">
            <div class="col d-flex justify-content-end">
                <button class="btn btn-primary  btnUpdateUsers" data-id='<?= $patientId ?>'><i class="bi bi-pencil-square"></i> Update</button>
            </div>
        </div>
    </div>
</div>

<!-- Custom JS -->
<script src='js/custom/update-patients-user.js?v=<?= $cashClear ?>'></script>
<!-- Custom JS -->