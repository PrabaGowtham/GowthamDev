<?php
require_once './config.php';
// Require the AWS SDK for PHP

// Specify the name of the DynamoDB table to read from
$tableName = 'medpro-users';
$a = 1;
// $idnew = filter_var($_POST['id'], FILTER_DEFAULT);
// Scan the table to retrieve all records
$result = $dynamoDb->scan([
    'TableName' => $tableName,
    'FilterExpression' => '#attr BETWEEN :val AND :val2', // filter expression
    'ExpressionAttributeNames' => ['#attr' => 'userType'], // attribute name placeholders
    'ExpressionAttributeValues' => [':val' => ['S' => 'associateAdmin'], ':val2' => ['S' => 'staffAdmin']],

]);


echo '<table class="table table-striped">';
echo '<thead>
         <tr>
             <th>#</th>
             <th>Name</th>
             <th>Country</th>
             <th>City</th>
             <th>Address</th>
             <th>Postal code</th>
             <th></th>
         </tr>
     </thead>';
echo '<tbody>';

foreach ($result['Items'] as $item) {

    // $id = $item['id']['S'];
    // $name = $item['name']['S'];
    // $country = $item['country']['S'];
    // $address = $item['address']['S'];
    // $city = $item['city']['S'];
    // $postalCode = $item['postalCode']['S'];
    // $latitude = $item['latitude']['S'];
    // $longitude = $item['longitude']['S'];

    echo '<tr>';
    echo '<td>' .  $a++ . '</td>';
    echo '<td>' . $item['firstName']['S'] . '</td>';
    echo '<td>' . $item['country']['S'] . '</td>';
    echo '<td>' . $item['address']['S'] . '</td>';
    echo '<td>' . $item['city']['S'] . '</td>';
    echo '<td>' . $item['userType']['S'] . '</td>';
    echo "<td class='text-center'>";

    echo "<div class='dropdown'>
    <button class='btn btn-primary  dropdown-toggle' type='button' id='dropdownMenuButton1' data-bs-toggle='dropdown' aria-expanded='false'>
                                    Action
                                 </button>";

    echo "<div class='dropdown-menu'>";
    echo " <li><a class='dropdown-item updateview' href='#updatepracticelocation'  data-bs-toggle='modal' longitude='$longitude' latitude='$latitude' postalCode='$postalCode' city='$city' address='$address'  id='$id'  country='$country' name = '$name'>Edit</a></li>";
    echo "<li><a class='dropdown-item btnDeleteClinic' href='#' id='$id'>Delete</a></li>";
    echo '</div>';
    echo '</div>';
    echo "</td>";
    echo '</tr>';
}
echo '</tbody>';
echo '</table>';

?>

<!-- Add practice location-->
<div class="modal fade" id="practicelocation" aria-hidden="true" aria-labelledby="practicelocationLabel" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="practicelocationLabel">Practice Location</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row">

                    <!-- practice name -->
                    <div class="mb-2 col-md-6">
                        <label for="txtName" class="col-md-12 pl-0 pt-2 strong">
                            Name:
                        </label>
                        <input type="text" id="txtName" class="form-control" autocomplete="off" placeholder="Name">
                    </div>

                    <!-- practice address -->
                    <div class="mb-2 col-md-6">
                        <label for="txtAddress" class="col-md-12 pl-0 pt-2 strong">
                            Full address:
                        </label>
                        <input type="text" id="txtAddress" class="form-control" autocomplete="off" placeholder="Address">
                    </div>

                    <!-- practice city -->
                    <div class="mb-2 col-md-6">
                        <label for="txtCity" class="col-md-12 pl-0 pt-2 strong">
                            City:
                        </label>
                        <input type="text" id="txtCity" class="form-control" autocomplete="off" placeholder="City">
                    </div>

                    <!-- practice country -->
                    <div class="mb-2 col-md-6">
                        <label for="txtCountry" class="col-md-12 pl-0 pt-2 strong">
                            Country:
                        </label>
                        <input type="text" id="txtCountry" class="form-control" autocomplete="off" placeholder="Country">
                    </div>

                    <!-- practice postal code -->
                    <div class="mb-2 col-md-6">
                        <label for="txtPostalCode" class="col-md-12 pl-0 pt-2 strong">
                            Postal code:
                        </label>
                        <input type="number" id="txtPostalCode" class="form-control" autocomplete="off" placeholder="postalcode">
                    </div>

                    <!-- practice latitude -->
                    <div class="mb-2 col-md-6">
                        <label for="txtLatitude" class="col-md-12 pl-0 pt-2 strong">
                            Latitude:
                        </label>
                        <input type="text" id="txtLatitude" class="form-control" autocomplete="off" placeholder="Latitude">
                    </div>

                    <!-- practice longitude -->
                    <div class="mb-2 col-md-6">
                        <label for="txtLongitude" class="col-md-12 pl-0 pt-2 strong">
                            Longitude:
                        </label>
                        <input type="text" id="txtLongitude" class="form-control" autocomplete="off" placeholder="Longitude">
                    </div>


                </div>


            </div>
            <div class="modal-footer">

                <!-- add button -->
                <a href="#">
                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <button class="btn btn-primary me-md-2" id="btnClinicSubmit" type="button">Add practice location</button>
                    </div>
                </a>
                <a class="btn btn-secondary" data-bs-toggle="modal" href="#practicelocation" role="button">Cancel</a>
            </div>

        </div>
    </div>
</div>
<a href="#practicelocation" data-bs-toggle="modal">
    <div class="d-grid gap-5 d-md-flex justify-content-md-end">
        <button class="btn btn-primary me-md-2" type="button"><i class="fa fa-plus" style="font-size:18px"></i> Create</button>
    </div>
</a>

<!--update practice Location-->

<div class="modal fade" id="updatepracticelocation" aria-hidden="true" aria-labelledby="updatepracticelocationLabel" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="updatepracticelocationLabel"> Practice Location</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row">


                    <!-- update practice id -->
                    <input type="hidden" id="updateid" class="form-control" autocomplete="off" placeholder="Name">

                    <!-- update  practice name -->
                    <div class="mb-2 col-md-6">
                        <label for="txtName" class="col-md-12 pl-0 pt-2 strong ">
                            Name:
                        </label>
                        <input type="text" id="updatetxtName" class="form-control" autocomplete="off" placeholder="Name">
                    </div>

                    <!-- update practice address -->
                    <div class="mb-2 col-md-6">
                        echo '<label for="txtAddress" class="col-md-12 pl-0 pt-2 strong">
                            Full address:
                        </label>
                        <input type="text" id="updatetxtAddress" class="form-control" autocomplete="off" placeholder="Address">
                    </div>

                    <!-- update practice city -->
                    <div class="mb-2 col-md-6">
                        <label for="txtCity" class="col-md-12 pl-0 pt-2 strong">
                            City:
                        </label>
                        <input type="text" id="updatetxtCity" class="form-control" autocomplete="off" placeholder="City">
                    </div>

                    <!-- update practice country -->
                    <div class="mb-2 col-md-6">
                        <label for="txtCountry" class="col-md-12 pl-0 pt-2 strong">
                            Country:
                        </label>
                        <input type="text" id="updatetxtCountry" class="form-control" autocomplete="off" placeholder="Country">
                    </div>

                    <!-- update practice postal code -->
                    <div class="mb-2 col-md-6">
                        <label for="txtPostalCode" class="col-md-12 pl-0 pt-2 strong">
                            Postal code:
                        </label>
                        <input type="text" id="updatetxtPostalCode" class="form-control" autocomplete="off" placeholder="postalcode">
                    </div>

                    <!-- update practice latitude -->
                    <div class="mb-2 col-md-6">
                        <label for="txtLatitude" class="col-md-12 pl-0 pt-2 strong">
                            Latitude:
                        </label>
                        <input type="text" id="updatetxtLatitude" class="form-control" autocomplete="off" placeholder="Latitude">
                    </div>

                    <!-- update practice longitude -->
                    <div class="mb-2 col-md-6">
                        <label for="txtLongitude" class="col-md-12 pl-0 pt-2 strong">
                            Longitude:
                        </label>
                        <input type="text" id="updatetxtLongitude" class="form-control" autocomplete="off" placeholder="Longitude">
                    </div>
                </div>


            </div>
            <div class="modal-footer">

                <!-- update button -->
                <a href="#">
                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <button class="btn btn-primary me-md-2" id="btnUpdateClinic" type="button">Update practice location</button>
                    </div>

                </a>
                <a class="btn btn-secondary" data-bs-toggle="modal" href="#updatepracticelocation" role="button">Cancel</a>
            </div>

        </div>
    </div>
</div>


<!-- Custom JS -->
<script src='js/custom/manage-clinic.js?v=<?= $cashClear ?>'></script>
<!-- Custom JS -->