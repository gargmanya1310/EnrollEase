<?php
session_start();

/*if(isset($_SESSION['username'])) {  
	$user = $_SESSION['username'];  
} else { 
	header("location: ../login.php");    
}*/

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>first page</title>
    <link rel="stylesheet" type="text/css" href="styles.css">
  
    <style>
        body, html {
    margin: 0;
    padding: 0;
    height: 100%;
}

.panel {
    display: flex;
    flex-direction: column;
    justify-content: center;
    height: 89%; /* Set the height to 100% of the viewport height */
    background-color: #f2f2f2; /* Add a background color if desired */
}
.box a{
    text-decoration: none;
    color: black;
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
                    <a href="about.php" target="_self"> About Us </a>
                </div>
                <div class="nav-item">
                    <a href="contact.php" target="_self"> Contact Us </a>
                </div>
                <button class="logout-button" onclick="window.location.href='../logout.php'">Log Out</button>
               <!-- <div class="profile-icon">
                    <img src="profile-icon.png" alt="Profile Icon">
                </div> -->
            </div>
        </div>
        
    </header>
    <div class="panel">
        <div class="text">
        <h1>Explore, Learn, and Excel - Your Journey Begins Here at Banasthali!<h1><br>
            <pre><i>Welcome to Banasthali, where the pursuit of knowledge meets a vibrant tapestry 
of experiences. Dive into a world of holistic learning with our diverse range 
of Five-Fold Activities, carefully curated to foster personal and intellectual 
growth. From sports and cultural pursuits to leadership development and community 
service, discover your passion and potential through these engaging avenues.</i></pre></div>
        <div class="image-container">
            <img src="img1.jfif" alt="Image Description">
        </div>
        <div class="buttons-container">
            <a href="Forms/FForm/index.php" target="_self" class="button first">Register for Activities</a>
            <a href="Forms/cform/index.php" target="_self" class="button second">Register for Courses</a>
        </div>
    </div>
    
    
    <div class="box" >
        <div class="b1">
            <a href="activity.php" target="_self">
                <img src="image.jpg" alt="Image 1">
                
                <p>For Five Fold Activities</p>
            </a>
        </div>
        <div class="b2">
            <a href="course.php " target="_self">
                <img src="images.jpg" alt="Image 2">
                <p>For Courses</p>
                
            </a>
        </div>
    </div>
    
    <footer>
        <p>&copy;   BANASTHALI VIDYAPITH</p>
      </footer>
</body>

  
</html>
