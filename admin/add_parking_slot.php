<?php
include "dbconn.php";

header('Content-Type: application/json');

$data = json_decode(file_get_contents('php://input'), true);

$slotNumber = $data['slotNumber'];
$block = $data['block'];
$location = $data['location'];

// Check for duplicate slot number
$sql = "SELECT * FROM pslot WHERE s_no = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $slotNumber);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
  echo json_encode(['success' => false, 'message' => 'Slot number already exists.']);
} else {
  // Insert new slot
  $sql = "INSERT INTO pslot (s_no, s_block, s_floor, s_status) VALUES (?, ?, ?, 'Available')";
  $stmt = $conn->prepare($sql);
  $stmt->bind_param("sss", $slotNumber, $block, $location);

  if ($stmt->execute()) {
    echo json_encode(['success' => true]);
  } else {
    echo json_encode(['success' => false, 'message' => 'Failed to add slot.']);
  }
}

$conn->close();
?>
