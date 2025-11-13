<?php
include('./partials/header.php');
include('./conn/conn.php');
include('./conn/db_functions.php');

// Get quiz_id from URL if viewing specific quiz
$selectedQuizId = isset($_GET['quiz_id']) ? intval($_GET['quiz_id']) : null;
$selectedQuiz = null;
$questions = [];
$attempts = [];

if ($selectedQuizId) {
    $selectedQuiz = getQuizWithStats($conn, $selectedQuizId);
    if ($selectedQuiz) {
        $questions = getQuestionsByQuiz($conn, $selectedQuizId);
        $attempts = getAttemptsByQuiz($conn, $selectedQuizId);
    }
}

// Get all quizzes for listing
$allQuizzes = getAllQuizzes($conn);
?>

<style>
    /* Apply gradient background to quiz management page */
    body {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%) !important;
        background-attachment: fixed !important;
    }
    
    .main {
        background: transparent;
        color: rgb(255, 255, 255);
        min-height: 100vh;
    }
    
    /* Keep navbar at top */
    .navbar {
        position: relative;
        z-index: 1000;
        width: 100%;
    }
    
    /* Ensure quiz detail container is visible */
    .quiz-detail-container,
    .quiz-listing-container {
        padding: 30px;
        max-width: 1400px;
        margin: 0 auto;
    }
    
    /* Improve card visibility */
    .stat-card-small,
    .question-card,
    .quiz-card {
        background: rgba(0, 0, 0, 0.7) !important;
        border: 2px solid rgba(255, 255, 255, 0.2);
    }
</style>


<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <a class="navbar-brand ml-4" href="#">Online Quiz System</a>
    <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent">
        <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav">
            <li class="nav-item">
                <a class="nav-link" href="./teacher.php">Home</a>
            </li>
            <li class="nav-item active">
                <a class="nav-link" href="./quiz.php">Manage Quizzes <span class="sr-only">(current)</span></a>
            </li>
        </ul>
    </div>
    <div class="collapse navbar-collapse mr-4" id="navbarSupportedContent">
        <div class="ml-auto">
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link" href="./index.php">Log out</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<div class="main">
    

    <?php if (!$selectedQuizId): ?>
        <!-- Quiz Listing View -->
        <div class="quiz-listing-container">
            <div class="listing-header">
                <h2><i class="fa-solid fa-clipboard-list"></i> My Quizzes</h2>
                <button class="btn btn-dark" data-toggle="modal" data-target="#createQuizModal">
                    <i class="fa-solid fa-plus"></i> Create New Quiz
                </button>
            </div>

            <!-- Filters -->
            <div class="quiz-filters">
                <div class="filter-buttons">
                    <button class="filter-btn active" data-filter="all">All (<?= count($allQuizzes) ?>)</button>
                    <button class="filter-btn" data-filter="active">
                        Active (<?= count(array_filter($allQuizzes, fn($q) => $q['is_active'] == 1)) ?>)
                    </button>
                    <button class="filter-btn" data-filter="inactive">
                        Inactive (<?= count(array_filter($allQuizzes, fn($q) => $q['is_active'] == 0)) ?>)
                    </button>
                </div>
                <div class="search-box">
                    <i class="fa-solid fa-search"></i>
                    <input type="text" id="quizSearch" placeholder="Search quizzes...">
                </div>
            </div>

            <!-- Quiz Cards -->
            <div class="quiz-cards-grid">
                <?php if (count($allQuizzes) > 0): ?>
                    <?php foreach ($allQuizzes as $quiz): 
                        $quizStats = getQuizWithStats($conn, $quiz['quiz_id']);
                    ?>
                        <div class="quiz-card" data-status="<?= $quiz['is_active'] ? 'active' : 'inactive' ?>">
                            <div class="quiz-card-header">
                                <div>
                                    <h3><?= htmlspecialchars($quiz['quiz_title']) ?></h3>
                                    <span class="badge <?= $quiz['is_active'] ? 'badge-success' : 'badge-secondary' ?>">
                                        <?= $quiz['is_active'] ? 'Active' : 'Inactive' ?>
                                    </span>
                                </div>
                            </div>
                            
                            <div class="quiz-card-body">
                                <?php if (!empty($quiz['quiz_description'])): ?>
                                    <p class="quiz-description"><?= htmlspecialchars(substr($quiz['quiz_description'], 0, 100)) ?><?= strlen($quiz['quiz_description']) > 100 ? '...' : '' ?></p>
                                <?php endif; ?>
                                
                                <div class="quiz-meta-grid">
                                    <div class="meta-item">
                                        <i class="fa-solid fa-question-circle"></i>
                                        <span><?= $quiz['total_questions'] ?> Questions</span>
                                    </div>
                                    <div class="meta-item">
                                        <i class="fa-solid fa-clock"></i>
                                        <span><?= $quiz['time_limit'] ?> minutes</span>
                                    </div>
                                    <div class="meta-item">
                                        <i class="fa-solid fa-chart-line"></i>
                                        <span><?= $quiz['pass_percentage'] ?>% to pass</span>
                                    </div>
                                    <div class="meta-item">
                                        <i class="fa-solid fa-calendar"></i>
                                        <span><?php
                                            $date = new DateTime($quiz['created_at']);
                                            echo $date->format('M d, Y');
                                        ?></span>
                                    </div>
                                </div>

                                <?php if ($quizStats['total_attempts'] > 0): ?>
                                    <div class="quiz-stats-summary">
                                        <div class="stat-item">
                                            <strong><?= $quizStats['total_attempts'] ?></strong>
                                            <span>Attempts</span>
                                        </div>
                                        <div class="stat-item">
                                            <strong><?= round($quizStats['avg_score'], 1) ?>%</strong>
                                            <span>Avg Score</span>
                                        </div>
                                    </div>
                                <?php else: ?>
                                    <p class="no-attempts">No attempts yet</p>
                                <?php endif; ?>
                            </div>

                            <div class="quiz-card-footer">
                                <a href="quiz.php?quiz_id=<?= $quiz['quiz_id'] ?>" class="btn btn-sm btn-dark">
                                    <i class="fa-solid fa-pen"></i> Manage
                                </a>
                                <button class="btn btn-sm btn-info" onclick="previewQuiz(<?= $quiz['quiz_id'] ?>)">
                                    <i class="fa-solid fa-eye"></i> Preview
                                </button>
                                <button class="btn btn-sm btn-danger" onclick="deleteQuizConfirm(<?= $quiz['quiz_id'] ?>)">
                                    <i class="fa-solid fa-trash"></i> Delete
                                </button>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="empty-state-full">
                        <i class="fa-solid fa-clipboard-question"></i>
                        <h3>No Quizzes Yet</h3>
                        <p>Create your first quiz to get started!</p>
                        <button class="btn btn-primary btn-lg" data-toggle="modal" data-target="#createQuizModal">
                            <i class="fa-solid fa-plus"></i> Create New Quiz
                        </button>
                    </div>
                <?php endif; ?>
            </div>
        </div>

    <?php else: ?>
        <!-- Single Quiz Management View -->
        <?php if ($selectedQuiz): ?>
            <div class="quiz-detail-container">
                <!-- Quiz Header -->
                <div class="quiz-detail-header">
                    <div class="quiz-detail-info">
                        <a href="quiz.php" class="back-link">
                            <i class="fa-solid fa-arrow-left"></i> Back to All Quizzes
                        </a>
                        <h2><?= htmlspecialchars($selectedQuiz['quiz_title']) ?></h2>
                        <span class="badge <?= $selectedQuiz['is_active'] ? 'badge-success' : 'badge-secondary' ?>">
                            <?= $selectedQuiz['is_active'] ? 'Active' : 'Inactive' ?>
                        </span>
                    </div>
                    <div class="quiz-detail-actions">
                        <button class="btn btn-secondary" onclick="editQuiz(<?= $selectedQuizId ?>)">
                            <i class="fa-solid fa-cog"></i> Edit Quiz Settings
                        </button>
                    </div>
                </div>

                <!-- Quiz Statistics -->
                <div class="quiz-stats-cards">
                    <div class="stat-card-small">
                        <i class="fa-solid fa-question"></i>
                        <div>
                            <h4><?= $selectedQuiz['actual_questions'] ?></h4>
                            <p>Questions</p>
                        </div>
                    </div>
                    <div class="stat-card-small">
                        <i class="fa-solid fa-users"></i>
                        <div>
                            <h4><?= $selectedQuiz['total_attempts'] ?></h4>
                            <p>Attempts</p>
                        </div>
                    </div>
                    <div class="stat-card-small">
                        <i class="fa-solid fa-chart-simple"></i>
                        <div>
                            <h4><?= round($selectedQuiz['avg_score'], 1) ?>%</h4>
                            <p>Avg Score</p>
                        </div>
                    </div>
                    <div class="stat-card-small">
                        <i class="fa-solid fa-trophy"></i>
                        <div>
                            <h4><?= $selectedQuiz['total_points'] ?></h4>
                            <p>Total Points</p>
                        </div>
                    </div>
                </div>

                <!-- Tabs -->
                <nav class="quiz-tabs">
                    <div class="nav nav-tabs" id="nav-tab" role="tablist">
                        <button class="nav-link active" id="nav-questions-tab" data-toggle="tab" data-target="#nav-questions" type="button">
                            <i class="fa-solid fa-list"></i> Questions (<?= count($questions) ?>)
                        </button>
                        <button class="nav-link" id="nav-results-tab" data-toggle="tab" data-target="#nav-results" type="button">
                            <i class="fa-solid fa-chart-bar"></i> Results (<?= count($attempts) ?>)
                        </button>
                    </div>
                </nav>

                <div class="tab-content" id="nav-tabContent">
                    <!-- Questions Tab -->
                    <div class="tab-pane fade show active" id="nav-questions">
                        <div class="tab-header">
                            <h3>Questions</h3>
                            <button class="btn btn-dark" data-toggle="modal" data-target="#addQuestionModal">
                                <i class="fa-solid fa-plus"></i> Add Question
                            </button>
                        </div>

                        <?php if (count($questions) > 0): ?>
                            <div class="questions-list">
                                <?php foreach ($questions as $index => $question): ?>
                                    <div class="question-card">
                                        <div class="question-header">
                                            <span class="question-number">Q<?= $index + 1 ?></span>
                                            <span class="question-points"><?= $question['points'] ?> point(s)</span>
                                        </div>
                                        <div class="question-body">
                                            <p class="question-text" id="question-<?= $question['question_id'] ?>">
                                                <?= htmlspecialchars($question['question_text']) ?>
                                            </p>
                                            <div class="options-grid">
                                                <div class="option" id="optionA-<?= $question['question_id'] ?>">
                                                    <strong>A:</strong> <?= htmlspecialchars($question['option_a']) ?>
                                                </div>
                                                <div class="option" id="optionB-<?= $question['question_id'] ?>">
                                                    <strong>B:</strong> <?= htmlspecialchars($question['option_b']) ?>
                                                </div>
                                                <div class="option" id="optionC-<?= $question['question_id'] ?>">
                                                    <strong>C:</strong> <?= htmlspecialchars($question['option_c']) ?>
                                                </div>
                                                <div class="option" id="optionD-<?= $question['question_id'] ?>">
                                                    <strong>D:</strong> <?= htmlspecialchars($question['option_d']) ?>
                                                </div>
                                            </div>
                                            <div class="correct-answer">
                                                <i class="fa-solid fa-check-circle"></i>
                                                <strong>Correct Answer:</strong> 
                                                <span class="answer-badge" id="correctAnswer-<?= $question['question_id'] ?>">
                                                    <?= $question['correct_answer'] ?>
                                                </span>
                                            </div>
                                        </div>
                                        <div class="question-actions">
                                            <!-- Hidden fields for edit function -->
                                            <span id="questionId-<?= $question['question_id'] ?>" hidden><?= $question['question_id'] ?></span>
                                            <span id="points-<?= $question['question_id'] ?>" hidden><?= $question['points'] ?></span>
                                            
                                            <button class="btn btn-sm btn-secondary" onclick="editQuestion(<?= $question['question_id'] ?>)">
                                                <i class="fa-solid fa-pencil"></i> Edit
                                            </button>
                                            <button class="btn btn-sm btn-danger" onclick="deleteQuestion(<?= $question['question_id'] ?>)">
                                                <i class="fa-solid fa-trash"></i> Delete
                                            </button>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php else: ?>
                            <div class="empty-state">
                                <i class="fa-solid fa-question-circle"></i>
                                <p>No questions added yet.</p>
                                <button class="btn btn-primary" data-toggle="modal" data-target="#addQuestionModal">
                                    Add Your First Question
                                </button>
                            </div>
                        <?php endif; ?>
                    </div>

                    <!-- Results Tab -->
                    <div class="tab-pane fade" id="nav-results">
                        <div class="tab-header">
                            <h3>Quiz Results</h3>
                        </div>

                        <?php if (count($attempts) > 0): ?>
                            <div class="table-responsive">
                                <table class="table results-table">
                                    <thead>
                                        <tr>
                                            <th>Student Name</th>
                                            <th>Year & Section</th>
                                            <th>Score</th>
                                            <th>Percentage</th>
                                            <th>Status</th>
                                            <th>Time Taken</th>
                                            <th>Date</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($attempts as $attempt): ?>
                                            <tr>
                                                <td><?= htmlspecialchars($attempt['student_name']) ?></td>
                                                <td><?= htmlspecialchars($attempt['year_section']) ?></td>
                                                <td><?= $attempt['total_score'] ?>/<?= $attempt['max_score'] ?></td>
                                                <td>
                                                    <span class="percentage-badge <?= $attempt['percentage'] >= $selectedQuiz['pass_percentage'] ? 'badge-success' : 'badge-danger' ?>">
                                                        <?= round($attempt['percentage'], 1) ?>%
                                                    </span>
                                                </td>
                                                <td>
                                                    <?php if ($attempt['percentage'] >= $selectedQuiz['pass_percentage']): ?>
                                                        <span class="badge badge-success">PASSED</span>
                                                    <?php else: ?>
                                                        <span class="badge badge-danger">FAILED</span>
                                                    <?php endif; ?>
                                                </td>
                                                <td>
                                                    <?php 
                                                    if ($attempt['time_taken']) {
                                                        $minutes = floor($attempt['time_taken'] / 60);
                                                        $seconds = $attempt['time_taken'] % 60;
                                                        echo "{$minutes}m {$seconds}s";
                                                    } else {
                                                        echo "N/A";
                                                    }
                                                    ?>
                                                </td>
                                                <td>
                                                    <?php
                                                    $date = new DateTime($attempt['attempt_date']);
                                                    echo $date->format('M d, Y g:i A');
                                                    ?>
                                                </td>
                                                <td>
                                                    <button class="btn btn-sm btn-info" onclick="viewAttemptDetails(<?= $attempt['attempt_id'] ?>)">
                                                        <i class="fa-solid fa-eye"></i>
                                                    </button>
                                                    <button class="btn btn-sm btn-danger" onclick="deleteAttempt(<?= $attempt['attempt_id'] ?>)">
                                                        <i class="fa-solid fa-trash"></i>
                                                    </button>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php else: ?>
                            <div class="empty-state">
                                <i class="fa-solid fa-chart-bar"></i>
                                <p>No student attempts yet.</p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        <?php else: ?>
            <div class="alert alert-danger m-5">
                <h4>Quiz Not Found</h4>
                <p>The quiz you're looking for doesn't exist.</p>
                <a href="quiz.php" class="btn btn-primary">Back to Quiz List</a>
            </div>
        <?php endif; ?>
    <?php endif; ?>
</div>

<!-- Modals -->
<?php include('./partials/modal.php'); ?>

<?php include('./partials/footer.php'); ?>