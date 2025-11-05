<?php
header('Content-Type: application/json');

// Include the database connection
include "dbconn.php";

// Get the raw POST data
$data = json_decode(file_get_contents('php://input'), true);

// Check if data is received correctly
if (isset($data['id']) && isset($data['status'])) {
    $id = $data['id'];
    $status = $data['status'];

    // Prepare the SQL update statement
    $stmt = $conn->prepare("UPDATE pslot SET s_status = ? WHERE s_ID = ?");
    $stmt->bind_param('si', $status, $id);

    // Execute the query and check if it was successful
    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Status updated successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Error updating status']);
    }

    // Close the statement and connection
    $stmt->close();
    $conn->close();
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid data received']);
}
?>
