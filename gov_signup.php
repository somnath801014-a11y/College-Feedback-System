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

// Initialize error message variable
$errorMessage = "";

// Handle the form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get form input values
    $name = $_POST['name'];
    $govID = $_POST['id'];
    $password = $_POST['password'];
    $createdDate = date('Y-m-d'); // Current date

    // Check if any field is empty
    if (empty($name) || empty($govID) || empty($password)) {
        $errorMessage = "All fields are required!";
    } else {
        // Check if the user already exists by querying the database
        $checkQuery = "SELECT * FROM government WHERE id = '$govID'";
        $result = $conn->query($checkQuery);

        if ($result->num_rows > 0) {
            // User already exists
            $errorMessage = "User already exists! Please try another ID.";
        } else {
            // Prepare and execute the SQL query to insert new government user into the database
            $sql = "INSERT INTO government (name, id, password, createdDate) VALUES ('$name', '$govID', '$password', '$createdDate')";

            if ($conn->query($sql) === TRUE) {
                // Redirect to a login page or another page after successful signup
                header("Location: gov_login.php");
                exit();
            } else {
                $errorMessage = "Error: " . $conn->error;
            }
        }
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Government Signup</title>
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
        .signup-container {
            background-color: #f4f4f4;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            width: 300px;
            text-align: center;
        }
        h2 {
            text-align: center;
            color: #333;
        }
        .input-field {
            margin-bottom: 15px;
            width: 100%;
            text-align: left;
        }
        .input-field input {
            padding: 10px;
            width: 100%;
            border: 1px solid #ccc;
            border-radius: 4px;
        }
        .error-message {
            color: red;
            font-size: 14px;
            margin-bottom: 10px;
        }
        .signup-btn {
            padding: 10px;
            background-color: gray;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            width: 100%;
        }
        .signup-btn:hover {
            background-color: #333;
        }
    </style>
</head>
<body>

<div class="signup-container">
    <h2>Government Signup</h2>

    <!-- Error message if there's an issue -->
    <?php if (!empty($errorMessage)): ?>
        <div class="error-message"><?php echo $errorMessage; ?></div>
    <?php endif; ?>

    <!-- Signup Form -->
    <form method="POST" action="">
        <div class="input-field">
            <label for="name">Full Name:</label>
            <input type="text" name="name" id="name" placeholder="Enter your full name" required>
        </div>
        <div class="input-field">
            <label for="id">Government ID:</label>
            <input type="text" name="id" id="id" placeholder="Enter your government ID" required>
        </div>
        <div class="input-field">
            <label for="password">Password:</label>
            <input type="password" name="password" id="password" placeholder="Enter your password" required>
        </div>
        <button type="submit" class="signup-btn">Sign Up</button>
    </form>

    <p>Already have an account? <a href="gov_login.php">Login here</a></p>
</div>

</body>
</html>
