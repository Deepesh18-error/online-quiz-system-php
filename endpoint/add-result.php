<?php
include("../conn/conn.php");
include("../conn/db_functions.php");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['quiz_id'], $_POST['quiz_taker'], $_POST['year_section'], 
              $_POST['total_score'], $_POST['max_score'])) {
        
        $quizId = intval($_POST['quiz_id']);
        $quizTaker = trim($_POST['quiz_taker']);
        $yearSection = trim($_POST['year_section']);
        $totalScore = intval($_POST['total_score']);
        $maxScore = intval($_POST['max_score']);
        $timeTaken = isset($_POST['time_taken']) ? intval($_POST['time_taken']) : null;
        $answersJson = isset($_POST['answers_json']) ? $_POST['answers_json'] : null;

        // Validate quiz exists
        $quiz = getQuizById($conn, $quizId);
        if (!$quiz) {
            echo "
            <script>
                alert('Quiz not found!');
                window.location.href = '../student.php';
            </script>
            ";
            exit();
        }

        // Check if student can take quiz
        $canTake = canStudentTakeQuiz($conn, $quizId, $quizTaker);
        if (!$canTake['allowed']) {
            echo "
            <script>
                alert('{$canTake['reason']}');
                window.location.href = '../student.php';
            </script>
            ";
            exit();
        }

        try {
            $result = saveAttempt($conn, $quizId, $quizTaker, $yearSection, 
                                 $totalScore, $maxScore, $timeTaken, $answersJson);

            if ($result) {
                $percentage = ($maxScore > 0) ? round(($totalScore / $maxScore) * 100, 2) : 0;
                $passed = ($percentage >= $quiz['pass_percentage']) ? 'PASSED' : 'FAILED';
                
                echo "
                <script>
                    alert('Quiz Submitted Successfully!\\n\\nScore: {$totalScore}/{$maxScore} ({$percentage}%)\\nStatus: {$passed}');
                    window.location.href = '../student.php';
                </script>
                ";
            } else {
                throw new Exception("Failed to save attempt");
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
            alert('Please fill in all required fields.');
            window.history.back();
        </script>
        ";
    }
} else {
    header("Location: ../student.php");
    exit();
}
?>