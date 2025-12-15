<?php
require_once '../config.php';

$statusCode = 0;
$statusMsg = '';

// Geting data
$id = filter_var($_POST['id'], FILTER_DEFAULT);

try {
    $sql = "UPDATE tbl_blogger SET pinStatus = :pinStatus WHERE id = :id";
    $stmt = $db->prepare($sql);
    $stmt->execute([
        ':pinStatus' => 'NO',
        ':id' => $id
    ]);
} catch (PDOException $e) {
    echo "Error updating item: " . $e->getMessage();
}
