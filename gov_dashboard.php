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

// Fetch all colleges from the database
$sql = "SELECT * FROM colleges";
$result = $conn->query($sql);

// Fetch government user's name to display
$govID = $_SESSION['govID'];
$govQuery = $conn->prepare("SELECT name FROM government WHERE id = ?");
$govQuery->bind_param("s", $govID);
$govQuery->execute();
$govResult = $govQuery->get_result();
$govName = $govResult->num_rows > 0 ? $govResult->fetch_assoc()['name'] : "Unknown User";

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Government Dashboard</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            color: #333;
            margin: 0;
            padding: 0;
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
            padding: 8px 12px;
            border-radius: 4px;
            background-color: #333;
        }
        .header a:hover {
            background-color: #444;
        }
        .content {
            display: flex;
            flex-direction: column;
            align-items: center;
            margin-top: 30px;
        }
        .college-list {
            width: 80%;
            max-width: 800px;
            margin-top: 20px;
        }
        .college-item {
            background-color: white;
            padding: 15px;
            margin: 10px 0;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .college-item button {
            background-color: gray;
            color: white;
            border: none;
            padding: 8px 16px;
            border-radius: 4px;
            cursor: pointer;
        }
        .college-item button:hover {
            background-color: #444;
        }
        h2 {
            color: #333;
            font-size: 24px;
            text-align: center;
        }
    </style>
</head>
<body>

<div class="header">
    <div>Welcome, <?php echo htmlspecialchars($govName); ?></div>
    <div>
        <a href="create_student.php">Create Student</a>
        <a href="add_college.php">Add College</a>
        <a href="add_questions.php">Add Questions</a>
        <a href="logout.php">Logout</a>
    </div>
</div>

<div class="content">
  <h1> WELCOME TO COLLEGE FEEDBACK <h1>
    </div>
</div>

</body>
</html>

<?php
// Close the database connection
$conn->close();
?>
