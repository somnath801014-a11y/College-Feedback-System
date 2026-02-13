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

// If the student is not logged in, redirect to login page
if (!isset($_SESSION['studentEnrollmentID']) || $_SESSION['loggedIn'] !== true) {
    header("Location: student_login.php");
    exit();
}

// Retrieve student's name and college name from session
$studentName = $_SESSION['studentName'];
$collegeName = $_SESSION['collegeName'];
$studentEnrollmentID = $_SESSION['studentEnrollmentID'];

// Check if student has already given feedback
$sql_check_feedback = "SELECT * FROM feedback WHERE studentEnrollmentID = '$studentEnrollmentID'";
$result_check_feedback = $conn->query($sql_check_feedback);

if ($result_check_feedback->num_rows > 0) {
    // If feedback exists, show thank you message
    $feedbackGiven = true;
} else {
    // If no feedback, fetch all questions
    $sql = "SELECT * FROM questions";
    $result = $conn->query($sql);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $allFeedback = true;
    $feedbackData = [];
    foreach ($_POST['feedback'] as $question => $response) {
        if (empty($response)) {
            $allFeedback = false;
            break;
        }
        // Store numeric feedback values instead of string
        $numericFeedback = intval($response);
        $feedbackData[] = [
            'question' => $question,
            'feedback' => $numericFeedback
        ];
    }

    // If all feedback provided, insert into the database
    if ($allFeedback) {
        foreach ($feedbackData as $data) {
            $question = $data['question'];
            $feedback = $data['feedback'];
            $sql_feedback = "INSERT INTO feedback (question, feedback, collegeName, studentEnrollmentID) 
                             VALUES ('$question', '$feedback', '$collegeName', '$studentEnrollmentID')";
            if (!$conn->query($sql_feedback)) {
                echo "Error: " . $sql_feedback . "<br>" . $conn->error;
            }
        }
        // Feedback successfully saved, reload the page to show thank you message
        header("Location: feedback.php");
        exit();
    } else {
        $error_message = "Please answer all the questions.";
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Feedback</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f2f2f2;
            text-align: center;
        }
        .container {
            width: 80%;
            margin: 0 auto;
            background-color: white;
            padding: 20px;
            border-radius: 5px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
        h2 {
            color: #4CAF50;
        }
        .table-container {
            width: 100%;
            margin-top: 20px;
            background-color: #ffffff;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        table, th, td {
            border: 1px solid #ddd;
        }
        th, td {
            padding: 12px;
            text-align: left;
        }
        th {
            background-color: #f4f4f4;
        }
        .feedback-buttons {
            margin: 5px;
        }
        .feedback-buttons input {
            padding: 8px 16px;
            margin: 5px;
            border-radius: 5px;
            border: 1px solid #ccc;
            background-color: #f0f0f0;
            cursor: pointer;
        }
        .feedback-buttons input:hover {
            background-color: #4CAF50;
            color: white;
        }
        .thank-you {
            font-size: 20px;
            color: green;
            font-weight: bold;
        }
        .error {
            color: red;
            font-weight: bold;
        }
        .logout {
            position: absolute;
            top: 20px;
            right: 20px;
            background-color: #f44336;
            color: white;
            padding: 10px;
            border-radius: 5px;
            text-decoration: none;
        }
        .logout:hover {
            background-color: #d32f2f;
        }
    </style>
</head>
<body>

    <!-- Logout link -->
    <a href="logout.php" class="logout">Logout</a>

    <div class="container">
        <h2>Welcome, <?php echo $studentName; ?></h2>

        <?php if (isset($feedbackGiven) && $feedbackGiven === true): ?>
            <p class="thank-you">Thank you for your feedback!</p>
        <?php else: ?>

            <?php if (isset($error_message)) { echo "<p class='error'>$error_message</p>"; } ?>

            <?php if ($result->num_rows > 0): ?>
                <form method="POST" action="">
                    <div class="table-container">
                        <table>
                            <thead>
                                <tr>
                                    <th>Question</th>
                                    <th>Feedback</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $questionCounter = 1;
                                while ($row = $result->fetch_assoc()):
                                    $question = $row['question'];
                                ?>
                                    <tr>
                                        <td><?php echo $questionCounter . ". " . $question; ?></td>
                                        <td>
                                            <div class="feedback-buttons">
                                                <label><input type="radio" name="feedback[<?php echo $question; ?>]" value="1" required> Very Poor</label>
                                                <label><input type="radio" name="feedback[<?php echo $question; ?>]" value="2"> Poor</label>
                                                <label><input type="radio" name="feedback[<?php echo $question; ?>]" value="3"> Average</label>
                                                <label><input type="radio" name="feedback[<?php echo $question; ?>]" value="4"> Good</label>
                                                <label><input type="radio" name="feedback[<?php echo $question; ?>]" value="5"> Best</label>
                                            </div>
                                        </td>
                                    </tr>
                                <?php
                                $questionCounter++;
                                endwhile;
                                ?>
                            </tbody>
                        </table>
                    </div>
                    <br>
                    <input type="submit" value="Submit Feedback">
                </form>
            <?php else: ?>
                <p>No questions available. Please try again later.</p>
            <?php endif; ?>

        <?php endif; ?>

    </div>

</body>
</html>
