<?php
require_once __DIR__ . '/../../../../models/Request.php';
require_once __DIR__ . '/../../../../database/Database.php';

// Initialize database connection and Request model
$database = new Database();
$db = $database->connect();
$request = new Request($db);

// Get POST data
$data = json_decode(file_get_contents('php://input'), true);
$requestId = $data['requestId'] ?? null;
$status = $data['status'] ?? null;

// Log incoming data
error_log("Request ID: $requestId, Status: $status");

if ($requestId && in_array($status, ['returned', 'declined', 'approved', 'rejected'])) {
    $result = $request->updateRequestStatus($requestId, $status);
    if ($result) {
        error_log("Successfully updated status to '$status' for Request ID: $requestId");
        echo json_encode(['success' => true, 'message' => "Request status updated to '$status' successfully."]);
    } else {
        error_log("Failed to update status for Request ID: $requestId");
        echo json_encode(['success' => false, 'message' => 'Failed to update request status.']);
    }
} else {
    error_log("Invalid data: Request ID: $requestId, Status: $status");
    echo json_encode(['success' => false, 'message' => 'Invalid request data.']);
}
?>
