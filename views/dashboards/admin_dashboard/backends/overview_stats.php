<?php
require_once '../../../../database/Database.php';

class OverviewStats {
    private $conn;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function fetchStats() {
        $stats = [
            'total_requests' => 0,
            'approved_requests' => 0,
            'pending_requests' => 0,
            'returned_items' => 0
        ];

        try {
            // Total borrow requests
            $stmt = $this->conn->prepare("SELECT COUNT(*) AS total FROM borrow_request");
            $stmt->execute();
            $result = $stmt->get_result();
            $stats['total_requests'] = $result->fetch_assoc()['total'];

            // Approved requests
            $stmt = $this->conn->prepare("SELECT COUNT(*) AS total FROM borrow_request WHERE status_id = (SELECT status_id FROM status WHERE status = 'approved')");
            $stmt->execute();
            $result = $stmt->get_result();
            $stats['approved_requests'] = $result->fetch_assoc()['total'];

            // Pending requests
            $stmt = $this->conn->prepare("SELECT COUNT(*) AS total FROM borrow_request WHERE status_id = (SELECT status_id FROM status WHERE status = 'pending')");
            $stmt->execute();
            $result = $stmt->get_result();
            $stats['pending_requests'] = $result->fetch_assoc()['total'];

            // Returned items (custom logic, adapt if needed)
            $stmt = $this->conn->prepare("SELECT COUNT(*) AS total FROM borrow_request WHERE status_id = (SELECT status_id FROM status WHERE status = 'returned')");
            $stmt->execute();
            $result = $stmt->get_result();
            $stats['returned_items'] = $result->fetch_assoc()['total'];
        } catch (Exception $e) {
            error_log("Error fetching overview stats: " . $e->getMessage());
        }

        return $stats;
    }
}

// Initialize the database connection
$db = (new Database())->connect();
$overviewStats = new OverviewStats($db);
echo json_encode($overviewStats->fetchStats());
?>