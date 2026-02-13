<?php
// Database connection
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

// Fetch all colleges
$sql_colleges = "SELECT * FROM colleges";
$result_colleges = $conn->query($sql_colleges);

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>College Feedback System</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f0f0f0; /* Light Gray background */
            color: #333;
            margin: 0;
            padding: 0;
        }
        .container {
            width: 80%;
            margin: 0 auto;
            background-color: white; /* White background for content */
            padding: 20px;
            border-radius: 5px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
        h2 {
            color: #333; /* Dark text for title */
        }
        .colleges-list {
            width: 100%;
            margin-top: 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            background-color: white;
        }
        table, th, td {
            border: 1px solid #ddd;
        }
        th, td {
            padding: 12px;
            text-align: left;
        }
        th {
            background-color: #f4f4f4; /* Light gray background for headers */
        }
        .view-button {
            padding: 8px 16px;
            background-color: #888; /* Gray color for button */
            color: white;
            border-radius: 5px;
            border: none;
            cursor: pointer;
        }
        .view-button:hover {
            background-color: #777; /* Darker gray on hover */
        }
        .login-buttons {
            position: absolute;
            top: 20px;
            right: 20px;
        }
        .login-buttons a {
            padding: 10px 20px;
            background-color: #888; /* Gray color for login buttons */
            color: white;
            text-decoration: none;
            border-radius: 500px;
            margin-left: 10px;
        }
        .login-buttons a:hover {
            background-color: #777; /* Darker gray on hover */
        }
    </style>
</head>
<body>

    <!-- Top-right login buttons -->
    <div class="login-buttons">
        <a href="student_login.php">Student Login</a>
        <a href="gov_login.php">Government Login</a>
    </div>

    <div class="container">
        <h2>College Feedback System</h2>

        <h3>List of Colleges</h3>

        <?php if ($result_colleges->num_rows > 0): ?>
            <div class="colleges-list">
                <table>
                    <thead>
                        <tr>
                            <th>College Name</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = $result_colleges->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo $row['collegeName']; ?></td>
                                <td>
                                    <form action="view_feedback.php" method="POST">
                                        <input type="hidden" name="collegeName" value="<?php echo $row['collegeName']; ?>">
                                        <input type="submit" class="view-button" value="View Feedback">
                                    </form>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <p>No colleges available.</p>
        <?php endif; ?>

    </div>

</body>
</html>
