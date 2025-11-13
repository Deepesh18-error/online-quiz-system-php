<?php
session_start();
require_once('../auth/check-auth.php');
checkStudent();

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
    
    // Get user info from session
    $user_id = $_SESSION['user_id'];
    $student_name = $_SESSION['full_name'];
    
    // Get year_section from student profile
    $profileStmt = $conn->prepare("SELECT year_section FROM tbl_student_profiles WHERE user_id = :user_id");
    $profileStmt->bindParam(':user_id', $user_id);
    $profileStmt->execute();
    $profile = $profileStmt->fetch(PDO::FETCH_ASSOC);
    $year_section = $profile ? $profile['year_section'] : 'N/A';
    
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
    
    // Insert attempt with user_id
    $stmt = $conn->prepare("
        INSERT INTO tbl_attempts 
        (quiz_id, user_id, student_name, year_section, total_score, max_score, percentage, 
         time_taken, status, answers_json)
        VALUES 
        (:quiz_id, :user_id, :student_name, :year_section, :total_score, :max_score, :percentage,
         :time_taken, 'completed', :answers_json)
    ");
    
    $stmt->bindParam(':quiz_id', $quizID);
    $stmt->bindParam(':user_id', $user_id);
    $stmt->bindParam(':student_name', $student_name);
    $stmt->bindParam(':year_section', $year_section);
    $stmt->bindParam(':total_score', $earnedPoints);
    $stmt->bindParam(':max_score', $totalPoints);
    $stmt->bindParam(':percentage', $percentage);
    $stmt->bindParam(':time_taken', $timeTaken);
    $stmt->bindParam(':answers_json', $answersJSON);
    
    $stmt->execute();
    
    // Redirect to results with success message
    $passedMsg = ($percentage >= $quiz['pass_percentage']) ? 'PASSED' : 'FAILED';
    header("Location: ../view-results.php?quiz_id={$quizID}&msg=submitted&status={$passedMsg}");
    exit();
    
} catch (Exception $e) {
    echo "<script>
        alert('Error: " . addslashes($e->getMessage()) . "');
        window.location.href = '../student.php';
    </script>";
}
?>