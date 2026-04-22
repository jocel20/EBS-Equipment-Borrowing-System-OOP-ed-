<?php
session_start(); // Start session to use session variables

// Debugging: print the content of $_POST
if (!isset($_POST['request_id'])) {
    die("Error: request_id not provided.");
}

$request_id = $_POST['request_id']; // Ensure this is passed correctly
$officer_role = $_SESSION['role'] ?? '';  // Check if role exists in session

// Debugging: print the values of $request_id and $officer_role
if (!$officer_role) {
    die("Error: officer role not found in session.");
}

// Database connection
$host = "localhost";
$user = "root";
$pass = "";
$db = "inventory_system";
$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Prepare query based on the officer role
$query = "";
if ($officer_role == 'ict_coordinator') {
    // Update the coordinator's 'seen' status
    $query = "UPDATE borrow_requests SET coordinator_seen = TRUE, coordinator_approved = TRUE WHERE request_id = ?";
} elseif ($officer_role == 'director') {
    // Update the director's 'seen' status
    $query = "UPDATE borrow_requests SET director_seen = TRUE, director_approved = TRUE WHERE request_id = ?";
}

// Check if query was set properly
if (empty($query)) {
    die("Error: Query not set. Officer role not recognized.");
}

// Execute the query to mark as seen and approved
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $request_id);

if ($stmt->execute()) {
    // Now check if both the coordinator and director have approved the request
    $check_status_sql = "SELECT coordinator_approved, director_approved FROM borrow_requests WHERE request_id = ?";
    $check_stmt = $conn->prepare($check_status_sql);
    $check_stmt->bind_param("i", $request_id);
    $check_stmt->execute();
    $check_stmt->bind_result($coordinator_approved, $director_approved);
    $check_stmt->fetch();
    
    // If both are approved, update the overall status to 'Approved'
    if ($coordinator_approved && $director_approved) {
        $update_status_sql = "UPDATE borrow_requests SET status = 'approved' WHERE request_id = ?";
        $update_stmt = $conn->prepare($update_status_sql);
        $update_stmt->bind_param("i", $request_id);
        $update_stmt->execute();
        $update_stmt->close();
    }

    $check_stmt->close();
    echo "Marked as seen and status updated!";
} else {
    echo "Error marking as seen.";
}

$stmt->close();
$conn->close();
?>