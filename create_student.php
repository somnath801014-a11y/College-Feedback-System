<?php
// Start the session
session_start();

// Database connection settings
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "collegeDB";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if the government user is logged in, otherwise redirect to login page
if (!isset($_SESSION['govID']) || !isset($_SESSION['loggedIn']) || $_SESSION['loggedIn'] !== true) {
    header("Location: gov_login.php");
    exit();
}

// Fetch all colleges to populate the dropdown
$collegesQuery = "SELECT collegeName FROM colleges";
$collegesResult = $conn->query($collegesQuery);

// Handle form submission for creating a student
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $enrollmentID = $_POST['enrollmentID'];  // Get the enrollment ID
    $studentName = $_POST['studentName'];
    $studentPassword = $_POST['studentPassword'];
    $collegeName = $_POST['collegeName'];  // Get selected college name
    $studyingYear = $_POST['studyingYear'];
    $admissionDate = $_POST['admissionDate'];

    // Insert student data into the student table
    $insertSQL = "INSERT INTO student (enrollmentID, name, password, collegeName, studyingYear, admissionDate)
                  VALUES ('$enrollmentID', '$studentName', '$studentPassword', '$collegeName', '$studyingYear', '$admissionDate')";

    if ($conn->query($insertSQL) === TRUE) {
        $successMessage = "Student created successfully!";
    } else {
        $errorMessage = "Error: " . $insertSQL . "<br>" . $conn->error;
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Student</title>
    <style>
        /* Style the page similar to previous pages */
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            color: #333;
            margin: 0;
        }
        .header {
            background-color: gray;
            color: white;
            padding: 10px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .header a {
            color: white;
            text-decoration: none;
            padding: 10px 15px;
            border-radius: 4px;
            background-color: #333;
        }
        .header a:hover {
            background-color: #444;
        }
        .content {
            margin: 30px;
            padding: 20px;
            background-color: white;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            width: 60%;
            margin: 0 auto;
        }
        .content h2 {
            text-align: center;
        }
        .form-group {
            margin-bottom: 15px;
        }
        .form-group label {
            font-size: 16px;
            display: block;
            margin-bottom: 5px;
        }
        .form-group input, .form-group select {
            width: 100%;
            padding: 8px;
            font-size: 16px;
            border: 1px solid #ddd;
            border-radius: 4px;
        }
        .form-group input[type="submit"] {
            background-color: gray;
            color: white;
            cursor: pointer;
        }
        .form-group input[type="submit"]:hover {
            background-color: #444;
        }
        .message {
            text-align: center;
            margin-top: 15px;
        }
        .message p {
            font-size: 16px;
            padding: 10px;
            border-radius: 4px;
        }
        .error {
            background-color: #f8d7da;
            color: #721c24;
        }
        .success {
            background-color: #d4edda;
            color: #155724;
        }
    </style>
</head>
<body>

<div class="header">
    <div>Welcome, <?php echo isset($_SESSION['govName']) ? $_SESSION['govName'] : 'Government User'; ?></div>
    <div>
        <a href="gov_dashboard.php">Dashboard</a>
        <a href="logout.php">Logout</a>
    </div>
</div>

<div class="content">
    <h2>Create New Student</h2>

    <?php if (isset($errorMessage)): ?>
        <div class="message error">
            <p><?php echo $errorMessage; ?></p>
        </div>
    <?php endif; ?>

    <?php if (isset($successMessage)): ?>
        <div class="message success">
            <p><?php echo $successMessage; ?></p>
        </div>
    <?php endif; ?>

    <form method="POST" action="">
        <div class="form-group">
            <label for="enrollmentID">Enrollment ID</label>
            <input type="text" id="enrollmentID" name="enrollmentID" required>
        </div>
        <div class="form-group">
            <label for="studentName">Student Name</label>
            <input type="text" id="studentName" name="studentName" required>
        </div>
        <div class="form-group">
            <label for="studentPassword">Password</label>
            <input type="password" id="studentPassword" name="studentPassword" required>
        </div>
        <div class="form-group">
            <label for="collegeName">College</label>
            <select id="collegeName" name="collegeName" required>
                <option value="">Select College</option>
                <?php
                // Populate dropdown with college names from the database
                if ($collegesResult->num_rows > 0) {
                    while ($row = $collegesResult->fetch_assoc()) {
                        echo "<option value='" . $row['collegeName'] . "'>" . $row['collegeName'] . "</option>";
                    }
                } else {
                    echo "<option value=''>No colleges available</option>";
                }
                ?>
            </select>
        </div>
        <div class="form-group">
            <label for="studyingYear">Studying Year</label>
            <input type="text" id="studyingYear" name="studyingYear" required>
        </div>
        <div class="form-group">
            <label for="admissionDate">Admission Date</label>
            <input type="date" id="admissionDate" name="admissionDate" required>
        </div>
        <div class="form-group">
            <input type="submit" value="Create Student">
        </div>
    </form>
</div>

</body>
</html>

<?php
// Close the database connection
$conn->close();
?>
