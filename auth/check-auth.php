<?php
if (!isset($_SESSION)) {
    session_start();
}

function checkAuth($required_type = null) {
    if (!isset($_SESSION['user_id'])) {
        header('Location: login.php?error=unauthorized');
        exit();
    }

    if ($required_type && $_SESSION['user_type'] !== $required_type) {
        header('Location: login.php?error=unauthorized');
        exit();
    }

    return true;
}

function checkStudent() {
    return checkAuth('student');
}

function checkTeacher() {
    return checkAuth('teacher');
}
?>