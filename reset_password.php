<?php
/**
 * Reset Password - Professional Resume Builder
 * Verification and password update functionality (Dark Theme)
 */

require_once 'config/database.php';
require_once 'includes/functions.php';

// Set timezone to Asia/Kolkata (IST)
date_default_timezone_set('Asia/Kolkata');

$error = '';
$success = '';
$validToken = false;
$token = $_GET['token'] ?? ($_POST['token'] ?? '');

if (empty($token)) {
    $error = 'Invalid or missing reset token.';
} else {
    try {
        $db = Database::getInstance()->getConnection();
        
        // Verify token
        $stmt = $db->prepare("
            SELECT pr.user_id, pr.reset_id, u.email 
            FROM password_resets pr 
            JOIN users u ON pr.user_id = u.user_id 
            WHERE pr.reset_token = ? AND pr.token_expiry > NOW() AND pr.is_used = FALSE 
            LIMIT 1
        ");
        $stmt->execute([$token]);
        $resetData = $stmt->fetch();
        
        if ($resetData) {
            $validToken = true;
            
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                if (!isset($_POST['csrf_token']) || !verifyCSRFToken($_POST['csrf_token'])) {
                    $error = 'Invalid request. Please try again.';
                } else {
                    $password = $_POST['password'] ?? '';
                    $confirmPassword = $_POST['confirm_password'] ?? '';
                    
                    if (empty($password)) {
                        $error = 'Please enter a new password.';
                    } elseif (!validatePassword($password)) {
                        $error = 'Password must be at least 8 characters long.';
                    } elseif ($password !== $confirmPassword) {
                        $error = 'Passwords do not match.';
                    } else {
                        // Update password
                        $hashedPassword = hashPassword($password);
                        $updateStmt = $db->prepare("UPDATE users SET password = ? WHERE user_id = ?");
                        $updateStmt->execute([$hashedPassword, $resetData['user_id']]);
                        
                        // Mark token as used
                        $markUsedStmt = $db->prepare("UPDATE password_resets SET is_used = TRUE WHERE reset_id = ?");
                        $markUsedStmt->execute([$resetData['reset_id']]);
                        
                        $success = 'Password has been reset successfully. You can now login with your new password.';
                        $validToken = false; // Hide form on success
                    }
                }
            }
        } else {
            $error = 'This reset link is invalid or has expired.';
        }
    } catch (PDOException $e) {
        logError("Reset password error: " . $e->getMessage());
        $error = 'An error occurred. Please try again later.';
    }
}

$csrfToken = generateCSRFToken();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password - Resume Builder</title>
    <link rel="stylesheet" href="assets/css/dark-theme.css?v=1.5">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
</head>
<body class="auth-page">
    <div class="auth-container animate-fade-in">
        <a href="login.php" class="back-link">
            <i class="fas fa-arrow-left"></i> Back to Login
        </a>
        
        <div class="auth-card">
            <div class="auth-header">
                <h1 class="auth-title">Set New Password</h1>
                <p class="auth-subtitle">Enter your new password below</p>
            </div>
            
            <?php if ($error): ?>
                <div class="alert alert-error">
                    <i class="fas fa-exclamation-circle"></i> <?php echo htmlspecialchars($error); ?>
                </div>
                <?php if (!$validToken): ?>
                    <div style="text-align: center; margin-top: 1.5rem;">
                        <a href="forgot.php" class="btn btn-primary">
                            <i class="fas fa-redo"></i> Request New Link
                        </a>
                    </div>
                <?php endif; ?>
            <?php endif; ?>
            
            <?php if ($success): ?>
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i> <?php echo htmlspecialchars($success); ?>
                </div>
                <div style="text-align: center; margin-top: 1.5rem;">
                    <a href="login.php" class="btn btn-primary">
                        <i class="fas fa-sign-in-alt"></i> Go to Login
                    </a>
                </div>
            <?php endif; ?>
            
            <?php if ($validToken): ?>
                <form class="auth-form" action="reset_password.php" method="post">
                    <input type="hidden" name="csrf_token" value="<?php echo $csrfToken; ?>">
                    <input type="hidden" name="token" value="<?php echo htmlspecialchars($token); ?>">
                    
                    <div class="form-group">
                        <label class="form-label" for="password">New Password</label>
                        <div class="password-wrapper">
                            <input 
                                type="password" 
                                id="password" 
                                name="password" 
                                class="form-input"
                                required 
                                placeholder="Minimum 8 characters"
                            >
                            <button type="button" class="password-toggle" onclick="togglePassword('password', this)">
                                <i class="far fa-eye"></i>
                            </button>
                        </div>
                        <p style="color: var(--text-dim); font-size: 0.8rem; margin-top: 0.5rem;">
                            Password must be at least 8 characters long.
                        </p>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label" for="confirm_password">Confirm New Password</label>
                        <div class="password-wrapper">
                            <input 
                                type="password" 
                                id="confirm_password" 
                                name="confirm_password" 
                                class="form-input"
                                required 
                                placeholder="Repeat new password"
                            >
                            <button type="button" class="password-toggle" onclick="togglePassword('confirm_password', this)">
                                <i class="far fa-eye"></i>
                            </button>
                        </div>
                    </div>
                    
                    <button type="submit" class="auth-submit">
                        <i class="fas fa-lock"></i> Reset Password
                    </button>
                </form>
            <?php endif; ?>
        </div>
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
    </script>
    <!-- Chatbot -->
    <div class="chatbot-container">
        <button class="chatbot-toggle" id="chatbotToggle">
            <i class="fas fa-robot"></i>
        </button>
        <div class="chatbot-window" id="chatbotWindow">
            <div class="chatbot-header">
                <h3><i class="fas fa-robot"></i> Resume AI</h3>
                <button class="chatbot-close" id="chatbotClose"><i class="fas fa-times"></i></button>
            </div>
            <div class="chatbot-messages" id="chatbotMessages">
                <div class="message bot">Hello! I'm your Resume AI assistant. How can I help you today?</div>
            </div>
            <div class="chatbot-input-area">
                <input type="text" class="chatbot-input" id="chatbotInput" placeholder="Type a message...">
                <button class="chatbot-send" id="chatbotSend"><i class="fas fa-paper-plane"></i></button>
            </div>
        </div>
    </div>
    <script src="assets/js/resume-ai.js?v=1.5"></script>
</body>
</html>
