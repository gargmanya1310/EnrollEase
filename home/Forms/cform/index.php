<?php

//session_start();

// Check if the user is logged in



// Database connection 
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "login_db";

// Create a connection to the database
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
//var_dump($_SESSION);
// the user is logged in and email is available in session
if (isset($_SESSION['username'])) {
    // Get user's email from session
    $userEmail = $_SESSION['username'];

    $sql = "SELECT smartcardID, rollno, student_name, father_name, student_email, current_class, hostel_name FROM student_info WHERE email = '$userEmail'";
    $result = $conn->query($sql);



    if ($result->num_rows > 0) {

        $row = $result->fetch_assoc();
        $id = $row["smartcardID"];
        $rollno = $row["rollno"];
        $studentName = $row["student_name"];
        $fatherName = $row["father_name"];
        $email = $row["student_email"];
        $class = $row["current_class"];
        $hostel = $row["hostel_name"];
    }

}
$conn->close();
?>


<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cerificate Form</title>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <style>
        .hel {
            margin-left: 50px;
            align-items: center;
        }

        .upp {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .upp input {
            padding: 8px;
        }

        .input-container {
            display: flex;
            align-items: center;
        }

        .input-container label {
            margin-right: 10px;
        }


        #iu {
            display: block;
        }

        label {
            display: inline-block;
            width: 16%;
            text-align: left;
            margin-right: 20px;
        }

        .hel input,
        .hel textarea,
        .hel select {
            margin: 10px 0;
            width: 65%;
            padding: 8px;
            min-height: 2em;
        }

        table {
            border-collapse: collapse;
            width: 100%;
        }

        th,
        td {
            border: 1px solid black;
            padding: 8px;
            text-align: center;
        }

        td input[type="text"],
        td input[type="number"] {
            background: transparent;
            border: none;
            outline: none;
            text-align: right;
        }


        input[type="submit"] {
            background-color: #eb4851;
            color: white;
            padding: 15px 30px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            font-weight: bold;
            display: block;
            margin: 0 auto;
        }

        input[type="submit"]:hover {
            background-color: red;
        }

        body,
        html {
            margin: 0;
            padding: 0;
            height: 100%;
        }

        .panel {
            display: flex;
            flex-direction: column;
            justify-content: center;
            height: 89%;
            /* Set the height to 100% of the viewport height */
            background-color: #f2f2f2;
            /* Add a background color if desired */
        }

        .box a {
            text-decoration: none;
            color: black;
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

        .logout-button:hover {
            color: white;
            border-bottom: 2px solid white;
        }
    </style>
</head>

<body style="background-color: 	#E0FFFF;">
    <header>
        <div class="navbar">
            <div class="nav-logo">
                <img src="logoe.png" height="75px" width="80px" />
            </div>
            <div class="nav-links">
                <div class="nav-item">
                    <a href="../../about.php" target="_self"> About Us </a>
                </div>
                <div class="nav-item">
                    <a href="../../contact.php" target="_self"> Contact Us </a>
                </div>
                <button class="logout-button" onclick="window.location.href='../logout.php'">Log Out</button>
                <!-- <div class="profile-icon">
                    <img src="profile-icon.png" alt="Profile Icon">
                </div> -->
            </div>
        </div>
    </header>
    <!-- <script>
    // Function to display popup message
    function displayPopup() {
        // Check if localStorage contains a flag indicating the user has visited
        
            alert("You should apply for only one course of one category for no clash and also can change the course within one month of enrollment ");
            // Set a flag in localStorage to indicate that the user has visited the website
           
    }

    // Attach event listener to the window load event
    window.addEventListener("load", displayPopup);
</script> -->




    <form action="process.php" method="post" autocomplete="off">
        <div style="position: absolute; top: 1px; left: 10px;">
            <img src="logo.png" alt="Banasthali Vidyapith Logo" width="75" height="75">
        </div>
        <div style="display: inline;position: absolute;top: 130px; right: 50px; width:15%">
            <label for="id" style="width: 48%;">Smartcard ID:</label>
            <input style="padding: 8px;" type="text" id="id" name="id" value="<?php echo isset($id) ? $id : ''; ?>"
                required>
        </div>
        <h1 style="text-align: center;">Banasthali Vidyapith</h1>
        <h3 style="text-align: center;">Registration Form for Certificate/Diploma/Advance Diploma Courses</h3>
        <div class="upp">
            <div class="input-container">
                <label for="roll" style=" margin-left:20px; margin-right:50px;width:34%;">Roll Number:</label>
                <input type="text" id="roll" name="roll" value="<?php echo isset($rollno) ? $rollno : ''; ?>" required>
            </div>
            <div class="input-container">
                <label for="session" style="margin-right:50px;">Session:</label>
                <input type="text" id="session" name="session" required>
            </div>
            <div class="input-container">
                <label for="enroll" style="margin-right:50px;width:39%;">Enrollment ID:</label>
                <input type="text" id="enroll" name="enroll" required>
            </div>
        </div>

        <div class="hel">
            <div>
                <br><br><label for="category-dropdown">Select the category of the course:</label>
                <select style="width:34%;" id="category-dropdown" name="course_category" onchange="updateItems()">
                    <option value="0">SELECT</option>
                    <option value="Computer">Computer Courses</option>
                    <option value="Craft">Craft Courses</option>
                    <option value="Language">Language Courses</option>
                    <option value="Dance">Dance Courses</option>
                    <option value="Music(Vocal)">Music(Vocal) Courses</option>
                    <option value="Instrument">Instrument Courses</option>
                    <option value="other">Others</option>
                </select>
                <br>
                <label for="item-dropdown">Select course in which you want to enroll:</label>
                <select style="width:34%;" id="item-dropdown" name="course_name">
                    <!-- Options for Computer -->
                    <option value="1" data-category="Computer">SELECT</option>
                    <option value="Certificate in Computer Programming & Application" data-category="Computer">
                        Certificate in Computer Programming & Application (5500
                        rupees)</option>
                    <option value="Diploma in Internet and Web Application" data-category="Computer">Diploma in Internet
                        and Web Application (5500 rupees)
                    </option>
                    <option value="Diploma in .NET(ASP,C#,AJAX)" data-category="Computer">Diploma in .NET(ASP,C#,AJAX)
                        (5500 rupees)</option>
                    <option value="dance Diploma in Networking(on line)(CCNA,CISCO)" data-category="Computer">Advance
                        Diploma in Networking(on line)(CCNA,CISCO) (5500
                        rupees)</option>
                    <option value="Application Development with Android" data-category="Computer">Application
                        Development with Android (2500 rupees)</option>
                    <option value="Certificate Course in Python Programming" data-category="Computer">Certificate Course
                        in Python Programming (2500 rupees)
                    </option>
                    <option value="Certificate in Statistical Techniques & Applications" data-category="Computer">
                        Certificate in Statistical Techniques & Applications (5500
                        rupees)</option>
                    <option value="Certificate in Actuarial Science" data-category="Computer">Certificate in Actuarial
                        Science (5500 rupees)</option>
                    <option value="Diploma in Actuarial Science" data-category="Computer">Diploma in Actuarial Science
                        (5500 rupees)</option>
                    <option value="Diploma in Medical Image Processing" data-category="Computer">Diploma in Medical
                        Image Processing (5500 rupees)</option>
                    <option value="Advance Diploma in Medical Image Processing" data-category="Computer">Advance Diploma
                        in Medical Image Processing (5500 rupees)
                    </option>

                    <!-- Options for Craft -->
                    <option value="2" data-category="Craft">SELECT</option>
                    <option value="Craft Certificate in Shibori(Tie & Dye)" data-category="Craft">Craft Certificate in
                        Shibori(Tie & Dye) (1200 rupees)
                    </option>
                    <option value="Craft Certificate in Batik(Dyeing & Painting)" data-category="Craft">Craft
                        Certificate in Batik(Dyeing & Painting) (1200 rupees)
                    </option>
                    <option value="Craft Certificate in Surface Ornamentations" data-category="Craft">Craft Certificate
                        in Surface Ornamentations (1200 rupees)
                    </option>
                    <option value="Craft Certificate in Block Printing" data-category="Craft">Craft Certificate in Block
                        Printing (1200 rupees)</option>
                    <option value="Craft Certificate in Macrame & Knotting" data-category="Craft">Craft Certificate in
                        Macrame & Knotting (1200 rupees)
                    </option>

                    <!-- Options for Language -->
                    <option value="3" data-category="Language">SELECT</option>
                    <option value="Certificate Course in French" data-category="Language">Certificate Course in French
                        (1200 rupees)</option>
                    <option value="Diploma Course in French" data-category="Language">Diploma Course in French (1200
                        rupees)</option>
                    <option value="Advanced Diploma Course in French" data-category="Language">Advanced Diploma Course
                        in French (1200 rupees)</option>
                    <option value="Certificate Course in German" data-category="Language">Certificate Course in German
                        (1200 rupees)</option>
                    <option value="Diploma Course in German" data-category="Language">Diploma Course in German (1200
                        rupees)</option>
                    <option value="Advanced Diploma Course in German" data-category="Language">Advanced Diploma Course
                        in German (1200 rupees)</option>
                    <option value="Certificate Course in English Conversation & Personality
                        Development(Elementary)" data-category="Language">Certificate Course in English Conversation &
                        Personality
                        Development(Elementary) (1200 rupees)</option>
                    <option value="Certificate Course in German Conversation(Elementary)" data-category="Language">
                        Certificate Course in German Conversation(Elementary) (1200
                        rupees)</option>
                    <option value="Certificate Course in German Conversation(Advanced)" data-category="Language">
                        Certificate Course in German Conversation(Advanced) (1200
                        rupees)</option>
                    <option value="Certificate Course in Sanskrit" data-category="Language">Certificate Course in
                        Sanskrit (1200 rupees)</option>
                    <option value="Diploma Course in Sanskrit" data-category="Language">Diploma Course in Sanskrit (1200
                        rupees)</option>
                    <option value="Advanced Diploma Course in Sanskrit" data-category="Language">Advanced Diploma Course
                        in Sanskrit (1200 rupees)</option>
                    <option value="Shastri I Year" data-category="Language">Shastri I Year (1200 rupees)</option>
                    <option value="Shastri II Year" data-category="Language">Shastri II Year (1200 rupees)</option>
                    <option value="Shastri III Year" data-category="Language">Shastri III Year (1200 rupees)</option>

                    <!-- Options for Dance -->
                    <option value="4" data-category="Dance">SELECT</option>
                    <option value="Prathama" data-category="Dance">Prathama (1200 rupees)</option>
                    <option value="Madhayma" data-category="Dance">Madhayma (1200 rupees)</option>
                    <option value="Uttama Part-I" data-category="Dance">Uttama Part-I (1200 rupees)</option>
                    <option value="Uttama Part-II" data-category="Dance">Uttama Part-II (1200 rupees)</option>
                    <option value="Uttama Part-III" data-category="Dance">Uttama Part-III (1200 rupees)</option>
                    <option value="Nishnat Part-I" data-category="Dance">Nishnat Part-I (1200 rupees)</option>
                    <option value="Nishnat Part-II" data-category="Dance">Nishnat Part-II (1200 rupees)</option>
                    <option value="Nishnat Part-III" data-category="Dance">Nishnat Part-III (1200 rupees)</option>

                    <!-- Options for Vocal -->
                    <option value="5" data-category="Music(Vocal)">SELECT</option>
                    <option value="Prathama" data-category="Music(Vocal)">Prathama (1200 rupees)</option>
                    <option value="Madhayma" data-category="Music(Vocal)">Madhayma (1200 rupees)</option>
                    <option value="Visharad Part-I" data-category="Music(Vocal)">Visharad Part-I (1200 rupees)</option>
                    <option value="Visharad Part-II" data-category="Music(Vocal)">Visharad Part-II (1200 rupees)
                    </option>
                    <option value="Visharad Part-III" data-category="Music(Vocal)">Visharad Part-III (1200 rupees)
                    </option>

                    <!-- Options for Instruments -->
                    <option value="6" data-category="Instrument">SELECT</option>
                    <option value="Prathama" data-category="Instrument">Prathama (1200 rupees)</option>
                    <option value="Madhayma" data-category="Instrument">Madhayma (1200 rupees)</option>
                    <option value="Visharad Part-I" data-category="Instrument">Visharad Part-I (1200 rupees)</option>
                    <option value="Visharad Part-II" data-category="Instrument">Visharad Part-II (1200 rupees)</option>
                    <option value="Visharad Part-III" data-category="Instrument">Visharad Part-III (1200 rupees)
                    </option>

                    <!-- Options for Others -->
                    <option value="7" data-category="other">SELECT</option>
                    <option value="Diploma in Audio Engineering" data-category="other">Diploma in Audio Engineering
                        (5500 rupees)</option>
                    <option value="Diploma in Broadcast Journalism(Radio)" data-category="other">Diploma in Broadcast
                        Journalism(Radio) (5500 rupees)
                    </option>
                    <option value="Certificate Course in Radio Production(RJing & Anchoring)" data-category="other">
                        Certificate Course in Radio Production(RJing & Anchoring)
                        (5500 rupees)</option>
                    <option value="Diploma in Advertising and Public Relations" data-category="other">Diploma in
                        Advertising and Public Relations (5500 rupees)
                    </option>
                    <option value="P.G. Diploma in Women and Human Rights" data-category="other">P.G. Diploma in Women
                        and Human Rights (5000 rupees)
                    </option>

                </select>
            </div>
            <div>
                <label for="name">Student's name:</label>
                <input style="width:34%;" type="text" id="name" name="name" size="15"
                    value="<?php echo isset($studentName) ? $studentName : ''; ?>" required>
            </div>
            <div>
                <label for="dob">Date of birth:</label>
                <input style="width:34%;" type="date" id="dob" name="dob" size="8" required>
            </div>
            <div>
                <label for="fname">Father's name:</label>
                <input style="width:34%;" type="text" id="fname" name="fname" size="15"
                    value="<?php echo isset($fatherName) ? $fatherName : ''; ?>" required>
            </div>
            <div>
                <label for="mname">Mother's name:</label>
                <input style="width:34%;" type="text" id="mname" name="mname" size="15" required>
            </div>
            <div>
                <label for="gname">Guardian's name:</label>
                <input style="width:34%;" type="text" id="gname" name="gname" required>
            </div>
            <div>
                <label for="add">Address:</label>
                <textarea id="text" style="width:34%; margin-top: 10px; resize: none;" name="add" rows="4" cols="10"
                    required></textarea>
            </div>

            <div>
                <label for="phone">Guardian Phone number:</label>
                <input style="width:34%;" type="tel" id="phone" name="phone" maxlength="10" minlength="10" required>
            </div>
            <div>
                <label for="state">Residential state:</label>
                <input style="width:34%;" type="text" id="state" name="state" required>
            </div>
            <div>
                <label for="lang">Mother Tongue:</label>
                <input style="width:34%;" type="text" id="lang" name="lang" required>
            </div>
            <div>
                <label for="class">Current Class:</label>
                <input style="width:34%;" type="text" id="class" name="class"
                    value="<?php echo isset($class) ? $class : ''; ?>" required>
            </div>
            <div>
                <label for="hostel">Hostel name:</label>
                <input style="width:34%;" type="text" id="hostel" name="hostel"
                    value="<?php echo isset($hostel) ? $hostel : ''; ?>" required>
            </div>
            <div>
                <label for="mob">Student's mobile number:</label>
                <input style="width:34%;" type="tel" id="mob" name="mob" maxlength="10" minlength="10" required>
            </div>
            <div>
                <label for="adhaar">Student's Adhaar number:</label>
                <input style="width:34%;" type="number" id="adhaar" name="adhaar" maxlength="12" minlength="12" required>
            </div>
            <div>
                <label for="email">Student's Email ID:</label>
                <input style="width:34%;" type="email" id="email" name="email"
                    value="<?php echo isset($email) ? $email : ''; ?>" required>
            </div>
            <br>
            <h3>Past Examination details: </h3>
            <table>
                <thead>
                    <tr>
                        <th>Examination name</th>
                        <th>Board</th>
                        <th>Subject</th>
                        <th>Year</th>
                        <th>Marks Obtained</th>
                        <th>Total Marks</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Secondary/High School</td>
                        <td><input type="text" name="11"></td>
                        <td><input type="text" name="12"></td>
                        <td><input type="number" name="13"></td>
                        <td><input type="number" name="14"></td>
                        <td><input type="number" name="15"></td>
                    </tr>
                    <tr>
                        <td>Intermediate/10+2</td>
                        <td><input type="text" name="21"></td>
                        <td><input type="text" name="22"></td>
                        <td><input type="number" name="23"></td>
                        <td><input type="number" name="24"></td>
                        <td><input type="number" name="25"></td>
                    </tr>
                    <tr>
                        <td>Graduation</td>
                        <td><input type="text" name="31"></td>
                        <td><input type="text" name="32"></td>
                        <td><input type="number" name="33"></td>
                        <td><input type="number" name="34"></td>
                        <td><input type="number" name="35"></td>
                    </tr>
                    <tr>
                        <td>Post Graduation</td>
                        <td><input type="text" name="41"></td>
                        <td><input type="text" name="42"></td>
                        <td><input type="number" name="43"></td>
                        <td><input type="number" name="44"></td>
                        <td><input type="number" name="45"></td>
                    </tr>
                    <tr>
                        <td>Certificate/Diploma</td>
                        <td><input type="text" name="51"></td>
                        <td><input type="text" name="52"></td>
                        <td><input type="number" name="53"></td>
                        <td><input type="number" name="54"></td>
                        <td><input type="number" name="55"></td>
                    </tr>
                </tbody>
            </table>
        </div>
        <br><br><br>

        <input type="checkbox" name="dec" required />
        I declare that all the information provided in this application form is true and complete.
        If any information is found to be false, my admission will be automatically cancelled and the
        University will have the right to take appropriate action against me.<br><br>
        <h2>Fees of the selected course will be adjusted from your main course admission fees.</h2>
        <br>
        <input type="submit" value="SUBMIT">
    </form>



    <script>
        function updateItems() {
            var categoryDropdown = document.getElementById("category-dropdown");
            var itemDropdown = document.getElementById("item-dropdown");
            // Get the selected category
            var selectedCategory = categoryDropdown.value;
            // Hide all options initially
            var allOptions = itemDropdown.getElementsByTagName("option");
            for (var i = 0; i < allOptions.length; i++) {
                allOptions[i].style.display = "none";
            }
            // Show options based on selected category
            var categoryOptions = itemDropdown.querySelectorAll("[data-category='" + selectedCategory + "']");

            // Display the options for the selected category
            for (var i = 0; i < categoryOptions.length; i++) {
                categoryOptions[i].style.display = "block";
            }
            // Automatically select the first item for the selected category
            if (categoryOptions.length > 0) {
                itemDropdown.value = categoryOptions[0].value;
            }
        }
        // Initial call to populate the item dropdown based on the default selected category
        updateItems();
    </script>
</body>

</html>