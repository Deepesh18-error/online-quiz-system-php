<?php
include("../conn/conn.php");
include("../conn/db_functions.php");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['quiz_id'], $_POST['quiz_title'])) {
        
        $quizId = intval($_POST['quiz_id']);
        $title = trim($_POST['quiz_title']);
        $description = isset($_POST['quiz_description']) ? trim($_POST['quiz_description']) : '';
        $timeLimit = isset($_POST['time_limit']) ? intval($_POST['time_limit']) : 15;
        $passPercentage = isset($_POST['pass_percentage']) ? intval($_POST['pass_percentage']) : 70;
        $isActive = isset($_POST['is_active']) ? intval($_POST['is_active']) : 1;

        // Validate inputs
        if (empty($title)) {
            echo "
            <script>
                alert('Quiz title is required!');
                window.history.back();
            </script>
            ";
            exit();
        }

        // Check if quiz exists
        $quiz = getQuizById($conn, $quizId);
        if (!$quiz) {
            echo "
            <script>
                alert('Quiz not found!');
                window.location.href = '../teacher.php';
            </script>
            ";
            exit();
        }

        try {
            $result = updateQuiz($conn, $quizId, $title, $description, $timeLimit, $passPercentage, $isActive);

            if ($result) {
                echo "
                <script>
                    alert('Quiz Updated Successfully!');
                    window.location.href = '../quiz.php?quiz_id={$quizId}';
                </script>
                ";
            } else {
                throw new Exception("Failed to update quiz");
            }
            exit();

        } catch (PDOException $e) {
            echo "
            <script>
                alert('Database Error: " . addslashes($e->getMessage()) . "');
                window.history.back();
            </script>
            ";
        }
    } else {
        echo "
        <script>
            alert('Required fields missing!');
            window.history.back();
        </script>
        ";
    }
} else {
    header("Location: ../teacher.php");
    exit();
}
?>