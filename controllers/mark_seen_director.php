<?php
session_start();

// Include necessary files
require_once __DIR__ . '/../database/Database.php';
require_once __DIR__ . '/../models/Request.php';
require_once __DIR__ . '/../models/Notification.php';
require_once __DIR__ . '/../helpers/popup_message.php';

// Initialize Database and Request instances
$database = new Database();
$db = $database->connect();
$request = new Request($db);
$notification = new Notification($db);

// Ensure request_id and note_text are set
if (!isset($_POST['request_id']) || empty($_POST['request_id']) || !isset($_POST['note_text'])) {
    $_SESSION['status'] = "Request ID or Note is missing.";
    $_SESSION['status_code'] = "error";
    header("Location: ../views/dashboards/it_coordinator_dashboard.php");
    exit();
}

$request_id = $_POST['request_id'];
$note_text = $_POST['note_text'];
$role = 'Director'; // Fixed role for this file

// Mark as seen by the Director
if ($request->markAsSeenDirector($request_id, $role)) {
    // Update status to "Approved" if both Coordinator and Director have seen the request
    if ($request->updateStatusToApproved($request_id)) {
        // Add the director's note
        if ($request->addNoteToRequest($request_id, $note_text)) {
            // Notify the Admin (IT staff)
            $message = "Request #$request_id has been approved by the Director with a note.";
            $notification->createNotification($request_id, $message);

            $_SESSION['status'] = "Request marked as seen successfully with note added.";
            $_SESSION['status_code'] = "success";
        } else {
            $_SESSION['status'] = "Failed to save the note.";
            $_SESSION['status_code'] = "error";
        }
    } else {
        $_SESSION['status'] = "Failed to update request status.";
        $_SESSION['status_code'] = "error";
    }
} else {
    $_SESSION['status'] = "Failed to mark request as seen.";
    $_SESSION['status_code'] = "error";
}

// Redirect back to director dashboard
header("Location: ../views/dashboards/director_dashboard.php");
exit();
?>