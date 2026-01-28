<?php



// Check if the user is logged in
if (!isset($_SESSION['username'])) {
    header("Location: ../login.php"); // Redirect to the login page
    exit();
}


$host = 'localhost';
$user = 'root';
$pass = '';
$dbname = 'login_db';

$conn = mysqli_connect($host, $user, $pass, $dbname);
if (!$conn) {
    die('Could not connect: ' . mysqli_connect_error());
}


// Function to handle delete operation
function deleteRecord($id)
{
    global $conn;
    $sqlDelete = "DELETE FROM student_data WHERE smartcardID='" . mysqli_real_escape_string($conn, $id) . "'";

    if (mysqli_query($conn, $sqlDelete)) {
        echo "Record with ID $id deleted successfully";
    } else {
        echo "Could not delete record: " . mysqli_error($conn);
    }
}

// Function to display the table
function displayTable($result)
{
    echo '<table>';
    echo '<tr>
       <th>Roll No.</th>
       <th>Smartcard ID</th>
       <th>Course Name</th>
       <th>Phone No</th>
       <th>Class</th>
       <th>Student Name</th>
       <th>Father Name</th>
       <th>Email ID</th>
       <th>Delete</th>
       </tr>';

    $index = 0; // Unique index for each form
    while ($row = mysqli_fetch_assoc($result)) {
        $index++; // Increment index for each row
        echo '<tr>';
        echo '<td>' . $row['rollno'] . '</td>';
        echo '<td>' . $row['smartcardID'] . '</td>';
        echo '<td>' . $row['course_name'] . '</td>';
        echo '<td>' . $row['student_mobile_number'] . '</td>';
        echo '<td>' . $row['current_class'] . '</td>';
        echo '<td>' . $row['student_name'] . '</td>';
        echo '<td>' . $row['father_name'] . '</td>';
        echo '<td>' . $row['student_email'] . '</td>';
        echo '<td>
        <form id="deleteForm_' . $index . '" method="post" action="" onsubmit="return false;">
            <input type="hidden" name="delete" value="' . $row['smartcardID'] . '">
            <button type="button" onclick="showConfirmation(' . $index . ')">Delete</button>
        </form>
      </td>';

        echo '</tr>';
    }

    echo '</table>';
}

function displayTable2($result)
{
    echo '<table>';
    echo '<tr>
       <th>Class</th>
       <th>Semester</th>
       <th>Smartcard ID</th>
       <th>Roll No</th>
       <th>Mobile NO</th>
       <th>Student Name</th>
       <th>Father Name</th>
       <th>Activity Name</th>
       <th>Delete</th>
       </tr>';

    $index = 0; // Unique index for each form
    while ($row = mysqli_fetch_assoc($result)) {
        $index++; // Increment index for each row
        echo '<tr>';
        echo '<td>' . $row['class_name'] . '</td>'; // Adjust column name
        echo '<td>' . $row['semester'] . '</td>'; // Adjust column name
        echo '<td>' . $row['smart_card_id'] . '</td>'; // Adjust column name
        echo '<td>' . $row['roll_no'] . '</td>'; // Adjust column name
        echo '<td>' . $row['mobile_no'] . '</td>';
        echo '<td>' . $row['student_name'] . '</td>';
        echo '<td>' . $row['father_name'] . '</td>';
        echo '<td>' . $row['activity_name'] . '</td>';
        echo '<td>
        <form id="deleteForm_' . $index . '" method="post" action="" onsubmit="return false;">
            <input type="hidden" name="delete" value="' . $row['smart_card_id'] . '">
            <button type="button" onclick="showConfirmation(' . $index . ')">Delete</button>
        </form>
      </td>';

        echo '</tr>';
    }

    echo '</table>';
}

// Function to handle filter operation
function filterRecords($filterType, $filterValue)
{
    global $conn;

    // Check if the column name is valid
    $validColumns = ['course_name', 'activity_name'];

    if (!in_array($filterType, $validColumns)) {
        echo "Invalid column name.";
        return;
    }

    // Determine which table to search based on the filter type
    if ($filterType === 'course_name') {
        $tableName = 'student_data';
    } elseif ($filterType === 'activity_name') {
        $tableName = 'five_fold';
    } else {
        echo "Invalid filter type.";
        return;
    }

    // Using prepared statement to prevent SQL injection
    $sqlFilter = "SELECT * FROM $tableName WHERE $filterType LIKE ?";
    $stmt = mysqli_prepare($conn, $sqlFilter);

    // Check for errors in preparing the statement
if ($stmt) {
    $filterValue = '%' . mysqli_real_escape_string($conn, $filterValue) . '%';

    mysqli_stmt_bind_param($stmt, 's', $filterValue);
    mysqli_stmt_execute($stmt);
    $resultFilter = mysqli_stmt_get_result($stmt);

    if (mysqli_num_rows($resultFilter) > 0) {
        echo '<h2>Filtered Results</h2>';
        
        // Call the appropriate displayTable function based on the table type
        if ($tableName === 'student_data') {
            displayTable($resultFilter);
        } elseif ($tableName === 'five_fold') {
            displayTable2($resultFilter);
        } else {
            echo 'Invalid table type';
        }
    } else {
        echo 'No matching records found';
    }

    mysqli_stmt_close($stmt);
} else {
    echo "Error in preparing the statement: " . mysqli_error($conn);
}
}
// Function to handle view all operation
function viewAllRecords()
{
    global $conn;

    // Query for student_data table
    $sqlSelectStudentData = "SELECT * FROM student_data";
    $resultStudentData = mysqli_query($conn, $sqlSelectStudentData);

    // Check for errors in the query for student_data table
    if ($resultStudentData === false) {
        echo "Error in query: " . mysqli_error($conn);
        return;
    }

    // Check if any rows were returned for student_data table
    if (mysqli_num_rows($resultStudentData) > 0) {
        echo '<h2>Student Data Records</h2>';
        displayTable($resultStudentData);
    } else {
        echo 'No student data records found';
    }

    // Query for five_fold table
    $sqlSelectFiveFold = "SELECT * FROM five_fold";
    $resultFiveFold = mysqli_query($conn, $sqlSelectFiveFold);

    // Check for errors in the query for five_fold table
    if ($resultFiveFold === false) {
        echo "Error in query: " . mysqli_error($conn);
        return;
    }

    // Check if any rows were returned for five_fold table
    if (mysqli_num_rows($resultFiveFold) > 0) {
        echo '<h2>Five Fold Records</h2>';
        displayTable2($resultFiveFold);
    } else {
        echo 'No five fold records found';
    }
}

?>

<!DOCTYPE html>
<html>

<head>
    <title>Admin Dashboard</title>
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

        body {
            padding-top: 10%;
            /* Adjust as needed based on the heading height */
        }

        .confirmation-dialog {
            display: none;
            position: fixed;
            left: 50%;
            top: 40%;
            transform: translate(-50%, -50%);
            background-color: white;
            padding: 20px;
            border: 1px solid #ccc;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            text-align: center;
            /* Center-align the contents */
        }

        .confirmation-dialog button {
            margin: 10px;
            /* Add margin to separate buttons */
            padding: 10px 20px;
            cursor: pointer;
        }

        .confirmation-dialog p {
            margin-bottom: 20px;
            /* Add margin below the paragraph */
        }

        table {
            border-collapse: collapse;
            width: 90%;
            margin: 20px auto;
            background-color: #fff;
        }

        table,
        th,
        td {
            border: 1px solid #ddd;
        }

        th,
        td {
            border: 1px solid #ddd;
            padding: 12px;
            text-align: center;
        }

        th {
            background-color: #333;
            color: white;
        }

        form {
            margin-bottom: 20px;
            text-align: center;
        }

        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }

        select {
            width: 200px;
            /* Adjust this value to your preference */
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
            box-sizing: border-box;
            font-size: 16px;
        }

        /* Optional: Adjust styles for better appearance */
        option {
            font-size: 16px;
        }

        input[type="text"] {
            padding: 10px;
        }

        input[type="submit"],
        button {
            padding: 10px;
            background-color: #333;
            color: white;
            border: none;
            cursor: pointer;
        }

        input[type="submit"]:hover,
        button:hover {
            background-color: #555;
        }

        /* Adjusted the styles for the "View All" button */
        form[name="viewAllForm"] input[type="submit"] {
            position: absolute;
            background-color: #333;
            color: #fff;
            border: none;
            cursor: pointer;
            top: 100px;
            right: 20px;
            font-size: 18px;
            /* Increased font size */
            padding: 12px 24px;
            /* Adjusted padding */
            text-align: center;
            /* Centered text */
        }
    </style>
</head>

<body>
    <header>
        <h1>Student Details</h1><br><br>
    </header>
    <div id="confirmationDialog" class="confirmation-dialog">
        <p>Are you sure you want to delete this record?</p>
        <button id="confirmDelete">Yes</button>
        <button id="cancelDelete">No</button>
    </div>
   <!-- Filter form -->
<form method="post" action="">
    <div class="form-group">
        <label for="filterType">Filter by:</label>
        <select name="filterType" id="filterType">
            <option>Select</option>
            <option value="course_name">Certificate Course</option>
            <option value="activity_name">Five-Fold Activity</option>
        </select><br><br>
        <label for="filterValue">Enter the course or activity name to see details of students</label>
        <input type="text" name="filterValue" placeholder="Enter filter value" autocomplete="off">
        <input type="submit" name="filter" value="Filter"><br><br><br>
    </div>
</form>

    <!-- View All button -->
    <form method="post" action="" name="viewAllForm">
        <input type="submit" name="viewAll" value="View All Details">
    </form>
    <script>
        var deleteFormIndex; // To store the index of the delete form

        function showConfirmation(index) {
            deleteFormIndex = index; // Store the index of the delete form
            document.getElementById('confirmationDialog').style.display = 'block';
        }

        document.getElementById('cancelDelete').onclick = function () {
            document.getElementById('confirmationDialog').style.display = 'none';
        };

        document.getElementById('confirmDelete').onclick = function () {
            var formId = 'deleteForm_' + deleteFormIndex; // Get the ID of the delete form
            document.getElementById(formId).submit();
        };
    </script>

    <?php
    // Check for filter operation
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['filter'])) {
        $filterType = $_POST['filterType'];
        $filterValue = $_POST['filterValue'];
        filterRecords($filterType, $filterValue);
    } elseif ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['viewAll'])) {
        // Check for view all operation
        viewAllRecords();
    }

    // Check for delete operation
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete'])) {
        $idToDelete = $_POST['delete'];
        deleteRecord($idToDelete);
    }

    mysqli_close($conn);
    ?>
</body>

</html>
