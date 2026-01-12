<?php
/**
 * Reset Password - Professional Resume Builder
 * Verification and password update functionality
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
    <link rel="stylesheet" href="assets/css/auth-styles.css">
    <style>
        .password-requirements {
            font-size: 12px;
            color: #666;
            margin-top: 5px;
        }
    </style>
</head>
<body>
    <div class="auth-container">
        <div class="auth-form-wrapper">
            <form class="auth-form" action="reset_password.php" method="post">
                <h1>Set New Password</h1>
                
                <?php if ($error): ?>
                    <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
                    <?php if (!$validToken): ?>
                        <div style="text-align: center; margin-top: 20px;">
                            <a href="forgot.php" class="btn-link">Request new link</a>
                        </div>
                    <?php endif; ?>
                <?php endif; ?>
                
                <?php if ($success): ?>
                    <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
                    <div style="text-align: center; margin-top: 20px;">
                        <a href="login.php" class="submit-btn" style="text-decoration: none; display: inline-block;">Go to Login</a>
                    </div>
                <?php endif; ?>
                
                <?php if ($validToken): ?>
                    <p style="text-align: center; margin-bottom: 20px; color: #666; font-size: 14px;">
                        Please enter your new password below.
                    </p>
                    
                    <input type="hidden" name="csrf_token" value="<?php echo $csrfToken; ?>">
                    <input type="hidden" name="token" value="<?php echo htmlspecialchars($token); ?>">
                    
                    <div class="form-group">
                        <label for="password">New Password</label>
                        <input 
                            type="password" 
                            id="password" 
                            name="password" 
                            required 
                            placeholder="Minimum 8 characters"
                        >
                        <p class="password-requirements">Password must be at least 8 characters long.</p>
                    </div>
                    
                    <div class="form-group">
                        <label for="confirm_password">Confirm New Password</label>
                        <input 
                            type="password" 
                            id="confirm_password" 
                            name="confirm_password" 
                            required 
                            placeholder="Repeat new password"
                        >
                    </div>
                    
                    <button type="submit" class="submit-btn">Reset Password</button>
                    
                    <div class="form-links" style="justify-content: center; margin-top: 20px;">
                        <a href="login.php">Back to Login</a>
                    </div>
                <?php endif; ?>
            </form>
        </div>
    </div>
</body>
</html>
