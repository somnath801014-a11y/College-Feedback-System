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

// Get college name from POST
$collegeName = $_POST['collegeName'];

// Fetch all questions for the selected college
$sql_questions = "SELECT DISTINCT question FROM feedback WHERE collegeName = '$collegeName'";
$result_questions = $conn->query($sql_questions);

// Calculate average feedback for each question
function getAverageRating($question, $collegeName, $conn) {
    // Calculate the average rating for a given question in a specific college
    $sql_feedback = "SELECT feedback FROM feedback WHERE question = '$question' AND collegeName = '$collegeName'";
    $result_feedback = $conn->query($sql_feedback);

    if ($result_feedback->num_rows > 0) {
        $total_rating = 0;
        $num_feedback = $result_feedback->num_rows;

        while ($row = $result_feedback->fetch_assoc()) {
            $total_rating += (int)$row['feedback'];
        }

        // Calculate the average rating
        return round($total_rating / $num_feedback, 1); // rounding to 1 decimal place
    }

    return 0; // No feedback, return 0
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View College Feedback</title>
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
            color: #333;
        }
        .feedback-list {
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
        .stars {
            color: gold;
        }
        .star {
            font-size: 20px;
        }
        .back-button {
            padding: 10px 20px;
            background-color: #888;
            color: white;
            border-radius: 5px;
            text-decoration: none;
            margin-top: 20px;
        }
        .back-button:hover {
            background-color: #777; /* Darker gray on hover */
        }
    </style>
</head>
<body>

    <div class="container">
        <h2>Feedback for College: <?php echo $collegeName; ?></h2>

        <?php if ($result_questions->num_rows > 0): ?>
            <div class="feedback-list">
                <table>
                    <thead>
                        <tr>
                            <th>Question</th>
                            <th>Average Rating</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = $result_questions->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo $row['question']; ?></td>
                                <td>
                                    <?php 
                                        // Get average rating for the question
                                        $average_rating = getAverageRating($row['question'], $collegeName, $conn);
                                        // Display stars based on average rating
                                        for ($i = 1; $i <= 5; $i++) {
                                            if ($i <= $average_rating) {
                                                echo "<span class='star'>&#9733;</span>"; // filled star
                                            } else {
                                                echo "<span class='star'>&#9734;</span>"; // empty star
                                            }
                                        }
                                        // Display the average rating number
                                        echo " (" . $average_rating . ")";
                                    ?>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <p>No feedback available for this college.</p>
        <?php endif; ?>

        <a href="index.php" class="back-button">Back to College List</a>
    </div>

</body>
</html>

<?php
// Close the connection after all queries
$conn->close();
?>
