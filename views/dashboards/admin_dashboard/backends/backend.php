<?php

require_once '../../../../database/Database.php';
require_once '../../../../models/Request.php';
require_once 'RequestController.php';

$db = new Database();
$conn = $db->connect();
$requestModel = new Request($conn);
$requestController = new RequestController($requestModel);

if (isset($_GET['action'])) {
    switch ($_GET['action']) {
        case 'fetchRequests':
            echo json_encode($requestController->fetchAllRequests());
            break;
        case 'updateStatus':
            $data = json_decode(file_get_contents('php://input'), true);
            $success = $requestController->changeRequestStatus($data['request_id'], $data['status']);
            echo json_encode(['success' => $success]);
            break;
        case 'exportCSV':
            $requestController->exportRequestsAsCSV();
            break;
    }
}
?>

