<?php
session_start();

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

// If already logged in, redirect to feedback page
if (isset($_SESSION['studentEnrollmentID']) && isset($_SESSION['loggedIn']) && $_SESSION['loggedIn'] === true) {
    header("Location: feedback.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Collect and sanitize input data
    $enrollmentID = $_POST['enrollmentID'];
    $password = $_POST['password'];

    // Check if the student exists in the database
    $sql = "SELECT * FROM student WHERE enrollmentID = '$enrollmentID' AND password = '$password'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        // Student found, login successful
        $row = $result->fetch_assoc();
        $_SESSION['studentEnrollmentID'] = $row['enrollmentID'];
        $_SESSION['studentName'] = $row['name'];
        $_SESSION['collegeName'] = $row['collegeName'];
        $_SESSION['loggedIn'] = true;

        // Redirect to feedback page
        header("Location: feedback.php");
        exit();
    } else {
        // Invalid login credentials
        $loginError = "Invalid Enrollment ID or Password";
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Login</title>
    <style>
        body {
            background-color: white;
            font-family: Arial, sans-serif;
            color: gray;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .login-container {
             background-color: #f4f4f4;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            width: 300px;
            text-align: center;
        }
        .login-container input[type="text"], .login-container input[type="password"] {
            width: 90%;
            padding: 10px;
            margin: 10px 0;
            border-radius: 5px;
            border: 1px solid #ccc;
        }
        .login-container input[type="submit"] {
            width: 100%;
            padding: 10px;
            background-color: red;
            color: white;
            border: none;
            border-radius: 5px;
        }
        .error {
            color: red;
        }
    </style>
</head>
<body>

    <div class="login-container">
        <h2>Student Login</h2>
        <?php
        if (isset($loginError)) {
            echo "<p class='error'>$loginError</p>";
        }
        ?>
        <form method="POST" action="student_login.php">
            <label for="enrollmentID">Enrollment ID</label>
            <input type="text" name="enrollmentID" required><br>
            <label for="password">Password</label>
            <input type="password" name="password" required><br>
            <input type="submit" value="Login">
        </form>
    </div>

</body>
</html>
