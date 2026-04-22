<?php
require_once __DIR__ . '/../../../database/Database.php';
require_once __DIR__ . '/../../../models/Notification.php';

// Database connection
$db = new Database();
$conn = $db->connect();

// Initialize the Notification class
$notification = new Notification($conn);

// Fetch notifications
$notifications = $notification->getNotificationsForAdmin();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Activity Feed</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container my-4">
    <h2>Activity Feed</h2>
    <ul class="list-group">
        <?php if (!empty($notifications)) : ?>
            <?php foreach ($notifications as $notification) : ?>
                <li class="list-group-item">
                    <?= htmlspecialchars($notification['created_at']) ?>: <?= htmlspecialchars($notification['message']) ?>
                </li>
            <?php endforeach; ?>
        <?php else : ?>
            <li class="list-group-item">No activity to display.</li>
        <?php endif; ?>
    </ul>
</div>
</body>
</html>