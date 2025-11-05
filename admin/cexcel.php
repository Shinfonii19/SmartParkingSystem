<?php

// Database connection
$pdo = new PDO('mysql:host=localhost;dbname=parktb', 'root', '');
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// Get selected month and year from the POST parameter
$selectedMonthYear = isset($_GET['month_year']) ? $_GET['month_year'] : date('Y-m');

// Calculate start and end dates for the selected month
$dateFrom = date('Y-m-01', strtotime($selectedMonthYear)); 
$dateTo = date('Y-m-t', strtotime($selectedMonthYear));

// Fetch report data
$sql = "SELECT date, COUNT(date) AS NUMBER, SUM(price) AS total FROM precord WHERE date BETWEEN :dateFrom AND :dateTo GROUP BY date";
$stmt = $pdo->prepare($sql);
$stmt->bindParam(':dateFrom', $dateFrom);
$stmt->bindParam(':dateTo', $dateTo);
$stmt->execute();
$results = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Generate Excel XML file
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment; filename="Collection_Report_' . $dateFrom . '_to_' . $dateTo . '.xlsx"');

// Start XML
echo '<?xml version="1.0" encoding="UTF-8"?>
<Workbook xmlns="urn:schemas-microsoft-com:office:spreadsheet"
  xmlns:o="urn:schemas-microsoft-com:office:office"
  xmlns:x="urn:schemas-microsoft-com:office:excel"
  xmlns:ss="urn:schemas-microsoft-com:office:spreadsheet"
  xmlns:html="http://www.w3.org/TR/REC-html40">';

// Start worksheet
echo '<Worksheet ss:Name="Collection Report"><Table>';

// Write headers
echo '<Row>';
echo '<Cell><Data ss:Type="String">Date</Data></Cell>';
echo '<Cell><Data ss:Type="String">Total Park</Data></Cell>';
echo '<Cell><Data ss:Type="String">Total Money</Data></Cell>';
echo '</Row>';

// Write data
foreach ($results as $row) {
    echo '<Row>';
    echo '<Cell><Data ss:Type="String">' . htmlspecialchars($row['date']) . '</Data></Cell>';
    echo '<Cell><Data ss:Type="Number">' . $row['NUMBER'] . '</Data></Cell>';
    echo '<Cell><Data ss:Type="Number">' . $row['total'] . '</Data></Cell>';
    echo '</Row>';
}

// End worksheet and workbook
echo '</Table></Worksheet></Workbook>';
