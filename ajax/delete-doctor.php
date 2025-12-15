<?php
require_once '../config.php';

$statusCode = 0;
$statusMsg = '';

$id = filter_var($_POST['id'], FILTER_DEFAULT);

try {
    $sql = "DELETE FROM tbl_users WHERE id = :id";
    $stmt = $db->prepare($sql);
    $stmt->bindParam(':id', $id, PDO::PARAM_STR);
    
    $result = $stmt->execute();
    
    if ($result && $stmt->rowCount() > 0) {
        $statusCode = 1;
        $statusMsg = 'Doctor deleted successfully';
    } else {
        $statusCode = 0;
        $statusMsg = 'Failed to delete doctor or doctor not found';
    }
} catch (PDOException $e) {
    $statusCode = 0;
    $statusMsg = 'Database error: ' . $e->getMessage();
}

echo json_encode(['status' => $statusCode, 'message' => $statusMsg]);
