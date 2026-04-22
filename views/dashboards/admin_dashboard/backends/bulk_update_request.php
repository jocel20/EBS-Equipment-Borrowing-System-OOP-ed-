<?php
require_once __DIR__ . '/../../../../models/Request.php';
require_once __DIR__ . '/../../../../database/Database.php';

// Initialize database connection and Request model
$database = new Database();
$db = $database->connect();
$request = new Request($db);

// Get POST data
$data = json_decode(file_get_contents('php://input'), true);
$requestIds = $data['requestIds'] ?? [];
$status = $data['status'] ?? null;

if (!empty($requestIds) && $status) {
    $successCount = 0;
    foreach ($requestIds as $requestId) {
        if ($request->updateRequestStatus($requestId, $status)) {
            $successCount++;
        }
    }
    if ($successCount === count($requestIds)) {
        echo json_encode(['success' => true, 'message' => 'Bulk update successful.']);
    } else {
        echo json_encode([
            'success' => false,
            'message' => "Bulk update partially successful. $successCount of " . count($requestIds) . " updated.",
        ]);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request data.']);
}
?>
