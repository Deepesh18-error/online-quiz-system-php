<?php
session_start();
include("../conn/conn.php");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $user_type = $_POST['user_type'];

    try {
        // Fetch user
        $stmt = $conn->prepare("SELECT * FROM tbl_users WHERE username = :username AND user_type = :user_type");
        $stmt->bindParam(':username', $username);
        $stmt->bindParam(':user_type', $user_type);
        $stmt->execute();
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($password, $user['password'])) {
            // Check if account is active
            if ($user['is_active'] != 1) {
                header('Location: ../login.php?error=inactive');
                exit();
            }

            // Set session variables
            $_SESSION['user_id'] = $user['user_id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['full_name'] = $user['full_name'];
            $_SESSION['email'] = $user['email'];
            $_SESSION['user_type'] = $user['user_type'];

            // Update last login
            $updateStmt = $conn->prepare("UPDATE tbl_users SET last_login = NOW() WHERE user_id = :user_id");
            $updateStmt->bindParam(':user_id', $user['user_id']);
            $updateStmt->execute();

            // Get student profile if student
            if ($user['user_type'] === 'student') {
                $profileStmt = $conn->prepare("SELECT * FROM tbl_student_profiles WHERE user_id = :user_id");
                $profileStmt->bindParam(':user_id', $user['user_id']);
                $profileStmt->execute();
                $profile = $profileStmt->fetch(PDO::FETCH_ASSOC);
                
                if ($profile) {
                    $_SESSION['student_uid'] = $profile['student_uid'];
                    $_SESSION['year_section'] = $profile['year_section'];
                }

                header('Location: ../student.php');
            } else {
                header('Location: ../teacher.php');
            }
            exit();
        } else {
            header('Location: ../login.php?error=invalid');
            exit();
        }
    } catch (PDOException $e) {
        header('Location: ../login.php?error=database');
        exit();
    }
} else {
    header('Location: ../login.php');
    exit();
}
?>