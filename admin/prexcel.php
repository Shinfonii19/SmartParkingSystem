<?php

// Function to generate Excel file
function generateExcel($date, $reportData) {
    // Set headers for Excel file
    header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    header('Content-Disposition: attachment;filename="Parking_Report_' . $date . '.xlsx"');
    header('Cache-Control: max-age=0');

    // Start Excel file
    echo '<?xml version="1.0" encoding="UTF-8"?>
    <Workbook xmlns="urn:schemas-microsoft-com:office:spreadsheet"
             xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance"
             xmlns:x="urn:schemas-microsoft-com:office:excel"
             xmlns:ss="urn:schemas-microsoft-com:office:spreadsheet"
             xmlns:html="http://www.w3.org/TR/REC-html40">
    <Worksheet ss:Name="Parking Report">
        <Table>';

    // Add headers row
    echo '<Row>';
    echo '<Cell><Data ss:Type="String">ID</Data></Cell>';
    echo '<Cell><Data ss:Type="String">Plate No</Data></Cell>';
    echo '<Cell><Data ss:Type="String">Price</Data></Cell>';
    echo '<Cell><Data ss:Type="String">Time In</Data></Cell>';
    echo '<Cell><Data ss:Type="String">Time Out</Data></Cell>';
    echo '</Row>';

    // Add data rows
    foreach ($reportData as $row) {
        echo '<Row>';
        echo '<Cell><Data ss:Type="String">' . $row['r_ID'] . '</Data></Cell>';
        echo '<Cell><Data ss:Type="String">' . $row['plate_no'] . '</Data></Cell>';
        echo '<Cell><Data ss:Type="String">' . $row['price'] . '</Data></Cell>';
        echo '<Cell><Data ss:Type="String">' . $row['time_in'] . '</Data></Cell>';
        echo '<Cell><Data ss:Type="String">' . $row['time_out'] . '</Data></Cell>';
        echo '</Row>';
    }

    // End Excel file
    echo '</Table>
    </Worksheet>
    </Workbook>';
}

// Database connection
$pdo = new PDO('mysql:host=localhost;dbname=parktb', 'root', '');
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// Fetch report data
$date = isset($_GET['date']) ? $_GET['date'] : date('Y-m-d'); // Example date; replace with actual date
$sql = "SELECT r_ID, plate_no, price, time_in, time_out FROM precord WHERE date = :date";
$stmt = $pdo->prepare($sql);
$stmt->bindParam(':date', $date);
$stmt->execute();
$reportData = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Generate Excel file
generateExcel($date, $reportData);
