<?php
require_once '../../../../database/Database.php';

$conn = (new Database())->connect();

$result = $conn->query("SELECT COUNT(*) AS total, MONTHNAME(request_date) AS month 
                        FROM borrow_request 
                        GROUP BY MONTH(request_date)");

$trends = array();
$trends['labels'] = array();
$trends['values'] = array();

while ($row = $result->fetch_assoc()) {
    $trends['labels'][] = $row['month'];
    $trends['values'][] = $row['total'];
}

echo json_encode($trends);
?>