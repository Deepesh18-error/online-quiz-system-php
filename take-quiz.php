<?php
session_start();
require_once('./auth/check-auth.php');
checkStudent();

include('./partials/header.php');
include('./conn/conn.php');

// Get quiz ID from URL
if (!isset($_GET['quiz_id'])) {
    header('Location: student.php');
    exit();
}

$quizID = $_GET['quiz_id'];

session_start();
if (!isset($_SESSION['quiz_start_time_' . $quizID])) {
    $_SESSION['quiz_start_time_' . $quizID] = time();
}


// Fetch quiz details
$stmtQuiz = $conn->prepare("SELECT * FROM tbl_quizzes WHERE quiz_id = :quiz_id AND is_active = 1");
$stmtQuiz->bindParam(':quiz_id', $quizID);
$stmtQuiz->execute();
$quiz = $stmtQuiz->fetch();

if (!$quiz) {
    header('Location: student.php');
    exit();
}

// Fetch all questions for this quiz
$stmtQuestions = $conn->prepare("SELECT * FROM tbl_questions WHERE quiz_id = :quiz_id ORDER BY question_order ASC");
$stmtQuestions->bindParam(':quiz_id', $quizID);
$stmtQuestions->execute();
$questions = $stmtQuestions->fetchAll();

$totalQuestions = count($questions);
?>

<style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    .quiz-interface {
        min-height: 100vh;
        max-height: 100vh;
        overflow: hidden;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        padding: 15px;
        font-family: 'Poppins', sans-serif;
        display: flex;
        flex-direction: column;
    }

    /* Quiz Header */
    .quiz-header {
    background: rgba(255, 255, 255, 0.95);
    padding: 15px 30px;
    border-radius: 12px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.2);
    margin-bottom: 15px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-shrink: 0;
    }

    .quiz-title-section h2 {
        font-size: 1.8rem;
        color: #2c3e50;
        margin-bottom: 5px;
    }

    .quiz-title-section p {
        color: #7f8c8d;
        font-size: 0.95rem;
    }

    /* Timer Section */
    .timer-section {
        text-align: right;
    }

    .timer-label {
        font-size: 0.85rem;
        color: #7f8c8d;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    .timer {
        font-size: 2.5rem;
        font-weight: 700;
        color: #27ae60;
        font-family: 'Courier New', monospace;
        margin-top: 5px;
    }

    .timer.warning {
        color: #f39c12;
        animation: pulse 1s infinite;
    }

    .timer.danger {
        color: #e74c3c;
        animation: pulse 0.5s infinite;
    }

    @keyframes pulse {
        0%, 100% { opacity: 1; }
        50% { opacity: 0.6; }
    }

    /* Progress Bar */
    .progress-container {
        background: rgba(255, 255, 255, 0.95);
        padding: 20px;
        border-radius: 15px;
        margin-bottom: 30px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }

    .progress-info {
        display: flex;
        justify-content: space-between;
        margin-bottom: 10px;
        font-size: 0.9rem;
        color: #2c3e50;
    }

    .progress-bar-container {
        height: 30px;
        background: #ecf0f1;
        border-radius: 15px;
        overflow: hidden;
        position: relative;
    }

    .progress-bar-fill {
        height: 100%;
        background: linear-gradient(90deg, #4A90E2, #50C878);
        transition: width 0.5s cubic-bezier(0.4, 0, 0.2, 1);
        border-radius: 15px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-weight: 600;
        font-size: 0.85rem;
    }

    /* Question Container */
    .question-container {
    background: rgba(255, 255, 255, 0.98);
    border-radius: 15px;
    padding: 25px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.2);
    margin-bottom: 15px;
    flex: 1;
    display: flex;
    flex-direction: column;
    overflow-y: auto;
    max-height: calc(100vh - 400px);
    }


    .question-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 30px;
        padding-bottom: 20px;
        border-bottom: 2px solid #ecf0f1;
    }

    .question-number {
        font-size: 1.1rem;
        color: #7f8c8d;
        font-weight: 600;
    }

    .mark-review {
        background: transparent;
        border: 2px solid #f39c12;
        color: #f39c12;
        padding: 8px 20px;
        border-radius: 20px;
        cursor: pointer;
        font-size: 0.9rem;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        gap: 5px;
    }

    .mark-review:hover {
        background: #f39c12;
        color: white;
    }

    .mark-review.marked {
        background: #f39c12;
        color: white;
    }

    .question-text {
        font-size: 1.5rem;
        color: #2c3e50;
        margin-bottom: 35px;
        line-height: 1.6;
        font-weight: 500;
    }

    /* Answer Options */
    .options-container {
    display: flex;
    flex-direction: column;
    gap: 10px;
    flex: 1;
    margin-bottom: 15px;
    }

    .option {
    background: #f8f9fa;
    border: 2px solid transparent;
    border-radius: 10px;
    padding: 12px 18px;
    cursor: pointer;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    gap: 12px;
    }

    .option::before {
        content: '';
        position: absolute;
        left: 0;
        top: 0;
        height: 100%;
        width: 5px;
        background: linear-gradient(135deg, #4A90E2, #50C878);
        transform: scaleY(0);
        transition: transform 0.3s ease;
    }

    .option:hover {
        background: #e8f4fd;
        border-color: #4A90E2;
        transform: translateX(5px);
    }

    .option:hover::before {
        transform: scaleY(1);
    }

    .option.selected {
        background: linear-gradient(135deg, rgba(74, 144, 226, 0.1), rgba(80, 200, 120, 0.1));
        border-color: #4A90E2;
        box-shadow: 0 5px 15px rgba(74, 144, 226, 0.2);
    }

    .option.selected::before {
        transform: scaleY(1);
    }

    .option-radio {
        width: 24px;
        height: 24px;
        border-radius: 50%;
        border: 3px solid #bdc3c7;
        position: relative;
        flex-shrink: 0;
        transition: all 0.3s ease;
    }

    .option.selected .option-radio {
        border-color: #4A90E2;
        background: #4A90E2;
    }

    .option.selected .option-radio::after {
        content: '✓';
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        color: white;
        font-size: 14px;
        font-weight: bold;
    }

    .option-letter {
        font-size: 1.3rem;
        font-weight: 700;
        color: #2c3e50;
        width: 35px;
        text-align: center;
    }

    .option-text {
        flex: 1;
        font-size: 1.1rem;
        color: #34495e;
        line-height: 1.4;
    }

    /* Navigation Buttons */
    .navigation {
    display: flex;
    gap: 10px;
    margin-top: 15px;
    justify-content: space-between;
    flex-shrink: 0;
    }

    .nav-btn {
        padding: 15px 35px;
        border: none;
        border-radius: 12px;
        font-size: 1.1rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .btn-previous {
        background: #95a5a6;
        color: white;
    }

    .btn-previous:hover {
        background: #7f8c8d;
        transform: translateX(-5px);
    }

    .btn-next {
        background: linear-gradient(135deg, #4A90E2, #357ABD);
        color: white;
        margin-left: auto;
    }

    .btn-next:hover {
        background: linear-gradient(135deg, #357ABD, #2868A6);
        transform: translateX(5px);
    }

    .btn-previous:disabled,
    .btn-next:disabled {
        opacity: 0.5;
        cursor: not-allowed;
        transform: none;
    }

    /* Question Navigator */
    .question-navigator {
    background: rgba(255, 255, 255, 0.95);
    border-radius: 12px;
    padding: 5px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    flex-shrink: 0;
    }

    .navigator-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
    }

    .navigator-header h3 {
        font-size: 1.2rem;
        color: #2c3e50;
    }

    .submit-btn {
        background: linear-gradient(135deg, #27ae60, #229954);
        color: white;
        padding: 12px 30px;
        border: none;
        border-radius: 10px;
        font-size: 1rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .submit-btn:hover {
        background: linear-gradient(135deg, #229954, #1e8449);
        transform: scale(1.05);
        box-shadow: 0 10px 20px rgba(39, 174, 96, 0.3);
    }

    .nav-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(50px, 1fr));
        gap: 10px;
        margin-bottom: 20px;
    }

    .nav-dot {
        width: 100%;
        aspect-ratio: 1;
        border-radius: 10px;
        border: 2px solid #bdc3c7;
        background: white;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        font-size: 1rem;
    }

    .nav-dot:hover {
        transform: scale(1.1);
        box-shadow: 0 5px 15px rgba(0,0,0,0.2);
    }

    .nav-dot.answered {
        background: #27ae60;
        color: white;
        border-color: #27ae60;
    }

    .nav-dot.current {
        background: #4A90E2;
        color: white;
        border-color: #4A90E2;
        box-shadow: 0 0 0 3px rgba(74, 144, 226, 0.3);
    }

    .nav-dot.marked {
        background: #f39c12;
        color: white;
        border-color: #f39c12;
    }

    /* Legend */
    .legend {
        display: flex;
        justify-content: space-around;
        flex-wrap: wrap;
        gap: 15px;
        padding-top: 15px;
        border-top: 2px solid #ecf0f1;
        font-size: 0.85rem;
    }

    .legend-item {
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .legend-dot {
        width: 20px;
        height: 20px;
        border-radius: 5px;
        border: 2px solid;
    }

    .legend-answered { background: #27ae60; border-color: #27ae60; }
    .legend-current { background: #4A90E2; border-color: #4A90E2; }
    .legend-unanswered { background: white; border-color: #bdc3c7; }
    .legend-marked { background: #f39c12; border-color: #f39c12; }

    /* Responsive Design */
    @media (max-width: 768px) {
        .quiz-header {
            flex-direction: column;
            text-align: center;
        }

        .timer-section {
            text-align: center;
        }

        .question-container {
            padding: 25px;
        }

        .question-text {
            font-size: 1.2rem;
        }

        .nav-grid {
            grid-template-columns: repeat(auto-fill, minmax(45px, 1fr));
        }

        .navigation {
            flex-direction: column;
        }

        .btn-next {
            margin-left: 0;
        }
    }

    /* Hidden class for questions */
    .question-slide {
        display: none;
    }

    .question-slide.active {
        display: flex;
        flex-direction: column;
    }

    /* Auto-save indicator */
.auto-save-indicator {
    position: fixed;
    bottom: 20px;
    right: 20px;
    background: rgba(39, 174, 96, 0.9);
    color: white;
    padding: 10px 20px;
    border-radius: 25px;
    font-size: 0.85rem;
    opacity: 0;
    transition: opacity 0.3s ease;
    z-index: 1000;
    box-shadow: 0 5px 15px rgba(0,0,0,0.3);
}

.auto-save-indicator.show {
    opacity: 1;
}

.timer.warning {
    animation: pulse 1s infinite;
    padding: 10px 20px;
    background: rgba(243, 156, 18, 0.1);
    border-radius: 10px;
}

.timer.danger {
    animation: pulse 0.5s infinite;
    padding: 10px 20px;
    background: rgba(231, 76, 60, 0.1);
    border-radius: 10px;
}

@keyframes pulse {
    0%, 100% { 
        opacity: 1; 
        transform: scale(1);
    }
    50% { 
        opacity: 0.7; 
        transform: scale(1.05);
    }
}


</style>

<div class="quiz-interface">
    <div class="auto-save-indicator" id="autoSaveIndicator">
        ✓ Progress Saved
    </div>
    <!-- Quiz Header -->
    <div class="quiz-header">
        <div class="quiz-title-section">
            <h2><?= htmlspecialchars($quiz['quiz_title']) ?></h2>
            <p><?= $totalQuestions ?> Questions • <?= $quiz['time_limit'] ?> Minutes • Pass: <?= $quiz['pass_percentage'] ?>%</p>
        </div>
        <div class="timer-section">
            <div class="timer-label">⏱️ Time Remaining</div>
            <div class="timer" id="timer"><?= $quiz['time_limit'] ?>:00</div>
        </div>
    </div>

    <!-- Progress Bar -->
    <div class="progress-container">
        <div class="progress-info">
            <span>Progress: <strong id="answeredCount">0</strong> of <?= $totalQuestions ?> answered</span>
            <span id="progressPercent">0%</span>
        </div>
        <div class="progress-bar-container">
            <div class="progress-bar-fill" id="progressBar" style="width: 0%">
                <span id="progressText">0%</span>
            </div>
        </div>
    </div>

    <!-- Questions Container -->
    <div class="question-container" id="questionsContainer">
        <?php foreach ($questions as $index => $question): ?>
            <div class="question-slide <?= $index === 0 ? 'active' : '' ?>" data-question-index="<?= $index ?>">
                <div class="question-header">
                    <div class="question-number">
                        Question <?= $index + 1 ?> of <?= $totalQuestions ?>
                    </div>
                    <button class="mark-review" onclick="toggleMarkReview(<?= $index ?>)">
                        <span class="mark-icon">🚩</span> Mark for Review
                    </button>
                </div>

                <div class="question-text">
                    <?= htmlspecialchars($question['question_text']) ?>
                </div>

                <div class="options-container">
                    <?php 
                    $options = [
                        'A' => $question['option_a'],
                        'B' => $question['option_b'],
                        'C' => $question['option_c'],
                        'D' => $question['option_d']
                    ];
                    foreach ($options as $letter => $text): 
                    ?>
                        <div class="option" onclick="selectOption(<?= $index ?>, '<?= $letter ?>')" data-option="<?= $letter ?>">
                            <div class="option-radio"></div>
                            <div class="option-letter"><?= $letter ?></div>
                            <div class="option-text"><?= htmlspecialchars($text) ?></div>
                        </div>
                    <?php endforeach; ?>
                </div>

                <div class="navigation">
                    <button class="nav-btn btn-previous" onclick="previousQuestion()" <?= $index === 0 ? 'disabled' : '' ?>>
                        ← Previous
                    </button>
                    <?php if ($index < $totalQuestions - 1): ?>
                        <button class="nav-btn btn-next" onclick="nextQuestion()">
                            Next →
                        </button>
                    <?php endif; ?>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <!-- Question Navigator -->
    <div class="question-navigator">
        <div class="navigator-header">
            <h3>📍 Question Navigator</h3>
            <button class="submit-btn" onclick="showSubmitConfirmation()">
                ✓ Submit Quiz
            </button>
        </div>

        <div class="nav-grid">
            <?php for ($i = 0; $i < $totalQuestions; $i++): ?>
                <div class="nav-dot <?= $i === 0 ? 'current' : '' ?>" onclick="jumpToQuestion(<?= $i ?>)" id="navDot<?= $i ?>">
                    <?= $i + 1 ?>
                </div>
            <?php endfor; ?>
        </div>

        <div class="legend">
            <div class="legend-item">
                <div class="legend-dot legend-answered"></div>
                <span>Answered</span>
            </div>
            <div class="legend-item">
                <div class="legend-dot legend-current"></div>
                <span>Current</span>
            </div>
            <div class="legend-item">
                <div class="legend-dot legend-unanswered"></div>
                <span>Unanswered</span>
            </div>
            <div class="legend-item">
                <div class="legend-dot legend-marked"></div>
                <span>Marked</span>
            </div>
        </div>
    </div>
</div>

<!-- Hidden form for submission -->
<form id="quizSubmitForm" action="./endpoint/submit-quiz.php" method="POST" style="display: none;">
    <input type="hidden" name="quiz_id" value="<?= $quizID ?>">
    <input type="hidden" name="answers" id="answersInput">
    <input type="hidden" name="time_taken" id="timeTakenInput">
    <input type="hidden" name="question_times" id="questionTimesInput">
</form>

<script>
// ============================================
// PHASE 4: ENHANCED TIMER + AUTO-SAVE
// ============================================

// Quiz Data
const totalQuestions = <?= $totalQuestions ?>;
const timeLimit = <?= $quiz['time_limit'] ?> * 60; // Convert to seconds
const quizID = <?= $quizID ?>;
const correctAnswers = <?= json_encode(array_column($questions, 'correct_answer')) ?>;

// State Management
let currentQuestion = 0;
let answers = {};
let markedQuestions = new Set();
let timeRemaining = timeLimit;
let timerInterval = null;
let autoSaveInterval = null;
let questionStartTime = Date.now();
let questionTimes = {}; // Track time per question

// Initialize
document.addEventListener('DOMContentLoaded', function() {
    loadFromLocalStorage();
    startTimer();
    startAutoSave();
    updateProgress();
    preventCheating();
});

// ============================================
// TIMER FUNCTIONS (ENHANCED)
// ============================================

function startTimer() {
    // Load saved time if exists
    const savedTime = localStorage.getItem(`quiz_${quizID}_time`);
    if (savedTime) {
        timeRemaining = parseInt(savedTime);
    }
    
    updateTimerDisplay();
    
    timerInterval = setInterval(function() {
        timeRemaining--;
        updateTimerDisplay();
        
        // Save time every second
        localStorage.setItem(`quiz_${quizID}_time`, timeRemaining);
        
        // WARNINGS
        if (timeRemaining === 300) { // 5 minutes
            alert('⚠️ Warning: Only 5 minutes remaining!');
        }
        
        if (timeRemaining === 60) { // 1 minute
            alert('⚠️ CRITICAL: Only 1 minute left!');
        }
        
        // Auto-submit when time is up
        if (timeRemaining <= 0) {
            clearInterval(timerInterval);
            alert('⏰ Time is up! Submitting quiz automatically...');
            submitQuiz(true); // true = auto-submit
        }
    }, 1000);
}

function updateTimerDisplay() {
    const minutes = Math.floor(timeRemaining / 60);
    const seconds = timeRemaining % 60;
    const display = `${minutes}:${seconds.toString().padStart(2, '0')}`;
    
    const timerElement = document.getElementById('timer');
    timerElement.textContent = display;
    
    // Change color based on time
    timerElement.classList.remove('warning', 'danger');
    if (timeRemaining <= 60) {
        timerElement.classList.add('danger');
    } else if (timeRemaining <= 300) {
        timerElement.classList.add('warning');
    }
}

// ============================================
// NAVIGATION FUNCTIONS (ENHANCED)
// ============================================

function nextQuestion() {
    if (currentQuestion < totalQuestions - 1) {
        trackQuestionTime();
        showQuestion(currentQuestion + 1);
    }
}

function previousQuestion() {
    if (currentQuestion > 0) {
        trackQuestionTime();
        showQuestion(currentQuestion - 1);
    }
}

function jumpToQuestion(index) {
    trackQuestionTime();
    showQuestion(index);
}

function showQuestion(index) {
    // Hide current question
    document.querySelectorAll('.question-slide').forEach(slide => {
        slide.classList.remove('active');
    });
    
    // Show new question
    document.querySelector(`[data-question-index="${index}"]`).classList.add('active');
    
    // Update current question
    currentQuestion = index;
    
    // Reset question start time
    questionStartTime = Date.now();
    
    // Update navigator
    updateNavigator();
    
    // Scroll to top
    window.scrollTo({ top: 0, behavior: 'smooth' });
}

// Track time spent on each question
function trackQuestionTime() {
    const timeSpent = Math.floor((Date.now() - questionStartTime) / 1000);
    if (!questionTimes[currentQuestion]) {
        questionTimes[currentQuestion] = 0;
    }
    questionTimes[currentQuestion] += timeSpent;
}

// ============================================
// ANSWER SELECTION (ENHANCED)
// ============================================

function selectOption(questionIndex, option) {
    // Save answer
    answers[questionIndex] = option;
    
    // Update UI for current question
    const currentSlide = document.querySelector(`[data-question-index="${questionIndex}"]`);
    currentSlide.querySelectorAll('.option').forEach(opt => {
        opt.classList.remove('selected');
    });
    currentSlide.querySelector(`[data-option="${option}"]`).classList.add('selected');
    
    // Update navigator and progress
    updateNavigator();
    updateProgress();
    
    // Save to localStorage
    saveToLocalStorage();
    
    // Show auto-save indicator
    showAutoSaveIndicator();
}

// ============================================
// MARK FOR REVIEW
// ============================================

function toggleMarkReview(questionIndex) {
    const button = document.querySelector(`[data-question-index="${questionIndex}"] .mark-review`);
    
    if (markedQuestions.has(questionIndex)) {
        markedQuestions.delete(questionIndex);
        button.classList.remove('marked');
    } else {
        markedQuestions.add(questionIndex);
        button.classList.add('marked');
    }
    
    updateNavigator();
    saveToLocalStorage();
}

// ============================================
// UPDATE NAVIGATOR
// ============================================

function updateNavigator() {
    for (let i = 0; i < totalQuestions; i++) {
        const dot = document.getElementById(`navDot${i}`);
        dot.classList.remove('answered', 'current', 'marked');
        
        if (i === currentQuestion) {
            dot.classList.add('current');
        } else if (answers[i]) {
            dot.classList.add('answered');
        }
        
        if (markedQuestions.has(i)) {
            dot.classList.add('marked');
        }
    }
}

// ============================================
// UPDATE PROGRESS
// ============================================

function updateProgress() {
    const answeredCount = Object.keys(answers).length;
    const percentage = Math.round((answeredCount / totalQuestions) * 100);
    
    document.getElementById('answeredCount').textContent = answeredCount;
    document.getElementById('progressPercent').textContent = percentage + '%';
    document.getElementById('progressBar').style.width = percentage + '%';
    document.getElementById('progressText').textContent = percentage + '%';
}

// ============================================
// LOCAL STORAGE (ENHANCED)
// ============================================

function saveToLocalStorage() {
    const quizState = {
        answers: answers,
        markedQuestions: Array.from(markedQuestions),
        currentQuestion: currentQuestion,
        timeRemaining: timeRemaining,
        questionTimes: questionTimes,
        savedAt: Date.now()
    };
    localStorage.setItem(`quiz_${quizID}_state`, JSON.stringify(quizState));
}

function loadFromLocalStorage() {
    const saved = localStorage.getItem(`quiz_${quizID}_state`);
    if (saved) {
        try {
            const quizState = JSON.parse(saved);
            answers = quizState.answers || {};
            markedQuestions = new Set(quizState.markedQuestions || []);
            currentQuestion = quizState.currentQuestion || 0;
            questionTimes = quizState.questionTimes || {};
            
            // Restore UI
            Object.keys(answers).forEach(qIndex => {
                const option = answers[qIndex];
                const slide = document.querySelector(`[data-question-index="${qIndex}"]`);
                if (slide) {
                    slide.querySelector(`[data-option="${option}"]`).classList.add('selected');
                }
            });
            
            markedQuestions.forEach(qIndex => {
                const button = document.querySelector(`[data-question-index="${qIndex}"] .mark-review`);
                if (button) button.classList.add('marked');
            });
            
            showQuestion(currentQuestion);
            updateProgress();
            
            console.log('✓ Quiz state restored from localStorage');
        } catch (e) {
            console.error('Error loading saved state:', e);
        }
    }
}

// ============================================
// AUTO-SAVE (NEW)
// ============================================

function startAutoSave() {
    // Auto-save every 30 seconds
    autoSaveInterval = setInterval(function() {
        saveToLocalStorage();
        console.log('Auto-saved at', new Date().toLocaleTimeString());
    }, 30000);
}

function showAutoSaveIndicator() {
    const indicator = document.getElementById('autoSaveIndicator');
    indicator.classList.add('show');
    setTimeout(() => {
        indicator.classList.remove('show');
    }, 2000);
}

// ============================================
// SUBMIT FUNCTIONS (ENHANCED)
// ============================================

function showSubmitConfirmation() {
    trackQuestionTime(); // Track current question time
    
    const answeredCount = Object.keys(answers).length;
    const unansweredCount = totalQuestions - answeredCount;
    const markedCount = markedQuestions.size;
    
    let message = `You are about to submit your quiz.\n\n`;
    message += `✓ Answered: ${answeredCount}/${totalQuestions}\n`;
    if (unansweredCount > 0) {
        message += `✗ Unanswered: ${unansweredCount}\n`;
    }
    if (markedCount > 0) {
        message += `🚩 Marked for review: ${markedCount}\n`;
    }
    message += `\n⏱️ Time remaining: ${Math.floor(timeRemaining / 60)}:${(timeRemaining % 60).toString().padStart(2, '0')}\n\n`;
    message += `Are you sure you want to submit?`;
    
    if (confirm(message)) {
        submitQuiz(false);
    }
}

function submitQuiz(isAutoSubmit) {
    // Stop timers
    clearInterval(timerInterval);
    clearInterval(autoSaveInterval);
    
    // Calculate score
    let score = 0;
    Object.keys(answers).forEach(qIndex => {
        if (answers[qIndex] === correctAnswers[qIndex]) {
            score++;
        }
    });
    
    // Calculate time taken
    const timeTaken = timeLimit - timeRemaining;
    
    // Prepare form data
    document.getElementById('answersInput').value = JSON.stringify(answers);
    document.getElementById('timeTakenInput').value = timeTaken;
    document.getElementById('questionTimesInput').value = JSON.stringify(questionTimes);
    
    // Add score for quick display
    const scoreInput = document.createElement('input');
    scoreInput.type = 'hidden';
    scoreInput.name = 'score';
    scoreInput.value = score;
    document.getElementById('quizSubmitForm').appendChild(scoreInput);
    
    // Clear localStorage
    localStorage.removeItem(`quiz_${quizID}_state`);
    localStorage.removeItem(`quiz_${quizID}_time`);
    
    // Submit form
    document.getElementById('quizSubmitForm').submit();
}

// ============================================
// PREVENT CHEATING (NEW)
// ============================================

function preventCheating() {
    // Disable right-click
    document.addEventListener('contextmenu', e => e.preventDefault());
    
    // Disable copy
    document.addEventListener('copy', e => e.preventDefault());
    
    // Detect tab switching
    document.addEventListener('visibilitychange', () => {
        if (document.hidden) {
            console.warn('⚠️ Tab switched - This may be logged');
        }
    });
    
    // Disable F12 and dev tools shortcuts
    document.addEventListener('keydown', e => {
        // F12
        if (e.key === 'F12') {
            e.preventDefault();
            return false;
        }
        // Ctrl+Shift+I (Inspect)
        if (e.ctrlKey && e.shiftKey && e.key === 'I') {
            e.preventDefault();
            return false;
        }
        // Ctrl+Shift+J (Console)
        if (e.ctrlKey && e.shiftKey && e.key === 'J') {
            e.preventDefault();
            return false;
        }
        // Ctrl+U (View Source)
        if (e.ctrlKey && e.key === 'u') {
            e.preventDefault();
            return false;
        }
    });
}

// ============================================
// WARN BEFORE LEAVING PAGE
// ============================================

window.addEventListener('beforeunload', function(e) {
    if (Object.keys(answers).length > 0 && timerInterval !== null) {
        e.preventDefault();
        e.returnValue = 'Your progress is saved, but the timer will continue. Are you sure?';
        return e.returnValue;
    }
});
</script>


<?php include('./partials/footer.php') ?>