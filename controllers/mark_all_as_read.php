<?php
session_start();

// Ensure the user is logged in as Admin
if (!isset($_SESSION['user_id']) || $_SESSION['role_id'] != 4) {
    $_SESSION['status'] = "Access denied.";
    $_SESSION['status_code'] = "error";
    header("Location: ../views/auth/loginform.php");
    exit();
}

require_once '../database/Database.php';
require_once '../models/Notification.php';

// Database connection
$database = new Database();
$conn = $database->connect();

// Create Notification object
$notification = new Notification($conn);

if ($notification->markAllAsRead()) {
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false, 'message' => 'Failed to update notifications.']);
}

header("Location: ../views/dashboards/admin_dashboard.php");
exit();
?>