<?php
require_once __DIR__ . '/../database/Database.php';
class Notification {
    private $db;
    private $table = 'notifications';

    public function __construct($db) {
        $this->db = $db;
    }

    // Fetch notifications for Admin (IT Staff)
    public function getNotificationsForAdmin() {
        // Query to get all notifications for the Admin (IT Staff)
        $query = "SELECT notification_id, message, created_at, status 
                  FROM {$this->table} 
                  ORDER BY created_at DESC";
    
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        $result = $stmt->get_result();
        
        $notifications = [];
        while ($row = $result->fetch_assoc()) {
            $notifications[] = $row;
        }
    
        return $notifications;
    }    

    public function createNotification($request_id, $message) {
        $query = "INSERT INTO notifications (request_id, message, created_at, status) VALUES (?, ?, NOW(), 'unread')";
        $stmt = $this->db->prepare($query);
        $stmt->bind_param('is', $request_id, $message);
        return $stmt->execute();
    }

    public function getUnreadNotifications() {
        $query = "SELECT * FROM notifications WHERE status = 'unread' ORDER BY created_at DESC";
        $result = $this->db->query($query);
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function markAllAsRead() {
        $query = "UPDATE {$this->table} SET status = 'read' WHERE status = 'unread'";
        return $this->db->query($query);
    }

    public function getUnreadCount() {
        $query = "SELECT COUNT(*) as unreadCount FROM notifications WHERE status = 'unread'";
        $result = $this->db->query($query);
        $row = $result->fetch_assoc();
        return $row['unreadCount'];
    }
}
?>