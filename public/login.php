<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Portal | Academy Pro</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #4361ee;
            --primary-light: #4895ef;
            --secondary: #3f37c9;
            --success: #4cc9f0;
            --warning: #f72585;
            --light: #f8f9fa;
            --dark: #212529;
            --gray: #6c757d;
            --gray-light: #e9ecef;
            --border-radius: 12px;
            --box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            --transition: all 0.3s ease;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .container {
            display: flex;
            max-width: 1000px;
            width: 100%;
            background-color: white;
            border-radius: var(--border-radius);
            overflow: hidden;
            box-shadow: var(--box-shadow);
        }

        /* Left Panel with School Info */
        .login-left {
            flex: 1;
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            color: white;
            padding: 50px 40px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            position: relative;
            overflow: hidden;
        }

        .login-left::before {
            content: '';
            position: absolute;
            width: 300px;
            height: 300px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.1);
            top: -150px;
            right: -100px;
        }

        .login-left::after {
            content: '';
            position: absolute;
            width: 200px;
            height: 200px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.08);
            bottom: -100px;
            left: -50px;
        }

        .school-logo {
            display: flex;
            align-items: center;
            margin-bottom: 30px;
            z-index: 1;
            position: relative;
        }

        .school-logo i {
            font-size: 40px;
            margin-right: 15px;
        }

        .school-logo h1 {
            font-size: 28px;
            font-weight: 700;
        }

        .welcome-text {
            margin-bottom: 40px;
            z-index: 1;
            position: relative;
        }

        .welcome-text h2 {
            font-size: 32px;
            font-weight: 700;
            margin-bottom: 15px;
            line-height: 1.2;
        }

        .welcome-text p {
            font-size: 16px;
            opacity: 0.9;
            line-height: 1.6;
        }

        .features {
            list-style: none;
            margin-top: 40px;
            z-index: 1;
            position: relative;
        }

        .features li {
            display: flex;
            align-items: center;
            margin-bottom: 20px;
        }

        .features i {
            background-color: rgba(255, 255, 255, 0.2);
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 15px;
            font-size: 18px;
        }

        /* Right Panel with Login Form */
        .login-right {
            flex: 1;
            padding: 60px 50px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .login-header {
            margin-bottom: 40px;
            text-align: center;
        }

        .login-header h2 {
            font-size: 28px;
            color: var(--dark);
            font-weight: 700;
            margin-bottom: 10px;
        }

        .login-header p {
            color: var(--gray);
            font-size: 15px;
        }

        .form-group {
            margin-bottom: 25px;
        }

        .form-label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: var(--dark);
            font-size: 15px;
        }

        .input-with-icon {
            position: relative;
        }

        .input-with-icon i {
            position: absolute;
            left: 18px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--gray);
            font-size: 18px;
        }

        .form-control {
            width: 100%;
            padding: 16px 20px 16px 50px;
            border: 1px solid var(--gray-light);
            border-radius: var(--border-radius);
            font-family: 'Poppins', sans-serif;
            font-size: 15px;
            transition: var(--transition);
            background-color: #fafbfc;
        }

        .form-control:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(67, 97, 238, 0.1);
            background-color: white;
        }

        .password-toggle {
            position: absolute;
            right: 18px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--gray);
            cursor: pointer;
            font-size: 18px;
        }

        .form-options {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            font-size: 14px;
        }

        .remember-me {
            display: flex;
            align-items: center;
        }

        .remember-me input {
            margin-right: 8px;
            accent-color: var(--primary);
        }

        .forgot-password {
            color: var(--primary);
            text-decoration: none;
            font-weight: 500;
            transition: var(--transition);
        }

        .forgot-password:hover {
            color: var(--secondary);
            text-decoration: underline;
        }

        .login-btn {
            width: 100%;
            padding: 16px;
            background: linear-gradient(to right, var(--primary), var(--primary-light));
            color: white;
            border: none;
            border-radius: var(--border-radius);
            font-family: 'Poppins', sans-serif;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: var(--transition);
            margin-bottom: 25px;
        }

        .login-btn:hover {
            background: linear-gradient(to right, var(--secondary), var(--primary));
            box-shadow: 0 5px 15px rgba(67, 97, 238, 0.3);
            transform: translateY(-2px);
        }

        .login-btn:active {
            transform: translateY(0);
        }

        .divider {
            text-align: center;
            position: relative;
            margin: 25px 0;
            color: var(--gray);
            font-size: 14px;
        }

        .divider::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 0;
            right: 0;
            height: 1px;
            background-color: var(--gray-light);
            z-index: 1;
        }

        .divider span {
            background-color: white;
            padding: 0 15px;
            position: relative;
            z-index: 2;
        }

        .social-login {
            display: flex;
            justify-content: center;
            gap: 15px;
            margin-bottom: 30px;
        }

        .social-btn {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            background-color: #f5f7fb;
            border: 1px solid var(--gray-light);
            color: var(--gray);
            font-size: 20px;
            cursor: pointer;
            transition: var(--transition);
        }

        .social-btn:hover {
            background-color: var(--primary);
            color: white;
            border-color: var(--primary);
            transform: translateY(-3px);
        }

        .signup-link {
            text-align: center;
            font-size: 15px;
            color: var(--gray);
        }

        .signup-link a {
            color: var(--primary);
            text-decoration: none;
            font-weight: 600;
            margin-left: 5px;
            transition: var(--transition);
        }

        .signup-link a:hover {
            color: var(--secondary);
            text-decoration: underline;
        }

        /* Alert Message */
        .alert {
            padding: 15px;
            border-radius: var(--border-radius);
            margin-bottom: 25px;
            display: none;
        }

        .alert-error {
            background-color: rgba(247, 37, 133, 0.1);
            color: #d32f2f;
            border-left: 4px solid var(--warning);
        }

        .alert-success {
            background-color: rgba(76, 201, 240, 0.1);
            color: #2e7d32;
            border-left: 4px solid var(--success);
        }

        /* Responsive Design */
        @media (max-width: 900px) {
            .container {
                flex-direction: column;
                max-width: 500px;
            }

            .login-left {
                padding: 40px 30px;
            }

            .login-right {
                padding: 40px 30px;
            }
        }

        @media (max-width: 480px) {
            .form-options {
                flex-direction: column;
                align-items: flex-start;
                gap: 15px;
            }

            .welcome-text h2 {
                font-size: 26px;
            }

            .login-header h2 {
                font-size: 24px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Left Panel -->
        <div class="login-left">
            <div class="school-logo">
                <i class="fas fa-graduation-cap"></i>
                <h1>Academy Pro</h1>
            </div>
            
            <div class="welcome-text">
                <h2>Welcome to Student Portal</h2>
                <p>Access your courses, assignments, grades, and school resources in one secure place. Your academic journey simplified.</p>
            </div>
            
            <ul class="features">
                <li>
                    <i class="fas fa-book-open"></i>
                    <span>Access course materials and assignments</span>
                </li>
                <li>
                    <i class="fas fa-chart-line"></i>
                    <span>Track your academic progress</span>
                </li>
                <li>
                    <i class="fas fa-calendar-alt"></i>
                    <span>View your class schedule and events</span>
                </li>
                <li>
                    <i class="fas fa-comments"></i>
                    <span>Communicate with teachers and peers</span>
                </li>
            </ul>
        </div>

        <!-- Right Panel -->
        <div class="login-right">
            <div class="login-header">
                <h2>Student Login</h2>
                <p>Enter your credentials to access your account</p>
            </div>

            <!-- Alert Message (Initially hidden) -->
            <div class="alert alert-error" id="errorAlert">
                <i class="fas fa-exclamation-circle"></i> Invalid student ID or password. Please try again.
            </div>

            <div class="alert alert-success" id="successAlert">
                <i class="fas fa-check-circle"></i> Login successful! Redirecting to your dashboard...
            </div>

            <form id="loginForm">
                <div class="form-group">
                    <label for="studentId" class="form-label">Student ID or Email</label>
                    <div class="input-with-icon">
                        <i class="fas fa-user"></i>
                        <input type="text" id="studentId" class="form-control" placeholder="Enter your student ID or email" required>
                    </div>
                </div>

                <div class="form-group">
                    <label for="password" class="form-label">Password</label>
                    <div class="input-with-icon">
                        <i class="fas fa-lock"></i>
                        <input type="password" id="password" class="form-control" placeholder="Enter your password" required>
                        <i class="fas fa-eye password-toggle" id="togglePassword"></i>
                    </div>
                </div>

                <div class="form-options">
                    <div class="remember-me">
                        <input type="checkbox" id="remember">
                        <label for="remember">Remember me</label>
                    </div>
                    <a href="#" class="forgot-password">Forgot Password?</a>
                </div>

                <button type="submit" class="login-btn">
                    <i class="fas fa-sign-in-alt"></i> Login to Student Portal
                </button>
            </form>

            <div class="divider">
                <span>Or login with</span>
            </div>

            <div class="social-login">
                <div class="social-btn" title="Login with Google">
                    <i class="fab fa-google"></i>
                </div>
                <div class="social-btn" title="Login with Microsoft">
                    <i class="fab fa-microsoft"></i>
                </div>
                <div class="social-btn" title="Login with School ID">
                    <i class="fas fa-id-card"></i>
                </div>
            </div>

            <div class="signup-link">
                New to Academy Pro? <a href="#">Contact administration for account setup</a>
            </div>
        </div>
    </div>

    <script>
        // Toggle password visibility
        const togglePassword = document.getElementById('togglePassword');
        const passwordInput = document.getElementById('password');
        
        togglePassword.addEventListener('click', function() {
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);
            this.classList.toggle('fa-eye');
            this.classList.toggle('fa-eye-slash');
        });

        // Form submission with validation
        const loginForm = document.getElementById('loginForm');
        const errorAlert = document.getElementById('errorAlert');
        const successAlert = document.getElementById('successAlert');
        
        // Demo credentials for testing
        const demoCredentials = {
            studentId: "STU2024001",
            password: "student123"
        };
        
        loginForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const studentId = document.getElementById('studentId').value.trim();
            const password = document.getElementById('password').value.trim();
            const remember = document.getElementById('remember').checked;
            
            // Hide any previous alerts
            errorAlert.style.display = 'none';
            successAlert.style.display = 'none';
            
            // Simple validation
            if (!studentId || !password) {
                showError("Please enter both student ID and password.");
                return;
            }
            
            // For demo purposes - check against demo credentials
            if (studentId === demoCredentials.studentId && password === demoCredentials.password) {
                // Show success message
                successAlert.style.display = 'block';
                
                // If remember me is checked, store in localStorage (demo only)
                if (remember) {
                    localStorage.setItem('rememberedStudentId', studentId);
                } else {
                    localStorage.removeItem('rememberedStudentId');
                }
                
                // Simulate redirect to student dashboard
                setTimeout(() => {
                    window.location.href = "student-dashboard.html";
                }, 1500);
            } else {
                // Show error message
                showError("Invalid student ID or password. Please try again.");
                
                // Shake animation for wrong credentials
                loginForm.style.animation = 'shake 0.5s';
                setTimeout(() => {
                    loginForm.style.animation = '';
                }, 500);
            }
        });

        function showError(message) {
            errorAlert.innerHTML = `<i class="fas fa-exclamation-circle"></i> ${message}`;
            errorAlert.style.display = 'block';
        }

        // Check if there's a remembered student ID
        window.addEventListener('DOMContentLoaded', () => {
            const rememberedId = localStorage.getItem('rememberedStudentId');
            if (rememberedId) {
                document.getElementById('studentId').value = rememberedId;
                document.getElementById('remember').checked = true;
            }
            
            // Add shake animation for wrong credentials
            const style = document.createElement('style');
            style.textContent = `
                @keyframes shake {
                    0%, 100% { transform: translateX(0); }
                    10%, 30%, 50%, 70%, 90% { transform: translateX(-5px); }
                    20%, 40%, 60%, 80% { transform: translateX(5px); }
                }
            `;
            document.head.appendChild(style);
        });

        // Forgot password functionality
        const forgotPasswordLink = document.querySelector('.forgot-password');
        forgotPasswordLink.addEventListener('click', function(e) {
            e.preventDefault();
            const studentId = document.getElementById('studentId').value.trim();
            
            if (!studentId) {
                showError("Please enter your student ID first, then click 'Forgot Password'.");
                document.getElementById('studentId').focus();
                return;
            }
            
            // In a real application, this would trigger a password reset process
            showError(`Password reset link has been sent to the email associated with ID: ${studentId}. Please check your email.`);
            
            // Change to success style for this message
            errorAlert.classList.remove('alert-error');
            errorAlert.classList.add('alert-success');
            errorAlert.innerHTML = `<i class="fas fa-check-circle"></i> Password reset instructions have been sent to the email associated with your account.`;
            errorAlert.style.display = 'block';
            
            // Reset after 5 seconds
            setTimeout(() => {
                errorAlert.classList.remove('alert-success');
                errorAlert.classList.add('alert-error');
                errorAlert.style.display = 'none';
            }, 5000);
        });

        // Social login buttons functionality
        document.querySelectorAll('.social-btn').forEach(button => {
            button.addEventListener('click', function() {
                const platform = this.querySelector('i').className.split(' ')[1];
                let platformName = '';
                
                if (platform.includes('google')) platformName = 'Google';
                else if (platform.includes('microsoft')) platformName = 'Microsoft';
                else platformName = 'School ID';
                
                showError(`${platformName} login is currently unavailable. Please use your student credentials.`);
            });
        });
    </script>
</body>
</html>