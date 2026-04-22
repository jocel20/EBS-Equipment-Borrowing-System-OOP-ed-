<?php
require_once '../../../../database/Database.php';

$conn = (new Database())->connect();

$result = $conn->query("SELECT request_id, COUNT(*) AS total 
                        FROM borrow_request 
                        GROUP BY request_id 
                        ORDER BY total DESC 
                        LIMIT 10");

$topItems = array();
$topItems['labels'] = array();
$topItems['values'] = array();

while ($row = $result->fetch_assoc()) {
    $topItems['labels'][] = $row['request_id'];
    $topItems['values'][] = $row['total'];
}

echo json_encode($topItems);
?>