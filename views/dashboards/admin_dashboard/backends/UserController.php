<?php
require_once __DIR__ . '/../../../../database/Database.php';

class UserController {
    private $db;

    public function __construct($db) {
        $this->db = $db;
    }

    // Fetch all users
    public function getAllUsers() {
        $result = $this->db->query("SELECT u.user_id, u.id_number, u.first_name, u.middle_name, u.last_name, r.roles, c.course_name, y.year_level 
            FROM users u
            JOIN role r ON u.role_id = r.role_id
            JOIN course c ON u.course_id = c.course_id
            JOIN year_level y ON u.yearlevel_id = y.yearlevel_id");
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    // Fetch roles, year levels, and courses
    public function fetchRoles() {
        $result = $this->db->query("SELECT * FROM role");
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function fetchYearLevels() {
        $result = $this->db->query("SELECT * FROM year_level");
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function fetchCourses() {
        $result = $this->db->query("SELECT * FROM course");
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    // Add a new user
    public function addUser($data) {
        $stmt = $this->db->prepare("INSERT INTO users (id_number, first_name, middle_name, last_name, yearlevel_id, course_id, role_id) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("isssiii", $data['id_number'], $data['first_name'], $data['middle_name'], $data['last_name'], $data['yearlevel_id'], $data['course_id'], $data['role_id']);
        $stmt->execute();

        // Insert into login table
        $user_id = $stmt->insert_id;
        $stmt = $this->db->prepare("INSERT INTO login (user_id, password) VALUES (?, ?)");
        $password_hash = password_hash($data['password'], PASSWORD_BCRYPT);
        $stmt->bind_param("is", $user_id, $password_hash);
        $stmt->execute();
    }

    // Edit a user
    public function editUser($data) {
        if (!isset($data['user_id'])) return false;
        
        $stmt = $this->db->prepare("UPDATE users SET first_name = ?, middle_name = ?, last_name = ?, yearlevel_id = ?, course_id = ?, role_id = ? WHERE user_id = ?");
        $stmt->bind_param("sssiiii", $data['first_name'], $data['middle_name'], $data['last_name'], $data['yearlevel_id'], $data['course_id'], $data['role_id'], $data['user_id']);
        return $stmt->execute();
    }

    // Delete a user
    public function deleteUser($user_id) {
        if (empty($user_id)) return false;

        // Delete from login table
        $stmt = $this->db->prepare("DELETE FROM login WHERE user_id = ?");
        $stmt->bind_param("i", $user_id);
        if (!$stmt->execute()) return false;

        $stmt = $this->db->prepare("DELETE FROM users WHERE user_id = ?");
        $stmt->bind_param("i", $user_id);
        if (!$stmt->execute()) return false;

        $stmt = $this->db->prepare("ALTER TABLE login AUTO_INCREMENT = 1");
        $stmt->execute();

        $stmt = $this->db->prepare("ALTER TABLE users AUTO_INCREMENT = 1");
        return $stmt->execute();

        return true;

        
    }

    public function getUserById($userId) {
        // Prepare the query
        $stmt = $this->db->prepare("SELECT * FROM users WHERE user_id = ?");
        $stmt->bind_param("i", $userId);
        $stmt->execute();

        // Fetch the result
        $result = $stmt->get_result();
        $user = $result->fetch_assoc();

        $stmt->close();
        return $user;
    }

}

// Initialize the database connection
$db = (new Database())->connect();
$userController = new UserController($db);

// Handle different actions based on the query parameter
if (isset($_GET['action'])) {
    switch ($_GET['action']) {
        case 'getUsers':
            echo json_encode($userController->getAllUsers());
            break;
        case 'getRoles':
            echo json_encode($userController->fetchRoles());
            break;
        case 'getYearLevels':
            echo json_encode($userController->fetchYearLevels());
            break;
        case 'getCourses':
            echo json_encode($userController->fetchCourses());
            break;
        case 'addUser':
            $data = json_decode(file_get_contents('php://input'), true);
            $userController->addUser($data);
            echo json_encode(['status' => 'success']);
            break;
        case 'editUser':
            $data = json_decode(file_get_contents('php://input'), true);
            if ($userController->editUser($data)) {  

                echo json_encode(['status' => 'success']);
            } else {
                echo json_encode(['status' => 'error']);
            }
            break;
        case 'deleteUser':
            $data = json_decode(file_get_contents('php://input'), true);
            if ($userController->deleteUser($data['user_id'])) {
                echo json_encode(['status' => 'success']);
            } else {
                echo json_encode(['status' => 'error']);
            }
            break;

        case 'getUser': // <--- ADD THIS CASE
            // Validate and sanitize the user_id
            $userId = intval($_GET['user_id']);
            
            // Fetch the user data from the database
            $user = $userController->getUserById($userId);
            
            // Check if user exists and send response
            if ($user) {
                echo json_encode($user);
            } else {
                echo json_encode([]);
            }
            break;
    }
}
?>