<?php
// Start session
session_start();

// Include required files
require_once '../database/Database.php';
require_once '../models/Request.php';
require_once '../models/Notification.php';

// Ensure the user is logged in and has the 'student' role
if (!isset($_SESSION['user_id']) || $_SESSION['role_id'] != 1) {
    $_SESSION['status'] = "Access denied. Only students can upload files.";
    $_SESSION['status_code'] = "error";
    header("Location: ../views/auth/loginform.php");
    exit();
}

// Initialize database and models
$database = new Database();
$conn = $database->connect();
$request = new Request($conn);
$notification = new Notification($conn);

// Get the logged-in student ID
$user_id = $_SESSION['user_id'];

// Fetch the full name of the student
$stmt = $conn->prepare("SELECT CONCAT(first_name, ' ', middle_name, ' ', last_name) AS full_name FROM users WHERE user_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$stmt->bind_result($full_name);
$stmt->fetch();
$stmt->close();

// Check if a file was uploaded
if (isset($_FILES['borrow_letter']) && $_FILES['borrow_letter']['error'] === 0) {
    $file_name = basename($_FILES['borrow_letter']['name']);
    $file_tmp = $_FILES['borrow_letter']['tmp_name'];
    $file_type = $_FILES['borrow_letter']['type'];

    // Validate file type
    $allowed_types = ['image/jpeg', 'image/png', 'application/pdf'];
    if (in_array($file_type, $allowed_types)) {
        $upload_dir = "../uploads/";
        $new_file_name = uniqid() . '_' . $file_name;

        // Ensure the upload directory exists and is writable
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }

        if (!is_writable($upload_dir)) {
            $_SESSION['status'] = "Upload directory is not writable.";
            $_SESSION['status_code'] = "error";
            header("Location: ../views/dashboards/student_dashboard2.php");
            exit();
        }

        // Attempt to move the uploaded file
        if (move_uploaded_file($file_tmp, $upload_dir . $new_file_name)) {
            // Insert borrow request into the database
            $status_id = $request->getPendingStatusId();
            $isCreated = $request->createRequest($user_id, $file_name, $new_file_name, $status_id);

            if ($isCreated) {
                // Create a notification for the IT Coordinator
                $request_id = $conn->insert_id; // Last inserted request ID
                $message = "A new borrowing request (#$request_id) has been submitted by $full_name.";
                $notification->createNotification($request_id, $message);

                // Set session message for success
                $_SESSION['status'] = "File uploaded successfully and is waiting for review.";
                $_SESSION['status_code'] = "success";
            } else {
                // Set session message for database insertion error
                $_SESSION['status'] = "Failed to save the request. Please try again.";
                $_SESSION['status_code'] = "error";
            }
        } else {
            // Set session message for file upload failure
            $_SESSION['status'] = "Failed to upload the file.";
            $_SESSION['status_code'] = "error";
        }
    } else {
        // Set session message for invalid file type
        $_SESSION['status'] = "Invalid file type. Only JPEG, PNG, and PDF files are allowed.";
        $_SESSION['status_code'] = "error";
    }
} else {
    // Set session message for no file upload or an error during upload
    $_SESSION['status'] = "No file uploaded or an error occurred.";
    $_SESSION['status_code'] = "error";
}

// Redirect to the student dashboard
header("Location: ../views/dashboards/student_dashboard2.php");
exit();
?>