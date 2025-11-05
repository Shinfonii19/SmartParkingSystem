<?php
require('../fpdf/fpdf.php'); // Include FPDF library

// Retrieve the selected date
$selectedDate = isset($_GET['date']) ? $_GET['date'] : date('Y-m-d');

// Database connection
try {
    $pdo = new PDO('mysql:host=localhost;dbname=parktb', 'root', '');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Prepare and execute SQL query
    $sql = "SELECT r_ID, plate_no, price, time_in, time_out FROM precord WHERE date = :selectedDate";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':selectedDate', $selectedDate);
    $stmt->execute();
    $results = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Create PDF
    $pdf = new FPDF();
    $pdf->AddPage();

    $pdf->Image('img/sm.png',10,10,30,30);
    $pdf->SetFont('Arial','B',22);
    $pdf->Cell(190,7,'PARKING RECORDS REPORT',0,1,'C');
    $pdf->SetFont('Arial','B',12);
    $pdf->Cell(10,2,'',0,1);
    $pdf->Cell(190,5,'SM CITY VALENZUELA',0,1,'C');
    $pdf->Cell(190,5,'MC-ARTHUR KARUHATAN NCR, THIRD',0,1,'C');
    $pdf->Cell(190,5,'DISTRICT CITY OF VALENZUELA',0,1,'C');
    $pdf->SetFont('Arial','B',12);
    $pdf->Cell(190,5,'003058789-037',0,1,'C');
    $pdf->SetFont('Arial', 'B', 16);
    $pdf->Cell(190, 10, '' . date('Y-m-d', strtotime($selectedDate)), 0, 1, 'C');
    $pdf->Cell(10,7,'____________________________________________________________________________    ',0,1);

    $pdf->Ln(10);

    if ($results) {
        $pdf->SetFont('Arial', 'B', 12);
        $pdf->Cell(18, 10, 'ID', 1, 0, 'C');
        $pdf->Cell(32, 10, 'Plate No', 1, 0, 'C');
        $pdf->Cell(24, 10, 'Price', 1, 0, 'C');
        $pdf->Cell(58, 10, 'Time In', 1, 0, 'C');
        $pdf->Cell(58, 10, 'Time Out', 1, 1, 'C');

        foreach ($results as $row) {
            $pdf->Cell(18, 10, $row['r_ID'], 1, 0, 'C');
            $pdf->Cell(32, 10, $row['plate_no'], 1, 0, 'C');
            $pdf->Cell(24, 10, $row['price'], 1, 0, 'C');
            $pdf->Cell(58, 10, $row['time_in'], 1, 0, 'C');
            $pdf->Cell(58, 10, $row['time_out'], 1, 1, 'C');
        }
    } else {
        $pdf->Cell(190, 10, 'No records found for the selected date.', 1, 1, 'C');
    }

    // Output PDF
    $pdf->Output('D', 'Parking_Report_' . date('Y_m_d', strtotime($selectedDate)) . '.pdf'); // Force download

} catch (PDOException $e) {
    echo 'Database error: ' . $e->getMessage();
}
?>
