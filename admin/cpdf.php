<?php
require('../fpdf/fpdf.php'); // Include FPDF library

// Retrieve the selected month and year
$monthYear = isset($_GET['month_year']) ? $_GET['month_year'] : date('Y-m');

// Database connection
try {
    $pdo = new PDO('mysql:host=localhost;dbname=parktb', 'root', '');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Prepare and execute SQL query
    $sql = "SELECT date, COUNT(date) AS NUMBER, SUM(price) AS total FROM precord WHERE DATE_FORMAT(date, '%Y-%m') = :monthYear GROUP BY date";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':monthYear', $monthYear);
    $stmt->execute();
    $results = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Create PDF
    $pdf = new FPDF();
    $pdf->AddPage();

    $pdf->Image('img/sm.png',10,10,30,30);
    $pdf->SetFont('Arial','B',22);
    $pdf->Cell(190,7,'PARKING COLLECTION REPORT',0,1,'C');
    $pdf->SetFont('Arial','B',12);
    $pdf->Cell(10,2,'',0,1);
    $pdf->Cell(190,5,'SM CITY VALENZUELA',0,1,'C');
    $pdf->Cell(190,5,'MC-ARTHUR KARUHATAN NCR, THIRD',0,1,'C');
    $pdf->Cell(190,5,'DISTRICT CITY OF VALENZUELA',0,1,'C');
    $pdf->SetFont('Arial','B',12);
    $pdf->Cell(190,5,'003058789-037',0,1,'C');
    $pdf->SetFont('Arial', 'B', 16);
    $pdf->Cell(190, 10, '' . date('Y', strtotime($monthYear)) . ' - ' . date('m', strtotime($monthYear)), 0, 1, 'C');
    $pdf->Cell(10,7,'________________________________________________________________________________',0,1);
    

    
    $pdf->Ln(10);

    if ($results) {
        $pdf->SetFont('Arial', 'B', 12);
        $pdf->Cell(63, 10, 'DATE', 1, 0, 'C');
        $pdf->Cell(63, 10, 'TOTAL PARK', 1, 0, 'C');
        $pdf->Cell(63, 10, 'TOTAL COLLECTION', 1, 1, 'C');

        foreach ($results as $row) {
            $pdf->Cell(63, 10, $row['date'], 1, 0, 'C');
            $pdf->Cell(63, 10, $row['NUMBER'], 1, 0, 'C');
            $pdf->Cell(63, 10, $row['total'], 1, 1, 'C');
        }
    } else {
        $pdf->Cell(190, 10, 'No records found for the selected month.', 1, 1, 'C');
    }

    // Output PDF
    $pdf->Output('D', 'Collection_Report_' . date('Y_m', strtotime($monthYear)) . '.pdf'); // Force download

} catch (PDOException $e) {
    echo 'Database error: ' . $e->getMessage();
}
?>
