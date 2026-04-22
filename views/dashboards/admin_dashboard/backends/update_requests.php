<?php
require_once 'Database.php';

$conn = (new Database())->connect();

$requestIds = $_POST['request_ids']; // Array of request IDs
$newStatusId = $_POST['status_id']; // New status ID

foreach ($requestIds as $id) {
    $stmt = $conn->prepare("UPDATE borrow_request SET status_id = ? WHERE request_id = ?");
    $stmt->bind_param("ii", $newStatusId, $id);
    $stmt->execute();
}

echo json_encode(['status' => 'success']);
?>