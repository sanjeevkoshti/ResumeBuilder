<?php
/**
 * Forgot Password - Professional Resume Builder
 * Password reset functionality
 */

require_once 'config/database.php';
require_once 'includes/functions.php';

// Set timezone to Asia/Kolkata (IST)
date_default_timezone_set('Asia/Kolkata');

$error = '';
$success = '';
$step = 'request'; // request, verify, reset

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_POST['csrf_token']) || !verifyCSRFToken($_POST['csrf_token'])) {
        $error = 'Invalid request. Please try again.';
    } else {
        if (isset($_POST['email'])) {
            // Step 1: Request password reset
            $email = sanitizeInput($_POST['email']);
            
            if (!validateEmail($email)) {
                $error = 'Please enter a valid email address.';
            } else {
                try {
                    $db = Database::getInstance()->getConnection();
                    $stmt = $db->prepare("SELECT user_id, full_name FROM users WHERE email = ? LIMIT 1");
                    $stmt->execute([$email]);
                    $user = $stmt->fetch();
                    
                    if ($user) {
                        // Generate a secure random token
                        $token = bin2hex(random_bytes(32));
                        // Insert the new token with a 1-hour expiry (handled by DB to avoid timezone issues)
                        $insertStmt = $db->prepare("INSERT INTO password_resets (user_id, reset_token, token_expiry) VALUES (?, ?, DATE_ADD(NOW(), INTERVAL 1 HOUR))");
                        $insertStmt->execute([$user['user_id'], $token]);
                        
                        // Send the email
                        $protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http";
                        $host = $_SERVER['HTTP_HOST'];
                        $path = dirname($_SERVER['PHP_SELF']);
                        $resetLink = "$protocol://$host$path/reset_password.php?token=$token";
                        
                        $subject = "Password Reset Request - AI Resume Builder";
                        $message = "
                            <div style='font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto; padding: 20px; border: 1px solid #e0e0e0; border-radius: 10px;'>
                                <h2 style='color: #2563eb; text-align: center;'>Reset Your Password</h2>
                                <p>Hello " . htmlspecialchars($user['full_name']) . ",</p>
                                <p>We received a request to reset your password for your AI Resume Builder account. Click the button below to set a new password:</p>
                                <div style='text-align: center; margin: 30px 0;'>
                                    <a href='$resetLink' style='background-color: #2563eb; color: white; padding: 12px 24px; text-decoration: none; border-radius: 5px; font-weight: bold;'>Reset Password</a>
                                </div>
                                <p>Or copy and paste this link into your browser:</p>
                                <p style='word-break: break-all; color: #666; font-size: 14px;'>$resetLink</p>
                                <p>This link will expire in 1 hour.</p>
                                <p>If you didn't request this change, you can safely ignore this email.</p>
                                <hr style='border: 0; border-top: 1px solid #eee; margin: 20px 0;'>
                                <p style='font-size: 12px; color: #999; text-align: center;'>AI Resume Builder &copy; " . date('Y') . "</p>
                            </div>
                        ";
                        
                        if (sendEmail($email, $subject, $message)) {
                            $success = "A password reset link has been sent to your email. Please check your inbox.";
                        } else {
                            $error = "Failed to send email. Please check your SMTP configuration in 'config/mail.php' or contact support.";
                            logError("Email failed to send to $email via PHPMailer.");
                        }
                    } else {
                        // Don't reveal if email exists or not (security best practice)
                        $success = "If an account exists with this email, you will receive password reset instructions.";
                    }
                } catch (PDOException $e) {
                    logError("Forgot password error: " . $e->getMessage());
                    $error = 'An error occurred. Please try again later.';
                }
            }
        }
    }
}

$csrfToken = generateCSRFToken();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password - Resume Builder</title>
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
                <h1 class="auth-title">Reset Password</h1>
                <p class="auth-subtitle">Enter your email and we'll send you instructions</p>
            </div>
            
            <?php if ($error): ?>
                <div class="alert alert-error">
                    <i class="fas fa-exclamation-circle"></i> <?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>
            
            <?php if ($success): ?>
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i> <?php echo htmlspecialchars($success); ?>
                </div>
            <?php endif; ?>
            
            <form class="auth-form" action="forgot.php" method="post">
                <input type="hidden" name="csrf_token" value="<?php echo $csrfToken; ?>">
                
                <div class="form-group">
                    <label class="form-label" for="email">Email Address</label>
                    <input 
                        type="email" 
                        id="email" 
                        name="email" 
                        class="form-input"
                        required 
                        autocomplete="email"
                        placeholder="Enter your registered email"
                        value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>"
                    >
                </div>
                
                <button type="submit" class="auth-submit">
                    <i class="fas fa-paper-plane"></i> Send Instructions
                </button>
                
                <div class="auth-links" style="justify-content: center;">
                    <a href="login.php">Remembered? Sign in</a>
                </div>
            </form>
        </div>
    </div>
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