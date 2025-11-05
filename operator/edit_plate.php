<?php
include "dbconn.php";

if (isset($_POST['recordID']) && isset($_POST['newPlateNumber'])) {
    $recordID = $_POST['recordID'];
    $newPlateNumber = $_POST['newPlateNumber'];

    $sql = "UPDATE precord SET plate_no='$newPlateNumber' WHERE r_ID=$recordID";
    if ($conn->query($sql) === TRUE) {
        echo "Record updated successfully";
    } else {
        echo "Error updating record: " . $conn->error;
    }
}
?>
