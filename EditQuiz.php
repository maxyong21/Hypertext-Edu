<?php
include 'NavigationBar.php';
include("ins.php");

include("../conn.php");

if (isset($_GET['Quiz_ID'])) {
    $Quiz_ID = $_GET['Quiz_ID'];
    $_SESSION['Quiz_ID'] = $Quiz_ID;

    $sql = "SELECT Quiz_title, Quiz_description, Quiz_timer FROM quiz WHERE Quiz_ID = ?";
    $stmt = $con->prepare($sql);
    $stmt->bind_param("s", $Quiz_ID);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $quiz = $result->fetch_assoc();
        $QuizTitle = $quiz['Quiz_title'];
        $QuizDesc = $quiz['Quiz_description'];
        $QuizTimer = $quiz['Quiz_timer'];
    } else {
        echo "<p>Error: Quiz not found.</p>";
        exit();
    }
    $stmt->close();
} else {
    echo "<p>Error: Quiz ID not provided.</p>";
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $UpdatedTitle = $_POST['Quiz_title'];
    $UpdatedDesc = $_POST['Quiz_description'];
    $UpdatedTimer = isset($_POST['Quiz_timer']) ? $_POST['Quiz_timer'] : 0;

    $updateSQL = "UPDATE quiz SET Quiz_title = ?, Quiz_description = ?, Quiz_timer = ? WHERE Quiz_ID = ?";
    $updateStmt = $con->prepare($updateSQL);
    $updateStmt->bind_param("ssis", $UpdatedTitle, $UpdatedDesc, $UpdatedTimer, $Quiz_ID);

    if ($updateStmt->execute()) {
        echo "<p>Quiz updated successfully!</p>";
        header("Location: EditQues.php?Quiz_ID=".$Quiz_ID); // Redirect back to the homepage
        exit();
    } else {
        echo "<p>Error: " . $updateStmt->error . "</p>";
    }

    $updateStmt->close();
}

$con->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Quiz</title>
    <link rel='stylesheet' href="Assignment.css">
    <style>
        *{
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html, body{
            height: 100%;
            font-family: Arial, sans-serif;
        }

        body{
            background-color: #f9f9f9;
            display: flex;
            flex-direction: column;
            justify-content: flex-start;
            align-items: center;
            min-height: 100vh;
            margin: 0;
        }

        nav {
            width: 100%;
            background-color: #dd1c1c;
            padding: 10px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 3px solid black;
            z-index: 100; 
        }

        #CreateQuizForm{
            background-color: #fff;
            border-radius: 5px;
            box-shadow: 0px 4px 12px rgba(0, 0, 0, 0.1);
            padding: 20px;
            width:100%;
            max-width: 400px;
            margin-top: 50px;
        }

        #CreateQuizForm div{
            margin-bottom: 15px;
        }

        #CreateQuizForm label{
            display: block;
            font-weight: bold;
            margin-bottom: 5px;
            color: #333;
        }

        #CreateQuizForm input[type="text"], #CreateQuizForm textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 14px;
            box-sizing: border-box;
            resize: vertical;
        }

        #CreateQuizForm textarea{
            min-height: 100px;
        }

        #ProceedToQues[type="submit"]{
            background-color: #dd1c1c;
            color:white;
            border: 3px solid black;
            padding:12px;
            font-size: 16px;
            border-radius: 4px;
            cursor:pointer;
            width: 100%;
        }

        #ProceedToQues[type="submit"]:hover{
            background-color:white ;
            color: black;
        }

        #ProceedToQues[type="submit"]:active{
            background-color: #1e7e34;
        }

        #ProceedToQues[type="submit"]:focus{
            outline: none;
        }

        @media(max-width:600px){
            #CreateQuizForm{
                padding: 15px;
            }

            #ProceedToQues[type="submit"]{
                font-size: 14px;
            }
        }

        #Quiz_timer{
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 14px;
            margin-bottom: 15px;
            box-sizing: border-box;
        }  
    </style>
</head>
<body>
<form id="CreateQuizForm" method="post" action="">
        <div>
            <label for="quiz_title">Quiz Title:</label>
            <input type="text" id="Quiz_title" name="Quiz_title" value="<?php echo htmlspecialchars($QuizTitle); ?>" required>
        </div>
        <div>
            <label for="Quiz_description">Quiz Description:</label>
            <textarea id="Quiz_description" name="Quiz_description" required><?php echo htmlspecialchars($QuizDesc); ?></textarea>
        </div>
        <div>
            <label for="Quiz_timer">Quiz Timer (in minutes):</label>
            <input type="number" id="Quiz_timer" name="Quiz_timer" min="0" value="<?php echo htmlspecialchars($QuizTimer); ?>" required>
        </div>
        <button id="ProceedToQues" type="submit">Proceed</button>
    </form>
</body>
</html>