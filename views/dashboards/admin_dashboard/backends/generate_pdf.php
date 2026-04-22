<?php
require_once('../../../../libs/fpdf/fpdf.php'); // Update path to FPDF
require_once __DIR__ . '/../../../../models/Request.php';
require_once __DIR__ . '/../../../../database/Database.php';
require_once __DIR__ . '/../../../../models/User.php';

// Initialize database connection
$database = new Database();
$db = $database->connect();
$request = new Request($db);
$user = new User($db);

// Check if request_id is passed
if (isset($_GET['request_id'])) {
    $request_id = $_GET['request_id'];

    // Fetch request details from the database
    $data = $request->getRequestById($request_id);

    if ($data) {
        $letterImagePath = '../../../../uploads/' . $data['file_path'];
        $note = $request->getNote($request_id);
        $users = $user->fetchUsers();

        // Find the user information for the request
        $userInfo = array_filter($users, function($u) use ($data) {
            return $u['user_id'] == $data['user_id'];
        });
        $userInfo = reset($userInfo);

        // Initialize PDF
        $pdf = new FPDF();
        $pdf->AddPage();

        // Page 1: Add the image of the letter
        $filePath = __DIR__ . '/../../../../uploads/' . $data['file_path'];
        $fileMime = mime_content_type($filePath);

        if ($fileMime === 'image/png' || $fileMime === 'image/jpeg') {
            $pdf->Image($filePath, 10, 10, 190, 0);
        } else {
            throw new Exception('Unsupported image type: ' . $fileMime);
        }

        // Page 2: Add the note
        $pdf->AddPage();
        $pdf->SetFont('Arial', 'B', 16);
        $pdf->Cell(0, 10, 'Note:', 0, 1);
        $pdf->SetFont('Arial', '', 12);
        $pdf->SetAutoPageBreak(true, 10);
        $pdf->MultiCell(0, 10, wordwrap($note, 80));

        // Add student name and ID number
        if ($userInfo) {
            $pdf->Ln(10);
            $pdf->SetFont('Arial', 'B', 12);
            $pdf->Cell(0, 10, 'Student Name: ' . $userInfo['first_name'] . ' ' . $userInfo['last_name'], 0, 1);
            $pdf->Cell(0, 10, 'ID Number: ' . $userInfo['id_number'], 0, 1);
        }

        // Output the PDF for download
        $pdf->Output('D', "Request_{$request_id}.pdf");
        exit;
    } else {
        echo "Request not found.";
    }
} else {
    echo "Invalid request.";
}
?>

