<?php
session_start();
require_once('./auth/check-auth.php');
checkTeacher();

include('./partials/header.php');
include('./conn/conn.php');
include('./conn/db_functions.php');

// Get dashboard statistics
$stats = getDashboardStats($conn);

// Get recent quizzes (last 5)
$recentQuizzes = $conn->prepare("
    SELECT q.*, 
           COUNT(DISTINCT a.attempt_id) as attempt_count,
           COALESCE(AVG(a.percentage), 0) as avg_score
    FROM tbl_quizzes q
    LEFT JOIN tbl_attempts a ON q.quiz_id = a.quiz_id AND a.status = 'completed'
    GROUP BY q.quiz_id
    ORDER BY q.created_at DESC
    LIMIT 5
");
$recentQuizzes->execute();
$quizzes = $recentQuizzes->fetchAll(PDO::FETCH_ASSOC);

// Get recent attempts (last 5)
$recentAttempts = $conn->prepare("
    SELECT a.*, q.quiz_title
    FROM tbl_attempts a
    JOIN tbl_quizzes q ON a.quiz_id = q.quiz_id
    WHERE a.status = 'completed'
    ORDER BY a.attempt_date DESC
    LIMIT 5
");
$recentAttempts->execute();
$attempts = $recentAttempts->fetchAll(PDO::FETCH_ASSOC);
?>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <a class="navbar-brand ml-4" href="#">Online Quiz System</a>
    <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent">
        <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav">
            <li class="nav-item active">
                <a class="nav-link" href="./teacher.php">Home <span class="sr-only">(current)</span></a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="./quiz.php">Manage Quizzes</a>
            </li>
        </ul>
    </div>
    <div class="collapse navbar-collapse mr-4" id="navbarSupportedContent">
        <div class="ml-auto">
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link" href="./endpoint/logout.php">Log out</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<div class="main">

    <!-- Dashboard Content -->
    <div class="dashboard-container">
        
        <!-- Welcome Section -->
        <div class="welcome-section">
            <h2>Welcome Teacher!</h2>
            <p>Manage your quizzes and track student performance from this dashboard.</p>
        </div>

        <!-- Statistics Cards -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fa-solid fa-clipboard-question"></i>
                </div>
                <div class="stat-content">
                    <h3><?= $stats['total_quizzes'] ?></h3>
                    <p>Total Quizzes</p>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon stat-icon-success">
                    <i class="fa-solid fa-circle-check"></i>
                </div>
                <div class="stat-content">
                    <h3><?= $stats['active_quizzes'] ?></h3>
                    <p>Active Quizzes</p>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon stat-icon-info">
                    <i class="fa-solid fa-user-graduate"></i>
                </div>
                <div class="stat-content">
                    <h3><?= $stats['unique_students'] ?></h3>
                    <p>Total Students</p>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon stat-icon-warning">
                    <i class="fa-solid fa-chart-line"></i>
                </div>
                <div class="stat-content">
                    <h3><?= $stats['total_attempts'] ?></h3>
                    <p>Recent Attempts</p>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="quick-actions">
            <h3><i class="fa-solid fa-bolt"></i> Quick Actions</h3>
            <div class="action-buttons">
                <button class="action-btn action-btn-primary" data-toggle="modal" data-target="#createQuizModal">
                    <i class="fa-solid fa-plus"></i> Create New Quiz
                </button>
                <a href="./quiz.php" class="action-btn action-btn-secondary">
                    <i class="fa-solid fa-list"></i> View All Quizzes
                </a>
            </div>
        </div>

        <!-- Two Column Layout -->
        <div class="dashboard-row">
            
            <!-- Recent Quizzes -->
            <div class="dashboard-card">
                <div class="card-header">
                    <h3><i class="fa-solid fa-clock-rotate-left"></i> Recent Quizzes</h3>
                </div>
                <div class="card-body">
                    <?php if (count($quizzes) > 0): ?>
                        <div class="quiz-list">
                            <?php foreach ($quizzes as $quiz): ?>
                                <div class="quiz-item">
                                    <div class="quiz-info">
                                        <h4><?= htmlspecialchars($quiz['quiz_title']) ?></h4>
                                        <p class="quiz-meta">
                                            <span class="badge <?= $quiz['is_active'] ? 'badge-success' : 'badge-secondary' ?>">
                                                <?= $quiz['is_active'] ? 'Active' : 'Inactive' ?>
                                            </span>
                                            <span><?= $quiz['total_questions'] ?> Questions</span>
                                            <span><?= $quiz['time_limit'] ?> min</span>
                                        </p>
                                        <p class="quiz-stats">
                                            <?php if ($quiz['attempt_count'] > 0): ?>
                                                <?= $quiz['attempt_count'] ?> attempts | Avg: <?= round($quiz['avg_score'], 1) ?>%
                                            <?php else: ?>
                                                No attempts yet
                                            <?php endif; ?>
                                        </p>
                                    </div>
                                    <div class="quiz-actions">
                                        <a href="quiz.php?quiz_id=<?= $quiz['quiz_id'] ?>" class="btn btn-sm btn-dark">
                                            <i class="fa-solid fa-eye"></i> View
                                        </a>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <div class="empty-state">
                            <i class="fa-solid fa-inbox"></i>
                            <p>No quizzes created yet.</p>
                            <button class="btn btn-primary" data-toggle="modal" data-target="#createQuizModal">
                                Create Your First Quiz
                            </button>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Recent Activity -->
            <div class="dashboard-card">
                <div class="card-header">
                    <h3><i class="fa-solid fa-bell"></i> Recent Activity</h3>
                </div>
                <div class="card-body">
                    <?php if (count($attempts) > 0): ?>
                        <div class="activity-list">
                            <?php foreach ($attempts as $attempt): ?>
                                <div class="activity-item">
                                    <div class="activity-icon">
                                        <i class="fa-solid fa-user"></i>
                                    </div>
                                    <div class="activity-content">
                                        <p class="activity-text">
                                            <strong><?= htmlspecialchars($attempt['student_name']) ?></strong>
                                            completed <strong><?= htmlspecialchars($attempt['quiz_title']) ?></strong>
                                        </p>
                                        <p class="activity-meta">
                                            <span class="score-badge <?= $attempt['percentage'] >= 70 ? 'score-pass' : 'score-fail' ?>">
                                                <?= $attempt['total_score'] ?>/<?= $attempt['max_score'] ?> (<?= round($attempt['percentage'], 1) ?>%)
                                            </span>
                                            <span class="activity-time">
                                                <?php
                                                $date = new DateTime($attempt['attempt_date']);
                                                echo $date->format('M d, g:i A');
                                                ?>
                                            </span>
                                        </p>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <div class="empty-state">
                            <i class="fa-solid fa-clipboard-list"></i>
                            <p>No recent activity.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

        </div>
    </div>
</div>

<!-- Create Quiz Modal -->
<div class="modal fade" id="createQuizModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Create New Quiz</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form action="./endpoint/create-quiz.php" method="POST">
                    <div class="form-group">
                        <label for="quizTitle">Quiz Title *</label>
                        <input type="text" class="form-control" id="quizTitle" name="quiz_title" required>
                    </div>
                    <div class="form-group">
                        <label for="quizDescription">Description</label>
                        <textarea class="form-control" id="quizDescription" name="quiz_description" rows="3"></textarea>
                    </div>
                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <label for="timeLimit">Time Limit (minutes) *</label>
                            <input type="number" class="form-control" id="timeLimit" name="time_limit" value="15" min="1" required>
                        </div>
                        <div class="form-group col-md-6">
                            <label for="passPercentage">Pass Percentage *</label>
                            <input type="number" class="form-control" id="passPercentage" name="pass_percentage" value="70" min="0" max="100" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-dark">Create Quiz</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include('./partials/footer.php'); ?>