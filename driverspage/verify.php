<?php
require 'dbconn.php';

// Retrieve plate number from POST data
$pnumber = $_POST['pnumber'];

// Query the database to check if the plate number exists
$sql = "SELECT * FROM precord WHERE plate_no ='$pnumber' AND status='IN' ";
$result = $conn->query($sql);

// Prepare response object
$response = array();

if ($result->num_rows > 0) {   
    // If plate number is found, redirect to dashboard
    $response['success'] = true;
    $response['redirect'] = "dashboard.php?pnumber=$pnumber";
} else {
    // If plate number is not found, set response indicating failure
    $response['success'] = false;
}

// Convert response to JSON and output it
echo json_encode($response);
?>
