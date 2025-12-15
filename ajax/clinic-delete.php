<?php
require_once '../config.php';

$id = filter_var($_POST['id'], FILTER_VALIDATE_INT);

if (!$id) {
    echo 'Invalid ID provided.';
    exit;
}

try {
    $stmt = $pdo->prepare("DELETE FROM tbl_clinic WHERE id = ?");
    $result = $stmt->execute([$id]);
    
    if ($stmt->rowCount() > 0) {
        echo 'Item deleted successfully.';
    } else {
        echo 'No item found with the provided ID.';
    }
} catch (PDOException $e) {
    echo 'Unable to delete item: ' . $e->getMessage();
}