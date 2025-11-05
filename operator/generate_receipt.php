<?php
require('../fpdf/fpdf.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $ticketNumber = $_POST['ticket_number'];
    $plateNumber = $_POST['plate_number'];
    $location = $_POST['location'];
    $timeIn = $_POST['time_in'];
    $amountDue = $_POST['amount_due'];
    $payment = $_POST['payment'];
    $change = $_POST['change'];

    class PDF extends FPDF {
        function Footer() {
            $this->SetY(-15);
            $this->SetFont('Arial', 'I', 8);
            $this->Cell(0, 10, 'Page ' . $this->PageNo(), 0, 0, 'C');
        }
    }

    $pdf = new PDF();
    $pdf->AddPage();
    $pdf->SetFont('Arial', '', 12);
    $pdf->SetFont('Arial','B',12);
    $pdf->Cell(10,2,'',0,1);
    $pdf->Cell(190,7,'PARKING COLLECTION REPORT',0,1,'C');
    $pdf->Cell(190,5,'SM CITY VALENZUELA',0,1,'C');
    $pdf->Cell(190,5,'MC-ARTHUR KARUHATAN NCR, THIRD',0,1,'C');
    $pdf->Cell(190,5,'DISTRICT CITY OF VALENZUELA',0,1,'C');
    $pdf->SetFont('Arial','B',12);
    $pdf->Cell(190,5,'003058789-037',0,1,'C');
    $pdf->Ln(10);
    $pdf->Cell(10,7,'________________________________________________________________________________',0,1);
    

    $pdf->Cell(0, 10, "Ticket Number: $ticketNumber", 0, 1);
    $pdf->Cell(0, 10, "Plate Number: $plateNumber", 0, 1);
    $pdf->Cell(0, 10, "Time In: $timeIn", 0, 1);
    $pdf->Cell(0, 10, "Location: $location", 0, 1);
    $pdf->Ln(10);

    $pdf->Cell(0, 10, "Cashier: $name", 0, 1);
    $pdf->Cell(0, 10, "Amount Due: $amountDue", 0, 1);
    $pdf->Cell(0, 10, "Payment: $payment", 0, 1);
    $pdf->Cell(0, 10, "Change: $change", 0, 1);
    $pdf->Ln(10);
    $pdf->Cell(10,7,'________________________________________________________________________________',0,1);
    
    $pdf->Cell(0, 10, 'Thank you and Drive Safe!', 0, 1, 'C');

    $pdf->Output();
} else {
    echo 'Invalid request method.';
}
?>

