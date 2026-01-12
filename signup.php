<?php
/**
 * Signup Page - Professional Resume Builder
 * Secure user registration with full name and confirm password
 */

require_once 'config/database.php';
require_once 'includes/functions.php';

// Initialize variables
$error = '';
$success = '';

// Check if already logged in
if (isLoggedIn()) {
    redirect('home.php');
}

// Process signup form
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Verify CSRF token
    if (!isset($_POST['csrf_token']) || !verifyCSRFToken($_POST['csrf_token'])) {
        $error = 'Invalid request. Please try again.';
    } else {
        $fullName = sanitizeInput($_POST['full_name'] ?? '');
        $email = sanitizeInput($_POST['email'] ?? '');
        $password = $_POST['pass'] ?? '';
        $confirmPassword = $_POST['confirm_pass'] ?? '';
        
        // Validation
        if (empty($fullName) || empty($email) || empty($password) || empty($confirmPassword)) {
            $error = 'All fields are required.';
        } elseif (!validateEmail($email)) {
            $error = 'Please enter a valid email address.';
        } elseif (!validatePassword($password)) {
            $error = 'Password must be at least 8 characters long.';
        } elseif ($password !== $confirmPassword) {
            $error = 'Passwords do not match.';
        } else {
            try {
                $db = Database::getInstance()->getConnection();
                
                // Check if email already exists
                $emailCheckStmt = $db->prepare("SELECT user_id FROM users WHERE email = ? LIMIT 1");
                $emailCheckStmt->execute([$email]);
                
                if ($emailCheckStmt->fetch()) {
                    $error = 'Email already registered. Please use another email or login.';
                } else {
                    // Hash password
                    $hashedPassword = hashPassword($password);
                    
                    // Insert new user
                    $insertStmt = $db->prepare(
                        "INSERT INTO users (full_name, email, password, created_at) 
                         VALUES (?, ?, ?, NOW())"
                    );
                    
                    if ($insertStmt->execute([$fullName, $email, $hashedPassword])) {
                        $success = 'Registration successful! Redirecting to login...';
                        header("refresh:2;url=login.php");
                    } else {
                        $error = 'Registration failed. Please try again.';
                    }
                }
            } catch (PDOException $e) {
                logError("Signup error: " . $e->getMessage());
                $error = 'An error occurred. Please try again later.';
            }
        }
    }
}

// Generate CSRF token
$csrfToken = generateCSRFToken();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Signup - Resume Builder</title>
    <link rel="stylesheet" href="assets/css/auth-styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <script src="https://accounts.google.com/gsi/client" async defer></script>
</head>
<body>
    <button class="back-button" onclick="window.location.href='index.html'">Back</button>
    
    <div class="auth-container">
        <form class="auth-form" action="signup.php" method="post">
            <h1>Create Account</h1>
            
            <?php if ($error): ?>
                <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>
            
            <?php if ($success): ?>
                <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
            <?php endif; ?>
            
            <input type="hidden" name="csrf_token" value="<?php echo $csrfToken; ?>">
            
            <div class="form-group">
                <label for="full_name">Full Name</label>
                <input 
                    type="text" 
                    id="full_name" 
                    name="full_name" 
                    required 
                    autocomplete="name"
                    placeholder="Enter your full name"
                    value="<?php echo isset($_POST['full_name']) ? htmlspecialchars($_POST['full_name']) : ''; ?>"
                >
            </div>
            
            <div class="form-group">
                <label for="email">Email Address</label>
                <input 
                    type="email" 
                    id="email" 
                    name="email" 
                    required 
                    autocomplete="email"
                    placeholder="Enter your email"
                    value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>"
                >
            </div>
            
            <div class="form-group">
                <label for="pass">Password</label>
                <div class="password-wrapper">
                    <input 
                        type="password" 
                        id="pass" 
                        name="pass" 
                        required 
                        autocomplete="new-password"
                        placeholder="Minimum 8 characters"
                    >
                    <button type="button" class="password-toggle" onclick="togglePassword('pass', this)">
                        <i class="far fa-eye"></i>
                    </button>
                </div>
            </div>
            
            <div class="form-group">
                <label for="confirm_pass">Confirm Password</label>
                <div class="password-wrapper">
                    <input 
                        type="password" 
                        id="confirm_pass" 
                        name="confirm_pass" 
                        required 
                        autocomplete="new-password"
                        placeholder="Re-enter your password"
                    >
                    <button type="button" class="password-toggle" onclick="togglePassword('confirm_pass', this)">
                        <i class="far fa-eye"></i>
                    </button>
                </div>
            </div>
            
            <button type="submit" class="submit-btn">Create Account</button>
            
            <div class="form-links" style="justify-content: center; margin-top: 15px;">
                <a href="login.php">Already have an account? Login</a>
            </div>
            
            <div class="divider">
                <span>OR</span>
            </div>
            
            <div id="g_id_onload"
                 data-client_id="826063012846-1hbt212tdasf7jhcucipkhjnogu5b4pa.apps.googleusercontent.com"
                 data-callback="handleGoogleSignup"
                 data-auto_prompt="false">
            </div>
            
            <button type="button" class="google-btn" onclick="googleSignup()">
                <svg width="18" height="18" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 48 48">
                    <path fill="#EA4335" d="M24 9.5c3.54 0 6.71 1.22 9.21 3.6l6.85-6.85C35.9 2.38 30.47 0 24 0 14.62 0 6.51 5.38 2.56 13.22l7.98 6.19C12.43 13.72 17.74 9.5 24 9.5z"/>
                    <path fill="#4285F4" d="M46.98 24.55c0-1.57-.15-3.09-.38-4.55H24v9.02h12.94c-.58 2.96-2.26 5.48-4.78 7.18l7.73 6c4.51-4.18 7.09-10.36 7.09-17.65z"/>
                    <path fill="#FBBC05" d="M10.53 28.59c-.48-1.45-.76-2.99-.76-4.59s.27-3.14.76-4.59l-7.98-6.19C.92 16.46 0 20.12 0 24c0 3.88.92 7.54 2.56 10.78l7.97-6.19z"/>
                    <path fill="#34A853" d="M24 48c6.48 0 11.93-2.13 15.89-5.81l-7.73-6c-2.15 1.45-4.92 2.3-8.16 2.3-6.26 0-11.57-4.22-13.47-9.91l-7.98 6.19C6.51 42.62 14.62 48 24 48z"/>
                    <path fill="none" d="M0 0h48v48H0z"/>
                </svg>
                Sign up with Google
            </button>
        </form>
    </div>
    
    <script>
        function togglePassword(inputId, button) {
            const input = document.getElementById(inputId);
            const icon = button.querySelector('i');
            
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        }
        
        function handleGoogleSignup(response) {
            fetch('oauth_callback.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    credential: response.credential,
                    csrf_token: '<?php echo $csrfToken; ?>'
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    window.location.href = 'home.php';
                } else {
                    alert(data.message || 'Signup failed. Please try again.');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('An error occurred. Please try again.');
            });
        }
        
        function googleSignup() {
            google.accounts.id.prompt();
        }
    </script>
</body>
</html>