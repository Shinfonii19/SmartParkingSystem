<?php
require('../fpdf/fpdf.php'); // Include FPDF library

// Retrieve the selected date
$selectedDate = isset($_GET['date']) ? $_GET['date'] : date('Y-m-d');

// Database connection
try {
    $pdo = new PDO('mysql:host=localhost;dbname=parktb', 'root', '');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Prepare and execute SQL query
    $sql = "SELECT opelogs.log_ID, usertb.user_EID, usertb.user_name, usertb.user_role, opelogs.time_in, opelogs.time_out 
            FROM opelogs 
            INNER JOIN usertb ON opelogs.user_ID = usertb.user_ID
            WHERE opelogs.time_in LIKE CONCAT(:selectedDate, '%')";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':selectedDate', $selectedDate);
    $stmt->execute();
    $results = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Create PDF
    $pdf = new FPDF();
    $pdf->AddPage();

    $pdf->Image('../img/sm.png',10,10,30,30);
    $pdf->SetFont('Arial','B',22);
    $pdf->Cell(190,7,'USER LOGS REPORT',0,1,'C');
    $pdf->SetFont('Arial','B',12);
    $pdf->Cell(10,2,'',0,1);
    $pdf->Cell(190,5,'SM CITY PARKING MANAGEMENT SYSTEM',0,1,'C');
    $pdf->Cell(190,5,'MC-ARTHUR KARUHATAN NCR, THIRD',0,1,'C');
    $pdf->Cell(190,5,'DISTRICT CITY OF VALENZUELA',0,1,'C');
    $pdf->SetFont('Arial','B',12);
    $pdf->Cell(190,5,'003058789-037',0,1,'C');
    $pdf->SetFont('Arial', 'B', 16);
    $pdf->Cell(190, 10, '' . date('Y-m-d', strtotime($selectedDate)), 0, 1, 'C');
    $pdf->Cell(190,5,'USER LOGS',0,1,'C');
    $pdf->Cell(10,7,'____________________________________________________________________________    ',0,1);

    $pdf->Ln(10);

    if ($results) {
        $pdf->SetFont('Arial', 'B', 12);
        $pdf->Cell(15, 10, 'Log ID', 1, 0, 'C');
        $pdf->Cell(30, 10, 'Employee ID', 1, 0, 'C');
        $pdf->Cell(35, 10, 'Name', 1, 0, 'C');
        $pdf->Cell(22, 10, 'Role', 1, 0, 'C');
        $pdf->Cell(44, 10, 'Time In', 1, 0, 'C');
        $pdf->Cell(44, 10, 'Time Out', 1, 1, 'C');

        foreach ($results as $row) {
            $pdf->Cell(15, 10, $row['log_ID'], 1, 0, 'C');
            $pdf->Cell(30, 10, $row['user_EID'], 1, 0, 'C');
            $pdf->Cell(35, 10, $row['user_name'], 1, 0, 'C');
            $pdf->Cell(22, 10, $row['user_role'], 1, 0, 'C');
            $pdf->Cell(44, 10, $row['time_in'], 1, 0, 'C');
            $pdf->Cell(44, 10, $row['time_out'], 1, 1, 'C');
        }
    } else {
        $pdf->Cell(190, 10, 'No records found for the selected date.', 1, 1, 'C');
    }

    // Output PDF
    $pdf->Output('D', 'User_Logs_Report_' . date('Y_m_d', strtotime($selectedDate)) . '.pdf'); // Force download

} catch (PDOException $e) {
    echo 'Database error: ' . $e->getMessage();
}
?>
