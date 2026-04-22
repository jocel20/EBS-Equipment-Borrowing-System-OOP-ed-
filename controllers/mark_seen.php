<?php 
session_start();

// Include necessary files
require_once __DIR__ . '/../database/Database.php';
require_once __DIR__ . '/../models/Request.php';
require_once __DIR__ . '/../models/Notification.php';

// Initialize Database and Request instances
$database = new Database();
$db = $database->connect();
$request = new Request($db);
$notification = new Notification($db);

// Ensure request_id is set
if (!isset($_POST['request_id']) || empty($_POST['request_id'])) {
    $_SESSION['status'] = "Request ID is missing.";
    $_SESSION['status_code'] = "error";
    header("Location: ../views/dashboards/it_coordinator_dashboard.php");
    exit();
}

$request_id = $_POST['request_id'];
$role = 'IT Coordinator'; // Fixed role for this file

// Mark as seen
if ($request->markAsSeen($request_id, $role)) {
    // Notify Director after Coordinator marks as seen
    $message = "Request #$request_id has been reviewed by the IT Coordinator.";
    $notification->createNotification($request_id, $message);

    $_SESSION['status'] = "Request marked as seen successfully.";
    $_SESSION['status_code'] = "success";
} else {
    $_SESSION['status'] = "Failed to mark request as seen.";
    $_SESSION['status_code'] = "error";
}

// Redirect back to coordinator dashboard
header("Location: ../views/dashboards/it_coordinator_dashboard.php");
exit();
?>