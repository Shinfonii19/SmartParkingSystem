<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

if (isset($_POST['userId'])) {
    $userId = $_POST['userId'];

    // Database connection parameters
    $servername = "localhost";
    $username = "root";
    $password = "";
    $dbname = "parktb"; // Replace with your database name

    try {
        // Create a new PDO instance
        $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
        // Set the PDO error mode to exception
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        // SQL query to update the user status
        $sql = "UPDATE usertb SET user_status = 'Deactive' WHERE user_ID = :userId";
        // Prepare the statement
        $stmt = $conn->prepare($sql);
        // Bind parameters
        $stmt->bindParam(':userId', $userId, PDO::PARAM_INT);
        // Execute the statement
        $stmt->execute();

        echo 'success';
    } catch (PDOException $e) {
        echo 'error: ' . $e->getMessage();
    }

    // Close the connection
    $conn = null;
} else {
    echo 'error: invalid userId';
}
?>
