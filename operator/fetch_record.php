<?php
include "dbconn.php";

if (isset($_GET['id'])) {
    $recordID = $_GET['id'];

    // Query to get the record details based on the provided record ID
    $query = "SELECT r_ID, s_no, plate_no, time_in, status, price
              FROM precord
              LEFT JOIN pslot ON precord.s_ID = pslot.s_ID
              WHERE r_ID = $recordID";

    $result = mysqli_query($conn, $query);

    if ($row = mysqli_fetch_assoc($result)) {
        echo json_encode($row);
    } else {
        echo json_encode(['error' => 'No data found']);
    }
} else {
    echo json_encode(['error' => 'Invalid ID']);
}
?>
    