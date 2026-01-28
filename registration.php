<?php
session_start();





?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Form</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.2/dist/css/bootstrap.min.css" integrity="sha384-Zenh87qX5JnK2Jl0vWa8Ck2rdkQ2Bzep5IDxbcnCeuOxjzrPF/et3URy9Bv1WTRi" crossorigin="anonymous">
    <style>
        /* CSS for styling */
        body {
            margin: 0;
            padding: 0;
            background-image: url('bg5.jpg'); /* Path to your background image */
            background-size: cover;
            background-position: center;
            font-family: Arial, sans-serif;
        }
        header {
  position: sticky; /* Header ko sticky position mein set karna */
  top: 0; /* Header ko screen ke top par rakhna */
  z-index: 1000; /* Header ko other content ke upar laana */
  width: 100%; /* Header ko full width mein set karna */
  background-color: #89CFF0;
}

.navbar {
  height: 80px;
  background-color: #89CFF0;
  color: rgb(0, 0, 0);
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding: 0 20px;
}

.nav-item {
  display: flex;
  align-items: center;
}

.nav-logo img {
  height: 75px;
  width: auto;
}
.nav-item {
  margin-right: 20px;
  
}

.nav-item a {
  text-decoration: none;
  color: white;
  font-size: 20px;
  margin-right: 30px;
  transition: color 0.3s ease;
}

.nav-item a:hover {
  color: white;
  border-bottom: 2px solid white;
  /* Change the border color on hover */
}

        /* Style for registration form */
        .container {
            max-width: 400px;
            margin: 100px auto;
            background: rgba(255, 255, 255, 0.8);
            padding: 20px;
            border-radius: 10px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-control {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        .form-btn {
            text-align: center;
        }

        .form-btn input {
            width: 100%;
            padding: 10px;
            background-color: #007bff;
            color: #fff;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        .form-btn input:hover {
            background-color: #0056b3;
        }

        .form-links {
            text-align: center;
        }

        .form-links a {
            color: #007bff;
            text-decoration: none;
        }

        .form-links a:hover {
            text-decoration: underline;
        }

        /* CSS for error message */
        .error-message {
            color: red;
            font-size: 14px;
            margin-top: 5px;
        }
    </style>
</head>
<body>
<header>
<div class="navbar">
    <div class="nav-logo">
                <img src="logo.png" height="75px" width="80px"/>
           
        </div>
        <div class="nav-item">
            <a href="registration.php">Sign Up</a>
            <a href="login.php">Login</a>
        </div>
    </div>
    </header>
    <div class="container">
        <?php
        if (isset($_POST["submit"])) 
        {
           $Name = trim($_POST["name"]); // Trim to remove leading and trailing spaces
           $email_id = $_POST["email_id"];
           $phone_no = $_POST["phone_no"];
           $password = $_POST["password"];
           $passwordRepeat = $_POST["repeat_password"];
           $activation_token=bin2hex(random_bytes(16));
           $activation_token_hash=hash("sha256", $activation_token);
           
           $passwordHash = password_hash($password, PASSWORD_DEFAULT);

           $errors = array();
           
           if (empty($Name) OR empty($email_id) OR empty($password) OR empty($passwordRepeat)) {
            array_push($errors,"All fields are required");
           }
           if (!filter_var($email_id, FILTER_VALIDATE_EMAIL)) {
            array_push($errors, "Email is not valid");
           } elseif (!preg_match('/@banasthali\.in$/', $email_id)) {
            array_push($errors, "Email must belong to @banasthali.in domain");
           }
           if (!preg_match('/^\d{10}$/', $phone_no)) {
            array_push($errors, "Phone number must be 10 digits long");
           }
           if (strlen($password) < 8) {
            array_push($errors, "Password must be at least 8 characters long");
           }
           if ($password !== $passwordRepeat) {
            array_push($errors, "Passwords do not match");
           }
           require_once "database.php";
           $sql = "SELECT * FROM sign_up WHERE email_id = '$email_id'";
           $result = mysqli_query($conn, $sql);
           $rowCount = mysqli_num_rows($result);
           if ($rowCount > 0) {
            array_push($errors, "Email already exists!");
           }
           if (count($errors) > 0) {
            foreach ($errors as  $error) {
                echo "<div class='alert alert-danger'>$error</div>";
            }
           } else {

            $sql = "INSERT INTO sign_up (name, email_id,phone_no, password, account_activation_hash) VALUES ( ?,?,?,?,? )";
            $stmt = mysqli_stmt_init($conn);
            $prepareStmt = mysqli_stmt_prepare($stmt, $sql);
            if ($prepareStmt) {
                mysqli_stmt_bind_param($stmt, "sssss", $Name, $email_id,$phone_no, $passwordHash, $activation_token_hash);
                mysqli_stmt_execute($stmt);

                $mail = require_once "mailer.php";

                $mail->setFrom("enrollease84@gmail.com");
                $mail->addAddress($_POST["email_id"]);
                $mail->Subject = "Account Activation";
                $mail->Body = <<<END
            
                Click <a href="http://localhost:8080/EnrollEase/activate-account.php?token=$activation_token">here</a> 
                to activate your account.
            
                
                END;
            
                try {
            
                    $mail->send();
            
                } catch (Exception $e) {
            
                    echo "Message could not be sent. Mailer error: {$mail->ErrorInfo}";
                    exit;
                }

                header("Location: signup-success.html");
                exit();
            } else {
                die("Something went wrong");
            }
           }
        }
        ?>
        <form action="registration.php" method="post" autocomplete="off">
            <div class="form-group">
                <input type="text" class="form-control" name="name" placeholder="Full Name:" pattern="[A-Za-z\s]+" title="Please enter only alphabetical characters"required>
            </div>
            <div class="form-group">
                <input type="email" class="form-control" name="email_id" placeholder="Banasthali Email:" required>
            </div>
            <div class="form-group">
                <input type="text" class="form-control" name="phone_no" placeholder="Phone Number:" maxlength="10" minlength="10" pattern="[0-9]{10}" title="Please enter a 10-digit phone number"required>
            </div>
            <div class="form-group">
                <input type="password" class="form-control" name="password" id="password" placeholder="Password:" minlength="8" required>
            </div>
            <div class="form-group">
                <input type="password" class="form-control" name="repeat_password" id="repeat_password" placeholder="Confirm Password:" required>
                <div class="error-message" id="password-error"></div>
            </div>
            <div class="form-btn">
                <input type="submit" class="btn btn-primary" value="Register" name="submit" id="submit">
            </div>
        </form>
        <div>
        <div><p>Already Registered <a href="login.php">Login Here</a></p></div>
      </div>
    </div>
    <script>
    // Real-time password length validation
    document.getElementById('password').addEventListener('input', function () {
        var password = document.getElementById('password').value;
        var errorDiv = document.getElementById('password-error');
        if (password.length < 8) {
            errorDiv.textContent = 'Password must be at least 8 characters long';
            document.getElementById('submit').disabled = true;
        } else {
            errorDiv.textContent = '';
            document.getElementById('submit').disabled = false;
        }
    });

    // Real-time password matching validation
    document.getElementById('repeat_password').addEventListener('input', function () {
        var password = document.getElementById('password').value;
        var repeatPassword = document.getElementById('repeat_password').value;
        var errorDiv = document.getElementById('password-error');
        if (password !== repeatPassword) {
            errorDiv.textContent = 'Passwords do not match';
            document.getElementById('submit').disabled = true;
        } else {
            errorDiv.textContent = '';
            document.getElementById('submit').disabled = false;
        }
    });
</script>
</body>
</html>
