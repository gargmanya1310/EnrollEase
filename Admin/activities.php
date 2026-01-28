<?php

//session_start();

// Check if the user is logged in
if (!isset($_SESSION['username'])) {
    header("Location: ../login.php"); // Redirect to the login page
    exit();
}


$host = 'localhost';
$user = 'root';
$pass = '';
$dbname = 'login_db';

$conn =mysqli_connect($host, $user, $pass, $dbname);

if (!$conn) {
    die("Connection failed: " .mysqli_connect_error());
}

//Add activity form submission
function insertRecord($activityID, $activityName, $location,$category_id) {
    global $conn;
    $sqlInsert = "INSERT INTO activities (id, name, location, category_id) VALUES ('$activityID', '$activityName', '$location','$category_id')";
    
    if (mysqli_query($conn, $sqlInsert)) {
        echo "New activity added successfully";
    } else {
        echo "Could not add new activity: " . mysqli_error($conn);
    }
}



//Delete activity 
function deleteRecord($id)
{
    global $conn;
    $sqlDelete = "DELETE FROM activities WHERE id='" . mysqli_real_escape_string($conn, $id) . "'";

    if (mysqli_query($conn, $sqlDelete)) {
        echo "Record with ID $id deleted successfully";
    } else {
        echo "Could not delete record: " . mysqli_error($conn);
    }
}
// Function to handle search operation
function searchRecords($searchTerm) {
    global $conn;
    $sqlSearch = "SELECT * FROM activities WHERE 
                  id LIKE '%$searchTerm%' OR
                  name LIKE '%$searchTerm%'";
    
    $resultSearch = mysqli_query($conn, $sqlSearch);
    
    if (mysqli_num_rows($resultSearch) > 0) {
        echo '<h2>Search Results</h2>';
        echo '<table>';
        echo '<tr>
        <th>Activity ID</th>
        <th>Activity Name</th>
        <th>Location</th>
        <th>Category_id</th>
        <th>Delete</th>
        </tr>';

        $index=0;
    while ($rowSearch = mysqli_fetch_assoc($resultSearch)) {
        $index++;
        echo '<tr>';
        echo '<td>' . $rowSearch['id'] . '</td>';
        echo '<td>' . $rowSearch['name'] . '</td>';
        echo '<td>' . $rowSearch['location'] . '</td>';
        echo '<td>' . $rowSearch['category_id'] . '</td>';
        echo '<td>
        <form id="deleteForm_' . $index.'" method="post" action="" onsubmit="return false;">
            <input type="hidden" name="delete" value="' . $rowSearch['id'] . '">
            <button type="button" onclick="showConfirmation(' . $index . ')">Delete</button>
        </form>
      </td>';

            echo '</tr>';
        }

        echo '</table>';
    } else {
        echo 'No matching records found';
    }
}


// Display filtered or all activities based on user input
function displayTable($result)
{
    echo '<table>';
    echo '<tr>
       <th>Activity ID</th>
       <th>Activity Name</th>
       <th>Location</th>
       <th>Category_id</th>
       <th>Delete</th>
       </tr>';

    $index=0;
    while ($row = mysqli_fetch_assoc($result)) {
        $index++;
        echo '<tr>';
        echo '<td>' . $row['id'] . '</td>';
        echo '<td>' . $row['name'] . '</td>';
        echo '<td>' . $row['location'] . '</td>';
        echo '<td>' . $row['category_id'] . '</td>';
        echo '<td>
        <form id="deleteForm_' . $index.'" method="post" action="" onsubmit="return false;">
            <input type="hidden" name="delete" value="' . $row['id'] . '">
            <button type="button" onclick="showConfirmation(' . $index . ')">Delete</button>
        </form>
      </td>';

        echo '</tr>';
    }

    echo '</table>';
}



// Handle View All button click
function viewAllRecords()
{
    global $conn;
    $sqlSelectAll = "SELECT * FROM activities";
    $resultAll = mysqli_query($conn, $sqlSelectAll);

    if (mysqli_num_rows($resultAll) > 0) {
        echo '<h2>All Records</h2>';
        displayTable($resultAll);
    } else {
        echo 'No records found';
    }
}

?>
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
    top: 50%;
    left: 60%;
    transform: translate(-50%, -50%);
    background-color: white;
    padding: 20px;
    border-radius: 1px solid #ccc;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    text-align: center;
}


.confirmation-dialog button{
    padding: 10px 20px;
    margin: 10px;
    cursor: pointer;
}
.confirmation-dialog p{
    margin-bottom: 20px;
}


table {
            border-collapse: collapse;
            width: 90%;
            margin: 20px auto;
            background-color: #fff;
        }
        table, th, td {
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
    margin: 20px auto;
    text-align: center;
}

label {
    display: inline-block;
    width: 150px; /* Adjust the width as needed */
    text-align: right;
    margin-bottom: 10px;
}

input {
    width: 180px; /* Adjust the width as needed */
    margin-bottom: 10px;
}

button {
    margin-top: 10px;
}


    input[type="time"] {
        width: 160px;
            padding: 10px;
        }

        input[type="text"] {
            padding: 10px;
        }

        input[type="submit"], button {
            padding: 10px;
            background-color: #333;
            color: white;
            border: none;
            cursor: pointer;
        }

        input[type="submit"]:hover, button:hover {
            background-color: #555;
        }
        .hidden{
            display: none;
        }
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

        form[name="viewAllForm"] input[type="submit"]:hover {
            background-color: #555;
        }
        form[name="add"] input[type="submit"] {
            position: absolute;
            background-color: #333;
            border: none;
            color: #fff;
            top: 100px;
            right: 250px;
            padding: 12px 24px;
            text-align: center;
            font-size: 18px;
            cursor: pointer;
        }

        form[name="add"] input[type="submit"]:hover {
            background-color: #555;
        }
        form[name="see"] input[type="submit"] {
            position: absolute;
            background-color: #333;
            border: none;
            color: #fff;
            top: 100px;
            right: 470px;
            padding: 12px 24px;
            text-align: center;
            font-size: 18px;
            cursor: pointer;
        }

        form[name="see"] input[type="submit"]:hover {
            background-color: #555;
        }
    </style>
</head>
<body>
<header>
<h1>Activities</h1>
    </header>
<div id="confirmationDialog" class="confirmation-dialog">
    <p>Are you sure you want to delete this record?</p>
    <button id="confirmDelete">Yes</button>
    <button id="cancelDelete">No</button>
</div>
 <!-- Add Instructor button -->
 <form method="post" action="" name="add">
        <input type="submit" name="add" value="Add Activity">
    </form>

    <!-- Search button -->
    <form method="post" action="" name="see">
        <input type="submit" name="see" value="Search Activity">
    </form>

    <!-- Insert form -->
    <form id="insert-form" method="post" action="" class="hidden">
    
       <label for="activityID">Activity ID:</label>
        <input type="text" name="activityID" required autocomplete="off"><br><br>
        <label for="activityName">Activity Name:</label>
        <input type="text" name="activityName" required autocomplete="off"><br><br>
        <label for="location">Location:</label>
        <input type="text" name="location" required autocomplete="off"><br><br>
        <label for="category_id">Category_id:</label>
        <input type="text" name="category_id" required autocomplete="off"><br><br>
    <button type="submit" name="insert">Add Activity</button>
</form>


    <!-- Search form -->
    <form id="search-form" method="post" action="" class="hidden">
        <label for="searchTerm">Search Activity:</label>
        <input type="text" name="searchTerm" placeholder="Enter activity id or name" autocomplete="off">
        <input type="submit" name="search" value="Search">
    </form>
    
 <!-- View All button -->
 <form method="post" action="" name="viewAllForm">
        <input type="submit" name="viewAll" value="View All Activities">
    </form>
    <script>
        document.forms['add'].addEventListener('submit', function(event) {
            event.preventDefault(); // Prevent form submission
            document.getElementById('search-form').classList.add('hidden'); // Hide search form
            document.getElementById('insert-form').classList.remove('hidden'); // Show insert form
        });

        document.forms['see'].addEventListener('submit', function(event) {
            event.preventDefault(); // Prevent form submission
            document.getElementById('insert-form').classList.add('hidden'); // Hide insert form
            document.getElementById('search-form').classList.remove('hidden'); // Show search form
        });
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
// Check for search operation
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['search'])) {
    $searchTerm = mysqli_real_escape_string($conn, $_POST['searchTerm']);
    searchRecords($searchTerm);
} elseif ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['insert'])) {
    // Check for insert operation
    $activityID = mysqli_real_escape_string($conn, $_POST['activityID']);
    $activityName = mysqli_real_escape_string($conn, $_POST['activityName']);
    $location = mysqli_real_escape_string($conn, $_POST['location']);
    $category_id = mysqli_real_escape_string($conn, $_POST['category_id']);
    insertRecord($activityID, $activityName,$location,$category_id);
}elseif ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['viewAll'])) {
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