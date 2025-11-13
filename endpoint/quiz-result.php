<?php
session_start();
include('./partials/header.php');

// Check if result exists in session
if (!isset($_SESSION['quiz_result'])) {
    header('Location: student.php');
    exit();
}

$result = $_SESSION['quiz_result'];
$passed = $result['passed'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quiz Results - <?= htmlspecialchars($result['quiz_title']) ?></title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }

        .result-container {
            max-width: 900px;
            margin: 0 auto;
        }

        /* Result Header */
        .result-header {
            background: white;
            border-radius: 20px;
            padding: 50px;
            text-align: center;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            margin-bottom: 30px;
        }

        .result-icon {
            font-size: 80px;
            margin-bottom: 20px;
            animation: bounceIn 0.6s ease;
        }

        .result-status {
            font-size: 36px;
            font-weight: 700;
            margin-bottom: 10px;
        }

        .result-status.passed {
            color: #27ae60;
        }

        .result-status.failed {
            color: #e74c3c;
        }

        .quiz-title {
            font-size: 24px;
            color: #2c3e50;
            margin-bottom: 30px;
        }

        /* Score Display */
        .score-display {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 20px;
            margin-top: 30px;
        }

        .score-item {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 15px;
            text-align: center;
        }

        .score-label {
            font-size: 14px;
            color: #7f8c8d;
            margin-bottom: 10px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .score-value {
            font-size: 32px;
            font-weight: 700;
            color: #2c3e50;
        }

        .score-value.highlight {
            color: #27ae60;
        }

        /* Progress Circle */
        .progress-circle {
            width: 200px;
            height: 200px;
            margin: 20px auto;
            position: relative;
        }

        .progress-ring {
            transform: rotate(-90deg);
        }

        .progress-ring-circle {
            transition: stroke-dashoffset 1s ease;
        }

        .progress-text {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            font-size: 48px;
            font-weight: 700;
        }

        /* Action Buttons */
        .action-buttons {
            display: flex;
            gap: 15px;
            justify-content: center;
            margin-top: 30px;
        }

        .btn {
            padding: 15px 30px;
            border: none;
            border-radius: 10px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
        }

        .btn-primary {
            background: linear-gradient(135deg, #4A90E2, #357ABD);
            color: white;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(74, 144, 226, 0.4);
        }

        .btn-secondary {
            background: #95a5a6;
            color: white;
        }

        .btn-secondary:hover {
            background: #7f8c8d;
        }

        .btn-success {
            background: linear-gradient(135deg, #27ae60, #229954);
            color: white;
        }

        .btn-success:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(39, 174, 96, 0.4);
        }

        /* Detailed Results */
        .detailed-results {
            background: white;
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            margin-top: 30px;
        }

        .results-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 2px solid #ecf0f1;
        }

        .results-header h3 {
            font-size: 24px;
            color: #2c3e50;
        }

        .toggle-btn {
            background: #4A90E2;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 14px;
        }

        .results-content {
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.3s ease;
        }

        .results-content.show {
            max-height: 2000px;
        }

        .question-result {
            padding: 20px;
            margin-bottom: 15px;
            border-radius: 10px;
            border-left: 5px solid;
        }

        .question-result.correct {
            background: #e8f5e9;
            border-color: #27ae60;
        }

        .question-result.incorrect {
            background: #ffebee;
            border-color: #e74c3c;
        }

        .question-result-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 10px;
        }

        .question-number {
            font-weight: 600;
            color: #2c3e50;
        }

        .result-badge {
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }

        .badge-correct {
            background: #27ae60;
            color: white;
        }

        .badge-incorrect {
            background: #e74c3c;
            color: white;
        }

        .question-text {
            color: #34495e;
            margin-bottom: 10px;
            font-size: 15px;
        }

        .answer-info {
            display: flex;
            gap: 20px;
            font-size: 14px;
        }

        .answer-info span {
            color: #7f8c8d;
        }

        .answer-info strong {
            color: #2c3e50;
        }

        @keyframes bounceIn {
            0% {
                transform: scale(0);
                opacity: 0;
            }
            50% {
                transform: scale(1.1);
            }
            100% {
                transform: scale(1);
                opacity: 1;
            }
        }

        /* Responsive */
        @media (max-width: 768px) {
            .result-header {
                padding: 30px 20px;
            }

            .score-display {
                grid-template-columns: 1fr;
            }

            .action-buttons {
                flex-direction: column;
            }

            .btn {
                width: 100%;
            }
        }
    </style>
</head>
<body>
    <div class="result-container">
        <!-- Result Header -->
        <div class="result-header">
            <div class="result-icon">
                <?= $passed ? '🎉' : '📚' ?>
            </div>
            <div class="result-status <?= $passed ? 'passed' : 'failed' ?>">
                <?= $passed ? 'Congratulations! You Passed!' : 'Keep Practicing!' ?>
            </div>
            <div class="quiz-title">
                <?= htmlspecialchars($result['quiz_title']) ?>
            </div>

            <!-- Progress Circle -->
            <div class="progress-circle">
                <svg width="200" height="200" class="progress-ring">
                    <circle
                        class="progress-ring-circle"
                        stroke="<?= $passed ? '#27ae60' : '#e74c3c' ?>"
                        stroke-width="15"
                        fill="transparent"
                        r="85"
                        cx="100"
                        cy="100"
                        stroke-dasharray="534.07"
                        stroke-dashoffset="<?= 534.07 - (534.07 * $result['percentage'] / 100) ?>"
                    />
                    <circle
                        stroke="#ecf0f1"
                        stroke-width="15"
                        fill="transparent"
                        r="85"
                        cx="100"
                        cy="100"
                    />
                </svg>
                <div class="progress-text" style="color: <?= $passed ? '#27ae60' : '#e74c3c' ?>">
                    <?= round($result['percentage']) ?>%
                </div>
            </div>

            <!-- Score Display -->
            <div class="score-display">
                <div class="score-item">
                    <div class="score-label">Score</div>
                    <div class="score-value highlight">
                        <?= $result['correct_answers'] ?>/<?= $result['total_questions'] ?>
                    </div>
                </div>
                <div class="score-item">
                    <div class="score-label">Points Earned</div>
                    <div class="score-value">
                        <?= $result['earned_points'] ?>/<?= $result['total_points'] ?>
                    </div>
                </div>
                <div class="score-item">
                    <div class="score-label">Time Taken</div>
                    <div class="score-value">
                        <?= gmdate("i:s", $result['time_taken']) ?>
                    </div>
                </div>
                <div class="score-item">
                    <div class="score-label">Pass Mark</div>
                    <div class="score-value">
                        <?= $result['pass_percentage'] ?>%
                    </div>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="action-buttons">
                <a href="student.php" class="btn btn-primary">
                    🏠 Back to Dashboard
                </a>
                <a href="take-quiz.php?quiz_id=<?= $result['quiz_id'] ?>" class="btn btn-success">
                    🔄 Retake Quiz
                </a>
                <button onclick="window.print()" class="btn btn-secondary">
                    🖨️ Print Results
                </button>
            </div>
        </div>

        <!-- Detailed Results -->
        <div class="detailed-results">
            <div class="results-header">
                <h3>📝 Detailed Review</h3>
                <button class="toggle-btn" onclick="toggleResults()">
                    Show Details
                </button>
            </div>
            <div class="results-content" id="resultsContent">
                <?php foreach ($result['detailed_results'] as $index => $detail): ?>
                    <div class="question-result <?= $detail['is_correct'] ? 'correct' : 'incorrect' ?>">
                        <div class="question-result-header">
                            <span class="question-number">Question <?= $index + 1 ?></span>
                            <span class="result-badge <?= $detail['is_correct'] ? 'badge-correct' : 'badge-incorrect' ?>">
                                <?= $detail['is_correct'] ? '✓ Correct' : '✗ Incorrect' ?>
                            </span>
                        </div>
                        <div class="question-text">
                            <?= htmlspecialchars($detail['question_text']) ?>
                        </div>
                        <div class="answer-info">
                            <div>
                                <span>Your Answer:</span>
                                <strong><?= $detail['student_answer'] ?? 'Not Answered' ?></strong>
                            </div>
                            <?php if (!$detail['is_correct']): ?>
                                <div>
                                    <span>Correct Answer:</span>
                                    <strong style="color: #27ae60"><?= $detail['correct_answer'] ?></strong>
                                </div>
                            <?php endif; ?>
                            <div>
                                <span>Points:</span>
                                <strong><?= $detail['points_earned'] ?>/<?= $detail['max_points'] ?></strong>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

    <script>
        function toggleResults() {
            const content = document.getElementById('resultsContent');
            const btn = document.querySelector('.toggle-btn');
            
            if (content.classList.contains('show')) {
                content.classList.remove('show');
                btn.textContent = 'Show Details';
            } else {
                content.classList.add('show');
                btn.textContent = 'Hide Details';
            }
        }

        // Clear session result after 5 seconds (optional)
        setTimeout(function() {
            // This prevents back button showing cached results
            if (performance.navigation.type === 2) {
                window.location.href = 'student.php';
            }
        }, 100);
    </script>

    <?php include('./partials/footer.php'); ?>
</body>
</html>