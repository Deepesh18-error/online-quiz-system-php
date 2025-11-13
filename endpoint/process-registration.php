<?php
include("../conn/conn.php");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = trim($_POST['full_name']);
    $student_uid = trim($_POST['student_uid']);
    $email = trim($_POST['email']);
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $year_section = trim($_POST['year_section']) ?: NULL;
    $course = trim($_POST['course']) ?: NULL;

    // Validation
    if ($password !== $confirm_password) {
        header('Location: ../register.php?error=Passwords do not match');
        exit();
    }

    if (strlen($password) < 6) {
        header('Location: ../register.php?error=Password must be at least 6 characters');
        exit();
    }

    try {
        // Check if username exists
        $checkUser = $conn->prepare("SELECT user_id FROM tbl_users WHERE username = :username");
        $checkUser->bindParam(':username', $username);
        $checkUser->execute();
        if ($checkUser->rowCount() > 0) {
            header('Location: ../register.php?error=Username already exists');
            exit();
        }

        // Check if email exists
        $checkEmail = $conn->prepare("SELECT user_id FROM tbl_users WHERE email = :email");
        $checkEmail->bindParam(':email', $email);
        $checkEmail->execute();
        if ($checkEmail->rowCount() > 0) {
            header('Location: ../register.php?error=Email already registered');
            exit();
        }

        // Check if student UID exists
        $checkUID = $conn->prepare("SELECT profile_id FROM tbl_student_profiles WHERE student_uid = :student_uid");
        $checkUID->bindParam(':student_uid', $student_uid);
        $checkUID->execute();
        if ($checkUID->rowCount() > 0) {
            header('Location: ../register.php?error=Student UID already exists');
            exit();
        }

        // Hash password
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        // Insert user
        $conn->beginTransaction();

        $insertUser = $conn->prepare("
            INSERT INTO tbl_users (username, email, password, full_name, user_type) 
            VALUES (:username, :email, :password, :full_name, 'student')
        ");
        $insertUser->bindParam(':username', $username);
        $insertUser->bindParam(':email', $email);
        $insertUser->bindParam(':password', $hashed_password);
        $insertUser->bindParam(':full_name', $full_name);
        $insertUser->execute();

        $user_id = $conn->lastInsertId();

        // Insert student profile
        $insertProfile = $conn->prepare("
            INSERT INTO tbl_student_profiles (user_id, student_uid, year_section, course) 
            VALUES (:user_id, :student_uid, :year_section, :course)
        ");
        $insertProfile->bindParam(':user_id', $user_id);
        $insertProfile->bindParam(':student_uid', $student_uid);
        $insertProfile->bindParam(':year_section', $year_section);
        $insertProfile->bindParam(':course', $course);
        $insertProfile->execute();

        $conn->commit();

        header('Location: ../login.php?success=registered');
        exit();

    } catch (PDOException $e) {
        $conn->rollBack();
        header('Location: ../register.php?error=Registration failed. Please try again.');
        exit();
    }
} else {
    header('Location: ../register.php');
    exit();
}
?>