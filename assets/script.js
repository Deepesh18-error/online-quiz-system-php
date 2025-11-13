// ============================================
// QUIZ MANAGEMENT FUNCTIONS
// ============================================

// Edit quiz settings
function editQuiz(quizId) {
    // Get quiz data from current page (you can also fetch via AJAX)
    const urlParams = new URLSearchParams(window.location.search);
    const currentQuizId = urlParams.get('quiz_id');
    
    if (quizId == currentQuizId) {
        // For now, redirect to a form or show modal
        // You can enhance this with AJAX to pre-fill data
        $("#editQuizModal").modal("show");
        $("#editQuizId").val(quizId);
        
        // TODO: Fetch quiz data via AJAX and populate form
    }
}

// Delete quiz with confirmation
function deleteQuizConfirm(quizId) {
    if (confirm("Are you sure you want to delete this quiz? This will also delete all questions and student attempts!")) {
        window.location.href = `./endpoint/delete-quiz.php?quiz_id=${quizId}`;
    }
}

// Preview quiz (optional - can open in new tab)
function previewQuiz(quizId) {
    window.open(`./take-quiz.php?quiz_id=${quizId}&preview=1`, '_blank');
}

// ============================================
// QUESTION MANAGEMENT FUNCTIONS
// ============================================

// Edit question - populate modal with existing data
function editQuestion(questionId) {
    $("#updateQuestionModal").modal("show");

    // Get question data from hidden spans in the page
    let questionText = $("#question-" + questionId).text().trim();
    let optionA = $("#optionA-" + questionId).text().replace('A:', '').trim();
    let optionB = $("#optionB-" + questionId).text().replace('B:', '').trim();
    let optionC = $("#optionC-" + questionId).text().replace('C:', '').trim();
    let optionD = $("#optionD-" + questionId).text().replace('D:', '').trim();
    let correctAnswer = $("#correctAnswer-" + questionId).text().trim();
    let points = $("#points-" + questionId).text().trim();

    // Populate modal fields
    $("#updateQuestionId").val(questionId);
    $("#updateQuestion").val(questionText);
    $("#updateOptionA").val(optionA);
    $("#updateOptionB").val(optionB);
    $("#updateOptionC").val(optionC);
    $("#updateOptionD").val(optionD);
    $("#updateCorrectAnswer").val(correctAnswer);
    $("#updatePoints").val(points || 1);
}

// Delete question
function deleteQuestion(questionId) {
    if (confirm("Are you sure you want to delete this question?")) {
        window.location.href = `./endpoint/delete-question.php?question_id=${questionId}`;
    }
}

// ============================================
// ATTEMPT/RESULT MANAGEMENT FUNCTIONS
// ============================================

// Delete attempt
function deleteAttempt(attemptId) {
    if (confirm("Are you sure you want to delete this result?")) {
        window.location.href = `./endpoint/delete-result.php?attempt_id=${attemptId}`;
    }
}

// View attempt details (can be enhanced with modal)
function viewAttemptDetails(attemptId) {
    // For now, alert - you can enhance this with a detailed modal
    alert("Detailed view coming soon! Attempt ID: " + attemptId);
    // TODO: Create a modal to show student's answers vs correct answers
}

// ============================================
// QUIZ LISTING FILTERS
// ============================================

// Filter quizzes by status
document.addEventListener('DOMContentLoaded', function() {
    const filterButtons = document.querySelectorAll('.filter-btn');
    const quizCards = document.querySelectorAll('.quiz-card');
    
    if (filterButtons.length > 0) {
        filterButtons.forEach(button => {
            button.addEventListener('click', function() {
                // Remove active class from all buttons
                filterButtons.forEach(btn => btn.classList.remove('active'));
                // Add active class to clicked button
                this.classList.add('active');
                
                const filter = this.getAttribute('data-filter');
                
                quizCards.forEach(card => {
                    const status = card.getAttribute('data-status');
                    
                    if (filter === 'all') {
                        card.style.display = 'block';
                    } else if (filter === status) {
                        card.style.display = 'block';
                    } else {
                        card.style.display = 'none';
                    }
                });
            });
        });
    }
    
    // Search functionality
    const searchInput = document.getElementById('quizSearch');
    if (searchInput) {
        searchInput.addEventListener('input', function() {
            const searchTerm = this.value.toLowerCase();
            
            quizCards.forEach(card => {
                const title = card.querySelector('h3').textContent.toLowerCase();
                const description = card.querySelector('.quiz-description');
                const descText = description ? description.textContent.toLowerCase() : '';
                
                if (title.includes(searchTerm) || descText.includes(searchTerm)) {
                    card.style.display = 'block';
                } else {
                    card.style.display = 'none';
                }
            });
        });
    }
});

// ============================================
// TAB MANAGEMENT (for URL persistence)
// ============================================

// Check if there's a tab parameter in URL
document.addEventListener('DOMContentLoaded', function() {
    const urlParams = new URLSearchParams(window.location.search);
    const tab = urlParams.get('tab');
    
    if (tab === 'results') {
        $('#nav-results-tab').tab('show');
    }
});