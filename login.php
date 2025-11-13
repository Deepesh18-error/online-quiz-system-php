<?php
session_start();

// If already logged in, redirect
if (isset($_SESSION['user_id'])) {
    if ($_SESSION['user_type'] === 'teacher') {
        header('Location: teacher.php');
    } else {
        header('Location: student.php');
    }
    exit();
}

include('./partials/header.php');
?>

<style>
    body {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%) !important;
        background-attachment: fixed !important;
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0;
        padding: 20px;
    }

    .login-container {
        background: rgba(255, 255, 255, 0.95);
        border-radius: 20px;
        box-shadow: 0 20px 60px rgba(0,0,0,0.3);
        padding: 40px;
        width: 100%;
        max-width: 450px;
    }

    .login-header {
        text-align: center;
        margin-bottom: 30px;
    }

    .login-header h1 {
        color: #2c3e50;
        font-size: 32px;
        margin-bottom: 10px;
    }

    .login-header p {
        color: #7f8c8d;
        font-size: 14px;
    }

    .form-group {
        margin-bottom: 20px;
    }

    .form-group label {
        display: block;
        color: #2c3e50;
        font-weight: 600;
        margin-bottom: 8px;
        font-size: 14px;
    }

    .form-control {
        width: 100%;
        padding: 12px 15px;
        border: 2px solid #ecf0f1;
        border-radius: 10px;
        font-size: 14px;
        transition: all 0.3s ease;
    }

    .form-control:focus {
        outline: none;
        border-color: #667eea;
        box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
    }

    .btn-login {
        width: 100%;
        padding: 14px;
        background: linear-gradient(135deg, #667eea, #764ba2);
        color: white;
        border: none;
        border-radius: 10px;
        font-size: 16px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        margin-top: 10px;
    }

    .btn-login:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 20px rgba(102, 126, 234, 0.4);
    }

    .login-footer {
        text-align: center;
        margin-top: 25px;
        padding-top: 25px;
        border-top: 2px solid #ecf0f1;
    }

    .login-footer a {
        color: #667eea;
        text-decoration: none;
        font-weight: 600;
    }

    .login-footer a:hover {
        text-decoration: underline;
    }

    .alert {
        padding: 12px 15px;
        border-radius: 8px;
        margin-bottom: 20px;
        font-size: 14px;
    }

    .alert-danger {
        background: #ffebee;
        color: #c62828;
        border: 1px solid #ef9a9a;
    }

    .user-type-selector {
        display: flex;
        gap: 10px;
        margin-bottom: 25px;
    }

    .user-type-btn {
        flex: 1;
        padding: 12px;
        border: 2px solid #ecf0f1;
        background: white;
        border-radius: 10px;
        cursor: pointer;
        transition: all 0.3s ease;
        font-weight: 600;
        color: #7f8c8d;
    }

    .user-type-btn.active {
        background: linear-gradient(135deg, #667eea, #764ba2);
        color: white;
        border-color: #667eea;
    }

    .demo-credentials {
        background: #f8f9fa;
        padding: 15px;
        border-radius: 8px;
        margin-top: 20px;
        font-size: 13px;
    }

    .demo-credentials strong {
        display: block;
        color: #2c3e50;
        margin-bottom: 8px;
    }

    .demo-credentials p {
        margin: 5px 0;
        color: #555;
    }
</style>

<div class="login-container">
    <div class="login-header">
        <h1>📚 Online Quiz System</h1>
        <p>Sign in to continue</p>
    </div>

    <?php if (isset($_GET['error'])): ?>
        <div class="alert alert-danger">
            <?php
            if ($_GET['error'] === 'invalid') {
                echo '❌ Invalid username or password';
            } elseif ($_GET['error'] === 'inactive') {
                echo '❌ Your account has been deactivated';
            } elseif ($_GET['error'] === 'unauthorized') {
                echo '⚠️ Please login to access this page';
            } elseif ($_GET['error'] === 'logout') {
                echo '✓ You have been logged out successfully';
            }
            ?>
        </div>
    <?php endif; ?>

    <form action="./endpoint/process-login.php" method="POST" id="loginForm">
        <!-- User Type Selector -->
        <div class="user-type-selector">
            <button type="button" class="user-type-btn active" onclick="selectUserType('student')">
                👨‍🎓 Student
            </button>
            <button type="button" class="user-type-btn" onclick="selectUserType('teacher')">
                👨‍🏫 Teacher
            </button>
        </div>
        <input type="hidden" name="user_type" id="userType" value="student">

        <div class="form-group">
            <label for="username">Username</label>
            <input type="text" class="form-control" id="username" name="username" required autofocus>
        </div>

        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" class="form-control" id="password" name="password" required>
        </div>

        <button type="submit" class="btn-login">
            🔐 Sign In
        </button>

        <div class="login-footer">
            <p>Don't have an account? <a href="register.php">Register here</a></p>
        </div>

        <!-- Demo Credentials -->
        <div class="demo-credentials">
            <strong>🔑 Demo Credentials:</strong>
            <p><strong>Teacher:</strong> admin / admin123</p>
            <p><strong>Student:</strong> student1 / student123</p>
        </div>
    </form>
</div>

<script>
function selectUserType(type) {
    document.querySelectorAll('.user-type-btn').forEach(btn => {
        btn.classList.remove('active');
    });
    event.target.classList.add('active');
    document.getElementById('userType').value = type;
}
</script>

<?php include('./partials/footer.php'); ?>