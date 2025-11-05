<?php
require 'dbconn.php';

$email = $_POST['email'];
$password = $_POST['password'];

// Prepare and execute SQL query with a placeholder for email
$sql = "SELECT * FROM usertb WHERE user_email = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

$response = array();

if ($result->num_rows == 1) {
    // Fetch user data
    $user = $result->fetch_assoc();
    $pass = $user["user_pass"];
    $aydi = $user["user_ID"];
    $role = $user["user_role"];
    $status = $user["user_status"];

    if ($status == 'Pending') {
        $response['status'] = 'pending';
        $response['message'] = 'Your registration is waiting for approval.';
    } elseif ($status == 'Active') {
        // Verify password
        if ($password == $pass) {
            // Insert into opelogs table
            $logSql = "INSERT INTO opelogs (user_ID) VALUES (?)";
            $logStmt = $conn->prepare($logSql);
            $logStmt->bind_param("i", $aydi);
            $logStmt->execute();
            $logStmt->close();

            $response['status'] = 'success';
            $response['role'] = $role;
            $response['id'] = $aydi;
        } else {
            $response['status'] = 'error';
            $response['message'] = 'here!';
        }
    } else {
        $response['status'] = 'error';
        $response['message'] = 'there!';
    }
} else {
    $response['status'] = 'error';
    $response['message'] = 'nah!';
}

$stmt->close();
$conn->close();

header('Content-Type: application/json');
echo json_encode($response);
?>
