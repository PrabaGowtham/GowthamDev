<?php

$id = $_GET['id'];
try {
    $sql = "SELECT * FROM tbl_clinic WHERE id = :id";
    $stmt = $db->prepare($sql);
    $stmt->bindParam(':id', $id, PDO::PARAM_INT);
    $stmt->execute();
    $locData = $stmt->fetch(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    echo $e->getMessage();
    $locData = array();
}
$name = $locData['name'];
$country = $locData['country'];
$address = $locData['address'];
$city = $locData['city'];
$postalCode = $locData['postalCode'];
$latitude = $locData['latitude'];
$longitude = $locData['longitude'];

echo '<div class="row">';




//update practice id
echo    "<input type='hidden' id='updateid' class='form-control' autocomplete='off' placeholder='Name' value = '$id'>";
echo    "<input type='hidden' id='txtcityName' class='form-control' autocomplete='off' placeholder='Name' value = '$city'>";

//update  practice name
echo '<div class="mb-2 col-md-6">';
echo  '<label for="txtName" class="col-md-12 pl-0 pt-2 strong ">
        Name:';
'</label>';
echo    "<input type='text' id='updatetxtName' class='form-control' autocomplete='off' placeholder='Name' value = '$name'>";
echo '</div>';

//update practice address
echo '<div class="mb-2 col-md-6">';
echo '<label for="txtAddress" class="col-md-12 pl-0 pt-2 strong">
    Full address:';
echo '</label>';
echo "<input type='text' id='updatetxtAddress' class='form-control' autocomplete='off' placeholder='Address' value= '$address'>";
echo '</div>';

//update practice city
echo   '<div class="mb-2 col-md-6">';
echo   '<label for="txtCity" class="col-md-12 pl-0 pt-2 strong">
        City:';
echo    '</label>';
echo    "<select type='text' id='updatetxtCity' class='form-control'>";
echo '</select>';
echo '</div>';

//update practice country
echo '<div class="mb-2 col-md-6">';
echo '<label for="updatetxtCountry" class="col-md-12 pl-0 pt-2 strong">
    Country:';
echo '</label>';
echo "<input type='text' id='updatetxtCountry' class='form-control countrySelector' autocomplete='off' placeholder = 'Country' value='$country'>";
echo '</div>';

//update practice postal code

echo '<div class="mb-2 col-md-6">';
echo  '<label for="txtPostalCode" class="col-md-12 pl-0 pt-2 strong">
        Postal code:';
echo    '</label>';
echo   "<input type='text' id='updatetxtPostalCode' class='form-control' autocomplete='off' placeholder='postalcode' value='$postalCode'>";
echo '</div>';

//update practice latitude
echo '<div class="mb-2 col-md-6">';
echo '<label for="txtLatitude" class="col-md-12 pl-0 pt-2 strong">
    Latitude:';
echo '</label>';
echo "<input type='text' id='updatetxtLatitude' class='form-control' autocomplete='off' placeholder='Latitude' value='$latitude'>";
echo '</div>';

//update practice longitude
echo '<div class="mb-2 col-md-6">';
echo '<label for="txtLongitude" class="col-md-12 pl-0 pt-2 strong">
    Longitude:';
echo '</label>';
echo "<input type='text' id='updatetxtLongitude' class='form-control' autocomplete='off' placeholder='Longitude' value='$longitude'>";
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

?>



<!-- Custom JS -->
<script src='js/custom/manage-clinic.js?v=<?= $cashClear ?>'></script>
<!-- Custom JS -->