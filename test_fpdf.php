<?php
require_once 'libs/fpdf/fpdf.php';
require_once __DIR__ . '/models/Request.php';
require_once __DIR__ . '/database/Database.php';

// Initialize database connection
$database = new Database();
$db = $database->connect();
$request = new Request($db);

// Check if request_id is passed

     $request_id = 1;
     $data = $request->getRequestById($request_id);

     if ($data) {
         $letterImagePath = 'uploads/' . $data['file_path'];
         $note = $request->getNote($request_id);
 
         // Initialize PDF
         $pdf = new FPDF();
         $pdf->AddPage();
 
         // Page 1: Add the image of the letter
         $filePath = __DIR__ . '/uploads/' . $data['file_path'];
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
 
 
         // Output the PDF for download
         $pdf->Output('D', "Request_{$request_id}.pdf");
         exit;
     } else {
         echo "Request not found.";
     }
?>