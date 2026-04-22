<?php

require_once '../../../../database/Database.php';

class RequestController {
    private $requestModel;

    public function __construct($requestModel) {
        $this->requestModel = $requestModel;
    }

    public function fetchAllRequests() {
        return $this->requestModel->getAllRequests();
    }

    public function changeRequestStatus($request_id, $statusName) {
        $status_id = $this->requestModel->getStatusIdByName($statusName);
        if ($status_id) {
            return $this->requestModel->updateRequestStatus($request_id, $status_id);
        }
        return false;
    }

    public function exportRequestsAsCSV() {
        $data = $this->requestModel->exportRequests();
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="requests.csv"');
        $output = fopen('php://output', 'w');
        fputcsv($output, ['Request ID', 'File Name', 'Status', 'Submitted By', 'Uploaded At']);
        while ($row = mysqli_fetch_assoc($data)) {
            fputcsv($output, $row);
        }
        fclose($output);
        exit;
    }
}

