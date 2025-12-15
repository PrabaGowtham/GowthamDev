<?php
require_once '../config.php';
$statusCode = 0;
$statusMsg = '';

//Geting Data
$associationname = filter_var($_POST['associationname'], FILTER_DEFAULT);
$txtCountry = filter_var($_POST['txtCountry'], FILTER_DEFAULT);


$associationName = '';
$regionName = '';



try {
  

    $stmtRe = $db->prepare("SELECT * FROM tbl_regions WHERE country = ?");
    $stmtRe->execute([$txtCountry]);
    $associationsRe = $stmtRe->fetchAll(PDO::FETCH_ASSOC);

    foreach ($associationsRe as $item) {
        $association = $item['association'];

        if ($associationname == $association) {
            $region = $item['region'];
            $id = $item['id'];
            $regionName .= "<option value='$id' >$region</option>";
            $statusCode = 200;
        }
    }
} catch (PDOException $e) {
    $statusCode = 500;
    $statusMsg = $e->getMessage();
}



$responce = new stdClass();
$responce->code = $statusCode;
$responce->category = $associationName;
$responce->regionName = $regionName;
$responce->message = $statusMsg;

print_r(json_encode($responce, true));
