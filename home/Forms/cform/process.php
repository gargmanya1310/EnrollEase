<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "login_db";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$smartcardID = $_POST["id"];
$rollno = $_POST["roll"];
$session = $_POST["session"];
$enroll = $_POST["enroll"];
$course_category = $_POST["course_category"];
$course_name = $_POST["course_name"];
$student_name = $_POST["name"];
$dob = $_POST["dob"];
$father_name = $_POST["fname"];
$mother_name = $_POST["mname"];
$guardian_name = $_POST["gname"];
$address = $_POST["add"];
$phone_number = $_POST["phone"];
$residential_state = $_POST["state"];
$language = $_POST["lang"];
$current_class = $_POST["class"];
$hostel_name = $_POST["hostel"];
$student_mobile_number = $_POST["mob"];
$student_aadhaar_number = $_POST["adhaar"];
$student_email = $_POST["email"];

function insertData($conn, $exam_data, $smartcardID, $examination, $board, $subject, $year, $marksObtained, $totalMarks) {
    $sql = "INSERT INTO $exam_data (sid, examination, board, subject, year, marks_obtained, total_marks)
            VALUES ('$smartcardID', '$examination', '$board', '$subject', '$year', '$marksObtained', '$totalMarks')";

if ($conn->query($sql) === TRUE) {
    return true;
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
    return false;
}
}

// Insert into the 'student_data' table
$insertStudentQuery = "INSERT INTO student_data (smartcardID, rollno, session, enroll,course_category,course_name, student_name, dob, father_name, 
        mother_name, guardian_name, address, phone_number, residential_state, language, current_class, 
        hostel_name, student_mobile_number, student_aadhaar_number, student_email) 
        VALUES ('$smartcardID', '$rollno', '$session', '$enroll', '$course_category','$course_name','$student_name', '$dob', '$father_name', 
        '$mother_name', '$guardian_name', '$address', '$phone_number', '$residential_state', '$language', '$current_class', 
        '$hostel_name', '$student_mobile_number', '$student_aadhaar_number', '$student_email')";
        $success=false;
// Check if the student data is inserted successfully
if (mysqli_query($conn, $insertStudentQuery)) {
    // Process table data (loop through 5 sets of exam data)
    for ($i = 1; $i <= 5; $i++) {
        $examName = isset($_POST[$i . '1']) ? $_POST[$i . '1'] : '';
        $board = isset($_POST[$i . '2']) ? $_POST[$i . '2'] : '';
        $subject = isset($_POST[$i . '3']) ? $_POST[$i . '3'] : '';
        $year = isset($_POST[$i . '4']) ? $_POST[$i . '4'] : 0;
        $marksObtained = isset($_POST[$i . '5']) ? $_POST[$i . '5'] : 0;
        $totalMarks = isset($_POST[$i . '6']) && is_numeric($_POST[$i . '6']) ? intval($_POST[$i . '6']) : null;


        $examination = "";
        switch ($i) {
            case 1:
                $examination = "Secondary/High School";
                break;
            case 2:
                $examination = "Intermediate/10+2";
                break;
            case 3:
                $examination = "Graduation";
                break;
            case 4:
                $examination = "Post Graduation";
                break;
            case 5:
                $examination = "Certificate/Diploma";
                break;
            default:
                break;
        }
        // Insert data into the 'exam_data' table
        if (!insertData($conn, 'exam_data', $smartcardID, $examination, $board, $subject, $year, $marksObtained, $totalMarks)) {
            $success = false;
        }
        else{
            $success = true;
        }
    }

    if ($success) {
        echo "<h3>Form submitted successfully!</h3>";
        echo "<a href='../../home.php'>Go back to home page</a>";
    } else {
        echo "Error inserting exam data.";
    }
} else {
    echo "Error inserting student data: " . mysqli_error($conn);
}



$conn->close();

?>
