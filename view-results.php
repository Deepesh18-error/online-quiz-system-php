<?php
session_start();
require_once('./auth/check-auth.php');
checkStudent();

include('./partials/header.php');
include('./conn/conn.php');


if (!isset($_GET['quiz_id'])) {
    header('Location: student.php');
    exit();
}

$quizID = $_GET['quiz_id'];

// Fetch quiz details
$stmtQuiz = $conn->prepare("SELECT * FROM tbl_quizzes WHERE quiz_id = :quiz_id");
$stmtQuiz->bindParam(':quiz_id', $quizID);
$stmtQuiz->execute();
$quiz = $stmtQuiz->fetch();

if (!$quiz) {
    header('Location: student.php');
    exit();
}

// Fetch user's attempts for this quiz
$stmtAttempts = $conn->prepare("
    SELECT * FROM tbl_attempts 
    WHERE quiz_id = :quiz_id AND user_id = :user_id
    ORDER BY attempt_date DESC
");
$stmtAttempts->bindParam(':quiz_id', $quizID);
$stmtAttempts->bindParam(':user_id', $_SESSION['user_id']);

$stmtAttempts->execute();
$attempts = $stmtAttempts->fetchAll();

// Get best attempt
$bestAttempt = !empty($attempts) ? $attempts[0] : null;
?>

<style>
    body {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%) !important;
        background-attachment: fixed !important;
    }

    .results-page {
        min-height: 100vh;
        padding: 40px 20px;
    }

    .results-container {
        max-width: 1000px;
        margin: 0 auto;
    }

    .results-header {
        background: rgba(255, 255, 255, 0.95);
        border-radius: 25px;
        padding: 40px;
        text-align: center;
        margin-bottom: 30px;
        box-shadow: 0 20px 60px rgba(0,0,0,0.3);
    }

    .results-header h1 {
        color: #2c3e50;
        font-size: 2.5rem;
        margin-bottom: 10px;
    }

    .results-header p {
        color: #7f8c8d;
        font-size: 1.1rem;
    }

    .attempts-grid {
        display: grid;
        gap: 20px;
    }

    .attempt-card {
        background: rgba(255, 255, 255, 0.95);
        border-radius: 20px;
        padding: 30px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        transition: transform 0.3s ease;
    }

    .attempt-card:hover {
        transform: translateY(-5px);
    }

    .attempt-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
        padding-bottom: 15px;
        border-bottom: 2px solid #ecf0f1;
    }

    .attempt-number {
        font-size: 1.2rem;
        font-weight: 700;
        color: #2c3e50;
    }

    .attempt-date {
        color: #7f8c8d;
        font-size: 0.9rem;
    }

    .score-display {
        text-align: center;
        margin: 30px 0;
    }

    .score-circle {
        width: 150px;
        height: 150px;
        border-radius: 50%;
        background: linear-gradient(135deg, #667eea, #764ba2);
        margin: 0 auto 20px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-direction: column;
        color: white;
        box-shadow: 0 15px 35px rgba(0,0,0,0.2);
    }

    .score-number {
        font-size: 2.5rem;
        font-weight: 700;
    }

    .score-label {
        font-size: 0.9rem;
        opacity: 0.9;
    }

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
        gap: 15px;
        margin-top: 20px;
    }

    .stat-item {
        background: rgba(102, 126, 234, 0.1);
        padding: 15px;
        border-radius: 10px;
        text-align: center;
    }

    .stat-label {
        font-size: 0.85rem;
        color: #7f8c8d;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    .stat-value {
        font-size: 1.5rem;
        font-weight: 700;
        color: #2c3e50;
        margin-top: 5px;
    }

    .status-badge {
        padding: 8px 20px;
        border-radius: 20px;
        font-weight: 600;
        font-size: 1rem;
    }

    .status-pass {
        background: linear-gradient(135deg, #27ae60, #229954);
        color: white;
    }

    .status-fail {
        background: linear-gradient(135deg, #e74c3c, #c0392b);
        color: white;
    }

    .action-buttons {
        display: flex;
        gap: 15px;
        margin-top: 30px;
        justify-content: center;
    }

    .btn-action {
        padding: 12px 30px;
        border: none;
        border-radius: 10px;
        font-size: 1rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        text-decoration: none;
        display: inline-block;
    }

    .btn-primary {
        background: linear-gradient(135deg, #667eea, #764ba2);
        color: white;
    }

    .btn-primary:hover {
        background: linear-gradient(135deg, #5568d3, #653a8b);
        transform: scale(1.05);
        color: white;
        text-decoration: none;
    }

    .btn-secondary {
        background: linear-gradient(135deg, #95a5a6, #7f8c8d);
        color: white;
    }

    .btn-secondary:hover {
        background: linear-gradient(135deg, #7f8c8d, #6c7a7b);
        color: white;
        text-decoration: none;
    }

    .empty-state {
        background: rgba(255, 255, 255, 0.95);
        border-radius: 20px;
        padding: 60px;
        text-align: center;
    }

    .empty-state i {
        font-size: 5rem;
        color: rgba(102, 126, 234, 0.3);
        margin-bottom: 20px;
    }

    .empty-state h3 {
        color: #2c3e50;
        margin-bottom: 15px;
    }

    .empty-state p {
        color: #7f8c8d;
        margin-bottom: 20px;
    }
</style>

<div class="results-page">
    <!-- Navigation Bar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <a class="navbar-brand ml-4" href="#">📚 Online Quiz System</a>
        <div class="ml-auto mr-4">
            <a class="nav-link text-white" href="./student.php">← Back to Quizzes</a>
        </div>
    </nav>

    <div class="results-container">
        <!-- Header -->
        <div class="results-header">
            <h1>📊 Quiz Results</h1>
            <p><?= htmlspecialchars($quiz['quiz_title']) ?></p>
        </div>

        <?php if (!empty($attempts)): ?>
            <div class="attempts-grid">
                <?php foreach ($attempts as $index => $attempt): 
                    $percentage = ($attempt['total_score'] / $attempt['max_score']) * 100;
                    $isPassed = $percentage >= $quiz['pass_percentage'];
                ?>
                    <div class="attempt-card">
                        <div class="attempt-header">
                            <div class="attempt-number">
                                <?= $index === 0 ? '🏆 Best Attempt' : 'Attempt #' . ($index + 1) ?>
                            </div>
                            <div class="attempt-date">
                                <?php
                                $date = new DateTime($attempt['attempt_date']);
                                echo $date->format('M d, Y g:i A');
                                ?>
                            </div>
                        </div>

                        <div class="score-display">
                            <div class="score-circle">
                                <div class="score-number"><?= round($percentage, 1) ?>%</div>
                                <div class="score-label"><?= $attempt['total_score'] ?>/<?= $attempt['max_score'] ?></div>
                            </div>
                            <span class="status-badge <?= $isPassed ? 'status-pass' : 'status-fail' ?>">
                                <?= $isPassed ? '✓ PASSED' : '✗ FAILED' ?>
                            </span>
                        </div>

                        <div class="stats-grid">
                            <div class="stat-item">
                                <div class="stat-label">Time Taken</div>
                                <div class="stat-value">
                                    <?php 
                                    $minutes = floor($attempt['time_taken'] / 60);
                                    $seconds = $attempt['time_taken'] % 60;
                                    echo "{$minutes}m {$seconds}s";
                                    ?>
                                </div>
                            </div>
                            <div class="stat-item">
                                <div class="stat-label">Correct</div>
                                <div class="stat-value" style="color: #27ae60;">
                                    <?= $attempt['total_score'] ?>
                                </div>
                            </div>
                            <div class="stat-item">
                                <div class="stat-label">Incorrect</div>
                                <div class="stat-value" style="color: #e74c3c;">
                                    <?= $attempt['max_score'] - $attempt['total_score'] ?>
                                </div>
                            </div>
                            <div class="stat-item">
                                <div class="stat-label">Pass Mark</div>
                                <div class="stat-value"><?= $quiz['pass_percentage'] ?>%</div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <div class="action-buttons">
                <a href="student.php" class="btn-action btn-secondary">
                    🏠 Back to Quizzes
                </a>
                <a href="take-quiz.php?quiz_id=<?= $quizID ?>" class="btn-action btn-primary">
                    🔄 Retake Quiz
                </a>
            </div>

        <?php else: ?>
            <div class="empty-state">
                <i class="fas fa-chart-bar"></i>
                <h3>No Attempts Yet</h3>
                <p>You haven't attempted this quiz yet.</p>
                <a href="take-quiz.php?quiz_id=<?= $quizID ?>" class="btn-action btn-primary">
                    ▶️ Start Quiz
                </a>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include('./partials/footer.php'); ?>