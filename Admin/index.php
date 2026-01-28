<?php
session_start();

// Check if the user is logged in
if (!isset($_SESSION['username'])) {
    header("Location: ../login.php"); // Redirect to the login page
    exit();
}



?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="sidebar">
    <h1>Admin Dashboard</h1>
    <a href="?page=home">Home</a>
    <a href="?page=activity">Activity</a>
    <a href="?page=students">Students</a>
    <a href="?page=teachers">Teachers</a>
    <a href="?page=courses">Courses</a>
    <a href="?page=signout">Sign Out</a>
</div>

<div class="content">
    <?php
    if (isset($_GET['page'])) {
        $page = $_GET['page'];
        switch ($page) {
            case 'home':
                include 'home.php';
                break;
            case 'activity':
                include 'activities.php';
                break;
            case 'students':
                include 'students.php';
                break;
            case 'teachers':
                include 'teachers.php';
                break;
            case 'courses':
                include 'courses.php';
                break;
            case 'signout':
                include 'signout.php';
                break;
            default:
                include 'home.php';
                break;
        }
    } else {
        include 'home.php';
    }
    ?>
</div>

</body>
</html>
