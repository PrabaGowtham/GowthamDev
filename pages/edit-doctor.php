<?php

$id = $_GET['id'];
try {
    $sql = "SELECT * FROM tbl_users WHERE id = :id";
    $stmt = $db->prepare($sql);
    $stmt->bindParam(':id', $id, PDO::PARAM_INT);
    $stmt->execute();
    $userData = $stmt->fetch(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    echo $e->getMessage();
    $userData = array();
}
$address = $userData['address'];
$country = $userData['country'];
$firstName = $userData['firstName'];
$phone = $userData['phone'];
$contactphonenumber = "+" . $phone;
$phone = str_replace(' ', '', $phone);
$postalCode = $userData['postalCode'];
$practiceLocation = $userData['practiceLocation'];
$subSpecialization = $userData['subSpecialization'];
$mainSpecialization = $userData['mainSpecialization'];
$lastName = $userData['lastName'];
$email = $userData['email'];
$ph = substr($phone, 3);
// echo    "<input type='hidden' id='country_code' class='form-control' autocomplete='off' placeholder='First Name' value='$country_code'>";



echo '<div class="row">';
echo    "<input type='hidden' id='txtid' class='form-control' autocomplete='off' placeholder='First Name' value='$id'>";
echo '<input type="hidden" id="txtcityName" value="' . $userData['city'] . '">';

// firstname
echo '<div class="mb-2 col-md-6">';
echo  '<label for="txtFName" class="col-md-12 pl-0 pt-2 strong">
        First Name:';
echo    '</label>';
echo    "<input type='text' id='txtFName' class='form-control' autocomplete='off' placeholder='First Name' value='$firstName'>";
echo '</div>';

//Lastname
echo '<div class="mb-2 col-md-6">';
echo '<label for="txtLastName" class="col-md-12 pl-0 pt-2 strong">
    Last Name:';
echo '</label>';
echo "<input type='text' id='txtLastName' class='form-control' autocomplete='off' placeholder='Lastname' value='$lastName'>";
echo '</div>';

//address
echo '<div class="mb-2 col-md-6">';
echo '<label for="txtAddress" class="col-md-12 pl-0 pt-2 strong">
     Address:';
echo '</label>';
echo "<input type='text' id='txtAddress' class='form-control' autocomplete='off' placeholder='Address' value='$address'>";
echo '</div>';

$tableName = 'medpro-country-city';



// country
echo '<div class="mb-2 col-md-6">';
echo '<label for="txtCountry" class="col-md-12 pl-0 pt-2 strong">
    Country:';
echo '</label>';
echo "<input type='text' id='txtCountry' class='form-control countrySelector' autocomplete='off' placeholder = 'Country' value='$country' >";
echo '</div>';

// city
echo   '<div class="mb-2 col-md-6">';
echo   '<label for="txtCity" class="col-md-12 pl-0 pt-2 strong">
        City:  ';
echo '<a href="index.php?page=add-country-city">';
echo ' <i class="fa fa-plus-circle"></i>';
echo '</a>';
echo    '</label>';

echo    "<select type='text' id='txtCityUpdate' class='form-control'>";


echo '</select>';
echo '</div>';

if ($phone == null) {
    // Phone
    echo  '<div class="mb-2 col-md-6">
    <label for="txtPhone" class="col-md-12 pl-0 pt-2 strong">
     Phone
    </label>';
    echo "<input type='text' id='txtPhone' class='form-control teleSelector' autocomplete='off'>";
    echo    '</div>';
} else {
    // Phone
    echo  '<div class="mb-2 col-md-6">
    <label for="txtPhone" class="col-md-12 pl-0 pt-2 strong">
     Phone
    </label>';
    echo "<input type='text' id='txtPhone' class='form-control teleSelector' autocomplete='off' value='+$phone'>";
    echo    '</div>';
}




// postal code
echo '<div class="mb-2 col-md-6">';
echo  '<label for="txtPostalCode" class="col-md-12 pl-0 pt-2 strong">
        Postal code:';
echo    '</label>';
echo   "<input type='number' id='txtPostalCode' class='form-control' autocomplete='off' placeholder='postalcode' value = '$postalCode'>";
echo '</div>';
$array = json_decode($mainSpecialization);
$selectedValues = $array;

//specialization
echo '<div class="mb-2 col-md-6">';
echo '<label for="txtSubSpec" class="col-md-12 pl-0 pt-2 strong">
                                                    Main Specialization
</label>';

echo '<select id="txtMainSpec" name="select" multiple="multiple" >';

$sql = 'SELECT catName FROM tbl_categories ORDER BY catName ASC';
$stmt = $db->prepare($sql);
$stmt->execute();
$categories = $stmt->fetchAll(PDO::FETCH_ASSOC);

foreach ($categories as $cat) {
    $category = $cat['catName'];
     $isSelected = in_array($category, $selectedValues);
    $selectedAttribute = $isSelected ? 'selected' : '';
    echo "<option value='$category'  $selectedAttribute>$category</option>";
}


echo '</select>';

echo '</div>';


// Sub Specialization
echo '<div class="mb-2 col-md-6">';
echo '<label for="txtSubSpec" class="col-md-12 pl-0 pt-2 strong">
                                                    Sub Specialization
                                                </label>';
echo "<input type='text' id='txtSubSpec' class='form-control' autocomplete='off' placeholder='Sub Specialization' value='$subSpecialization'>";
echo '</div>';

// Email
echo '<div class="mb-2 col-md-6">';
echo '<label for="txtSubSpec" class="col-md-12 pl-0 pt-2 strong">
                                                    Email
                                                </label>';
echo "<input type='text' id='email' class='form-control' autocomplete='off' placeholder='Email' value='$email'>";
echo '</div>';


echo '</div>';


echo     '</div>';

//add button
echo '<a href="#">';
echo '<div class="d-grid gap-2 d-md-flex justify-content-md-end">';
echo  '<button class="btn btn-primary me-md-2" id="updatedoctor" type="button">Update</button>';
echo '</div>';


?>

<!-- Custom JS -->
<script src='js/custom/update-doctor.js?v=<?= $cashClear ?>'></script>
<!-- <script src='js/custom/manage-clinic.js?v=<?= $cashClear ?>'></script> -->

<!-- Custom JS -->