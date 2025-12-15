<?php
require_once '../config.php';

$id = filter_var($_POST['id'], FILTER_DEFAULT);

try {
    $sql = "UPDATE tbl_blogger SET pinStatus = :pinStatus WHERE id = :id";
    $stmt = $db->prepare($sql);
    $stmt->execute([
        ':pinStatus' => 'YES',
        ':id' => $id
    ]);
    echo "Item updated successfully.\n";
} catch (PDOException $e) {
    echo "Error updating item: " . $e->getMessage() . "\n";
}
