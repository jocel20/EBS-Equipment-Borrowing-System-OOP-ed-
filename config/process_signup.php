<?php
session_start();
require_once '../database/Database.php';
require_once '../models/User.php';

if (isset($_POST['signup'])) {
    $id_number = $_POST['id_number'];
    $first_name = $_POST['first_name'];
    $middle_name = $_POST['middle_name'];
    $last_name = $_POST['last_name'];
    $year_level_name = $_POST['year_level'];
    $course_name = $_POST['course'];
    $password = $_POST['password'];
    $role_id = 1; // Assuming role_id 1 is for 'Student'

    // Check if all fields are filled
    if (empty($id_number) || empty($first_name) || empty($last_name) || empty($year_level_name) || empty($course_name) || empty($password)) {
        $_SESSION['status'] = "Please fill in all fields!";
        $_SESSION['status_code'] = "error";
        header("Location: ../views/auth/signupform.php");
        exit;
    }

    $database = new Database();
    $db = $database->connect();
    $user = new User($db);

    // Get the course_id
    $courseStmt = $db->prepare("SELECT course_id FROM course WHERE course_name = ?");
    $courseStmt->bind_param('s', $course_name);
    $courseStmt->execute();
    $courseStmt->bind_result($course_id);
    if (!$courseStmt->fetch()) {
        $_SESSION['status'] = "Course not found. Please select a valid course.";
        $_SESSION['status_code'] = "error";
        header("Location: ../views/auth/signupform.php");
        exit;
    }
    $courseStmt->close();

    // Get the yearlevel_id
    $yearLevelStmt = $db->prepare("SELECT yearlevel_id FROM year_level WHERE year_level = ?");
    $yearLevelStmt->bind_param('s', $year_level_name);
    $yearLevelStmt->execute();
    $yearLevelStmt->bind_result($yearlevel_id);
    if (!$yearLevelStmt->fetch()) {
        $_SESSION['status'] = "Year level not found. Please select a valid year level.";
        $_SESSION['status_code'] = "error";
        header("Location: ../views/auth/signupform.php");
        exit;
    }
    $yearLevelStmt->close();

    // Now call the signup method with the retrieved IDs
    $signupSuccess = $user->signup($id_number, $first_name, $middle_name, $last_name, $yearlevel_id, $course_id, $role_id, $password);

    if ($signupSuccess) {
        // Successful signup, redirect to login page
        $_SESSION['status'] = "Account created successfully! You can kindly log in.";
        $_SESSION['status_code'] = "success";
        header("Location: ../views/auth/loginform.php");
        exit;
    } else {
        // Signup failed
        $_SESSION['status'] = "Failed to create account. Please try again.";
        $_SESSION['status_code'] = "error";
        header("Location: ../views/auth/signupform.php");
        exit;
    }
}
?>