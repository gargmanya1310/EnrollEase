<?php

$email_id = $_POST["email_id"];

$token = bin2hex(random_bytes(16));

$token_hash = hash("sha256", $token);

$expiry = date("Y-m-d H:i:s", time() + 60 * 30);

require_once "database.php";

$sql = "UPDATE sign_up
        SET reset_token_hash = ?,
            reset_token_expires_at = ?
        WHERE email_id = ?";

$stmt = $conn->prepare($sql);

$stmt->bind_param("sss", $token_hash, $expiry, $email_id);

$stmt->execute();

if ($conn->affected_rows) {

    // Send email only if the email exists in the database
    $mail = require_once "mailer.php";

    $mail->setFrom("enrollease84@gmail.com");
    $mail->addAddress($email_id);
    $mail->Subject = "Password Reset";
    $mail->Body = <<<END

    Click <a href="http://localhost:8080/EnrollEase/reset-password.php?token=$token">here</a> 
    to reset your password.

    END;

    try {

        $mail->send();
        echo "Message sent, please check your inbox.";

    } catch (Exception $e) {

        echo "Message could not be sent. Mailer error: {$mail->ErrorInfo}";

    }

} else {
    echo "Email not found. Message not sent.";
}
?>
