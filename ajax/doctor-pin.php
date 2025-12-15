<?php
require_once '../config.php';

$statusCode = 0;
$statusMsg = '';

// Getting data
$id = filter_var($_POST['id'], FILTER_DEFAULT);
$pinStatus = 'YES';
try {
    $sql = "UPDATE tbl_users SET pinStatus = :pinStatus WHERE id = :id";
    $stmt = $db->prepare($sql);
    $stmt->bindParam(':pinStatus', $pinStatus, PDO::PARAM_STR);
    $stmt->bindParam(':id', $id, PDO::PARAM_STR);
    
    $result = $stmt->execute();
    
    if ($result && $stmt->rowCount() > 0) {
        $statusCode = 1;
        $statusMsg = 'Pin status updated successfully';
    } else {
        $statusCode = 0;
        $statusMsg = 'Failed to update pin status or user not found';
    }
} catch (PDOException $e) {
    $statusCode = 0;
    $statusMsg = 'Database error: ' . $e->getMessage();
}

echo json_encode(['status' => $statusCode, 'message' => $statusMsg]);