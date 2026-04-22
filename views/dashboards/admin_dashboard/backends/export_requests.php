<?php
require_once 'Database.php';

$conn = (new Database())->connect();

header('Content-Type: text/csv');
header('Content-Disposition: attachment;filename=borrow_requests.csv');

$output = fopen('php://output', 'w');
fputcsv($output, ['Request ID', 'User Name', 'Status', 'Date']);

$result = $conn->query("SELECT borrow_request.*, users.first_name, users.last_name, status.status 
                        FROM borrow_request
                        INNER JOIN users ON borrow_request.user_id = users.user_id
                        INNER JOIN status ON borrow_request.status_id = status.status_id");

while ($row = $result->fetch_assoc()) {
    fputcsv($output, [$row['request_id'], $row['first_name'] . ' ' . $row['last_name'], $row['status'], $row['request_date']]);
}

fclose($output);
?>