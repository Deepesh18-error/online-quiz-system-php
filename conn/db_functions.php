<?php
/**
 * Database Helper Functions
 * Provides reusable query functions for the new schema
 */

// ============================================
// QUIZ FUNCTIONS
// ============================================

/**
 * Get all quizzes
 * @param bool $activeOnly - Return only active quizzes
 */
function getAllQuizzes($conn, $activeOnly = false) {
    $sql = "SELECT * FROM tbl_quizzes";
    if ($activeOnly) {
        $sql .= " WHERE is_active = 1";
    }
    $sql .= " ORDER BY created_at DESC";
    
    $stmt = $conn->prepare($sql);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

/**
 * Get single quiz by ID
 */
function getQuizById($conn, $quizId) {
    $stmt = $conn->prepare("SELECT * FROM tbl_quizzes WHERE quiz_id = :quiz_id");
    $stmt->bindParam(':quiz_id', $quizId, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

/**
 * Get quiz with question count
 */
function getQuizWithStats($conn, $quizId) {
    $sql = "SELECT 
                q.*,
                COUNT(qs.question_id) as actual_questions,
                COALESCE(SUM(qs.points), 0) as total_points,
                COUNT(DISTINCT a.attempt_id) as total_attempts,
                COALESCE(AVG(a.percentage), 0) as avg_score
            FROM tbl_quizzes q
            LEFT JOIN tbl_questions qs ON q.quiz_id = qs.quiz_id
            LEFT JOIN tbl_attempts a ON q.quiz_id = a.quiz_id AND a.status = 'completed'
            WHERE q.quiz_id = :quiz_id
            GROUP BY q.quiz_id";
    
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':quiz_id', $quizId, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

/**
 * Create new quiz
 */
function createQuiz($conn, $title, $description, $timeLimit, $passPercentage) {
    $stmt = $conn->prepare("
        INSERT INTO tbl_quizzes (quiz_title, quiz_description, time_limit, pass_percentage, is_active)
        VALUES (:title, :description, :time_limit, :pass_percentage, 1)
    ");
    
    $stmt->bindParam(':title', $title);
    $stmt->bindParam(':description', $description);
    $stmt->bindParam(':time_limit', $timeLimit, PDO::PARAM_INT);
    $stmt->bindParam(':pass_percentage', $passPercentage, PDO::PARAM_INT);
    
    $stmt->execute();
    
    $quizId = $conn->lastInsertId();
    
    // Create default settings
    $settingsStmt = $conn->prepare("INSERT INTO tbl_quiz_settings (quiz_id) VALUES (:quiz_id)");
    $settingsStmt->bindParam(':quiz_id', $quizId, PDO::PARAM_INT);
    $settingsStmt->execute();
    
    return $quizId;
}

/**
 * Update quiz
 */
function updateQuiz($conn, $quizId, $title, $description, $timeLimit, $passPercentage, $isActive) {
    $stmt = $conn->prepare("
        UPDATE tbl_quizzes 
        SET quiz_title = :title,
            quiz_description = :description,
            time_limit = :time_limit,
            pass_percentage = :pass_percentage,
            is_active = :is_active
        WHERE quiz_id = :quiz_id
    ");
    
    $stmt->bindParam(':quiz_id', $quizId, PDO::PARAM_INT);
    $stmt->bindParam(':title', $title);
    $stmt->bindParam(':description', $description);
    $stmt->bindParam(':time_limit', $timeLimit, PDO::PARAM_INT);
    $stmt->bindParam(':pass_percentage', $passPercentage, PDO::PARAM_INT);
    $stmt->bindParam(':is_active', $isActive, PDO::PARAM_INT);
    
    return $stmt->execute();
}

/**
 * Delete quiz (cascades to questions and attempts)
 */
function deleteQuiz($conn, $quizId) {
    $stmt = $conn->prepare("DELETE FROM tbl_quizzes WHERE quiz_id = :quiz_id");
    $stmt->bindParam(':quiz_id', $quizId, PDO::PARAM_INT);
    return $stmt->execute();
}

/**
 * Update question count for quiz
 */
function updateQuizQuestionCount($conn, $quizId) {
    $stmt = $conn->prepare("
        UPDATE tbl_quizzes 
        SET total_questions = (
            SELECT COUNT(*) FROM tbl_questions WHERE quiz_id = :quiz_id
        )
        WHERE quiz_id = :quiz_id
    ");
    $stmt->bindParam(':quiz_id', $quizId, PDO::PARAM_INT);
    return $stmt->execute();
}

// ============================================
// QUESTION FUNCTIONS
// ============================================

/**
 * Get all questions for a quiz
 */
function getQuestionsByQuiz($conn, $quizId, $shuffle = false) {
    $sql = "SELECT * FROM tbl_questions WHERE quiz_id = :quiz_id";
    
    if ($shuffle) {
        $sql .= " ORDER BY RAND()";
    } else {
        $sql .= " ORDER BY question_order, question_id";
    }
    
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':quiz_id', $quizId, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

/**
 * Get single question
 */
function getQuestionById($conn, $questionId) {
    $stmt = $conn->prepare("SELECT * FROM tbl_questions WHERE question_id = :question_id");
    $stmt->bindParam(':question_id', $questionId, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

/**
 * Add question to quiz
 */
function addQuestion($conn, $quizId, $questionText, $optionA, $optionB, $optionC, $optionD, $correctAnswer, $points = 1) {
    // Get next order number
    $orderStmt = $conn->prepare("SELECT COALESCE(MAX(question_order), 0) + 1 as next_order FROM tbl_questions WHERE quiz_id = :quiz_id");
    $orderStmt->bindParam(':quiz_id', $quizId, PDO::PARAM_INT);
    $orderStmt->execute();
    $order = $orderStmt->fetch(PDO::FETCH_ASSOC)['next_order'];
    
    $stmt = $conn->prepare("
        INSERT INTO tbl_questions 
        (quiz_id, question_text, option_a, option_b, option_c, option_d, correct_answer, points, question_order)
        VALUES 
        (:quiz_id, :question_text, :option_a, :option_b, :option_c, :option_d, :correct_answer, :points, :question_order)
    ");
    
    $stmt->bindParam(':quiz_id', $quizId, PDO::PARAM_INT);
    $stmt->bindParam(':question_text', $questionText);
    $stmt->bindParam(':option_a', $optionA);
    $stmt->bindParam(':option_b', $optionB);
    $stmt->bindParam(':option_c', $optionC);
    $stmt->bindParam(':option_d', $optionD);
    $stmt->bindParam(':correct_answer', $correctAnswer);
    $stmt->bindParam(':points', $points, PDO::PARAM_INT);
    $stmt->bindParam(':question_order', $order, PDO::PARAM_INT);
    
    $result = $stmt->execute();
    
    // Update quiz question count
    if ($result) {
        updateQuizQuestionCount($conn, $quizId);
    }
    
    return $result;
}

/**
 * Update question
 */
function updateQuestion($conn, $questionId, $questionText, $optionA, $optionB, $optionC, $optionD, $correctAnswer, $points = 1) {
    $stmt = $conn->prepare("
        UPDATE tbl_questions
        SET question_text = :question_text,
            option_a = :option_a,
            option_b = :option_b,
            option_c = :option_c,
            option_d = :option_d,
            correct_answer = :correct_answer,
            points = :points
        WHERE question_id = :question_id
    ");
    
    $stmt->bindParam(':question_id', $questionId, PDO::PARAM_INT);
    $stmt->bindParam(':question_text', $questionText);
    $stmt->bindParam(':option_a', $optionA);
    $stmt->bindParam(':option_b', $optionB);
    $stmt->bindParam(':option_c', $optionC);
    $stmt->bindParam(':option_d', $optionD);
    $stmt->bindParam(':correct_answer', $correctAnswer);
    $stmt->bindParam(':points', $points, PDO::PARAM_INT);
    
    return $stmt->execute();
}

/**
 * Delete question
 */
function deleteQuestion($conn, $questionId) {
    // Get quiz_id before deletion for updating count
    $question = getQuestionById($conn, $questionId);
    $quizId = $question['quiz_id'];
    
    $stmt = $conn->prepare("DELETE FROM tbl_questions WHERE question_id = :question_id");
    $stmt->bindParam(':question_id', $questionId, PDO::PARAM_INT);
    $result = $stmt->execute();
    
    // Update quiz question count
    if ($result) {
        updateQuizQuestionCount($conn, $quizId);
    }
    
    return $result;
}

// ============================================
// ATTEMPT FUNCTIONS
// ============================================

/**
 * Get all attempts for a quiz
 */
function getAttemptsByQuiz($conn, $quizId) {
    $stmt = $conn->prepare("
        SELECT * FROM tbl_attempts 
        WHERE quiz_id = :quiz_id AND status = 'completed'
        ORDER BY attempt_date DESC
    ");
    $stmt->bindParam(':quiz_id', $quizId, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

/**
 * Get student attempts for a quiz
 */
function getStudentAttempts($conn, $quizId, $studentName) {
    $stmt = $conn->prepare("
        SELECT * FROM tbl_attempts 
        WHERE quiz_id = :quiz_id AND student_name = :student_name AND status = 'completed'
        ORDER BY attempt_date DESC
    ");
    $stmt->bindParam(':quiz_id', $quizId, PDO::PARAM_INT);
    $stmt->bindParam(':student_name', $studentName);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

/**
 * Save quiz attempt
 */
function saveAttempt($conn, $quizId, $studentName, $yearSection, $totalScore, $maxScore, $timeTaken, $answersJson) {
    $percentage = ($maxScore > 0) ? round(($totalScore / $maxScore) * 100, 2) : 0;
    
    $stmt = $conn->prepare("
        INSERT INTO tbl_attempts 
        (quiz_id, student_name, year_section, total_score, max_score, percentage, time_taken, status, answers_json)
        VALUES 
        (:quiz_id, :student_name, :year_section, :total_score, :max_score, :percentage, :time_taken, 'completed', :answers_json)
    ");
    
    $stmt->bindParam(':quiz_id', $quizId, PDO::PARAM_INT);
    $stmt->bindParam(':student_name', $studentName);
    $stmt->bindParam(':year_section', $yearSection);
    $stmt->bindParam(':total_score', $totalScore, PDO::PARAM_INT);
    $stmt->bindParam(':max_score', $maxScore, PDO::PARAM_INT);
    $stmt->bindParam(':percentage', $percentage);
    $stmt->bindParam(':time_taken', $timeTaken, PDO::PARAM_INT);
    $stmt->bindParam(':answers_json', $answersJson);
    
    return $stmt->execute();
}

/**
 * Delete attempt
 */
function deleteAttempt($conn, $attemptId) {
    $stmt = $conn->prepare("DELETE FROM tbl_attempts WHERE attempt_id = :attempt_id");
    $stmt->bindParam(':attempt_id', $attemptId, PDO::PARAM_INT);
    return $stmt->execute();
}

/**
 * Get attempt details
 */
function getAttemptById($conn, $attemptId) {
    $stmt = $conn->prepare("SELECT * FROM tbl_attempts WHERE attempt_id = :attempt_id");
    $stmt->bindParam(':attempt_id', $attemptId, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

// ============================================
// SETTINGS FUNCTIONS
// ============================================

/**
 * Get quiz settings
 */
function getQuizSettings($conn, $quizId) {
    $stmt = $conn->prepare("SELECT * FROM tbl_quiz_settings WHERE quiz_id = :quiz_id");
    $stmt->bindParam(':quiz_id', $quizId, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

/**
 * Update quiz settings
 */
function updateQuizSettings($conn, $quizId, $shuffleQuestions, $shuffleOptions, $showResultsImmediately, $allowRetake, $maxAttempts) {
    $stmt = $conn->prepare("
        UPDATE tbl_quiz_settings
        SET shuffle_questions = :shuffle_questions,
            shuffle_options = :shuffle_options,
            show_results_immediately = :show_results_immediately,
            allow_retake = :allow_retake,
            max_attempts = :max_attempts
        WHERE quiz_id = :quiz_id
    ");
    
    $stmt->bindParam(':quiz_id', $quizId, PDO::PARAM_INT);
    $stmt->bindParam(':shuffle_questions', $shuffleQuestions, PDO::PARAM_INT);
    $stmt->bindParam(':shuffle_options', $shuffleOptions, PDO::PARAM_INT);
    $stmt->bindParam(':show_results_immediately', $showResultsImmediately, PDO::PARAM_INT);
    $stmt->bindParam(':allow_retake', $allowRetake, PDO::PARAM_INT);
    $stmt->bindParam(':max_attempts', $maxAttempts, PDO::PARAM_INT);
    
    return $stmt->execute();
}

// ============================================
// UTILITY FUNCTIONS
// ============================================

/**
 * Get dashboard statistics
 */
function getDashboardStats($conn) {
    $stats = [];
    
    // Total quizzes
    $stmt = $conn->query("SELECT COUNT(*) as count FROM tbl_quizzes");
    $stats['total_quizzes'] = $stmt->fetch(PDO::FETCH_ASSOC)['count'];
    
    // Active quizzes
    $stmt = $conn->query("SELECT COUNT(*) as count FROM tbl_quizzes WHERE is_active = 1");
    $stats['active_quizzes'] = $stmt->fetch(PDO::FETCH_ASSOC)['count'];
    
    // Total attempts
    $stmt = $conn->query("SELECT COUNT(*) as count FROM tbl_attempts WHERE status = 'completed'");
    $stats['total_attempts'] = $stmt->fetch(PDO::FETCH_ASSOC)['count'];
    
    // Unique students
    $stmt = $conn->query("SELECT COUNT(DISTINCT student_name) as count FROM tbl_attempts");
    $stats['unique_students'] = $stmt->fetch(PDO::FETCH_ASSOC)['count'];
    
    return $stats;
}

/**
 * Check if student can take quiz
 */
function canStudentTakeQuiz($conn, $quizId, $studentName) {
    $settings = getQuizSettings($conn, $quizId);
    
    if (!$settings['allow_retake']) {
        // Check if student already attempted
        $attempts = getStudentAttempts($conn, $quizId, $studentName);
        if (count($attempts) > 0) {
            return ['allowed' => false, 'reason' => 'Retakes not allowed'];
        }
    }
    
    if ($settings['max_attempts'] !== null) {
        $attempts = getStudentAttempts($conn, $quizId, $studentName);
        if (count($attempts) >= $settings['max_attempts']) {
            return ['allowed' => false, 'reason' => 'Maximum attempts reached'];
        }
    }
    
    return ['allowed' => true, 'reason' => ''];
}
?>