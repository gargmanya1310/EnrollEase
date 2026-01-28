<?php
session_start();

// Check if the user is logged in
// if (!isset($_SESSION['username'])) {
//     header("Location: ../login.php"); // Redirect to the login page
//     exit();
// }

?>

<!DOCTYPE html>
<html>

<head>
    <title>Contact</title>
</head>
<style>
    body {
        margin: 0;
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
        height: 120px;
        display: flex;
        align-items: center;
        background-color: black;
        color: white;
    }

    img {
        width: 8%;
        height: 70%;
        
    }


    .btn.active {
        background-color: rgb(173, 171, 171);
    }

    .button {
        display: flex;
        justify-content: center;
        margin-top: 20px;
    }

    .btn {
        background-color: grey;
        border: none;
        color: white;
        padding: 15px 32px;
        text-align: center;
        text-decoration: none;
        display: inline-block;
        font-size: 16px;
        margin: 4px 2px;
        cursor: pointer;
    }

    /* Hover effect */
    .btn:hover {
        background-color: rgb(173, 171, 171);
    }

    .word {
        display: none;
        margin-top: 20px;
        padding: 10px;
    }
    pre {
        line-height: 1.5;
        font-size: 16px;
        font-weight: normal;
    }
</style>

<body>
<header>
    <div class="navbar">
        <div class="nav-logo">
            <img src="logoee.png" height="75px" width="80px"/>
        </div>
        <div class="nav-links">
        <div class="nav-item">
                    <a href="home.php" target="_self"> Home </a>
                </div>
        <div class="nav-item">
                    <a href="about.php" target="_self"> About Us </a>
                </div>
                
            <button class="logout-button" onclick="window.location.href='../logout.php'">Log Out</button>
           <!-- <div class="profile-icon">
                <img src="profile-icon.png" alt="Profile Icon">
            </div>  -->
        </div>
    </div>
</header>
<div class="button">
    <button class="btn" onclick="show('1', this)">Computer Science</button>
    <button class="btn" onclick="show('2', this)">Craft(Design)</button><br><br>
    <button class="btn" onclick="show('3', this)">Languages</button>
    <button class="btn" onclick="show('4', this)">Vocal/Instrumental and Dance(Performing Arts)</button><br><br>
    <button class="btn" onclick="show('5', this)">Radio & Journalism</button>
    <button class="btn" onclick="show('6', this)">Women and Human Rights(Sociology)</button><br><br>
    <button class="btn" onclick="show('7', this)">Physical Education(Five-Fold Activities)</button>
</div>
    <div class="word" id="1">
        <pre><br>
            <b>Head of Department, Department of Computer Science, AIM & ACT, Banasthali Vidyapith</b>
                (Office) : Phone +91 - 1438 - 228647/ 228648  Fax +91-1438- 228649/ 228365<br><br>
                        <b>Dean, Faculty of Mathematics and Computing</b>
            (Office) : Phone +91 - 1438 - 228647/ 228648  Fax +91-1438- 228649/ 228365
           </pre>
    </div>
    <div class="word" id="2">
        <pre>
            <b>Prof. Himadri Ghosh</b>                                                                 <b>Prof. K.D. Joshi</b>
              Director, BID                                                                Head of the Department, BID

        Phone Number :                                                                     Phone Number :
        Director : +91-9327009129                                                          Head : +91-9352111287
        E-mail : himadrighosh@banasthali.in                                                E-mail : kdjoshi@banasthali.in
        
        Phone No. (Office) : 9352878377                                                    Postal Address :
        E-mail : admin.bid@banasthali.in                                                   P.O. Banasthali Vidyapith
                                                                                           Banasthali, Rajasthan – 304 022
                </pre>
    </div>
    <div class="word" id="3">
        <pre><br>
            <b>ENGLISH & MODERN EUROPEAN LANGUAGES</b>                                               <b>SANSKRIT & VEDIC STUDIES</b>

        Dr. Veerendra Kumar Mishra                                                      Prof. Anita Jain,
        Head, Department of English and Modern European Languages                       Head, Department of Sanskrit, Philosophy & Vedic Studies
        Phone No. Office – 01438 228456                                                 Phone No:  01438 - 228456
            </pre>
    </div>
    <div class="word" id="4">
        <pre>
            <b>Prof. Ina Shastri                                                                               <b>Prof. Ina Shastri
            Dean, Fine Arts</b>                                                                                 Head of the Department</b>
            Phone No.                                                                                       Phone No. (Office) :
            Dean : +91-1438 – 228524                                                                        STD Code No.: 01438 - 228341
            Phone No. (Office) : 01438 - 228547, Fax : +91 - 01438 - 228365, 228649                         P.B.X. No.: 228341 - (315)
            E-mail : inashastri@banasthali.ac.in<br>
            Postal Address :
            P.O.Banasthali Vidyapith
            Banasthali, Rajasthan – 304022
            
             </pre>
    </div>
    <div class="word" id="5">
        <pre>
            <b>Dean, Fine Arts: Prof. Ina Shastri</b>
            Phone No.
            Dean : +91-1438 - 228524
            Phone No. (Office) : 01438 - 228547, Fax : +91 - 01438 - 228365, 228649
            E-mail : inashastri@banasthali.ac.in<br>
            Postal Address :
            P.O. Banasthali Vidyapith
            Banasthali, Rajasthan - 304 022
            </pre>>
    </div>
    <div class="word" id="6">
        <pre>
                  <b>Dr. Manju Singh</b>
            Head, Deptt. of Sociology, Social Work
            Coordinator, Women Studies Centre
            Banasthali University<br>
            P.O. Banasthali Vidyapith
            Distt. Tonk, Rajasthan-304022
            Ph. (Off.): 01438-228958, 228456, 228975
            Email : manjusingh99@yahoo.co.in, wsrc.bv@gmail.com
            </pre>
    </div>
    <div class="word" id="7">
        <pre><br>
                    <b>Head
            Prof. Sophie Titus</b>
            Official : 01438 - 228332
            Residential: 01438 -  228446
            </pre>
    </div>
    <script>
    function show(contentId, button) {
        var contents = document.querySelectorAll('.word');
        for (var i = 0; i < contents.length; i++) {
            contents[i].style.display = 'none';
        }

        var buttons = document.querySelectorAll('.btn');
        for (var i = 0; i < buttons.length; i++) {
            buttons[i].classList.remove('active');
        }

        document.getElementById(contentId).style.display = 'block';
        button.classList.add('active');
    }
</script>
</body>

</html>