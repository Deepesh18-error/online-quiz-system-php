<?php
session_start();
require_once('./auth/check-auth.php');
checkStudent();
include('./partials/header.php');
include('./conn/conn.php');
?>


<style>
    /* Override body background for student dashboard */
    body {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%) !important;
        background-attachment: fixed !important;
    }

    /* Student Dashboard Specific Styles */
    .student-dashboard {
        min-height: 100vh;
        padding: 20px;
    }

    .dashboard-header {
        text-align: center;
        color: white;
        margin-bottom: 40px;
        padding: 30px 20px;
    }

    .dashboard-header h1 {
        font-size: 3rem;
        font-weight: 700;
        margin-bottom: 10px;
        text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
    }

    .dashboard-header p {
        font-size: 1.2rem;
        color: rgba(255,255,255,0.9);
    }

    /* Filter Section */
    .filter-section {
        background: rgba(255,255,255,0.15);
        backdrop-filter: blur(10px);
        padding: 20px;
        border-radius: 15px;
        margin-bottom: 30px;
        display: flex;
        flex-wrap: wrap;
        gap: 15px;
        align-items: center;
        box-shadow: 0 8px 32px rgba(0,0,0,0.1);
    }

    .filter-section input {
        flex: 1;
        min-width: 250px;
        padding: 12px 20px;
        border: 2px solid rgba(255,255,255,0.3);
        border-radius: 25px;
        background: rgba(255,255,255,0.2);
        color: white;
        font-size: 1rem;
    }

    .filter-section input::placeholder {
        color: rgba(255,255,255,0.7);
    }

    .filter-section input:focus {
        outline: none;
        background: rgba(255,255,255,0.3);
        border-color: rgba(255,255,255,0.5);
    }

    .filter-section select {
        padding: 12px 20px;
        border: 2px solid rgba(255,255,255,0.3);
        border-radius: 25px;
        background: rgba(255,255,255,0.2);
        color: white;
        font-size: 1rem;
        cursor: pointer;
    }

    .filter-section select option {
        background: #764ba2;
        color: white;
    }

    /* Quiz Grid Layout */
    .quiz-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
        gap: 25px;
        padding: 20px 0;
    }

    /* Quiz Card Design */
    .quiz-card {
        background: rgba(255,255,255,0.95);
        border: 2px solid rgba(255,255,255,0.3);
        border-radius: 20px;
        padding: 25px;
        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        position: relative;
        overflow: hidden;
        cursor: pointer;
        box-shadow: 0 10px 30px rgba(0,0,0,0.2);
    }

    .quiz-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 5px;
        background: linear-gradient(90deg, #667eea, #764ba2);
        transform: scaleX(0);
        transition: transform 0.3s ease;
    }

    .quiz-card:hover::before {
        transform: scaleX(1);
    }

    .quiz-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 20px 40px rgba(0,0,0,0.3);
        border-color: rgba(102, 126, 234, 0.5);
    }

    /* Quiz Icon */
    .quiz-icon {
        font-size: 3rem;
        margin-bottom: 15px;
        text-align: center;
    }

    /* Quiz Title */
    .quiz-title {
        font-size: 1.5rem;
        font-weight: 700;
        color: #2c3e50;
        margin-bottom: 10px;
        text-align: center;
    }

    /* Quiz Description */
    .quiz-description {
        color: #666;
        font-size: 0.95rem;
        margin-bottom: 20px;
        text-align: center;
        line-height: 1.5;
        min-height: 60px;
    }

    /* Quiz Meta Info */
    .quiz-meta {
        display: flex;
        justify-content: space-around;
        margin: 20px 0;
        padding: 15px;
        background: rgba(102, 126, 234, 0.1);
        border-radius: 10px;
    }

    .meta-item {
        text-align: center;
    }

    .meta-item .label {
        font-size: 0.8rem;
        color: #7f8c8d;
        text-transform: uppercase;
        letter-spacing: 1px;
        margin-bottom: 5px;
    }

    .meta-item .value {
        font-size: 1.2rem;
        font-weight: 700;
        color: #2c3e50;
    }

    /* Difficulty Stars */
    .difficulty {
        text-align: center;
        margin: 15px 0;
    }

    .difficulty-label {
        font-size: 0.85rem;
        color: #7f8c8d;
        margin-bottom: 5px;
    }

    .stars {
        color: #F39C12;
        font-size: 1.2rem;
    }

    /* Status Badge */
    .status-badge {
        display: inline-block;
        padding: 6px 15px;
        border-radius: 20px;
        font-size: 0.85rem;
        font-weight: 600;
        text-align: center;
        margin: 10px 0;
    }

    .status-not-attempted {
        background: linear-gradient(135deg, #3498db, #2980b9);
        color: white;
    }

    .status-completed {
        background: linear-gradient(135deg, #27ae60, #229954);
        color: white;
    }

    /* Score Display */
    .score-display {
        text-align: center;
        padding: 15px;
        background: rgba(39, 174, 96, 0.1);
        border-radius: 10px;
        border: 2px solid rgba(39, 174, 96, 0.3);
        margin: 15px 0;
    }

    .score-display .score {
        font-size: 1.8rem;
        font-weight: 700;
        color: #27ae60;
    }

    .score-display .percentage {
        font-size: 1rem;
        color: #666;
    }

    /* Action Buttons */
    .quiz-actions {
        display: flex;
        gap: 10px;
        margin-top: 20px;
    }

    .btn-start {
        flex: 1;
        padding: 12px;
        border: none;
        border-radius: 10px;
        font-size: 1rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        text-align: center;
        text-decoration: none;
        display: block;
    }

    .btn-primary {
        background: linear-gradient(135deg, #667eea, #764ba2);
        color: white;
    }

    .btn-primary:hover {
        background: linear-gradient(135deg, #5568d3, #653a8b);
        transform: scale(1.05);
        box-shadow: 0 10px 20px rgba(102, 126, 234, 0.4);
        text-decoration: none;
        color: white;
    }

    .btn-success {
        background: linear-gradient(135deg, #50C878, #3EAE62);
        color: white;
    }

    .btn-success:hover {
        background: linear-gradient(135deg, #3EAE62, #2E9B4F);
        transform: scale(1.05);
        text-decoration: none;
        color: white;
    }

    .btn-secondary {
        background: linear-gradient(135deg, #95a5a6, #7f8c8d);
        color: white;
    }

    .btn-secondary:hover {
        background: linear-gradient(135deg, #7f8c8d, #6c7a7b);
        text-decoration: none;
        color: white;
    }

    /* Empty State */
    .empty-state {
        text-align: center;
        padding: 80px 20px;
        color: rgba(255,255,255,0.9);
    }

    .empty-state i {
        font-size: 5rem;
        margin-bottom: 20px;
        color: rgba(255,255,255,0.6);
    }

    .empty-state h3 {
        font-size: 1.8rem;
        margin-bottom: 10px;
        color: white;
    }

    /* Responsive Design */
    @media (max-width: 768px) {
        .quiz-grid {
            grid-template-columns: 1fr;
        }

        .dashboard-header h1 {
            font-size: 2rem;
        }

        .filter-section {
            flex-direction: column;
        }

        .filter-section input,
        .filter-section select {
            width: 100%;
        }
    }
</style>

<div class="student-dashboard">
    <!-- Navigation Bar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <a class="navbar-brand ml-4" href="#">📚 Online Quiz System</a>
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav">
                <li class="nav-item active">
                    <a class="nav-link" href="./student.php">Home</a>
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

    <!-- Dashboard Header -->
    <div class="dashboard-header">
        <h1>📖 Available Quizzes</h1>
        <p>Select a quiz to test your knowledge and improve your skills!</p>
    </div>

    <!-- Filter Section -->
    <div class="container">
        <div class="filter-section">
            <input type="text" id="searchQuiz" placeholder="🔍 Search quizzes..." onkeyup="filterQuizzes()">
            
            <select id="filterStatus" onchange="filterQuizzes()">
                <option value="all">All Status</option>
                <option value="not-attempted">Not Attempted</option>
                <option value="completed">Completed</option>
            </select>
            
            <select id="filterDifficulty" onchange="filterQuizzes()">
                <option value="all">All Difficulty</option>
                <option value="1">⭐ Easy</option>
                <option value="2">⭐⭐ Medium</option>
                <option value="3">⭐⭐⭐ Hard</option>
            </select>
        </div>

        <!-- Quiz Grid -->
        <div class="quiz-grid" id="quizGrid">
            <?php
            // Fetch all active quizzes with their details - CORRECTED SQL
            $stmt = $conn->prepare("
                SELECT 
                    q.*,
                    COUNT(DISTINCT ques.question_id) as total_questions,
                    (SELECT total_score FROM tbl_attempts 
                    WHERE quiz_id = q.quiz_id AND user_id = :user_id
                    ORDER BY total_score DESC LIMIT 1) as best_score,
                    (SELECT COUNT(*) FROM tbl_attempts 
                    WHERE quiz_id = q.quiz_id AND user_id = :user_id) as attempt_count
                FROM tbl_quizzes q
                LEFT JOIN tbl_questions ques ON q.quiz_id = ques.quiz_id
                WHERE q.is_active = 1
                GROUP BY q.quiz_id
                ORDER BY q.created_at DESC
            ");
            $stmt->bindParam(':user_id', $_SESSION['user_id'], PDO::PARAM_INT);
            $stmt->bindParam(':user_id', $_SESSION['user_id'], PDO::PARAM_INT);
            $stmt->execute();
            $quizzes = $stmt->fetchAll();

            if (count($quizzes) > 0) {
                foreach ($quizzes as $quiz) {
                    $quizID = $quiz['quiz_id'];
                    $title = htmlspecialchars($quiz['quiz_title']);
                    $description = htmlspecialchars($quiz['quiz_description']);
                    $timeLimit = $quiz['time_limit'];
                    $totalQuestions = $quiz['total_questions'];
                    $passPercentage = $quiz['pass_percentage'];
                    $bestScore = $quiz['best_score'];
                    $attemptCount = $quiz['attempt_count'];
                    
                    // Determine difficulty (1-3 stars based on question count and time)
                    $difficulty = 1;
                    if ($totalQuestions > 15 || $timeLimit < 15) $difficulty = 2;
                    if ($totalQuestions > 25 || $timeLimit < 10) $difficulty = 3;
                    
                    // Determine status
                    $status = 'not-attempted';
                    $statusText = 'Not Attempted';
                    $statusClass = 'status-not-attempted';
                    
                    if ($attemptCount > 0) {
                        $status = 'completed';
                        $statusText = 'Completed';
                        $statusClass = 'status-completed';
                    }
                    
                    // Random emoji for variety
                    $emojis = ['📘', '📗', '📙', '📕', '📓', '📔', '📖', '📚'];
                    $emoji = $emojis[array_rand($emojis)];
            ?>
                    <div class="quiz-card" data-status="<?= $status ?>" data-difficulty="<?= $difficulty ?>">
                        <div class="quiz-icon"><?= $emoji ?></div>
                        
                        <div class="quiz-title"><?= $title ?></div>
                        
                        <div class="quiz-description">
                            <?= !empty($description) ? $description : 'Test your knowledge with this comprehensive quiz.' ?>
                        </div>
                        
                        <div class="quiz-meta">
                            <div class="meta-item">
                                <div class="label">Questions</div>
                                <div class="value"><?= $totalQuestions ?></div>
                            </div>
                            <div class="meta-item">
                                <div class="label">Time</div>
                                <div class="value"><?= $timeLimit ?> min</div>
                            </div>
                            <div class="meta-item">
                                <div class="label">Pass %</div>
                                <div class="value"><?= $passPercentage ?>%</div>
                            </div>
                        </div>
                        
                        <div class="difficulty">
                            <div class="difficulty-label">Difficulty</div>
                            <div class="stars">
                                <?php for($i = 0; $i < $difficulty; $i++) echo '⭐'; ?>
                            </div>
                        </div>
                        
                        <div style="text-align: center;">
                            <span class="status-badge <?= $statusClass ?>"><?= $statusText ?></span>
                        </div>
                        
                        <?php if ($bestScore !== null && $totalQuestions > 0) { ?>
                            <div class="score-display">
                                <div class="score"><?= $bestScore ?>/<?= $totalQuestions ?></div>
                                <div class="percentage">
                                    <?= round(($bestScore / $totalQuestions) * 100, 1) ?>% - Best Score
                                </div>
                                <div style="font-size: 0.85rem; color: #666; margin-top: 5px;">
                                    <?= $attemptCount ?> attempt<?= $attemptCount > 1 ? 's' : '' ?>
                                </div>
                            </div>
                        <?php } ?>
                        
                        <div class="quiz-actions">
                            <?php if ($attemptCount > 0) { ?>
                                <a href="take-quiz.php?quiz_id=<?= $quizID ?>" class="btn-start btn-success">
                                    🔄 Retake Quiz
                                </a>
                                <a href="view-results.php?quiz_id=<?= $quizID ?>" class="btn-start btn-secondary">
                                    📊 View Results
                                </a>
                            <?php } else { ?>
                                <a href="take-quiz.php?quiz_id=<?= $quizID ?>" class="btn-start btn-primary">
                                    ▶️ Start Quiz
                                </a>
                            <?php } ?>
                        </div>
                    </div>
            <?php
                }
            } else {
            ?>
                <div class="empty-state" style="grid-column: 1/-1;">
                    <i class="fas fa-clipboard-list"></i>
                    <h3>No Quizzes Available</h3>
                    <p>Check back later for new quizzes!</p>
                </div>
            <?php } ?>
        </div>
    </div>
</div>

<script>
function filterQuizzes() {
    const searchValue = document.getElementById('searchQuiz').value.toLowerCase();
    const statusFilter = document.getElementById('filterStatus').value;
    const difficultyFilter = document.getElementById('filterDifficulty').value;
    const cards = document.querySelectorAll('.quiz-card');
    
    cards.forEach(card => {
        const title = card.querySelector('.quiz-title').textContent.toLowerCase();
        const description = card.querySelector('.quiz-description').textContent.toLowerCase();
        const status = card.getAttribute('data-status');
        const difficulty = card.getAttribute('data-difficulty');
        
        const matchesSearch = title.includes(searchValue) || description.includes(searchValue);
        const matchesStatus = statusFilter === 'all' || status === statusFilter;
        const matchesDifficulty = difficultyFilter === 'all' || difficulty === difficultyFilter;
        
        if (matchesSearch && matchesStatus && matchesDifficulty) {
            card.style.display = 'block';
        } else {
            card.style.display = 'none';
        }
    });
}
</script>

<?php include('./partials/footer.php') ?>