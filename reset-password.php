<!-- reset_password.php -->
<?php

$token = $_GET["token"];
$token_hash = hash("sha256", $token);

$mysqli = require "dbconn.php";

$sql = "SELECT user_email FROM usertb WHERE reset_token_hash = ? AND reset_token_expires_at > NOW()";
$stmt = $mysqli->prepare($sql);

if (!$stmt) {
    die("Statement preparation failed: " . $mysqli->error);
}

$stmt->bind_param("s", $token_hash);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    die("Invalid or expired token.");
}

$email = $result->fetch_assoc()["email"];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $password = password_hash($_POST["password"], PASSWORD_DEFAULT);

    $sql = "UPDATE usertb SET user_pass = ?, reset_token_hash = NULL, reset_token_expires_at = NULL WHERE user_email = ?";
    $stmt = $mysqli->prepare($sql);

    if (!$stmt) {
        die("Statement preparation failed: " . $mysqli->error);
    }

    $stmt->bind_param("ss", $password, $email);

    if ($stmt->execute()) {
        echo "Password reset successful. You can now <a href='login.php'>log in</a>.";
    } else {
        die("Password reset failed: " . $stmt->error);
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password</title>
</head>
<body>
    <h2>Reset Password</h2>
    <form method="post">
        <label for="password">New Password:</label>
        <input type="password" id="password" name="password" required>
        <button type="submit">Reset Password</button>
    </form>
</body>
</html>
