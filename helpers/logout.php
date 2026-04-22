<?php
session_start();
session_unset();
session_destroy(); // Destroy all sessions
if (isset($_SESSION['user_id']) && $_SESSION['user_type'] === 'admin') {
    header("Location: ../views/auth/loginform.php"); // Redirect to login page after logout
} else {
    header("Location: ../views/auth/loginform.php"); // Redirect to login page after logout
}
exit();
?>
