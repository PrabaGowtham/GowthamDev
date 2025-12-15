<?php
require_once '../config.php';

$statusCode = 0;
$statusMsg = '';

//GETTING DATA 
$id = filter_var($_POST['id'], FILTER_DEFAULT);
$tableName = filter_var($_POST['tableName'], FILTER_DEFAULT);
//GETTING DATA 

try {
    $sql = "DELETE FROM `$tableName` WHERE id = :id";
    $stmt = $db->prepare($sql);
    $stmt->bindParam(':id', $id);
    $stmt->execute();
    
    if ($stmt->rowCount() > 0) {
        echo '200';
    } else {
        echo 'No record found';
    }
} catch (PDOException $e) {
    echo $e->getMessage();
}