<?php

$token = $_GET["token"];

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

?>
<!DOCTYPE html>
<html>
<head>
    <title>Reset Password</title>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/water.css@2/out/water.css">
    
</head>
<body>

    <h1>Reset Password</h1>

    <form method="post" action="process-reset-password.php" onsubmit="return validatePassword();">

        <input type="hidden" name="token" value="<?= htmlspecialchars($token) ?>">

        <label for="password">New password</label>
        <input type="password" class="form-control" name="password" id="password" placeholder="Password:" required>

        <label for="repeat_password">Confirm password</label>
        <input type="password" class="form-control" name="repeat_password" id="repeat_password" placeholder="Confirm Password:" required>
        <div style="color: red;font-size: 14px;margin-top: 5px;" id="password-error"></div>

        <button type="submit" id="submit">Send</button>

        <p><b style="color:blue;">After clicking on send button enter your new password for login.</b></p>
    </form>

    <script>
        // Real-time password length validation
        document.getElementById('password').addEventListener('input', function () {
            var password = document.getElementById('password').value;
            var errorDiv = document.getElementById('password-error');
            var submitButton = document.getElementById('submit');
            if (password.length < 8) {
                errorDiv.textContent = 'Password must be at least 8 characters long';
                submitButton.disabled = true;
            } else {
                errorDiv.textContent = '';
                submitButton.disabled = false;
            }
        });

        // Real-time password matching validation
        document.getElementById('repeat_password').addEventListener('input', function () {
            var password = document.getElementById('password').value;
            var repeatPassword = document.getElementById('repeat_password').value;
            var errorDiv = document.getElementById('password-error');
            var submitButton = document.getElementById('submit');
            if (password !== repeatPassword) {
                errorDiv.textContent = 'Passwords do not match';
                submitButton.disabled = true;
            } else {
                errorDiv.textContent = '';
                submitButton.disabled = false;
            }
        });
    </script>
</body>
</html>



