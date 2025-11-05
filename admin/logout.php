<?php
require 'dbconn.php';
$id = $_GET["id"];

$sql = "UPDATE opelogs SET log_stat = 'OUT' WHERE user_ID = '$id' AND log_stat = 'IN'";

if ($conn->query($sql) === TRUE) {
  // Redirect to login page upon successful update
  header("Location: ../login.php");
  exit();
} else {
  echo "Error updating record: " . $conn->error;
}

$conn->close();
?>
