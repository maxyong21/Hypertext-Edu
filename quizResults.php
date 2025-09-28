<?php
include("../conn.php");
include("student.php");

$Quiz_ID = isset($_GET['Quiz_ID']) ? $_GET['Quiz_ID'] : 0;
$Student_ID = isset($_GET['Student_ID']) ? $_GET['Student_ID'] : 0;

$quiz_query = "SELECT * FROM quiz WHERE Quiz_ID = '$Quiz_ID' AND verificationStatus = 'approved'";
$quiz_result = mysqli_query($con, $quiz_query);
if (mysqli_num_rows($quiz_result) == 0) {
    echo '<script>alert("Quiz not found."); window.location.href="homepage_loggedin.php";</script>';
    exit;
}

$quiz = mysqli_fetch_assoc($quiz_result);
$quiz_title = $quiz['Quiz_title'];

$answers_query = "SELECT question.Question_text, enrollment.Student_ans, enrollment.score, question.correct_answer,question.Question_choice_a, question.Question_choice_b, question.Question_choice_c, question.Question_choice_d
FROM enrollment
JOIN question ON enrollment.Question_ID = question.Question_ID
WHERE enrollment.Student_ID = '$Student_ID' AND enrollment.Quiz_ID = '$Quiz_ID'";
$answers_result = mysqli_query($con, $answers_query);

$feedback_query = "SELECT feedback.*, question.Question_text
FROM feedback
JOIN question ON feedback.Question_ID = question.Question_ID
WHERE feedback.Student_ID = '$Student_ID'
AND feedback.Question_ID = question.Question_ID";
$feedback_results = mysqli_query($con, $feedback_query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quiz Review</title>
    <style>
        /* Style for displaying results */
        .quiz-results {
            width: 80vw;
            margin: 20px auto;
            padding: 20px;
            border-radius: 8px;
        }
        .quiz-question {
            margin-bottom: 25px;
            padding: 15px;
            background-color: white;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.05);
            width: 75vw;
        }
        .quiz-question p {
            margin: 15px 0;
            font-size: 18px;
        }
        .quiz-question .correct-answer {
            color: green;
            margin-left: 15px;
            font-size: 16px;
        }
        .quiz-question .student-answer {
            color: red;
            margin-left: 15px;
            font-size: 16px;
        }
        .quiz-question .score {
            margin-top: 20px;
            font-size: 14px;
            color: black;
            margin-left: 15px;
        }
        .quiz-results button {
            background-color: #3b82f6;
            color: white;
            padding: 10px 15px;
            border: 0;
            border-radius: 5px;
            cursor: pointer;
            width: 80px;
            margin-top: 20px;
        }
        .feedback {
            height: auto;
            width: 80vw;
            margin: 20px auto;
            padding: 20px;
            border-radius: 8px;
        }
        .feedback-item {
            margin-bottom: 25px;
            padding: 15px;
            background-color: white;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.05);
            width: 70vw;
        }
        em {
            font-size: 14px;
        }
    </style>
</head>
<body>
<div class="quiz-results">
        <h2><?php echo htmlspecialchars($quiz_title); ?> Overview</h2>

        <?php
        while ($row = mysqli_fetch_assoc($answers_result)) {
            $correct_answer = $row['correct_answer'];
            $student_answer = $row['Student_ans'];
            $score = $row['score'];

            $choices = [
                'A' => $row['Question_choice_a'],
                'B' => $row['Question_choice_b'],
                'C' => $row['Question_choice_c'],
                'D' => $row['Question_choice_d']
            ];

            echo '<div class="quiz-question">';
            echo '<p><strong>Question:</strong> ' . htmlspecialchars($row['Question_text']) . '</p>';
            echo '<p><span class="correct-answer">Correct Answer: ' . $correct_answer . ') ' . htmlspecialchars($choices[$correct_answer]) . '</span></p>';
            if ($student_answer != '') {
                echo '<p><span class="student-answer">Your Answer&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;: ' . $student_answer . ') ' . htmlspecialchars($choices[$student_answer]) . '</span></p>';
            } else {
                echo '<p class="student-answer">Your Answer: -</p>';
            }
            echo '<p class="score"><em>Points Earned: ' . ($score == 10 ? '10' : '0') . '</em></p>';
            echo '</div>';
        }
        
        if (mysqli_num_rows($feedback_results) > 0) {
            echo '<br><br><h2>Instructor Feedback</h2>';
            echo '<div class="feedback">';
            while ($row = mysqli_fetch_assoc($feedback_results)) {
                echo '<div class="feedback-item">';
                echo '<p><strong>Question: </strong>' . htmlspecialchars($row['Question_text']) . '</strong></p>';
                echo '<p>' . nl2br(htmlspecialchars($row['feedback_text'])) . '</p><br>';
                echo '<em>Posted on: ' . htmlspecialchars($row['feedback_date']) . '</em></p>';
                echo '</div>';
            }
            echo '</div>';
        }
        ?>

        <button type="button" onclick="window.location.href='homepage_loggedin.php'">Done</button>
    </div>
</body>
</html>