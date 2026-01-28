<?php
session_start();

// Check if the user is logged in
/*if (!isset($_SESSION['username'])) {
    header("Location: ../login.php"); // Redirect to the login page
    exit();
}*/


    // Database connection
    $conn = mysqli_connect("localhost", "root", "", "login_db");

    // Check connection
    if($conn === false){
        die("ERROR: Could not connect. " . mysqli_connect_error());
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Activity Gallery</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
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
      background-color: #fff; /* Updated category background color */
    }

    .course-category-header {
      background-color: #f4f4f4;
      padding: 10px;
      cursor: pointer;
      font-size: 1.2em;
      text-align: center;
      color: #333; /* Updated category header text color */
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
      color: #666; /* Updated list item text color */
    }
    footer {
  background-color: #3498db; /* Same color as the header */
  padding: 10px; /* Adjust padding for spacing */
  text-align: center; /* Align content to the center */
  position: fixed; /* Set position to fixed */
  bottom: 0; /* Stick to the bottom of the viewport */
  width: 100%; /* Full width */
}

/* Style for footer text */
footer p {
  margin: 0; /* Remove default margin */
  color: #fff; /* Text color */
}
  </style>
</head>
<body>

  <header>
    <div class="navbar">
        <div class="nav-logo">
            <img src="logoee.png" height="75px" width="80px"/>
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
           <!-- <div class="profile-icon">
                <img src="profile-icon.png" alt="Profile Icon">
            </div> -->
        </div>
    </div>
    
</header>

<div class="container">
    <?php
        // Fetch activity categories
        $sql = "SELECT * FROM activity_categories";
        $result = mysqli_query($conn, $sql);

        if (mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_assoc($result)) {
                $category_id = $row['id'];
                $category_name = $row['name'];

                echo "<div class='course-category'>";
                echo "<div class='course-category-header' onclick=\"toggleCategory('$category_id')\">$category_name</div>";
                echo "<div class='course-category-content' id='$category_id'>";
                echo "<ul class='course-list'>";

                // Fetch activities for this category
                $activities_sql = "SELECT * FROM activities WHERE category_id = $category_id";
                $activities_result = mysqli_query($conn, $activities_sql);
                if (mysqli_num_rows($activities_result) > 0) {
                    while ($activity_row = mysqli_fetch_assoc($activities_result)) {
                        $activity_name = $activity_row['name'];
                        $location = $activity_row['location'];
                        echo "<li class='course-list-item'>$activity_name - $location</li>";
                    }
                }

                echo "</ul>";
                echo "</div>";
                echo "</div>";
            }
        }
    ?>
</div>

<script>
  function toggleCategory(categoryId) {
    const content = document.getElementById(categoryId);
    content.style.display = content.style.display === "block" ? "none" : "block";
  }
</script>
<footer>
  <p>&copy;   BANASTHALI VIDYAPITH</p>
</footer>
</body>
</html>

<?php
    // Close connection
    mysqli_close($conn);
?>
