<?php
require_once 'Database.php';

$conn = (new Database())->connect();

$result = $conn->query("SELECT borrow_request.*, users.first_name, users.last_name, status.status 
                        FROM borrow_request
                        INNER JOIN users ON borrow_request.user_id = users.user_id
                        INNER JOIN status ON borrow_request.status_id = status.status_id");

$requests = [];
while ($row = $result->fetch_assoc()) {
    $requests[] = $row;
}

echo json_encode($requests);
?>