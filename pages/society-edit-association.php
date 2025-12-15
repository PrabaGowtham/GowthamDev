<?php
$societyid = $_GET['societyid'];
$resultSociety = $dynamoDb->getItem([
    'TableName' => 'medpro-society',
    'Key' => [
        'id' => ['S' => $societyid]
    ]
]);

if (isset($resultSociety['Item'])) {
    $societyRetrieve = $resultSociety['Item'];
} else {
    $societyRetrieve = array();
}

$societyName = $societyRetrieve['societyName']['S'];
$personName = $societyRetrieve['personName']['S'];
$address = $societyRetrieve['address']['S'];
$contactphonenumber = $societyRetrieve['contactphonenumber']['S'];
if ($contactphonenumber == '') {
    $contactphonenumber == '';
} else {
    $contactphonenumber = "+" . $contactphonenumber;
    $contactphonenumber = str_replace(' ', '', $contactphonenumber);
}

$country = $societyRetrieve['country']['S'];
$email = $societyRetrieve['email']['S'];
$category = $societyRetrieve['category']['S'];
$associationid = $societyRetrieve['associationid']['S'];
?>
<div class="card card-raised shadow-10  mt-xl-10 mb-5">
    <div class="card-header background-primary">
        <i class="fa fa-plus" aria-hidden="true"></i> Update Society
    </div>
    <div class="card-body">
        <div class="row" style="margin-top: 20px;">
            <!-- add association -->
            <div class="col">
                <div class="row">
                    <div class="col-5">
                        <label for="txtCountry" class="col-md-12 pl-0 pt-2 strong">
                            Country
                        </label>
                    </div>
                    <input type="hidden" id="societyid" class="form-control " autocomplete="off" value="<?php echo $societyid; ?>">
                    <input type="hidden" id="phonenum" class="form-control " autocomplete="off" value="+<?php echo $contactphonenumber; ?>">
                    <div class="col-7">
                        <div>

                            <input type="text" id="updatetxtCountry" class="form-control countrySelector" autocomplete="off" placeholder="Country" value="<?php echo $country; ?>">
                        </div>
                    </div>
                </div>
                <br>
                <div class="row">
                    <div class="col-5">
                        <label for="" class="col-md-12 pl-0 pt-2 strong">Category</label>
                    </div>
                    <div class="col-7">
                        <select class="form-select" id="updatecatnamecheck">
                            <option value="" readonly>-- Select --</option>
                            <?php
                            $tableName = 'medpro-category';

                            $result = $dynamoDb->scan([
                                'TableName' => $tableName,
                            ]);

                            foreach ($result['Items'] as $item) {
                                $catName = $item['catName']['S'];
                                if ($catName == $category) {
                                    echo "<option value='$catName' selected>$catName</option>";
                                } else {
                                    echo "<option value='$catName'>$catName</option>";
                                }
                            };
                            ?>
                        </select>
                    </div>
                </div>
                <br>
                <div class="row">
                    <div class="col-5">
                        <label for="" class="col-md-12 pl-0 pt-2 strong">Association Name </label>
                    </div>
                    <div class="col-7">
                        <select type="text" id="updateassociationname" class="form-control">
                            <option value="" readonly>--select--</option>
                        </select>
                    </div>

                  
                </div>
            </div>
        </div>

        <div class="row mt-3">
            <div class="col-5">
                <label for="" class="col-md-12 pl-0 pt-2 strong">Society Name </label>
            </div>
            <div class="col-7">
                <div class="card card-raised shadow-10 ">
                    <input type="text" placeholder="Chapter Name" id="updateSocietyName" class="form-control" value="<?php echo $societyName; ?>">
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-5">
                <label for="" class="col-md-12 pl-0 pt-2 strong">Address</label>
            </div>
            <div class="col-7">
                <div class="card card-raised shadow-10 ">
                    <textarea type="text" placeholder="Address" id="updateaddress" class="form-control"><?php echo $address; ?></textarea>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-5">
                <label for="" class="col-md-12 pl-0 pt-2 strong">Email</label>
            </div>
            <div class="col-7">
                <div class="card card-raised shadow-10 ">
                    <input type="email" placeholder="Email" id="updateemail" class="form-control" value="<?php echo $email; ?>">
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-5">
                <label for="" class="col-md-12 pl-0 pt-2 strong">Contact Person Name </label>
            </div>
            <div class="col-7">
                <div class="card card-raised shadow-10 ">
                    <input type="text" placeholder="Contact Person Name" id="updatepersonname" class="form-control" value="<?php echo $personName; ?>">
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-5">
                <label for="" class="col-md-12 pl-0 pt-2 strong">Contact Phone Number </label>
            </div>
            <div class="col-7">
                <div class="card card-raised shadow-10 ">
                    <input type="text" id="updatecontactphonenumber" class="form-control teleSelector" value=<?php echo $contactphonenumber; ?>>
                </div>
            </div>
        </div>

        <div class="d-grid gap-2 d-md-flex justify-content-md-center">
            <button class="btn btn-primary me-md-2" id="updateSociety" type="button">update Society</button>
        </div>

    </div>
</div>
</div>
</div>


<!-- Custom JS -->
<script src='js/custom/manage-society.js?v=<?= $cashClear ?>'></script>
<!-- <script src='js/custom/manage-clinic.js?v=<?= $cashClear ?>'></script> -->
<!-- Custom JS -->