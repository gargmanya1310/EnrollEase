<?php

$token = $_POST["token"];

$token_hash = hash("sha256", $token);

require_once "database.php";

$sql = "SELECT * FROM sign_up
        WHERE reset_token_hash = ?";

$stmt = $conn->prepare($sql);

$stmt->bind_param("s", $token_hash);

$stmt->execute();

$result = $stmt->get_result();

$user = $result->fetch_assoc();

if ($user === null) {
    die("token not found");
}

if (strtotime($user["reset_token_expires_at"]) <= time()) {
    die("token has expired");
}


$password_hash = password_hash($_POST["password"], PASSWORD_DEFAULT);

$sql = "UPDATE sign_up
        SET password = ?,
            reset_token_hash = NULL,
            reset_token_expires_at = NULL
        WHERE id = ?";

$stmt = $conn->prepare($sql);

$stmt->bind_param("ss", $password_hash, $user["id"]);

$stmt->execute();

echo "Password updated.";
header("Location: login.php");


?>
