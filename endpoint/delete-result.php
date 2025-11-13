<?php
include("../conn/conn.php");
include("../conn/db_functions.php");

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    if (isset($_GET['attempt_id'])) {
        $attemptId = intval($_GET['attempt_id']);

        // Get attempt to find quiz_id
        $attempt = getAttemptById($conn, $attemptId);
        
        if (!$attempt) {
            echo "
            <script>
                alert('Attempt not found!');
                window.location.href = '../quiz.php';
            </script>
            ";
            exit();
        }

        $quizId = $attempt['quiz_id'];

        try {
            $result = deleteAttempt($conn, $attemptId);
            
            if ($result) {
                header("Location: ../quiz.php?quiz_id={$quizId}&tab=results&msg=deleted");
            } else {
                throw new Exception("Failed to delete attempt");
            }