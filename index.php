<?php
session_start();

// If logged in, redirect to appropriate dashboard
if (isset($_SESSION['user_id'])) {
    if ($_SESSION['user_type'] === 'teacher') {
        header('Location: teacher.php');
    } else {
        header('Location: student.php');
    }
    exit();
}

// Otherwise, redirect to login
header('Location: login.php');
exit();
?>