<?php

try {
    // Database connection
    $pdo = new PDO('mysql:host=localhost;dbname=parktb', 'root', '');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Fetch user logs data
    $date = isset($_GET['date']) ? $_GET['date'] : date('Y-m-d'); // Example date; replace with actual date
    $sql = "SELECT opelogs.log_ID, usertb.user_EID, usertb.user_name, usertb.user_role, opelogs.time_in, opelogs.time_out 
            FROM opelogs 
            INNER JOIN usertb ON opelogs.op_ID = usertb.user_ID
            WHERE opelogs.time_in LIKE CONCAT(:date, '%')";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':date', $date);
    $stmt->execute();
    $userLogsData = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Check if there are any rows returned
    if (empty($userLogsData)) {
        // If no rows found, display a message
        echo "No data found for the selected date.";
        exit; // Stop further execution
    }

    // Function to generate Excel file for user logs
    function generateUserLogsExcel($date, $userLogsData) {
        // Set headers for Excel file
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="User_Logs_Report_' . $date . '.xlsx"');
        header('Cache-Control: max-age=0');

        // Start Excel file
        echo '<?xml version="1.0" encoding="UTF-8"?>
        <Workbook xmlns="urn:schemas-microsoft-com:office:spreadsheet"
                 xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance"
                 xmlns:x="urn:schemas-microsoft-com:office:excel"
                 xmlns:ss="urn:schemas-microsoft-com:office:spreadsheet"
                 xmlns:html="http://www.w3.org/TR/REC-html40">
        <Worksheet ss:Name="User Logs Report">
            <Table>';

        // Add headers row
        echo '<Row>';
        echo '<Cell><Data ss:Type="String">Log ID</Data></Cell>';
        echo '<Cell><Data ss:Type="String">Employee ID</Data></Cell>';
        echo '<Cell><Data ss:Type="String">Name</Data></Cell>';
        echo '<Cell><Data ss:Type="String">Role</Data></Cell>';
        echo '<Cell><Data ss:Type="String">Time In</Data></Cell>';
        echo '<Cell><Data ss:Type="String">Time Out</Data></Cell>';
        echo '</Row>';

        // Add data rows
        foreach ($userLogsData as $row) {
            echo '<Row>';
            echo '<Cell><Data ss:Type="String">' . $row['log_ID'] . '</Data></Cell>';
            echo '<Cell><Data ss:Type="String">' . $row['user_EID'] . '</Data></Cell>';
            echo '<Cell><Data ss:Type="String">' . $row['user_name'] . '</Data></Cell>';
            echo '<Cell><Data ss:Type="String">' . $row['user_role'] . '</Data></Cell>';
            echo '<Cell><Data ss:Type="String">' . $row['time_in'] . '</Data></Cell>';
            echo '<Cell><Data ss:Type="String">' . $row['time_out'] . '</Data></Cell>';
            echo '</Row>';
        }

        // End Excel file
        echo '</Table>
        </Worksheet>
        </Workbook>';
    }

    // Generate Excel file for user logs
    generateUserLogsExcel($date, $userLogsData);
} catch (PDOException $e) {
    // If an error occurs during database connection or query execution, display the error message
    echo "Error: " . $e->getMessage();
}
?>
