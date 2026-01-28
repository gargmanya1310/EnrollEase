<?php
// session_start();
// Check if the user is logged in
if (!isset($_SESSION['username'])) {
    header("Location: ../login.php"); // Redirect to the login page
    exit();
}
?>
<html>
<head>
    <title>Home</title>
    <style>
    body {
        font-family: 'Arial', sans-serif;
        background-color: #f4f4f4;
        margin: 0;
        padding: 0;
    }

    header {
        position: fixed;
        top: 2%;
        left: 19%;
        height: 5%;
        width: calc(83% - 5%);
        padding: 15px 20px;
        background-color: #333;
        color: white;
        display: flex;
        justify-content: center;
        align-items: center;
        z-index: 99;
    }

    .container {
        display: flex;
        justify-content: center; /* Center the boxes horizontally */
        flex-wrap: wrap; /* Allow wrapping to the next line */
        padding-top: 2%;
    }

    .box {
        width: calc(50% - 40px); /* Set box width to 50% with margin included */
        height: 250px;
        background-color: #ddd;
        border: 1px solid #aaa;
        padding: 20px;
        margin: 20px;
        text-align: center;
        display: flex;
        justify-content: center;
        align-items: center;
        flex-direction: column; /* Display text vertically */
    }

    .label {
        margin-bottom: 10px; /* Spacing between labels */
    }

    .output {
        margin-bottom: 20px; /* Spacing between output and the next label */
    }
</style>



</head>
<body>
    <header>
        <h1>Home Page</h1>
    </header>

    <div class="container">
    <div class="box">
    <?php
    $servername = "localhost";
    $username = "root";
    $password = "";  // Default password for XAMPP is an empty string
    $dbname = "login_db";

    // Create connection
    $conn = new mysqli($servername, $username, $password, $dbname);

    // Check connection
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    // Query to get the number of courses
    $sql_courses = "SELECT COUNT(*) as num_courses FROM courses";
    $result_courses = $conn->query($sql_courses);
    
    // Query to get the total number of students
    $sql_students_courses = "SELECT COUNT(*) as total_students FROM student_data WHERE course_name IS NOT NULL"; // Assuming students are associated with courses via course_id
    $result_students_courses = $conn->query($sql_students_courses);

    if ($result_courses->num_rows > 0 && $result_students_courses->num_rows > 0) {
        $row_courses = $result_courses->fetch_assoc();
        $row_students_courses = $result_students_courses->fetch_assoc();

        echo "<div class='label'><strong>Number of Courses:</strong> " . $row_courses["num_courses"] . "</div>";
        echo "<div class='output'><strong>Total Students in Courses:</strong> " . $row_students_courses["total_students"] . "</div>";
    } else {
        echo "No courses found.";
    }

    // Close connection
    $conn->close();
    ?>
</div>
<div class="box">
    <?php
    // Reconnect to the database
    $conn = new mysqli($servername, $username, $password, $dbname);

    // Check connection
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    // Query to get the number of activities
    $sql_activities = "SELECT COUNT(*) as num_activities FROM activities";
    $result_activities = $conn->query($sql_activities);

    // Query to get the total number of students
    $sql_students_activities = "SELECT COUNT(*) as total_students FROM five_fold WHERE activity_name IS NOT NULL"; // Assuming students are associated with activities via activity_id
    $result_students_activities = $conn->query($sql_students_activities);

    if ($result_activities->num_rows > 0 && $result_students_activities->num_rows > 0) {
        $row_activities = $result_activities->fetch_assoc();
        $row_students_activities = $result_students_activities->fetch_assoc();

        echo "<div class='label'><strong>Number of Activities:</strong> " . $row_activities["num_activities"] . "</div>";
        echo "<div class='output'><strong>Total Students in Activities:</strong> " . $row_students_activities["total_students"] . "</div>";
    } else {
        echo "No activities found.";
    }

    // Close connection
    $conn->close();
    ?>
</div>
<br><br>
<div class="box">
    <?php
    // Reconnect to the database
    $conn = new mysqli($servername, $username, $password, $dbname);

    // Check connection
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    // Query to select all data from the 'department' table
    $sql_department_data = "SELECT * FROM departments";
    $result_department_data = $conn->query($sql_department_data);

    if ($result_department_data->num_rows > 0) {
        echo "<div class='label'><strong>Department Table:</strong></div>";
        echo "<table border='1'>";
        echo "<tr><th>Department ID</th><th>Department Name</th></tr>";

        // Output data of each row
        while($row_department_data = $result_department_data->fetch_assoc()) {
            echo "<tr><td>" . $row_department_data["department_id"] . "</td><td>" . $row_department_data["department_name"] . "</td></tr>";
        }

        echo "</table>";
    } else {
        echo "No data found in the 'department' table.";
    }

    // Close connection
    $conn->close();
    ?>
</div>

<div class="box">
    <?php
    // Reconnect to the database
    $conn = new mysqli($servername, $username, $password, $dbname);

    // Check connection
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    // Query to select all data from the 'category' table
    $sql_category_data = "SELECT * FROM activity_categories";
    $result_category_data = $conn->query($sql_category_data);

    if ($result_category_data->num_rows > 0) {
        echo "<div class='label'><strong>Category Table:</strong></div>";
        echo "<table border='1'>";
        echo "<tr><th>Category ID</th><th>Category Name</th></tr>";

        // Output data of each row
        while($row_category_data = $result_category_data->fetch_assoc()) {
            echo "<tr><td>" . $row_category_data["id"] . "</td><td>" . $row_category_data["name"] . "</td></tr>";
        }

        echo "</table>";
    } else {
        echo "No data found in the 'category' table.";
    }

    // Close connection
    $conn->close();
    ?>
</div>


    </div>
</body>
</html>
