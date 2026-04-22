<?php
require_once __DIR__ . '/../database/Database.php';

class User {
    private $conn;
    private $table = 'users';

    public function __construct($db) {
        $this->conn = $db;
    }

    public function signup($id_number, $first_name, $middle_name, $last_name, $yearlevel_id, $course_id, $role_id, $password) {
        $query = "INSERT INTO " . $this->table . " (id_number, first_name, middle_name, last_name, yearlevel_id, course_id, role_id, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, NOW())";
        
        $stmt = $this->conn->prepare($query);
    
        // Hash the password
        $password_hashed = password_hash($password, PASSWORD_BCRYPT);
    
        // Bind parameters
        $stmt->bind_param('ssssiii', $id_number, $first_name, $middle_name, $last_name, $yearlevel_id, $course_id, $role_id);
    
        // Execute the query and add the password to the login table
        if ($stmt->execute()) {
            $user_id = $this->conn->insert_id;
            $loginQuery = "INSERT INTO login (user_id, password) VALUES (?, ?)";
            $loginStmt = $this->conn->prepare($loginQuery);
            $loginStmt->bind_param('is', $user_id, $password_hashed);
            return $loginStmt->execute();
        }
    
        return false;
    }    

    public function login($id_number, $password) {
        $query = "SELECT u.user_id, l.password, u.role_id FROM " . $this->table . " u JOIN login l ON u.user_id = l.user_id WHERE u.id_number = ? LIMIT 1";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param('s', $id_number);
        $stmt->execute();
        $stmt->store_result();
        $stmt->bind_result($user_id, $stored_password, $role_id);
        
        if ($stmt->num_rows > 0) {
            $stmt->fetch();
            if (password_verify($password, $stored_password)) {
                return [
                    'user_id' => $user_id,
                    'role_id' => $role_id
                ];
            }
        }
        
        return false;
    }
    // Fetch all users
    public function fetchUsers() {
        $query = "
            SELECT u.user_id, u.first_name, u.last_name, u.id_number, r.roles 
            FROM {$this->table} u
            INNER JOIN role r ON u.role_id = r.role_id
        ";
    
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        $result = $stmt->get_result(); // Fetch result set for MySQLi
    
        // Fetch all rows as an associative array
        $users = [];
        while ($row = $result->fetch_assoc()) {
            $users[] = $row;
        }
    
        return $users;
    }    

    // Add new user
    public function addUser($id_number, $first_name, $middle_name, $last_name, $yearlevel_id, $course_id, $role_id, $password) {
        // Begin transaction
        $this->conn->begin_transaction();
    
        try {
            $query = "INSERT INTO " . $this->table . " (id_number, first_name, middle_name, last_name, yearlevel_id, course_id, role_id, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, NOW())";
            
            $stmt = $this->conn->prepare($query);
    
            // Hash the password
            $password_hashed = password_hash($password, PASSWORD_BCRYPT);
    
            // Bind parameters
            $stmt->bind_param('ssssiii', $id_number, $first_name, $middle_name, $last_name, $yearlevel_id, $course_id, $role_id);
    
            if ($stmt->execute()) {
                $user_id = $this->conn->insert_id;
    
                $loginQuery = "INSERT INTO login (user_id, password) VALUES (?, ?)";
                $loginStmt = $this->conn->prepare($loginQuery);
                $loginStmt->bind_param('is', $user_id, $password_hashed);
    
                if ($loginStmt->execute()) {
                    // Commit transaction if both inserts succeed
                    $this->conn->commit();
                    return true;
                }
            }
            
            // Rollback on failure
            $this->conn->rollback();
        } catch (Exception $e) {
            $this->conn->rollback();
        }
    
        return false;
    }

}
?>
