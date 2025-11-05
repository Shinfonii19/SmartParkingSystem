<?php

$email = $_POST["email"];

$token = bin2hex(random_bytes(16));
$token_hash = hash("sha256", $token);
$expiry = date("Y-m-d H:i:s", time() + 60 * 30);

$mysqli = require "dbconn.php";

if (!$mysqli) {
    die("Database connection failed: " . mysqli_connect_error());
}

$sql = "UPDATE usertb
        SET reset_token_hash = ?,
            reset_token_expires_at = ?
        WHERE user_email = ?";

$stmt = $mysqli->prepare($sql);

if (!$stmt) {
    die("Statement preparation failed: " . $mysqli->error);
}

$stmt->bind_param("sss", $token_hash, $expiry, $email);

if (!$stmt->execute()) {
    die("Statement execution failed: " . $stmt->error);
}

if ($stmt->affected_rows > 0) {
    // Ensure mailer.php returns a configured PHPMailer instance
    $mail = require __DIR__ . "/mailer.php";

    $mail->setFrom("noreply@example.com");
    $mail->addAddress($email);
    $mail->Subject = "Password Reset";
    $mail->isHTML(true);
    $mail->Body = <<<END
    Click <a href="http://example.com/reset-password.php?token=$token">here</a> 
    to reset your password.
    END;

    try {
        $mail->send();
        echo "Message sent, please check your inbox.";
    } catch (Exception $e) {
        echo "Message could not be sent. Mailer error: {$mail->ErrorInfo}";
    }
} else {
    echo "No account found with that email address.";
}

$stmt->close();
$mysqli->close();
?>