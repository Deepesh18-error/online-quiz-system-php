-- ============================================
-- PHASE 1: DATABASE MIGRATION V2
-- Online Quiz System - New Schema
-- ============================================

-- Create new tables (don't drop old ones yet!)

-- ============================================
-- 1. QUIZZES MASTER TABLE
-- ============================================
CREATE TABLE IF NOT EXISTS `tbl_quizzes` (
  `quiz_id` INT(11) NOT NULL AUTO_INCREMENT,
  `quiz_title` VARCHAR(255) NOT NULL,
  `quiz_description` TEXT DEFAULT NULL,
  `created_by` VARCHAR(100) DEFAULT 'admin',
  `time_limit` INT(11) NOT NULL DEFAULT 15 COMMENT 'Time in minutes',
  `total_questions` INT(11) NOT NULL DEFAULT 0,
  `pass_percentage` INT(11) NOT NULL DEFAULT 70,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1 COMMENT '1=Active, 0=Inactive',
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`quiz_id`),
  INDEX `idx_is_active` (`is_active`),
  INDEX `idx_created_at` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ============================================
-- 2. QUESTIONS TABLE (Replaces old tbl_quiz)
-- ============================================
CREATE TABLE IF NOT EXISTS `tbl_questions` (
  `question_id` INT(11) NOT NULL AUTO_INCREMENT,
  `quiz_id` INT(11) NOT NULL,
  `question_text` TEXT NOT NULL,
  `option_a` TEXT NOT NULL,
  `option_b` TEXT NOT NULL,
  `option_c` TEXT NOT NULL,
  `option_d` TEXT NOT NULL,
  `correct_answer` VARCHAR(1) NOT NULL COMMENT 'A, B, C, or D',
  `points` INT(11) NOT NULL DEFAULT 1,
  `question_order` INT(11) NOT NULL DEFAULT 0,
  PRIMARY KEY (`question_id`),
  FOREIGN KEY (`quiz_id`) REFERENCES `tbl_quizzes`(`quiz_id`) ON DELETE CASCADE,
  INDEX `idx_quiz_id` (`quiz_id`),
  INDEX `idx_question_order` (`question_order`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ============================================
-- 3. ATTEMPTS TABLE (Replaces old tbl_result)
-- ============================================
CREATE TABLE IF NOT EXISTS `tbl_attempts` (
  `attempt_id` INT(11) NOT NULL AUTO_INCREMENT,
  `quiz_id` INT(11) NOT NULL,
  `student_name` VARCHAR(255) NOT NULL,
  `year_section` VARCHAR(100) NOT NULL,
  `total_score` INT(11) NOT NULL DEFAULT 0,
  `max_score` INT(11) NOT NULL DEFAULT 0,
  `percentage` DECIMAL(5,2) NOT NULL DEFAULT 0.00,
  `time_taken` INT(11) DEFAULT NULL COMMENT 'Time in seconds',
  `attempt_date` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `status` ENUM('in_progress', 'completed', 'abandoned') NOT NULL DEFAULT 'completed',
  `answers_json` TEXT DEFAULT NULL COMMENT 'JSON array of all answers',
  PRIMARY KEY (`attempt_id`),
  FOREIGN KEY (`quiz_id`) REFERENCES `tbl_quizzes`(`quiz_id`) ON DELETE CASCADE,
  INDEX `idx_quiz_id` (`quiz_id`),
  INDEX `idx_student_name` (`student_name`),
  INDEX `idx_attempt_date` (`attempt_date`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ============================================
-- 4. QUIZ SETTINGS TABLE (Optional Features)
-- ============================================
CREATE TABLE IF NOT EXISTS `tbl_quiz_settings` (
  `setting_id` INT(11) NOT NULL AUTO_INCREMENT,
  `quiz_id` INT(11) NOT NULL,
  `shuffle_questions` TINYINT(1) NOT NULL DEFAULT 0,
  `shuffle_options` TINYINT(1) NOT NULL DEFAULT 0,
  `show_results_immediately` TINYINT(1) NOT NULL DEFAULT 1,
  `allow_retake` TINYINT(1) NOT NULL DEFAULT 1,
  `max_attempts` INT(11) DEFAULT NULL COMMENT 'NULL = unlimited',
  PRIMARY KEY (`setting_id`),
  FOREIGN KEY (`quiz_id`) REFERENCES `tbl_quizzes`(`quiz_id`) ON DELETE CASCADE,
  UNIQUE KEY `unique_quiz_settings` (`quiz_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ============================================
-- MIGRATION: Move existing data to new structure
-- ============================================

-- Step 1: Create a default quiz from existing questions
INSERT INTO `tbl_quizzes` 
(`quiz_title`, `quiz_description`, `time_limit`, `total_questions`, `pass_percentage`, `is_active`)
VALUES 
('Legacy Quiz', 'Migrated from old system', 15, 
(SELECT COUNT(*) FROM tbl_quiz), 70, 1);

-- Get the quiz_id we just created
SET @legacy_quiz_id = LAST_INSERT_ID();

-- Step 2: Migrate questions from tbl_quiz to tbl_questions
INSERT INTO `tbl_questions` 
(`quiz_id`, `question_text`, `option_a`, `option_b`, `option_c`, `option_d`, `correct_answer`, `points`, `question_order`)
SELECT 
    @legacy_quiz_id,
    quiz_question,
    option_a,
    option_b,
    option_c,
    option_d,
    correct_answer,
    1,
    tbl_quiz_id
FROM tbl_quiz
ORDER BY tbl_quiz_id;

-- Step 3: Migrate results from tbl_result to tbl_attempts
INSERT INTO `tbl_attempts` 
(`quiz_id`, `student_name`, `year_section`, `total_score`, `max_score`, `percentage`, `attempt_date`, `status`)
SELECT 
    @legacy_quiz_id,
    quiz_taker,
    year_section,
    total_score,
    (SELECT COUNT(*) FROM tbl_quiz),
    ROUND((total_score / (SELECT COUNT(*) FROM tbl_quiz)) * 100, 2),
    date_taken,
    'completed'
FROM tbl_result
ORDER BY tbl_result_id;

-- Step 4: Create default settings for the legacy quiz
INSERT INTO `tbl_quiz_settings` (`quiz_id`)
VALUES (@legacy_quiz_id);

-- ============================================
-- VERIFICATION QUERIES (Run these to check migration)
-- ============================================

-- Check if data migrated correctly
-- SELECT 'Quizzes' AS table_name, COUNT(*) AS count FROM tbl_quizzes
-- UNION ALL
-- SELECT 'Questions', COUNT(*) FROM tbl_questions
-- UNION ALL
-- SELECT 'Attempts', COUNT(*) FROM tbl_attempts
-- UNION ALL
-- SELECT 'Settings', COUNT(*) FROM tbl_quiz_settings;

-- Compare old vs new counts
-- SELECT 
--     (SELECT COUNT(*) FROM tbl_quiz) AS old_questions,
--     (SELECT COUNT(*) FROM tbl_questions) AS new_questions,
--     (SELECT COUNT(*) FROM tbl_result) AS old_results,
--     (SELECT COUNT(*) FROM tbl_attempts) AS new_attempts;

-- ============================================
-- AFTER VERIFICATION: Rename old tables (don't delete yet!)
-- Run these commands ONLY after confirming everything works
-- ============================================

-- RENAME TABLE tbl_quiz TO tbl_quiz_old;
-- RENAME TABLE tbl_result TO tbl_result_old;

-- To permanently delete old tables (ONLY after 100% sure):
-- DROP TABLE IF EXISTS tbl_quiz_old;
-- DROP TABLE IF EXISTS tbl_result_old;