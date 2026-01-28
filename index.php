<?php
session_start();
if (isset($_SESSION["user"])) {
   header("Location: home/home.php");
}


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome to Banasthali Vidyapith - EnrollEase</title>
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
  height: 82px;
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

pre{
  line-height: 1.5;
  font-size: 15px;
  font-weight: normal;
 
}
.panel {
 
  background-size: cover;
  background-repeat: no-repeat;
  padding: 2%;
  display: flex;
  flex-direction: column;
  justify-content: flex-start;
  align-items: flex-start;
  width: 100%;
  box-sizing: border-box;
}

.text {
  text-align: left;
  margin-bottom: 20px;
  align-self: flex-start; /* Move text to the top */
}

.image-container {
  align-self: flex-end;
  
  margin-right: 50px;
}

.image-container img {
  width: 300px;
  height: 200px;
}


.buttons-container {
  display: flex;
  justify-content: center; /* Buttons ko center mein align karna */
  gap: 15px; /* Buttons ke beech mein gap dena */
}



.button {
  background-color: #f1c40f;
  color: white;
  padding: 10px 20px;
  border: none;
  border-radius: 5px;
  font-size: 16px;
  text-decoration: none;
  cursor: pointer;
}
.box {
  display: flex;
  justify-content: space-around;
  align-items: center;
  height: 600px;
  width: auto;
  background-color: #CCFFCC;
  padding: 20px;
}

.b1,
.b2 {
  width: 30%;
  height:auto;
  background-color: white;
  border-radius: 10px;
  padding: 20px;
}

.b1 img,
.b2 img {
  width: 100%;
  height: auto;
  border-radius: 5px;
  margin-bottom: 10px;
}

.b1 p,
.b2 p {
  text-align: center;
  font-size: 18px;
  font-weight: bold;
}



@media only screen and (max-width: 768px) {
  .navbar {
      height: auto;
      flex-direction: column;
      align-items: center;
      padding: 10px;
      left: 0; /* Navbar ko left side mein set karna mobile view mein */
      transform: none; /* Transform property ko reset karna */
  }

  .nav-logo {
      margin-bottom: 10px;
  }

  .nav-logo img {
      height: 50px;
  }

  .panel {
      padding: 5%;
  }
  .box {
    flex-direction: column;
    height: auto;
}

.b1,
.b2 {
    width: 90%;
    margin-bottom: 20px;
} 
}
        
        body {
            margin: 0;
            padding: 0;
            background-image: url('bg5.jpg'); 
            background-size: cover;
            background-position: center;
            font-family: Arial, sans-serif;
        }

        
    </style>
</head>
<body>
    <header>
    <div class="navbar">
            <div class="nav-logo">
                <img src="logo.png" height="95px" width="100px"/>
           
        </div>
        <div class="nav-item">
            <a href="registration.php">Sign Up</a>
            <a href="login.php">Login</a>
        </div>
        
        
        
    
    </header>

    

    
    <div style="margin-left:50px; margin-top: 100px; padding: 20px;">
        <h1>Welcome to EnrollEase</h1>
        <pre>
        
    </div>
    
</body>
</html>
