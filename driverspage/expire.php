<?php
include 'dbconn.php';

$id = $_GET['id'];
$pnumber = $_GET['pnum'];

function addThreeMinutes() {
    // Set the time zone to your desired time zone
    date_default_timezone_set('Asia/Manila');

    // Get the current timestamp
    $currentTimeStamp = time();

    // Add 5 minutes (5 * 60 seconds) to the current timestamp
    $futureTimeStamp = $currentTimeStamp + (5 * 60);

    // Format the future timestamp as per your requirement
    $formattedTime = date('Y-m-d H:i:s', $futureTimeStamp);

    // Return the formatted timestamp
    return $formattedTime;
}

// Call the function
$futureTime = addThreeMinutes();

$sql = "UPDATE precord
        SET expire = '$futureTime' WHERE r_ID = '$id'";
$result = mysqli_query($conn, $sql);

if ($result) {
    header("Location: dashboard.php?pnumber=$pnumber");
} else {
    echo "Failed: " . mysqli_error($conn);
}
?>
