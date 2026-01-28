include('E:/Xampp_server/htdocs/demo php/EnrollEase/login.php');

<?php
session_start();
session_unset();
session_destroy();
header("Location: ../login.php");
exit();
?>
