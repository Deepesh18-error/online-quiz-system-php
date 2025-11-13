<?php
include("../conn/conn.php");
include("../conn/db_functions.php");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['quiz_title'])) {
        
        $title = trim($_POST['quiz_title']);
        $description = isset($_POST['quiz_description']) ? trim($_POST['quiz_description']) : '';
        $timeLimit = isset($_POST['time_limit']) ? intval($_POST['time_limit']) : 15;
        $passPercentage = isset($_POST['pass_percentage']) ? intval($_POST['pass_percentage']) : 70;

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

        if ($timeLimit < 1) {
            echo "
            <script>
                alert('Time limit must be at least 1 minute!');
                window.history.back();
            </script>
            ";
            exit();
        }

        if ($passPercentage < 0 || $passPercentage > 100) {
            echo "
            <script>
                alert('Pass percentage must be between 0 and 100!');
                window.history.back();
            </script>
            ";
            exit();
        }

        try {
            $quizId = createQuiz($conn, $title, $description, $timeLimit, $passPercentage);

            echo "
            <script>
                alert('Quiz Created Successfully! You can now add questions.');
                window.location.href = '../quiz.php?quiz_id={$quizId}';
            </script>
            ";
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
            alert('Quiz title is required!');
            window.history.back();
        </script>
        ";
    }
} else {
    header("Location: ../teacher.php");
    exit();
}
?>