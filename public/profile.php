<?php
// Start session
session_start();

// Check if user is logged in as a student
if (!isset($_SESSION['student_id']) || $_SESSION['role'] != 'student') {
    die("Access denied. Only students can access this page.");
}

// Database connection
$host = "localhost";
$user = "root";
$pass = "";
$db = "inventory_system";

$conn = new mysqli($host, $user, $pass, $db);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get student information
$student_id = $_SESSION['student_id'];
$query = "SELECT full_name, student_id, course, year_level FROM users WHERE student_id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("s", $student_id);
$stmt->execute();
$result = $stmt->get_result();
$student = $result->fetch_assoc();

$stmt->close();
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Profile</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f7f9fc;
        }
        .profile-container {
            margin-top: 50px;
            background-color: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .btn-edit {
            background-color: royalblue;
            color: white;
        }
        .btn-edit:hover {
            background-color: darkblue;
        }
        h1 {
            color: royalblue;
        }
    </style>
</head>
<body>

<div class="container profile-container">
    <h1 class="mb-4">Profile</h1>
    <div class="row">
        <div class="col-md-6">
            <p><strong>Full Name:</strong> <?php echo htmlspecialchars($student['full_name']); ?></p>
            <p><strong>Student ID:</strong> <?php echo htmlspecialchars($student['student_id']); ?></p>
        </div>
        <div class="col-md-6">
            <p><strong>Course:</strong> <?php echo htmlspecialchars($student['course']); ?></p>
            <p><strong>Year Level:</strong> <?php echo htmlspecialchars($student['year_level']); ?></p>
        </div>
    </div>
    <a href="edit_profile.php" class="btn btn-edit">Edit Profile</a>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>