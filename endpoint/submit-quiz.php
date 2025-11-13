<?php
session_start();
include("../conn/conn.php");

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    die("Invalid request");
}

try {
    // Get POST data
    $quizID = intval($_POST['quiz_id']);
    $answersJSON = $_POST['answers'];
    $timeTaken = intval($_POST['time_taken']);
    $questionTimesJSON = isset($_POST['question_times']) ? $_POST['question_times'] : '{}';
    
    // Fetch quiz details
    $stmtQuiz = $conn->prepare("SELECT * FROM tbl_quizzes WHERE quiz_id = :quiz_id");
    $stmtQuiz->bindParam(':quiz_id', $quizID);
    $stmtQuiz->execute();
    $quiz = $stmtQuiz->fetch(PDO::FETCH_ASSOC);
    
    if (!$quiz) {
        throw new Exception("Quiz not found!");
    }
    
    // SERVER-SIDE TIMER VALIDATION
    $timeLimit = $quiz['time_limit'] * 60;
    
    if ($timeTaken > ($timeLimit + 10)) {
        throw new Exception("Time limit exceeded!");
    }
    
    // Check session start time
    $sessionKey = 'quiz_start_time_' . $quizID;
    if (isset($_SESSION[$sessionKey])) {
        $serverTimeTaken = time() - $_SESSION[$sessionKey];
        
        // If server time differs too much, reject
        if (abs($serverTimeTaken - $timeTaken) > 30) {
            throw new Exception("Time tampering detected!");
        }
        
        unset($_SESSION[$sessionKey]);
    }
    
    // Decode answers
    $answers = json_decode($answersJSON, true);
    
    // Fetch questions
    $stmtQuestions = $conn->prepare("SELECT * FROM tbl_questions WHERE quiz_id = :quiz_id");
    $stmtQuestions->bindParam(':quiz_id', $quizID);
    $stmtQuestions->execute();
    $questions = $stmtQuestions->fetchAll(PDO::FETCH_ASSOC);
    
    // Calculate score
    $correctAnswers = 0;
    $totalPoints = 0;
    $earnedPoints = 0;
    
    foreach ($questions as $index => $question) {
        $totalPoints += $question['points'];
        
        if (isset($answers[$index])) {
            if (strtoupper($answers[$index]) === strtoupper($question['correct_answer'])) {
                $correctAnswers++;
                $earnedPoints += $question['points'];
            }
        }
    }
    
    $percentage = $totalPoints > 0 ? round(($earnedPoints / $totalPoints) * 100, 2) : 0;
    $timeRemaining = max(0, $timeLimit - $timeTaken);
    
    // Insert attempt
    $stmt = $conn->prepare("
        INSERT INTO tbl_attempts 
        (quiz_id, student_name, year_section, total_score, max_score, percentage, 
         time_taken, time_remaining, start_time, end_time, status, answers_json, question_times)
        VALUES 
        (:quiz_id, 'Anonymous', 'N/A', :total_score, :max_score, :percentage,
         :time_taken, :time_remaining, 
         DATE_SUB(NOW(), INTERVAL :time_taken_2 SECOND), 
         NOW(), 
         'completed', 
         :answers_json, 
         :question_times)
    ");
    
    $stmt->bindParam(':quiz_id', $quizID);
    $stmt->bindParam(':total_score', $earnedPoints);
    $stmt->bindParam(':max_score', $totalPoints);
    $stmt->bindParam(':percentage', $percentage);
    $stmt->bindParam(':time_taken', $timeTaken);
    $stmt->bindParam(':time_taken_2', $timeTaken);
    $stmt->bindParam(':time_remaining', $timeRemaining);
    $stmt->bindParam(':answers_json', $answersJSON);
    $stmt->bindParam(':question_times', $questionTimesJSON);
    
    $stmt->execute();
    
    // Store in session for result page
    $_SESSION['quiz_result'] = [
        'quiz_id' => $quizID,
        'quiz_title' => $quiz['quiz_title'],
        'correct_answers' => $correctAnswers,
        'total_questions' => count($questions),
        'earned_points' => $earnedPoints,
        'total_points' => $totalPoints,
        'percentage' => $percentage,
        'pass_percentage' => $quiz['pass_percentage'],
        'passed' => ($percentage >= $quiz['pass_percentage']),
        'time_taken' => $timeTaken
    ];
    
    // Redirect to results
    header("Location: ../student.php?submitted=1&score=$earnedPoints&total=$totalPoints&percentage=$percentage");
    exit();
    
} catch (Exception $e) {
    echo "<script>
        alert('Error: " . addslashes($e->getMessage()) . "');
        window.location.href = '../student.php';
    </script>";
}
?>