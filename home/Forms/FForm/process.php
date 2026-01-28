

<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "login_db"; // Replace with your actual database name

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $class_name = $_POST["cname"];
    $semester = $_POST["sem"];
    $smart_card_id = $_POST["id"];
    $enrollment_no = $_POST["enroll"];
    $roll_no = $_POST["roll"];
    $student_name = $_POST["name"];
    $father_name = $_POST["fname"];
    $mother_name = $_POST["mname"];
    $mobile_no = $_POST["mobile"];

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $checkboxes = isset($_POST['activity']) ? $_POST['activity'] : array();

        if (empty($checkboxes) || count($checkboxes) > 3) {
            echo "Error: Please select at least one checkbox and a maximum of three checkboxes.";
            exit();
        }

       // Use a loop to process each selected checkbox
       $activity_name = ""; // For display
       $activity_name_db = array(); // For database storage
       
       for ($i = 0; $i < count($checkboxes); $i++) {
           // Format for display
           $activity_name .= htmlspecialchars($checkboxes[$i]) ;
       
           // Store for database
           $activity_name_db[] = $checkboxes[$i];
       }
       
       // If you want to store the comma-separated values in the database
       $activity_name_db_string = implode(', ', $activity_name_db);
       

        

        // Insert data into the database
        $query = "INSERT INTO five_fold (class_name, semester, smart_card_id, enrollment_no, roll_no, student_name, father_name, mother_name, mobile_no, activity_name)
                  VALUES ('$class_name', '$semester', '$smart_card_id', '$enrollment_no', '$roll_no', '$student_name', '$father_name', '$mother_name', '$mobile_no', '$activity_name_db_string')";

        if ($conn->query($query) === TRUE) {
            // After successful insertion, redirect the user to a success page or display a success message
            echo "<h3>Form submitted successfully!</h3>";
            echo "<a href='../../home.php'>Go back to home page</a>";
        } else {
            echo "Error: " . $query . "<br>" . $conn->error;
        }
    }
}

$conn->close();
?>
