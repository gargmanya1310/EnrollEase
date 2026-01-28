<?php




?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Banasthali Vidyapith</title>
    <style>
        /* Existing CSS styles */
        /* CSS styles for the header and footer */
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
        footer {
            background-color: #3498db; /* Same color as the header */
            padding: 10px; /* Adjust padding for spacing */
            text-align: center; /* Align content to the center */
            position: fixed; /* Set position to fixed */
            bottom: 0; /* Stick to the bottom of the viewport */
            width: 100%; /* Full width */
        }
        footer p {
            margin: 0; /* Remove default margin */
            color: #fff; /* Text color */
        }

        /* Other CSS styles */
        .container {
            background-color: #ffffff;
            max-width: 800px;
            margin: 20px auto;
            padding: 20px;
           
            border-radius: 5px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        h1, h2 {
            color: #3498db;
        }
        p {
            line-height: 1.6;
        }
        .nav-logo img {
            height: 75px;
            width: auto;
        }

        /* Additional styles for creativity */
        .about-image {
            text-align: center;
            margin-bottom: 20px;
        }
        .about-image img {
            max-width: 100%;
            height: auto;
            border-radius: 5px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            margin-bottom: 10px;
        }
        .image-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
        }
        .image-grid img {
            width: 100%;
            height: auto;
            border-radius: 5px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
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
                <a href="contact.php" target="_self"><span> Contact Us </span></a>
            </div>
            <button class="logout-button" onclick="window.location.href='../logout.php'">Log Out</button>
          <!--  <div class="profile-icon">
                <img src="profile-icon.png" alt="Profile Icon">
            </div>  -->
        </div>
    </div>
</header>

<div class="container">
    <div class="about-image">
        
        <h1>About Us</h1>
    </div>
    <h2>History</h2>
    <p>Banasthali Vidyapith is a fully residential women's higher education institute founded on October 6, 1935 by Smt. Ratan Shastri and Pandit Hiralal Shastri. It was established to honor their daughter, Shantabai, and has since become one of the five higher education institutes in India exclusively for women.</p>

    <h2>Educational Philosophy</h2>
    <p>Banasthali's educational programme aims at the all-round development of the student's personality through its Five-fold Educational Programme (Panchmukhi Shiksha), which includes aspects such as Physical, Practical, Aesthetic, Moral, and Intellectual education. The institute emphasizes the synthesis of spiritual values and scientific achievements of the East and the West.</p>

    <h2>Certificate & Diploma Programmes</h2>
    <p>Banasthali Vidyapith offers various Certificate & Diploma programmes managed by different faculties & departments. These programmes cover a wide range of subjects such as languages, computer programming, arts, music, and more.</p>

    <h2>Mission</h2>
    <p>The mission of Banasthali Vidyapith is to provide quality education to women and foster their holistic development, empowering them to become leaders in their respective fields and contribute positively to society.</p>
    
    <h2>Image Gallery</h2>
    <div class="image-grid">
        <img src="image.jpg" alt="Image 1">
        <img src="images.jpg" alt="Image 2">
        <img src="comp.jpg" alt="Image 3">
        <img src="bow.jpg" alt="Image 4">
        <img src="fi.jpg" alt="Image 5">
        <img src="fivefold.jpg" alt="Image 5">
       
    </div>
</div>

<footer>
    <p>&copy; BANASTHALI VIDYAPITH</p>
</footer>

</body>
</html>
