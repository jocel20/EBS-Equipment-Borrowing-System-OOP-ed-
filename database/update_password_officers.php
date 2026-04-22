<?php

include '../../database/db_connection.php';

// Check if database connection was successful
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Update passwords for ICT Coordinator, Director, and ICT Staff
$coordinator_id_number = "113914";
$director_id_number = "125149";
$staff_id_number = "182519";

$coordinator_password = password_hash($coordinator_id_number, PASSWORD_DEFAULT);
$director_password = password_hash($director_id_number, PASSWORD_DEFAULT);
$staff_password = password_hash($staff_id_number, PASSWORD_DEFAULT);

$stmt = $conn->prepare("UPDATE users SET password = ? WHERE id_number = ?");
$stmt->bind_param("ss", $coordinator_password, $coordinator_id_number);
$stmt->execute();

$stmt->bind_param("ss", $director_password, $director_id_number);
$stmt->execute();

$stmt->bind_param("ss", $staff_password, $staff_id_number);
$stmt->execute();

$conn->close();
?>