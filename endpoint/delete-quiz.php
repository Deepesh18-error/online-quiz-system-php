<?php
include("../conn/conn.php");
include("../conn/db_functions.php");

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    if (isset($_GET['quiz_id'])) {
        $quizId = intval($_GET['quiz_id']);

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

        // Check if there are any attempts
        $attempts = getAttemptsByQuiz($conn, $quizId);
        if (count($attempts) > 0) {
            echo "
            <script>
                if (confirm('This quiz has {" . count($attempts) . "} student attempts. Are you sure you want to delete it? This action cannot be undone!')) {
                    window.location.href = '../endpoint/delete-quiz.php?quiz_id={$quizId}&confirm=yes';
                } else {
                    window.location.href = '../teacher.php';
                }
            </script>
            ";
            exit();
        }

        // If confirmation received or no attempts
        if (isset($_GET['confirm']) && $_GET['confirm'] === 'yes' || count($attempts) === 0) {
            try {
                $result = deleteQuiz($conn, $quizId);
                
                if ($result) {
                    echo "
                    <script>
                        alert('Quiz deleted successfully!');
                        window.location.href = '../teacher.php';
                    </script>
                    ";
                } else {
                    throw new Exception("Failed to delete quiz");
                }
                exit();

            } catch (PDOException $e) {
                echo "
                <script>
                    alert('Database Error: " . addslashes($e->getMessage()) . "');
                    window.location.href = '../teacher.php';
                </script>
                ";
            }
        }
    } else {
        echo "
        <script>
            alert('Invalid request. Missing quiz ID.');
            window.location.href = '../teacher.php';
        </script>
        ";
    }
} else {
    echo "
    <script>
        alert('Invalid request method.');
        window.location.href = '../teacher.php';
    </script>
    ";
}
?>