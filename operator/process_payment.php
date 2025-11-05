<?php
include "dbconn.php";

$aydi = $_POST['aydi'];
$recordID = $_POST['recordID'];
$payment = $_POST['payment'];

// Insert into transac table
$insertTransacQuery = "INSERT INTO transac (user_ID, r_ID, payment) VALUES ('$aydi', '$recordID', '$payment')";
if (mysqli_query($conn, $insertTransacQuery)) {
    // Get the last inserted transac_ID
    $transacID = mysqli_insert_id($conn);

    // Update the precord table
    $updatePRecordQuery = "UPDATE precord SET status = 'OUT' WHERE r_ID = '$recordID'";
    if (mysqli_query($conn, $updatePRecordQuery)) {
        echo json_encode(['ticket_number' => $transacID]);
    } else {
        echo json_encode(['error' => 'Error updating precord status']);
    }
} else {
    echo json_encode(['error' => 'Error inserting into transac table']);
}

mysqli_close($conn);
?>