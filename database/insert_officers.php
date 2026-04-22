<?php
// Database connection
$host = "localhost";
$user = "root";
$pass = "";
$db = "borrow_system";
$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Function to insert user and login data
function insertOfficer($conn, $id_number, $first_name, $middle_name, $last_name, $role_id) {
    // Insert into users table
    $stmtUser = $conn->prepare("INSERT INTO users (id_number, first_name, middle_name, last_name, role_id, created_at) VALUES (?, ?, ?, ?, ?, NOW())");
    $stmtUser->bind_param("ssssi", $id_number, $first_name, $middle_name, $last_name, $role_id);
    $stmtUser->execute();

    // Get the inserted user_id
    $user_id = $conn->insert_id;

    // Insert into login table
    $hashed_password = password_hash($id_number, PASSWORD_DEFAULT); // Using ID number as default password
    $stmtLogin = $conn->prepare("INSERT INTO login (user_id, password) VALUES (?, ?)");
    $stmtLogin->bind_param("is", $user_id, $hashed_password);
    $stmtLogin->execute();

    $stmtUser->close();
    $stmtLogin->close();
}

// Insert ICT Coordinator
insertOfficer($conn, "113914", "Warnner", "", "Amin", 2);

// Insert Director
insertOfficer($conn, "125149", "Leni", "", "Añesco", 3);

// Insert ICT Staff
insertOfficer($conn, "182519", "Ernesto", "", "De Los Reyes", 4);

$conn->close();
?>