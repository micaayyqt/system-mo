<?php
session_start();
include 'db.php'; // Database connection file

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    if (empty($username) || empty($password)) {
        echo "<script>alert('Please enter both username and password');</script>";
    } else {
        $query = "SELECT password FROM admins WHERE username = ?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $stmt->bind_result($db_password);
            $stmt->fetch();

            if (strlen($db_password) > 30) {
                // Hashed password
                if (password_verify($password, $db_password)) {
                    $_SESSION['admin_logged_in'] = true;
                    $_SESSION['username'] = $username;
                    $_SESSION['timeout'] = time();
                    header("Location: admin_dashboard.php");
                    exit();
                }
            } else {
                // Plaintext fallback (not recommended)
                if ($password === $db_password) {
                    $_SESSION['admin_logged_in'] = true;
                    $_SESSION['username'] = $username;
                    $_SESSION['timeout'] = time();
                    header("Location: admin_dashboard.php");
                    exit();
                }
            }

            echo "<script>alert('Invalid Username or Password');</script>";
        } else {
            echo "<script>alert('Invalid Username or Password');</script>";
        }

        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>PSNHS - RFID Attendance System</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="RFID-based gate attendance monitoring system with SMS notification for Pulung Santol National High School">
    <link rel="shortcut icon" href="assets/img/psnhs-logo.png" type="image/x-icon">
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --primary-color: #28a745; /* Changed to green */
            --primary-dark: #218838; /* Darker green */
            --primary-light: #e8f5e9; /* Light green background */
            --secondary-color: #f8b739;
            --accent-color: #e74c3c;
            --light-color: #f8f9fa;
            --dark-color: #343a40;
            --gray-color: #6c757d;
            --border-radius: 12px;
            --box-shadow: 0 12px 24px rgba(0, 0, 0, 0.08);
            --transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
        }
        
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #f5f7fa 0%, #e4e8f0 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            overflow-x: hidden;
            color: var(--dark-color);
            line-height: 1.6;
        }
        
        /* Animated Background Elements */
        .bg-elements {
            position: fixed;
            width: 100%;
            height: 100%;
            top: 0;
            left: 0;
            z-index: -1;
            overflow: hidden;
        }
        
        .bg-circle {
            position: absolute;
            border-radius: 50%;
            background: rgba(40, 167, 69, 0.05); /* Green with opacity */
            filter: blur(60px);
        }
        
        .circle-1 {
            width: 400px;
            height: 400px;
            top: -100px;
            left: -100px;
            animation: float 18s infinite ease-in-out;
        }
        
        .circle-2 {
            width: 300px;
            height: 300px;
            bottom: -50px;
            right: -50px;
            animation: float 15s infinite ease-in-out reverse;
        }
        
        .circle-3 {
            width: 250px;
            height: 250px;
            top: 30%;
            right: 10%;
            animation: float 20s infinite ease-in-out;
        }
        
        @keyframes float {
            0%, 100% { transform: translate(0, 0) rotate(0deg); }
            25% { transform: translate(20px, 20px) rotate(5deg); }
            50% { transform: translate(-15px, 15px) rotate(-5deg); }
            75% { transform: translate(15px, -10px) rotate(3deg); }
        }
        
        /* Login Container */
        .login-container {
            width: 100%;
            max-width: 420px;
            perspective: 1000px;
        }
        
        /* Login Card */
        .login-card {
            width: 100%;
            background: white;
            border-radius: var(--border-radius);
            box-shadow: var(--box-shadow);
            overflow: hidden;
            transition: var(--transition);
            transform-style: preserve-3d;
            position: relative;
        }
        
        .login-card:hover {
            transform: translateY(-8px) rotateX(1deg);
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.15);
        }
        
        /* Login Header */
        .login-header {
            background: linear-gradient(135deg, var(--primary-color), var(--primary-dark));
            padding: 2.5rem;
            text-align: center;
            position: relative;
            overflow: hidden;
        }
        
        .login-header::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: url('data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHdpZHRoPSIxMDAlIiBoZWlnaHQ9IjEwMCUiPjxkZWZzPjxwYXR0ZXJuIGlkPSJwYXR0ZXJuIiB3aWR0aD0iNDAiIGhlaWdodD0iNDAiIHBhdHRlcm5Vbml0cz0idXNlclNwYWNlT25Vc2UiIHBhdHRlcm5UcmFuc2Zvcm09InJvdGF0ZSg0NSkiPjxyZWN0IHdpZHRoPSIyMCIgaGVpZ2h0PSIyMCIgZmlsbD0icmdiYSgyNTUsMjU1LDI1NSwwLjA1KSIvPjwvcGF0dGVybj48L2RlZnM+PHJlY3Qgd2lkdGg9IjEwMCUiIGhlaWdodD0iMTAwJSIgZmlsbD0idXJsKCNwYXR0ZXJuKSIvPjwvc3ZnPg==');
            opacity: 0.3;
        }
        
        .login-header::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 4px;
            background: var(--secondary-color);
            box-shadow: 0 0 15px var(--secondary-color);
        }
        
        .logo-container {
            position: relative;
            display: inline-block;
            margin-bottom: 1.5rem;
        }
        
        .logo {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            border: 4px solid rgba(255, 255, 255, 0.2);
            object-fit: contain;
            background: white;
            padding: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            transition: var(--transition);
            position: relative;
            z-index: 2;
        }
        
        .logo-ring {
            position: absolute;
            width: 120px;
            height: 120px;
            border-radius: 50%;
            border: 2px dashed rgba(255, 255, 255, 0.4);
            top: -12px;
            left: -12px;
            animation: spin 20s linear infinite;
        }
        
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        
        .login-title {
            color: white;
            font-weight: 700;
            margin: 0;
            font-size: 1.8rem;
            position: relative;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
        }
        
        .login-subtitle {
            color: rgba(255, 255, 255, 0.9);
            font-size: 0.9rem;
            margin-top: 0.5rem;
            font-weight: 400;
        }
        
        /* Login Body */
        .login-body {
            padding: 2.5rem;
        }
        
        /* Form Elements */
        .form-group {
            margin-bottom: 1.75rem;
            position: relative;
        }
        
        .form-label {
            display: block;
            margin-bottom: 0.75rem;
            font-weight: 500;
            color: var(--primary-color);
            font-size: 0.95rem;
        }
        
        .input-group {
            position: relative;
        }
        
        .form-control {
            width: 100%;
            padding: 14px 15px 14px 48px;
            border: 2px solid #e0e0e0;
            border-radius: var(--border-radius);
            font-size: 1rem;
            transition: var(--transition);
            background-color: var(--light-color);
        }
        
        .form-control:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 4px rgba(40, 167, 69, 0.15); /* Green shadow */
            background-color: white;
        }
        
        .form-icon {
            position: absolute;
            left: 16px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--primary-color);
            opacity: 0.7;
            font-size: 1.1rem;
            transition: var(--transition);
        }
        
        .form-control:focus + .form-icon {
            opacity: 1;
            color: var(--primary-dark);
        }
        
        /* Password Toggle */
        .password-toggle {
            position: absolute;
            right: 16px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--gray-color);
            cursor: pointer;
            transition: var(--transition);
        }
        
        .password-toggle:hover {
            color: var(--primary-color);
        }
        
        /* Buttons */
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 14px 24px;
            font-weight: 600;
            border-radius: var(--border-radius);
            cursor: pointer;
            transition: var(--transition);
            border: none;
            text-align: center;
        }
        
        .btn-login {
            width: 100%;
            background: linear-gradient(135deg, var(--primary-color), var(--primary-dark));
            color: white;
            font-size: 1rem;
            box-shadow: 0 4px 12px rgba(40, 167, 69, 0.3); /* Green shadow */
            position: relative;
            overflow: hidden;
        }
        
        .btn-login:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(40, 167, 69, 0.4); /* Green shadow */
        }
        
        .btn-login::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: 0.5s;
        }
        
        .btn-login:hover::before {
            left: 100%;
        }
        
        .btn-website {
            display: inline-flex;
            align-items: center;
            padding: 10px 20px;
            background: white;
            border: 2px solid var(--primary-color);
            color: var(--primary-color);
            font-weight: 500;
            border-radius: var(--border-radius);
            text-decoration: none;
            transition: var(--transition);
            margin-top: 1.5rem;
        }
        
        .btn-website:hover {
            background: var(--primary-light);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(40, 167, 69, 0.1); /* Green shadow */
        }
        
        /* Footer Links */
        .login-footer {
            text-align: center;
            margin-top: 2rem;
            padding-top: 1.5rem;
            border-top: 1px solid rgba(0, 0, 0, 0.05);
        }
        
        .footer-link {
            color: var(--gray-color);
            font-size: 0.85rem;
            text-decoration: none;
            transition: var(--transition);
            margin: 0 0.5rem;
        }
        
        .footer-link:hover {
            color: var(--primary-color);
            text-decoration: underline;
        }
        
        /* System Info */
        .system-info {
            background: var(--primary-light);
            border-radius: var(--border-radius);
            padding: 1rem;
            margin-top: 1.5rem;
            font-size: 0.85rem;
            color: var(--primary-dark);
            border-left: 4px solid var(--secondary-color);
        }
        
        .system-info i {
            color: var(--secondary-color);
            margin-right: 8px;
        }
        
        .features-list {
            margin-top: 1rem;
            padding-left: 1.5rem;
        }
        
        .features-list li {
            margin-bottom: 0.5rem;
            position: relative;
        }
        
        .features-list li::before {
            content: "•";
            color: var(--secondary-color);
            font-weight: bold;
            display: inline-block;
            width: 1em;
            margin-left: -1em;
            position: absolute;
            left: 0;
        }
        
        /* Responsive Design */
        @media (max-width: 576px) {
            .login-header {
                padding: 2rem 1.5rem;
            }
            
            .login-body {
                padding: 2rem 1.5rem;
            }
            
            .logo {
                width: 80px;
                height: 80px;
            }
            
            .logo-ring {
                width: 100px;
                height: 100px;
                top: -10px;
                left: -10px;
            }
            
            .login-title {
                font-size: 1.5rem;
            }
        }
        
        /* Loading Animation */
        .spinner {
            display: none;
            width: 20px;
            height: 20px;
            border: 3px solid rgba(255, 255, 255, 0.3);
            border-radius: 50%;
            border-top-color: white;
            animation: spin 1s ease-in-out infinite;
            margin-right: 8px;
        }
        
        @keyframes spin {
            to { transform: rotate(360deg); }
        }
        
        /* Error Message */
        .error-message {
            color: var(--accent-color);
            font-size: 0.9rem;
            margin-top: 0.5rem;
            display: none;
        }
    </style>
</head>
<body>
    <!-- Background Elements -->
    <div class="bg-elements">
        <div class="bg-circle circle-1"></div>
        <div class="bg-circle circle-2"></div>
        <div class="bg-circle circle-3"></div>
    </div>
    
    <!-- Login Container -->
    <div class="login-container">
        <div class="login-card">
            <div class="login-header">
                <div class="logo-container">
                    <div class="logo-ring"></div>
                    <!-- Replace with PSNHS logo -->
                    <img src="assets/img/psnhs-logo.png" alt="Pulung Santol National High School Logo" class="logo">
                </div>
                <h1 class="login-title">Pulung Santol NHS</h1>
                <p class="login-subtitle">RFID Gate Attendance System</p>
            </div>
            
            <div class="login-body">
                <form method="POST" action="" id="loginForm">
                    <div class="form-group">
                        <label for="username" class="form-label">Username</label>
                        <div class="input-group">
                            <input type="text" id="username" name="username" class="form-control" placeholder="Enter your username" required>
                            <i class="fas fa-user form-icon"></i>
                        </div>
                        <div class="error-message" id="username-error"></div>
                    </div>
                    
                    <div class="form-group">
                        <label for="password" class="form-label">Password</label>
                        <div class="input-group">
                            <input type="password" id="password" name="password" class="form-control" placeholder="Enter your password" required>
                            <i class="fas fa-lock form-icon"></i>
                            <i class="fas fa-eye password-toggle" id="togglePassword"></i>
                        </div>
                        <div class="error-message" id="password-error"></div>
                    </div>
                    
                    <button type="submit" class="btn btn-login" id="loginButton">
                        <div class="spinner" id="loginSpinner"></div>
                        <span id="loginText"><i class="fas fa-sign-in-alt me-2"></i> Login</span>
                    </button>
                    
                    <div class="text-center">
                        <a href="index.php" class="btn-website">
                            <i class="fas fa-globe me-2"></i> School Website
                        </a>
                    </div>
                    
                </form>
                
                <div class="login-footer">
                    <a href="#" class="footer-link">Forgot Password?</a>
                    <a href="#" class="footer-link">Contact Admin</a>
                    <a href="#" class="footer-link">User Manual</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Password visibility toggle
        const togglePassword = document.querySelector('#togglePassword');
        const password = document.querySelector('#password');
        
        togglePassword.addEventListener('click', function() {
            const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
            password.setAttribute('type', type);
            this.classList.toggle('fa-eye-slash');
        });
        
        // Form submission animation
        const loginForm = document.getElementById('loginForm');
        const loginButton = document.getElementById('loginButton');
        const loginText = document.getElementById('loginText');
        const loginSpinner = document.getElementById('loginSpinner');
        
        loginForm.addEventListener('submit', function(e) {
            // Simulate form processing
            loginText.textContent = 'Authenticating...';
            loginSpinner.style.display = 'inline-block';
            loginButton.disabled = true;
            
            // In a real application, you would remove this timeout
            setTimeout(() => {
                loginSpinner.style.display = 'none';
                loginText.innerHTML = '<i class="fas fa-sign-in-alt me-2"></i> Login';
                loginButton.disabled = false;
            }, 2000);
        });
        
        // Input validation
        const usernameInput = document.getElementById('username');
        const passwordInput = document.getElementById('password');
        const usernameError = document.getElementById('username-error');
        const passwordError = document.getElementById('password-error');
        
        usernameInput.addEventListener('input', function() {
            if (this.value.length < 3) {
                usernameError.textContent = 'Username must be at least 3 characters';
                usernameError.style.display = 'block';
            } else {
                usernameError.style.display = 'none';
            }
        });
        
        passwordInput.addEventListener('input', function() {
            if (this.value.length < 6) {
                passwordError.textContent = 'Password must be at least 6 characters';
                passwordError.style.display = 'block';
            } else {
                passwordError.style.display = 'none';
            }
        });
    </script>
</body>
</html>