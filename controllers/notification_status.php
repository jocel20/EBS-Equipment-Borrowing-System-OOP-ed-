<?php
session_start();
require_once '../database/Database.php';
require_once '../models/Notification.php';

// Database connection
$database = new Database();
$conn = $database->connect();

// Notification object
$notification = new Notification($conn);

// Fetch unread notification count
$unreadCount = $notification->getUnreadCount(); // Add this method in Notification.php

echo json_encode(['unreadCount' => $unreadCount]);
?>