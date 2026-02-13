<?php
// Start the session
session_start();
// Assuming successful login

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
    // Get the submitted values
    $govID = $_POST['id'];
    $password = $_POST['password'];

    // Check if the fields are empty
    if (empty($govID) || empty($password)) {
        $errorMessage = "Both fields are required!";
    } else {
        // Prepare and execute the query to check if the government user exists
        $sql = "SELECT * FROM government WHERE id = '$govID' AND password = '$password'";
        $result = $conn->query($sql);

        // Check if a matching user is found
        if ($result->num_rows > 0) {
            // Store the user's session data
            $_SESSION['govID'] = $govID;
            $_SESSION['loggedIn'] = true;
            // Redirect to a dashboard or another page after successful login
            header("Location: gov_dashboard.php");
            exit();
        } else {
            $errorMessage = "Invalid ID or password!";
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
    <title>Government Login</title>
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
        .login-btn {
            padding: 10px;
            background-color: gray;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            width: 100%;
        }
        .login-btn:hover {
            background-color: #333;
        }
        .signup-link {
            margin-top: 10px;
        }
    </style>
</head>
<body>

<div class="login-container">
    <h2>Government Login</h2>

    <!-- Error message if there's an issue -->
    <?php if (!empty($errorMessage)): ?>
        <div class="error-message"><?php echo $errorMessage; ?></div>
    <?php endif; ?>

    <!-- Login Form -->
    <form method="POST" action="">
        <div class="input-field">
            <label for="id">Government ID:</label>
            <input type="text" name="id" id="id" placeholder="Enter your government ID" required>
        </div>
        <div class="input-field">
            <label for="password">Password:</label>
            <input type="password" name="password" id="password" placeholder="Enter your password" required>
        </div>
        <button type="submit" class="login-btn">Login</button>
    </form>

    <div class="signup-link">
        <p>Don't have an account? <a href="gov_signup.php">Sign up here</a></p>
    </div>
</div>

</body>
</html>
