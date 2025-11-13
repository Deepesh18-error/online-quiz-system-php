<!-- Create Quiz Modal -->
<div class="modal fade" id="createQuizModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Create New Quiz</h5>
                <button type="button" class="close" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form action="./endpoint/create-quiz.php" method="POST" id="createQuizForm">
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

<!-- Edit Quiz Modal -->
<div class="modal fade" id="editQuizModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Quiz Settings</h5>
                <button type="button" class="close" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form action="./endpoint/update-quiz.php" method="POST">
                    <input type="hidden" id="editQuizId" name="quiz_id">
                    <div class="form-group">
                        <label for="editQuizTitle">Quiz Title *</label>
                        <input type="text" class="form-control" id="editQuizTitle" name="quiz_title" required>
                    </div>
                    <div class="form-group">
                        <label for="editQuizDescription">Description</label>
                        <textarea class="form-control" id="editQuizDescription" name="quiz_description" rows="3"></textarea>
                    </div>
                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <label for="editTimeLimit">Time Limit (minutes) *</label>
                            <input type="number" class="form-control" id="editTimeLimit" name="time_limit" min="1" required>
                        </div>
                        <div class="form-group col-md-6">
                            <label for="editPassPercentage">Pass Percentage *</label>
                            <input type="number" class="form-control" id="editPassPercentage" name="pass_percentage" min="0" max="100" required>
                        </div>
                    </div>
                    <div class="form-group">
                        <div class="custom-control custom-switch">
                            <input type="checkbox" class="custom-control-input" id="editIsActive" name="is_active" value="1">
                            <label class="custom-control-label" for="editIsActive">Active (students can take this quiz)</label>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-dark">Save Changes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Add Question Modal -->
<div class="modal fade" id="addQuestionModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add Question</h5>
                <button type="button" class="close" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form action="./endpoint/add-question.php" method="POST">
                    <input type="hidden" name="quiz_id" value="<?= isset($_GET['quiz_id']) ? $_GET['quiz_id'] : '' ?>">
                    
                    <div class="form-group">
                        <label for="quizQuestion">Question *</label>
                        <textarea class="form-control" id="quizQuestion" name="quiz_question" rows="3" required></textarea>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <label for="optionA">Option A *</label>
                            <input type="text" class="form-control" id="optionA" name="option_a" required>
                        </div>
                        <div class="form-group col-md-6">
                            <label for="optionB">Option B *</label>
                            <input type="text" class="form-control" id="optionB" name="option_b" required>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <label for="optionC">Option C *</label>
                            <input type="text" class="form-control" id="optionC" name="option_c" required>
                        </div>
                        <div class="form-group col-md-6">
                            <label for="optionD">Option D *</label>
                            <input type="text" class="form-control" id="optionD" name="option_d" required>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <label for="correctAnswer">Correct Answer *</label>
                            <select class="form-control" id="correctAnswer" name="correct_answer" required>
                                <option value="">Select correct answer</option>
                                <option value="A">A</option>
                                <option value="B">B</option>
                                <option value="C">C</option>
                                <option value="D">D</option>
                            </select>
                        </div>
                        <div class="form-group col-md-6">
                            <label for="points">Points *</label>
                            <input type="number" class="form-control" id="points" name="points" value="1" min="1" required>
                        </div>
                    </div>
                    
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-dark">Add Question</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Update Question Modal -->
<div class="modal fade" id="updateQuestionModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Question</h5>
                <button type="button" class="close" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form action="./endpoint/update-question.php" method="POST">
                    <input type="hidden" id="updateQuestionId" name="question_id">
                    
                    <div class="form-group">
                        <label for="updateQuestion">Question *</label>
                        <textarea class="form-control" id="updateQuestion" name="quiz_question" rows="3" required></textarea>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <label for="updateOptionA">Option A *</label>
                            <input type="text" class="form-control" id="updateOptionA" name="option_a" required>
                        </div>
                        <div class="form-group col-md-6">
                            <label for="updateOptionB">Option B *</label>
                            <input type="text" class="form-control" id="updateOptionB" name="option_b" required>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <label for="updateOptionC">Option C *</label>
                            <input type="text" class="form-control" id="updateOptionC" name="option_c" required>
                        </div>
                        <div class="form-group col-md-6">
                            <label for="updateOptionD">Option D *</label>
                            <input type="text" class="form-control" id="updateOptionD" name="option_d" required>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <label for="updateCorrectAnswer">Correct Answer *</label>
                            <select class="form-control" id="updateCorrectAnswer" name="correct_answer" required>
                                <option value="A">A</option>
                                <option value="B">B</option>
                                <option value="C">C</option>
                                <option value="D">D</option>
                            </select>
                        </div>
                        <div class="form-group col-md-6">
                            <label for="updatePoints">Points *</label>
                            <input type="number" class="form-control" id="updatePoints" name="points" min="1" required>
                        </div>
                    </div>
                    
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-dark">Save Changes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Result Modal (for students) -->
<div class="modal fade" id="resultModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Quiz Result</h5>
            </div>
            <div class="modal-body">
                <form action="./endpoint/add-result.php" method="POST">
                    <input type="hidden" id="resultQuizId" name="quiz_id">
                    <input type="hidden" id="maxScore" name="max_score">
                    <input type="hidden" id="timeTaken" name="time_taken">
                    <input type="hidden" id="answersJson" name="answers_json">
                    
                    <div class="form-group">
                        <label for="quizTaker">Student Full Name *</label>
                        <input type="text" class="form-control" id="quizTaker" name="quiz_taker" required>
                    </div>
                    <div class="form-group">
                        <label for="yearSection">Year and Section *</label>
                        <input type="text" class="form-control" id="yearSection" name="year_section" required>
                    </div>
                    <div class="form-group">
                        <label for="totalScore">Total Score</label>
                        <input type="text" class="form-control" id="totalScore" name="total_score" readonly>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-dark">Submit</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>