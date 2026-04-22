<?php
require_once __DIR__ . '/../database/Database.php';

class Request {
    private $conn;
    private $table = 'borrow_request';

    public function __construct($db) {
        $this->conn = $db;
    }

    // New method to get the 'pending' status ID
    public function getPendingStatusId() {
        $query = "SELECT status_id FROM status WHERE status = 'pending'";
        $result = $this->conn->query($query);

        if ($result && $row = $result->fetch_assoc()) {
            return $row['status_id'];
        } else {
            return null; // Handle if 'pending' status is not found
        }
    }

    public function createRequest($user_id, $file_name, $file_path, $status_id) {
        $query = "INSERT INTO " . $this->table . " (user_id, file_name, file_path, status_id, uploaded_at, request_date) VALUES (?, ?, ?, ?, NOW(), CURDATE())";

        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("issi", $user_id, $file_name, $file_path, $status_id);

        return $stmt->execute();
    }

    public function markAsSeen($request_id, $role) {
        $column = $role === 'IT Coordinator' ? 'coordinator_seen' : 'director_seen';
        $query = "UPDATE " . $this->table . " SET " . $column . " = 1 WHERE request_id = ?";

        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("i", $request_id);

        return $stmt->execute();
    }

    public function markAsSeenDirector($request_id, $role) {
        $column = $role === 'Director' ? 'director_seen' : 'coordinator_seen'; // Fixed logic
        $query = "UPDATE " . $this->table . " SET " . $column . " = 1 WHERE request_id = ?";
    
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("i", $request_id);
    
        return $stmt->execute();
    }    

    public function updateStatusToApproved($request_id){
        // Fetch the status ID for "Approved"
        $query = "SELECT status_id FROM status WHERE status = 'Approved'";
        $result = $this->conn->query($query);
    
        if ($result && $result->num_rows > 0) {
            $row = $result->fetch_assoc();
            $approved_status_id = $row['status_id'];
    
            // Update the borrow request status
            $stmt = $this->conn->prepare("UPDATE borrow_request SET status_id = ?, decision_date = NOW() WHERE request_id = ?");
            $stmt->bind_param("ii", $approved_status_id, $request_id);
    
            if ($stmt->execute()) {
                return true; // Update successful
            }
        }
        return false; // Update failed
    }
    public function getAllRequests() {
        $query = "
            SELECT br.*, s.status, CONCAT(u.first_name, ' ', u.last_name) AS full_name, n.note_text
            FROM borrow_request br
            JOIN status s ON br.status_id = s.status_id
            JOIN users u ON br.user_id = u.user_id
            LEFT JOIN notes n ON br.request_id = n.request_id
            ORDER BY br.uploaded_at DESC
        ";
        $result = $this->conn->query($query);

        $requests = [];
        while ($row = $result->fetch_assoc()) {
            $requests[] = $row;
        }
        return $requests;
    }

    public function getRequestDetails($request_id) {
        $query = "
            SELECT br.file_name, br.file_path, n.note_text, s.status
            FROM borrow_request br
            LEFT JOIN notes n ON br.request_id = n.request_id
            JOIN status s ON br.status_id = s.status_id
            WHERE br.request_id = ?
        ";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("i", $request_id);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }

    public function getRequestById($id) {
        $query = "
            SELECT br.*, n.note_text
            FROM borrow_request br
            LEFT JOIN notes n ON br.request_id = n.request_id
            WHERE br.request_id = ?
        ";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }
    
    

    public function updateRequestStatus($requestId, $status) {
        // Ensure valid status by checking against allowed statuses
        $allowedStatuses = ['returned', 'declined', 'approved', 'rejected'];
        if (!in_array($status, $allowedStatuses)) {
            error_log("Invalid status: $status");
            return false;
        }

        // Get the status_id for the given status
        $query = "SELECT status_id FROM status WHERE status = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param('s', $status);

        if (!$stmt->execute()) {
            error_log("Failed to fetch status_id for status: $status");
            return false;
        }

        $result = $stmt->get_result();
        $statusId = $result->fetch_assoc()['status_id'];

        if (!$statusId) {
            error_log("Status not found: $status");
            return false;
        }

        // Update the borrow_request status
        $query = "UPDATE borrow_request SET status_id = ?, decision_date = NOW() WHERE request_id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param('ii', $statusId, $requestId);

        if (!$stmt->execute()) {
            error_log("Failed to update borrow_request for Request ID: $requestId");
            return false;
        }

        error_log("Successfully updated borrow_request for Request ID: $requestId with status_id: $statusId");
        return true;
    }



    public function exportRequests() {
        $query = "SELECT * FROM " . $this->table;
        return mysqli_query($this->conn, $query);
    }

    public function getRequestsByStatus($status) {
        $query = "SELECT * FROM " . $this->table . " WHERE status_id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param('i', $status);
        $stmt->execute();
        $result = $stmt->get_result();
        $requests = [];
        while ($row = $result->fetch_assoc()) {
            $requests[] = $row;
        }
        return $requests;
    }

    public function getStatusIdByName($statusName) {
        $query = "SELECT status_id FROM status WHERE status = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("s", $statusName);
        $stmt->execute();
        $result = $stmt->get_result();
    
        if ($row = $result->fetch_assoc()) {
            return $row['status_id'];
        }
        return null;
    }

    // Add a note to a specific request
    public function addNoteToRequest($request_id, $note_text) {
        if (!$request_id || !$note_text) {
            return ['success' => false, 'message' => 'Invalid request or note.'];
        }

        $query = "INSERT INTO notes (request_id, note_text) VALUES (?, ?)";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("is", $request_id, $note_text);

        if ($stmt->execute()) {
            return ['success' => true, 'message' => 'Note added successfully.'];
        }
        return ['success' => false, 'message' => 'Database error.'];
    }

    // Add function getNote
    public function getNote($request_id) {
        $query = "SELECT n.note_text FROM notes n JOIN borrow_request br ON n.request_id = br.request_id WHERE br.request_id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("i", $request_id);
        $stmt->execute();
        $result = $stmt->get_result();
    
        if ($row = $result->fetch_assoc()) {
            return $row['note_text'];
        }
        return null;
    }

    function convertToJpeg($filePath){
        if (!function_exists('imagecreatefrompng')) {
            throw new Exception('GD extension is not enabled. Enable GD or use JPEG images.');
        }
    
        $img = imagecreatefrompng($filePath);
        $jpegPath = str_replace('.png', '.jpg', $filePath);
        imagejpeg($img, $jpegPath, 100); // Save as JPEG
        imagedestroy($img);
        return $jpegPath;
    }
    


    public function getPendingRequestsForDirector() {
        $query = "
            SELECT br.request_id, br.file_name, br.file_path, s.status, br.request_date, 
                   CONCAT(u.first_name, ' ', u.middle_name, ' ', u.last_name) AS full_name 
            FROM borrow_request AS br
            LEFT JOIN users AS u ON br.user_id = u.user_id
            LEFT JOIN status AS s ON br.status_id = s.status_id
            WHERE br.director_seen = 0 AND br.coordinator_seen = 1
            ORDER BY br.request_date DESC";
        $result = $this->conn->query($query);
    
        $requests = [];
        while ($row = $result->fetch_assoc()) {
            $requests[] = $row;
        }
        return $requests;
    }    
        
    
}
?>