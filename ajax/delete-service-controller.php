<?php
require_once '../config.php';

$statusCode = 0;
$statusMsg = '';

//GETTING DATA 
$id = filter_var($_POST['id'], FILTER_DEFAULT);
//GETTING DATA 

try{
    $sql = "DELETE FROM tbl_services WHERE id = :id";
    $stmt = $db->prepare($sql);
    $stmt->execute([':id' => $id]);
    echo 'Item deleted successfully.';
}
catch(PDOException $e){
    echo $e->getMessage();
}