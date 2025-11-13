<?php
include("../conn/conn.php");
include("../conn/db_functions.php");

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    if (isset($_GET['question_id'])) {
        $questionId = intval($_GET['question_id']);

        // Get question first to retrieve quiz_id
        $question = getQuestionById($conn, $questionId);
        
        if (!$question) {
            echo "
            <script>
                alert('Question not found!');
                window.location.href = '../quiz.php';
            </script>
            ";
            exit();
        }

        $quizId = $question['quiz_id'];

        try {
            $result = deleteQuestion($conn, $questionId);
            
            if ($result) {
                // Redirect back to the specific quiz
                header("Location: ../quiz.php?quiz_id={$quizId}&msg=deleted");
            } else {
                throw new Exception("Failed to delete question");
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
            alert('Invalid request. Missing question ID.');
            window.location.href = '../quiz.php';
        </script>
        ";
    }
} else {
    echo "
    <script>
        alert('Invalid request method.');
        window.location.href = '../quiz.php';
    </script>
    ";
}
?>