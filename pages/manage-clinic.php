<?php
require_once './config.php';

$a = 1;
// Retrieve all clinic records from MySQL
try {
    $stmt = $db->prepare("SELECT id, name, country, address, city, postalCode, latitude, longitude FROM tbl_clinic ORDER BY name ASC");
    $stmt->execute();
    $clinics = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
    $clinics = [];
}

//Output the records in a table format using Bootstrap 5

echo '<div class="modal fade" id="practicelocation" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false" aria-labelledby="practicelocationLabel" tabindex="-1">';
echo '<div class="modal-dialog modal-dialog-centered">';
echo  '<div class="modal-content">';
echo   '<div class="modal-header">';
echo   '<h5 class="modal-title" id="practicelocationLabel">Practice Location</h5>';
echo    '<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>';
echo    '</div>';
echo     '<div class="modal-body">';
echo '<div class="row">';

//practice name
echo '<div class="mb-2 col-md-6">';
echo  '<label for="txtName" class="col-md-12 pl-0 pt-2 strong">
        Name:';
echo    '</label>';
echo    '<input type="text" id="txtName" class="form-control" autocomplete="off" placeholder="Name">';
echo '</div>';

//practice address
echo '<div class="mb-2 col-md-6">';
echo '<label for="txtAddress" class="col-md-12 pl-0 pt-2 strong">
    Full address:';
echo '</label>';
echo '<input type="text" id="txtAddress" class="form-control" autocomplete="off" placeholder="Address">';
echo '</div>';

//practice city
echo   '<div class="mb-2 col-md-6">';
echo   '<label for="txtCity" class="col-md-12 pl-0 pt-2 strong">
        City:';
echo    '</label>';
echo    '<select type="text" id="txtCity" class="form-control">';
echo '</select>';
echo '</div>';

//practice country
echo '<div class="mb-2 col-md-6">';
echo '<label for="txtCountry" class="col-md-12 pl-0 pt-2 strong">
    Country:';
echo '</label>';
echo '<input type="text" id="txtCountry" class="form-control countrySelector" autocomplete="off" placeholder = "Country">';
echo '</div>';

//practice postal code

echo '<div class="mb-2 col-md-6">';
echo  '<label for="txtPostalCode" class="col-md-12 pl-0 pt-2 strong">
        Postal code:';
echo    '</label>';
echo   '<input type="text" id="txtPostalCode" class="form-control" autocomplete="off" placeholder="postalcode">';
echo '</div>';

//practice latitude
echo '<div class="mb-2 col-md-6">';
echo '<label for="txtLatitude" class="col-md-12 pl-0 pt-2 strong">
    Latitude:';
echo '</label>';
echo '<input type="text" id="txtLatitude" class="form-control" autocomplete="off" placeholder="Latitude">';
echo '</div>';

//practice longitude
echo '<div class="mb-2 col-md-6">';
echo '<label for="txtLongitude" class="col-md-12 pl-0 pt-2 strong">
    Longitude:';
echo '</label>';
echo '<input type="text" id="txtLongitude" class="form-control" autocomplete="off" placeholder="Longitude">';
echo '</div>';


echo '</div>';


echo     '</div>';
echo     '<div class="modal-footer">';

//add button
echo '<a href="#">';
echo '<div class="d-grid gap-2 d-md-flex justify-content-md-end">';
echo  '<button class="btn btn-primary me-md-2" id="btnClinicSubmit" type="button">Add practice location</button>';
echo '</div>';

echo '</a>';
echo '<a class="btn btn-secondary" data-bs-toggle="modal" href="#practicelocation" role="button">Cancel</a>';
echo     '</div>';

echo   '</div>';
echo '</div>';
echo '</div>';

echo '<a href="index.php?page=create-location">';
echo '<div class="d-grid gap-5 d-md-flex justify-content-md-end">';
echo  '<button class="btn btn-primary me-md-2" type="button"><i class="fa fa-plus" style="font-size:18px"></i> Create</button>';
echo '</a>';
echo '</div>';


echo "<br>";
?>
<div class="card shadow">
    <div class="card-body">
        <br>
        <?php
        echo '<table class="table table-striped" id="tblClinic">';
        echo '<thead>
         <tr>
             <th>#</th>
             <th>Name</th>
             <th>Country</th>
             <th>Address</th>
             <th>City</th>
             <th>Postal code</th>
             <th>latitude</th>
             <th>longitude</th>
             <th></th>
         </tr>
     </thead>';
        echo '<tbody>';
        foreach ($clinics as $clinic) {
            $id = htmlspecialchars($clinic['id']);
            $name = htmlspecialchars($clinic['name']);
            $country = htmlspecialchars($clinic['country']);
            $address = htmlspecialchars($clinic['address']);
            $city = htmlspecialchars($clinic['city']);
            $postalCode = htmlspecialchars($clinic['postalCode']);
            $latitude = htmlspecialchars($clinic['latitude']);
            $longitude = htmlspecialchars($clinic['longitude']);

            echo '<tr>';
            echo '<td>' .  $a++ . '</td>';
            echo '<td>' . $name . '</td>';
            echo '<td>' . $country . '</td>';
            echo '<td>' . $address . '</td>';
            echo '<td>' . $city . '</td>';
            echo '<td>' . $postalCode . '</td>';
            echo '<td>' . $latitude . '</td>';
            echo '<td>' . $longitude . '</td>';
            echo "<td class='text-center'>";

            echo "<div class='dropdown'>


    
    <button class='btn btn-primary  dropdown-toggle' type='button' id='dropdownMenuButton1' data-bs-toggle='dropdown' aria-expanded='false'>
                                    Action
                                 </button>";



            echo "<div class='dropdown-menu'>";


            echo " <li><a class='dropdown-item ' href='index.php?page=edit-location&id=$id'>Edit</a></li>";
            echo "<li><a class='dropdown-item btnDeleteClinic' href='#' id='$id'>Delete</a></li>";


            echo '</div>';
            echo '</div>';

            echo "</td>";

            echo '</tr>';
        }

        echo '</tbody>';

        echo '</table>';
        ?>
    </div>
</div>
<?php


//update practice
echo '<div class="modal fade" id="updatepracticelocation" aria-hidden="true" aria-labelledby="updatepracticelocationLabel" tabindex="-1">';
echo '<div class="modal-dialog modal-dialog-centered modal-fullscreen-xxl-down">';
echo  '<div class="modal-content">';
echo   '<div class="modal-header">';
echo   '<h5 class="modal-title" id="updatepracticelocationLabel"> Practice Location</h5>';
echo    '<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>';
echo    '</div>';
echo     '<div class="modal-body">';
echo '<div class="row">';


//update practice id
echo    '<input type="hidden" id="updateid" class="form-control" autocomplete="off" placeholder="Name">';


//update  practice name
echo '<div class="mb-2 col-md-6">';
echo  '<label for="txtName" class="col-md-12 pl-0 pt-2 strong ">
        Name:';
'</label>';
echo    '<input type="text" id="updatetxtName" class="form-control" autocomplete="off" placeholder="Name">';
echo '</div>';

//update practice address
echo '<div class="mb-2 col-md-6">';
echo '<label for="txtAddress" class="col-md-12 pl-0 pt-2 strong">
    Full address:';
echo '</label>';
echo '<input type="text" id="updatetxtAddress" class="form-control" autocomplete="off" placeholder="Address">';
echo '</div>';

//update practice city
echo   '<div class="mb-2 col-md-6">';
echo   '<label for="txtCity" class="col-md-12 pl-0 pt-2 strong">
        City:';
echo    '</label>';
echo    '<select type="text" id="updatetxtCity" class="form-control">';
echo '</select>';
echo '</div>';

//update practice country
echo '<div class="mb-2 col-md-6">';
echo '<label for="txtCountry" class="col-md-12 pl-0 pt-2 strong">
    Country:';
echo '</label>';
echo '<select type="text" id="updatetxtCountry" class="form-control countrySelector" autocomplete="off" placeholder = "Country">';
echo '</select>';
echo '</div>';

//update practice postal code

echo '<div class="mb-2 col-md-6">';
echo  '<label for="txtPostalCode" class="col-md-12 pl-0 pt-2 strong">
        Postal code:';
echo    '</label>';
echo   '<input type="text" id="updatetxtPostalCode" class="form-control" autocomplete="off" placeholder="postalcode">';
echo '</div>';

//update practice latitude
echo '<div class="mb-2 col-md-6">';
echo '<label for="txtLatitude" class="col-md-12 pl-0 pt-2 strong">
    Latitude:';
echo '</label>';
echo '<input type="text" id="updatetxtLatitude" class="form-control" autocomplete="off" placeholder="Latitude">';
echo '</div>';

//update practice longitude
echo '<div class="mb-2 col-md-6">';
echo '<label for="txtLongitude" class="col-md-12 pl-0 pt-2 strong">
    Longitude:';
echo '</label>';
echo '<input type="text" id="updatetxtLongitude" class="form-control" autocomplete="off" placeholder="Longitude">';
echo '</div>';


echo '</div>';


echo     '</div>';
echo     '<div class="modal-footer">';

//update button
echo '<a href="#">';
echo '<div class="d-grid gap-2 d-md-flex justify-content-md-end">';
echo  '<button class="btn btn-primary me-md-2" id="btnUpdateClinic" type="button">Update practice location</button>';
echo '</div>';

echo '</a>';
echo '<a class="btn btn-secondary" data-bs-toggle="modal" href="#updatepracticelocation" role="button">Cancel</a>';
echo     '</div>';

echo   '</div>';
echo '</div>';
echo '</div>';





?>





<!-- Custom JS -->
<script src='js/custom/manage-clinic.js?v=<?= $cashClear ?>'></script>
<script src='js/custom/manage-doctors.js?v=<?= $cashClear ?>'></script>
<!-- Custom JS -->