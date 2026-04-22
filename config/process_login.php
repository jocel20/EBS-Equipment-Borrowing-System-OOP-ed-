<?php
session_start();
require_once '../database/Database.php';
require_once '../models/User.php';

if (isset($_POST['login'])) {
    $id_number = $_POST['id_number'];
    $password = $_POST['password'];

    $database = new Database();
    $db = $database->connect();
    $user = new User($db);

    $loginResult = $user->login($id_number, $password);

    if ($loginResult) {
        $_SESSION['user_id'] = $loginResult['user_id'];
        $_SESSION['role_id'] = $loginResult['role_id'];

        // Redirect based on role_id
        switch ($loginResult['role_id']) {
            case 1:
                header("Location: ../views/dashboards/student_dashboard2.php");
                break;
            case 2:
                header("Location: ../views/dashboards/it_coordinator_dashboard.php");
                break;
            case 3:
                header("Location: ../views/dashboards/director_dashboard.php");
                break;
            case 4:
                header("Location: ../views/dashboards/admin_dashboard/index.php");
                break;
            default:
                // Redirect to a default dashboard or show an error
                $_SESSION['status'] = "Unauthorized role.";
                $_SESSION['status_code'] = "error";
                header("Location: ../views/auth/loginform.php");
                exit;
        }
        exit;
    } else {
        $_SESSION['status'] = "Invalid ID number or password.";
        $_SESSION['status_code'] = "error";
        header("Location: ../views/auth/loginform.php");
        exit;
    }
}
?>
