<?php
require_once '../config.php';

$statusCode = 0;
$statusMsg = '';

// Getting data
$id = filter_var($_POST['docId'], FILTER_SANITIZE_STRING);
$shownDirectories = '0';
try {
    $sql = "UPDATE tbl_users SET shownDirectories = :shownDirectories WHERE id = :id";
    $stmt = $db->prepare($sql);
    $stmt->bindParam(':shownDirectories', $shownDirectories);
    $stmt->bindParam(':id', $id);
    
    if ($stmt->execute()) {
        echo "Item updated successfully.\n";
    } else {
        echo "Error updating item.\n";
    }
} catch (PDOException $e) {
    echo "Error updating item: " . $e->getMessage() . "\n";
}
