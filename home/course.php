<?php
session_start();

// Check if the user is logged in
/*if (!isset($_SESSION['username'])) {
    header("Location: ../login.php"); // Redirect to the login page
    exit();
}*/

?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Course Gallery</title>
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Tailwind CSS -->
  <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
  <style>
    /* Custom CSS */
    body {
      font-family: Arial, sans-serif;
      margin: 0;
      padding: 0;
      background-color: #f3f4f6;
    }

    header {
      position: sticky;
      /* Header ko sticky position mein set karna */
      top: 0;
      /* Header ko screen ke top par rakhna */
      z-index: 1000;
      /* Header ko other content ke upar laana */
      width: 100%;
      /* Header ko full width mein set karna */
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


    .logout-button {
      background-color: transparent;
      border: none;
      color: white;
      cursor: pointer;
      font-size: 19px;
      margin-right: 20px;
      transition: color 0.3s ease;
      
    }
    .logout-button:hover{
      color: white;
      border-bottom: 2px solid white;
    }

    .profile-icon img {
      height: 30px;
      width: 30px;
      border-radius: 50%;
    }

    .container {
      max-width: 800px;
      margin: 20px auto;
      padding: 20px;
    }

    .course-category {
      border: 1px solid #ddd;
      border-radius: 5px;
      margin-bottom: 10px;
    }

    .course-category-header {
      background-color: #f4f4f4;
      padding: 10px;
      cursor: pointer;
      font-size: 1.2em;
      text-align: center;
    }

    .course-category-header:hover {
      background-color: #e0e0e0;
    }

    .course-category-content {
      display: none;
      padding: 10px;
    }

    .course-list {
      list-style: none;
      padding: 0;
    }

    .course-list-item {
      margin-bottom: 5px;
      color: #110652;
    }

    .fee {
      float: right;
    }

    .vocal-item {
      display: flex;
      justify-content: space-between;
    }

    .instrument-item {
      margin-top: 5px;
    }

    footer {
      background-color: #3498db;
      /* Same color as the header */
      padding: 10px;
      /* Adjust padding for spacing */
      text-align: center;
      /* Align content to the center */
      position: fixed;
      /* Set position to fixed */
      bottom: 0;
      /* Stick to the bottom of the viewport */
      width: 100%;
      /* Full width */
    }

    /* Style for footer text */
    footer p {
      margin: 0;
      /* Remove default margin */
      color: #fff;
      /* Text color */
    }
  </style>
</head>

<body>
  <header>
    <div class="navbar">
      <div class="nav-logo">
        <img src="logoee.png" height="75px" width="80px" />
      </div>
      <div class="nav-links">
      <div class="nav-item">
                    <a href="home.php" target="_self"><span> Home </span></a>
                </div>
        <div class="nav-item">
          <a href="about.php" target="_self"><span> About Us </span></a>
        </div>
        <div class="nav-item">
          <a href="contact.php" target="_self"><span> Contact Us </span></a>
        </div>
        <button class="logout-button" onclick="window.location.href='logout.php'">Log Out</button>
        <!--  <div class="profile-icon">
                <img src="profile-icon.png" alt="Profile Icon">
            </div> -->
      </div>
    </div>

  </header>

  <div class="container">
    <?php
    // Database connection parameters
    $servername = "localhost";
    $username = "root";
    $password = "";
    $database = "login_db";

    // Create connection
    $conn = new mysqli($servername, $username, $password, $database);

    // Check connection
    if ($conn->connect_error) {
      die("Connection failed: " . $conn->connect_error);
    }

    // SQL query to fetch course details from the database
    $sql = "SELECT d.department_name, c.course_name, c.course_fees 
          FROM courses c
          JOIN departments d ON c.department_id = d.department_id
          ORDER BY d.department_name";

    // Execute the query
    $result = $conn->query($sql);

    // Check if there are any rows returned
    if ($result->num_rows > 0) {
      $prev_department = "";
      // Output data of each row
      while ($row = $result->fetch_assoc()) {
        if ($row["department_name"] != $prev_department) {
          if ($prev_department !== "") {
            echo '</ul></div></div>'; // Close the previous category divs
          }
          echo '<div class="course-category">';
          echo '<div class="course-category-header" onclick="toggleCategory(this)">' . $row["department_name"] . '</div>';
          echo '<div class="course-category-content">';
          echo '<ul class="course-list">';
          $prev_department = $row["department_name"];
        }
        echo '<li class="course-list-item">' . $row["course_name"] . '<span class="fee">' . $row["course_fees"] . '</span></li>';
      }
      echo '</ul></div></div>'; // Close the last category divs
    } else {
      echo "0 results";
    }

    // Close the database connection
    $conn->close();
    ?>
  </div>

  <script>
    function toggleCategory(element) {
      const content = element.nextElementSibling;
      content.style.display = content.style.display === "block" ? "none" : "block";
    }
  </script>
  <footer>
    <p>&copy; BANASTHALI VIDYAPITH</p>
  </footer>
</body>

</html>