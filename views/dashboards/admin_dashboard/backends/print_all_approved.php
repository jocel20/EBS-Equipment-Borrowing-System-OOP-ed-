<?php
require_once('../../../../libs/fpdf/fpdf.php'); // Update path to FPDF
require_once __DIR__ . '/../../../../database/Database.php';
require_once __DIR__ . '/../../../../models/Request.php';

// Initialize database connection
$database = new Database();
$db = $database->connect();
$request = new Request($db);

// Check if request_id is passed
if (isset($_GET['request_ids'])) {
    $request_ids = explode(',', $_GET['request_ids']);
    $data = $request->getRequestsByIds($request_ids);

    if ($data) {
        // Initialize PDF
        $pdf = new FPDF();
        $pdf->SetAutoPageBreak(true, 10);

        foreach ($data as $row) {
            $pdf->AddPage();
            $pdf->SetFont('Arial', 'B', 24);
            $pdf->Cell(0, 10, 'Request ID: ' . $row['request_id'], 0, 1);
            $pdf->SetFont('Arial', '', 16);
            $pdf->Cell(0, 10, 'File Name: ' . $row['file_name'], 0, 1);
            $pdf->Cell(0, 10, 'Uploaded by: ' . $row['first_name'] . ' ' . $row['last_name'], 0, 1);
            $pdf->Cell(0, 10, 'Date: ' . date('F j, Y', strtotime($row['request_date'])), 0, 1);

            $letterImagePath = '../../../../uploads/' . $row['file_path'];
            $filePath = __DIR__ . '/../../../../uploads/' . $letterImagePath;
            $fileMime = mime_content_type($filePath);

            if ($fileMime === 'image/png' || $fileMime === 'image/jpeg') {
                $pdf->Image($filePath, 10, 60, 190, 0);
            } else {
                throw new Exception('Unsupported image type: ' . $fileMime);
            }
        }

        // Output the PDF for download
        $pdf->Output('D', "All_Approved_Requests.pdf");
        exit;
    } else {
        echo "Requests not found.";
    }
}
