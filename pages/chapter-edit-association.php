<?php
$chaptername = $_GET['chaptername'];
$chapterid = $_GET['chapterid'];
$personName = $_GET['personName'];
$address = $_GET['address'];
$contactphonenumber = $_GET['contactphonenumber'];
if($contactphonenumber == ''){
    $contactphonenumber == '';
}else{
    $contactphonenumber = "+" . $contactphonenumber;
    $contactphonenumber = str_replace(' ', '', $contactphonenumber);
}

$country = $_GET['country'];
$email = $_GET['email'];
$category = $_GET['category'];
$associationid = $_GET['associationid'];
?>
<div class="card card-raised shadow-10 mt-5 mt-xl-10 mb-5">
    <div class="card-header">
        <i class="fa fa-plus" aria-hidden="true"></i> Update Chapter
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
                    <input type="hidden" id="chapterid" class="form-control " autocomplete="off" value="<?php echo $chapterid; ?>">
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
                        <div class="card card-raised shadow-10 ">


                            <?php
                            $result = $dynamoDb->query([
                                'TableName' => 'medpro-association',
                                'IndexName' => 'id-index',
                                'KeyConditionExpression' => '#column = :value',
                                'ExpressionAttributeNames' => [
                                    '#column' => 'id'
                                ],
                                'ExpressionAttributeValues' => [
                                    ':value' => ['S' => $associationid]
                                ]
                            ]);
                            if (isset($result['Items']) && $result['Count'] > 0) {
                                $dataRetrieve = $result['Items'];
                                $asOptionCount = 0;

                                foreach ($dataRetrieve as $association) {
                                    $asName = $association['associationName']['S'];
                                    echo "<input type='text' id='updateassociationname' class='form-control' value='$asName'>";
                                }
                            }
                            ?>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-5">
                        <label for="" class="col-md-12 pl-0 pt-2 strong">Chapter Name </label>
                    </div>
                    <div class="col-7">
                        <div class="card card-raised shadow-10 ">
                            <input type="text" placeholder="Chapter Name" id="updatechaptername" class="form-control" value="<?php echo $chaptername; ?>">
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
                    <button class="btn btn-primary me-md-2" id="updatechapter" type="button">Update Chapter</button>
                </div>

            </div>
        </div>
    </div>
</div>


<!-- Custom JS -->
<script src='js/custom/manage-association.js?v=<?= $cashClear ?>'></script>
<!-- <script src='js/custom/manage-clinic.js?v=<?= $cashClear ?>'></script> -->
<!-- Custom JS -->