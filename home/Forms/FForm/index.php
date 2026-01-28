<?php

session_start();

// Check if the user is logged in
// if (!isset($_SESSION['username'])) {
//     header("Location: ../../../login.php"); // Redirect to the login page
//     exit();
// }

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

// Check if the user is logged in and email is available in session
if (isset($_SESSION['username'])) {
  // Get user's email from session
  $userEmail = $_SESSION['username'];


  // Search for user data based on email
  $sql = "SELECT smartcardID, rollno, student_name, father_name, student_email ,current_class,hostel_name FROM student_info WHERE email = '$userEmail'";
  $result = $conn->query($sql);

  // Check if data is found
  if ($result->num_rows > 0) {
    // Fetch data and assign to variables
    $row = $result->fetch_assoc();
    $id = $row["smartcardID"];
    $rollno = $row["rollno"];
    $studentName = $row["student_name"];
    $fatherName = $row["father_name"];
    $email = $row["student_email"];
    $class = $row["current_class"];
    $hostel = $row["hostel_name"];

    // Now you can use these variables to prefill your form or do other operations
  }
}

// Close the database connection
$conn->close();
?>

<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>five-fold form</title>
  <style>
    body {
      margin: 0;
      background-color: rgb(175, 226, 174);
    }

    .container {
      display: flex;
      align-items: center;
      background-color: #8daa89;
    }

    img {
      width: 7%;
      /* adjust as needed */
      height: 7%;
      margin-left: 10px;
    }

    .content {
      text-align: left;
      padding-left: 50px;
    }

    .content p {
      line-height: 0.5;
    }

    .bold-hr {
      border: 0;
      height: 5px;
      background-color: #000;
      margin: 0;
      width: 100%;
    }

    form {
      text-align: left;
      padding: 20px;
      margin: 0;
    }

    label {
      display: inline-block;
      width: 200px;
    }

    input[type="text"],
    input[type="tel"],
    input[type="number"] {
      width: 40%;
      padding: 8px;
      margin-bottom: 10px;

    }

    h2 {
      color: red;
      margin-left: 20px;
    }

    .bold-h3 {

      background-color: #90e0ef;
      padding: 10px;
      margin-top: 50px;
    }

    input[type="checkbox"] {
      margin: 20px;
    }

    p {
      margin-left: 20px;
    }

    input[type="submit"] {
      background-color: #2f5530;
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
      background-color: #45a049;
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
  <h1 style="text-align: center;">Banasthali Vidyapith</h1>
  <h3 style="text-align: center;">Registration Form for Certificate/Diploma/Advance Diploma Courses</h3>
  <hr class="bold-hr">
  <form action="process.php" method="post" autocomplete="off" onsubmit="return validateCheckbox()">
    <br><br>
    <label for="cname">Class Name: </label>
    <input type="text" id="cname" name="cname" value="<?php echo isset($class) ? $class : ''; ?>" required>
    <br><br>
    <label for="sem">Semester: </label>
    <input type="text" id="sem" name="sem" required>
    <br><br>
    <label for="id">Smart Card ID No.: </label>
    <input type="text" id="id" name="id" maxlength="10" minlength="10" value="<?php echo isset($id) ? $id : ''; ?>"
      required>
    <br><br>
    <label for="enroll">Enrollment No.(if any): </label>
    <input type="text" id="enroll" name="enroll">
    <br><br>
    <label for="roll">Roll No.: </label>
    <input type="number" id="roll" name="roll" value="<?php echo isset($rollno) ? $rollno : ''; ?>" required>
    <br><br>
    <label for="name">Student Name: </label>
    <input type="text" id="name" name="name" value="<?php echo isset($studentName) ? $studentName : ''; ?>" required>
    <br><br>
    <label for="fname">Father's Name: </label>
    <input type="text" id="fname" name="fname" value="<?php echo isset($fatherName) ? $fatherName : ''; ?>" required>
    <br><br>
    <label for="mname">Mother's Name: </label>
    <input type="text" id="mname" name="mname" required>
    <br><br>
    <label for="mobile">Student Mob. No.: </label>
    <input type="tel" id="mobile" name="mobile" required>
    <br><br>

    <hr class="bold-hr">
    <h2>Tick maximum three checkboxes.</h2>
    <h3 class="bold-h3">FIVE FOLD ACTIVITY- GROUP-1 (AESTHETIC EDUCATION)</h3>
    <input type="checkbox" name="activity[]" value="Classical Dance (Bharatnatyam/Kathak/Manipuri), Folk Dance" />
    Classical Dance (Bharatnatyam/Kathak/Manipuri), Folk Dance<br>
    <input type="checkbox" name="activity[]"
      value="Music-Instrumental (Guitar/Orchestra/Sarod/Sitar/Tabla/Violin) Music-Vocal" /> Music-Instrumental
    (Guitar/Orchestra/Sarod/Sitar/Tabla/Violin) Music-Vocal<br>
    <input type="checkbox" name="activity[]" value="Creative Art" /> Creative Art<br>
    <input type="checkbox" name="activity[]" value="Theatre" /> Theatre

    <h3 class="bold-h3">FIVE FOLD ACTIVITY- GROUP-2 (PHYSICAL EDUCATION)</h3>
    <table>
      <tr>
        <td><input type="checkbox" name="activity[]" value="Aerobics" /> Aerobics</td>
        <td><input type="checkbox" name="activity[]" value="Handball" /> Handball</td>
        <td><input type="checkbox" name="activity[]" value="Swimming" /> Swimming</td>
      </tr>
      <tr>
        <td><input type="checkbox" name="activity[]" value="Archery" /> Archery</td>
        <td><input type="checkbox" name="activity[]" value="Hockey" /> Hockey</td>
        <td><input type="checkbox" name="activity[]" value="Table Tennis" /> Table Tennis</td>
      </tr>
      <tr>
        <td><input type="checkbox" name="activity[]" value="Athletics" /> Athletics</td>
        <td><input type="checkbox" name="activity[]" value="Martial Arts" /> Martial Arts</td>
        <td><input type="checkbox" name="activity[]" value="Tennis" /> Tennis</td>
      </tr>
      <tr>
        <td><input type="checkbox" name="activity[]" value="Badminton" /> Badminton</td>
        <td><input type="checkbox" name="activity[]" value="Kabaddi" /> Kabaddi</td>
        <td><input type="checkbox" name="activity[]" value="Throw ball" /> Throw ball</td>
      </tr>
      <tr>
        <td><input type="checkbox" name="activity[]" value="Basketball" /> Basketball</td>
        <td><input type="checkbox" name="activity[]" value="Kho-Kho" /> Kho-Kho</td>
        <td><input type="checkbox" name="activity[]" value="Volley ball" /> Volley ball</td>
      </tr>
      <tr>
        <td><input type="checkbox" name="activity[]" value="Cricket" /> Cricket</td>
        <td><input type="checkbox" name="activity[]" value="Net Ball" /> Net Ball</td>
        <td><input type="checkbox" name="activity[]" value="Weight Training" /> Weight Training</td>
      </tr>
      <tr>
        <td><input type="checkbox" name="activity[]" value="Equestrian" /> Equestrian</td>
        <td><input type="checkbox" name="activity[]" value="Rope Mallakhamb" /> Rope Mallakhamb</td>
        <td><input type="checkbox" name="activity[]" value="Yoga" /> Yoga</td>
      </tr>
      <tr>
        <td><input type="checkbox" name="activity[]" value="Football" /> Football</td>
        <td><input type="checkbox" name="activity[]" value="Shooting" /> Shooting</td>
        <td><input type="checkbox" name="activity[]" value="Combative Sports" /> Combative Sports</td>
      </tr>
      <tr>
        <td><input type="checkbox" name="activity[]" value="Gymnastics" /> Gymnastics</td>
        <td><input type="checkbox" name="activity[]" value="Soft Ball" /> Soft Ball</td>
      </tr>
    </table>
    <input type="checkbox" name="activity[]" value="Banasthali Sewa Dal (BSD)" /> Banasthali Sewa Dal (BSD)<br>
    <input type="checkbox" name="activity[]" value="National Service Scheme (NSS)" /> National Service Scheme (NSS)<br>
    <input type="checkbox" name="activity[]" value="National Cadet Corps (NCC)" /> National Cadet Corps (NCC)

    <h3 class="bold-h3">FIVE FOLD ACTIVITY- GROUP-3 (PRACTICAL EDUCATION)</h3>
    <table>
      <tr>
        <td><input type="checkbox" name="activity[]" value="Art and Craft with Ornamental Design (2D and 3D)" /> Art and
          Craft with Ornamental Design (2D and 3D)</td>
        <td><input type="checkbox" name="activity[]" value="Jewellery Design" /> Jewellery Design</td>
      </tr>
      <tr>
        <td><input type="checkbox" name="activity[]" value="Art and Craft with Ornamental Design (Ropes)" /> Art and
          Craft with Ornamental Design (Ropes)</td>
        <td><input type="checkbox" name="activity[]" value="Modernization of Ancient Art by Block Printing" />
          Modernization of Ancient Art by Block Printing</td>
      </tr>
      <tr>
        <td><input type="checkbox" name="activity[]" value="Art and Crafts with Fabric" /> Art and Crafts with Fabric
        </td>
        <td><input type="checkbox" name="activity[]" value="Photography Lab" /> Photography Lab</td>
      </tr>
      <tr>
        <td><input type="checkbox" name="activity[]" value="Craft and Design Methods" /> Craft and Design Methods</td>
        <td><input type="checkbox" name="activity[]" value="Soft Material Studies Lab" /> Soft Material Studies Lab</td>
      </tr>
      <tr>
        <td><input type="checkbox" name="activity[]" value="Design for Commercially Profitable Project" /> Design for
          Commercially Profitable Project</td>
        <td><input type="checkbox" name="activity[]" value="Stencil Printing" /> Stencil Printing</td>
      </tr>
      <tr>
        <td><input type="checkbox" name="activity[]" value="Digital Art Lab" /> Digital Art Lab</td>
        <td><input type="checkbox" name="activity[]" value="Surface Ornamentation" /> Surface Ornamentation</td>
      </tr>
      <tr>
        <td><input type="checkbox" name="activity[]" value="Yarn Craft" /> Fabric Construction in Textile</td>
        <td><input type="checkbox" name="activity[]" value="Woven Design" /> Woven Design</td>
      </tr>
      <tr>
        <td><input type="checkbox" name="activity[]" value="Hand Embrodery" /> Hand Embrodery</td>
        <td><input type="checkbox" name="activity[]" value="Yarn Craft" /> Yarn Craft</td>
      </tr>
    </table>
    <input type="checkbox" name="activity[]" value="Extension Programs for Women Empowerment" /> Extension Programs for
    Women Empowerment<br>
    <input type="checkbox" name="activity[]" value="FM Radio" /> FM Radio<br>
    <input type="checkbox" name="activity[]" value="Informal Education" /> Informal Education<br>
    <input type="checkbox" name="activity[]" value="Nutri Gardening and Post Harvest value Addition" /> Nutri Gardening
    and Post Harvest value Addition

    <h3 class="bold-h3">FIVE FOLD ACTIVITY- GROUP-4 MORAL EDUCATION (COMPULSORY ALL STUDENTS)</h3>
    <input type="checkbox" name="activity[]" value="Banasthali Campus Ethics" /> Banasthali Campus Ethics
    <p>Compliance of Vidyapith Rules and Wearing of Khadi, Discipline, Participation in National and Cultural
      Festival, Participation in Various Activities of the Vidyapith, Social Behavior, etc.</p>
    <hr class="bold-hr"><br>


    <script>
      // Function to validate the number of checkboxes selected
      function validateCheckbox() {
        var checkboxes = document.querySelectorAll('input[type="checkbox"]:checked');
        if (checkboxes.length === 0) {
          alert('Please select at least one checkbox.');
          return false;
        } else if (checkboxes.length > 3) {
          alert('You can select a maximum of three checkboxes.');
          return false;
        }
        return true;
      }

      // Get all checkboxes and attach onchange event listener
      var checkboxes = document.querySelectorAll('input[type="checkbox"]');
      checkboxes.forEach(function (checkbox) {
        checkbox.addEventListener('change', function () {
          var checkedCheckboxes = document.querySelectorAll('input[type="checkbox"]:checked');
          if (checkedCheckboxes.length > 3) {
            alert('You can select a maximum of three checkboxes.');
            this.checked = false; // Uncheck the checkbox
          }
        });
      });
    </script>



    <input type="submit" value="SUBMIT">

  </form>
</body>

</html>