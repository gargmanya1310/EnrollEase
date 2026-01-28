
<?php
session_start();

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "login_db";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST["email_id"];
    $password = $_POST["password"];

    
    $sql = "SELECT * FROM sign_up WHERE email_id = ? AND password = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $username, $password);
    $stmt->execute();

    $result = $stmt->get_result();
    $row = $result->fetch_assoc();

    

    if ($row) {
        if ($row["usertype"] == "user" && $row["account_activation_hash"]===null) {
            $_SESSION["username"] = $username;
            header("Location: home/home.php");
            exit();
        } else if ($row["usertype"] == "admin") {
            $_SESSION["username"] = $username;
            header("Location: Admin/index.php");
            exit();
        }
    } else {
        echo "Invalid credentials. Please try again.";
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Form</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.2/dist/css/bootstrap.min.css" integrity="sha384-Zenh87qX5JnK2Jl0vWa8Ck2rdkQ2Bzep5IDxbcnCeuOxjzrPF/et3URy9Bv1WTRi" crossorigin="anonymous">
    <style>
       
        body {
            margin: 0;
            padding: 0;
            background-image: url('bg5.jpg'); 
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

.nav-links {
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
.profile-icon img {
  height: 30px;
  width: 30px;
  border-radius: 50%;
}

pre{
  line-height: 1.5;
  font-size: 15px;
  font-weight: normal;
 
}

        /* Style for login form */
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
        if (isset($_POST["login"])) {
           $email_id = $_POST["email_id"];
           $password = $_POST["password"];
            require_once "database.php";
            $sql = "SELECT * FROM sign_up WHERE email_id = '$email_id'";
            $result = mysqli_query($conn, $sql);
            $user = mysqli_fetch_array($result, MYSQLI_ASSOC);
            if ($user && $user["account_activation_hash"]===null) {
                if (password_verify($password, $user["password"])) {
                    session_start();
                    $_SESSION["user"] = "yes";
                    header("Location: home/home.php");
                    die();
                }else{
                    echo "<div class='alert alert-danger'>Password does not match</div>";
                }
            }else{
                echo "<div class='alert alert-danger'>Email is either incorrect or is not activated yet</div>";
            }
        }
        ?> 
      <form action="login.php" method="post" autocomplete="off">
        <div class="form-group">
            <input type="email" placeholder="Enter Email:" name="email_id" class="form-control">
        </div>
        <div class="form-group">
            <input type="password" placeholder="Enter Password:" name="password" class="form-control">
        </div>
        <div class="form-btn">
            <input type="submit" value="Login" name="login" class="btn btn-primary">
        </div>
      </form>
     <div class="form-links">
        <p>Not registered yet? <a href="registration.php">Register Here</a></p>
        <a href="forgot-password.php">Forgot Password?</a>
    </div>
    </div>
</body>
</html>
