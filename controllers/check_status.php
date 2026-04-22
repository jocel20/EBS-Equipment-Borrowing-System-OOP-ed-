<?php
session_start();

// Database connection
$host = "localhost";
$user = "root";
$pass = "";
$db = "inventory_system";
$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$student_id = $_SESSION['student_id'];

$student_id = $_SESSION['student_id'];
// Query the borrow request status for the logged-in student
$sql = "SELECT status FROM borrow_requests WHERE student_id = ? ORDER BY id DESC LIMIT 1";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $student_id);
$stmt->execute();
$stmt->bind_result($status);
$stmt->fetch();

if ($status) {
    echo $status; // Output the status(e.g., 'pending', 'approved')
} else {
    echo "No requests found";
}


$stmt->close();
$conn->close();
?>