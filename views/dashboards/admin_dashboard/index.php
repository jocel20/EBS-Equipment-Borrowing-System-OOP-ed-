<?php
session_start();

// Prevent going back after logout
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");
?>
<script>
    // Prevent back button after logout
    window.history.pushState(null, "", window.location.href);
    window.onpopstate = function () {
        window.history.pushState(null, "", window.location.href);
    };
</script>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="icon" href="../../../public/images/ustp_icon.png">
    <style>
        body {
            display: flex;
            height: 100vh;
            overflow: hidden;
        }

        .sidebar {
            width: 250px;
            background-image: linear-gradient(to bottom, #2f4f7f, #1a202c);
            color: white;
            padding-top: 20px;
            transition: all 0.3s ease-in-out;
        }

        .sidebar a {
            color: white;
            padding: 15px;
            display: block;
            text-decoration: none;
            transition: all 0.3s ease-in-out;

        }

        .sidebar a:hover {
            background-color: #495057;
        }

        .content {
            flex-grow: 1;
            padding: 20px;
            background-color: #f8f9fa;
            overflow-y: auto;
        }
    </style>
</head>

<body>

    <!-- Sidebar -->
    <div class="sidebar">
        <h4 class="text-center">Admin Dashboard</h4>
        <a href="?page=system_overview"><i class="fas fa-chart-line"></i> System Overview</a>
        <a href="?page=user_management"><i class="fas fa-users"></i> User Management</a>
        <a href="?page=request_management"><i class="fas fa-tasks"></i> Request Management</a>
        <a href="?page=reports_logs"><i class="fas fa-file-alt"></i> Reports & Logs</a>
        <a href="?page=system_settings"><i class="fas fa-cogs"></i> System Settings</a>
        <a href="?page=support_helpdesk"><i class="fas fa-life-ring"></i> Support/Help Desk</a>
        <a href="?page=activity_feed"><i class="fas fa-stream"></i> Activity Feed</a>
        <a href="../../../helpers/logout.php" onclick="return confirmLogout();"><i class="fas fa-sign-out-alt"></i> Logout</a>
    </div>

    <!-- Main Content -->
    <div class="content">
        <?php
        // Include the appropriate section based on the 'page' parameter
        $page = isset($_GET['page']) ? $_GET['page'] : 'system_overview';

        $allowed_pages = [
            'system_overview',
            'user_management',
            'request_management',
            'reports_logs',
            'system_settings',
            'support_helpdesk',
            'activity_feed'
        ];

        if (in_array($page, $allowed_pages)) {
            include $page . '.php';
        } else {
            echo "<h1>Page Not Found</h1>";
        }
        ?>
    </div>

    <!-- Bootstrap JS & dependencies -->
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.10.2/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.min.js"></script>
</body>

</html>