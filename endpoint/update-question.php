<?php
include("../conn/conn.php");
include("../conn/db_functions.php");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['question_id'], $_POST['quiz_question'], $_POST['option_a'], 
              $_POST['option_b'], $_POST['option_c'], $_POST['option_d'], $_POST['correct_answer'])) {
        
        $questionId = intval($_POST['question_id']);
        $quizQuestion = trim($_POST['quiz_question']);
        $optionA = trim($_POST['option_a']);
        $optionB = trim($_POST['option_b']);
        $optionC = trim($_POST['option_c']);
        $optionD = trim($_POST['option_d']);
        $correctAnswer = strtoupper(trim($_POST['correct_answer']));
        $points = isset($_POST['points']) ? intval($_POST['points']) : 1;

        // Validate correct answer
        if (!in_array($correctAnswer, ['A', 'B', 'C', 'D'])) {
            echo "
            <script>
                alert('Correct answer must be A, B, C, or D');
                window.history.back();
            </script>
            ";
            exit();
        }

        // Get the question to find quiz_id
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
            $result = updateQuestion($conn, $questionId, $quizQuestion, $optionA, $optionB, 
                                    $optionC, $optionD, $correctAnswer, $points);

            if ($result) {
                echo "
                <script>
                    alert('Question Updated Successfully!');
                    window.location.href = '../quiz.php?quiz_id={$quizId}';
                </script>
                ";
            } else {
                throw new Exception("Failed to update question");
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
    header("Location: ../quiz.php");
    exit();
}
?>