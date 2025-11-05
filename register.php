<?php
require 'dbconn.php';

// Retrieve form data
$username = $_POST['name'];
$email = $_POST['email'];
$password = $_POST['password'];
$employee_id = $_POST['employee_id']; // New employee ID field



// SQL query to insert user data into the database
$sql = "INSERT INTO usertb (user_name, user_email, user_pass, user_EID) VALUES (?, ?, ?, ?)";

// Prepare the statement
$stmt = $conn->prepare($sql);

// Bind parameters
$stmt->bind_param("ssss", $username, $email, $password, $employee_id);


// Execute the query
if ($stmt->execute()) {
    echo "User registered successfully!";
} else {
    echo "Error: " . $stmt->error;
}

// Close the statement and the database connection
$stmt->close();
$conn->close();
?>