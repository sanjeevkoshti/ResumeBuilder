<?php
/**
 * Google OAuth Callback Handler
 * Handles Google Sign-In authentication
 */

require_once 'config/database.php';
require_once 'includes/functions.php';

header('Content-Type: application/json');

// Get JSON input
$input = json_decode(file_get_contents('php://input'), true);

if (!isset($input['credential']) || !isset($input['csrf_token'])) {
    echo json_encode(['success' => false, 'message' => 'Invalid request']);
    exit;
}

// Verify CSRF token
if (!verifyCSRFToken($input['csrf_token'])) {
    echo json_encode(['success' => false, 'message' => 'Invalid CSRF token']);
    exit;
}

try {
    // Decode the JWT token from Google
    $credential = $input['credential'];
    
    // Split the JWT token
    $parts = explode('.', $credential);
    if (count($parts) !== 3) {
        throw new Exception('Invalid JWT format');
    }
    
    // Decode the payload (second part)
    $payload = json_decode(base64_decode(str_replace(['-', '_'], ['+', '/'], $parts[1])), true);
    
    if (!$payload) {
        throw new Exception('Failed to decode JWT payload');
    }
    
    // Extract user information
    $google_id = $payload['sub'] ?? null;
    $email = $payload['email'] ?? null;
    $name = $payload['name'] ?? null;
    $picture = $payload['picture'] ?? null;
    $email_verified = $payload['email_verified'] ?? false;
    
    if (!$google_id || !$email) {
        throw new Exception('Missing required user information');
    }
    
    $db = Database::getInstance()->getConnection();
    
    // Check if user exists with this Google ID
    $stmt = $db->prepare("SELECT user_id, full_name, email FROM users WHERE google_id = ? LIMIT 1");
    $stmt->execute([$google_id]);
    $user = $stmt->fetch();
    
    if ($user) {
        // User exists, log them in
        $_SESSION['user_id'] = $user['user_id'];
        $_SESSION['full_name'] = $user['full_name'];
        $_SESSION['email'] = $user['email'];
        
        // Update last login
        $updateStmt = $db->prepare("UPDATE users SET last_login = NOW() WHERE user_id = ?");
        $updateStmt->execute([$user['user_id']]);
        
        echo json_encode(['success' => true, 'message' => 'Login successful']);
    } else {
        // Check if email already exists (user signed up with email/password)
        $emailStmt = $db->prepare("SELECT user_id FROM users WHERE email = ? LIMIT 1");
        $emailStmt->execute([$email]);
        $existingUser = $emailStmt->fetch();
        
        if ($existingUser) {
            // Link Google account to existing user
            $linkStmt = $db->prepare("UPDATE users SET google_id = ?, oauth_provider = 'google', profile_picture = ?, email_verified = ? WHERE user_id = ?");
            $linkStmt->execute([$google_id, $picture, $email_verified, $existingUser['user_id']]);
            
            // Get updated user data
            $userStmt = $db->prepare("SELECT user_id, full_name, email FROM users WHERE user_id = ? LIMIT 1");
            $userStmt->execute([$existingUser['user_id']]);
            $user = $userStmt->fetch();
            
            $_SESSION['user_id'] = $user['user_id'];
            $_SESSION['full_name'] = $user['full_name'];
            $_SESSION['email'] = $user['email'];
            
            echo json_encode(['success' => true, 'message' => 'Account linked successfully']);
        } else {
            // Create new user account
            $randomPassword = bin2hex(random_bytes(16)); // Generate random password
            $hashedPassword = hashPassword($randomPassword);
            
            $insertStmt = $db->prepare(
                "INSERT INTO users (full_name, email, password, google_id, oauth_provider, profile_picture, email_verified, created_at) 
                 VALUES (?, ?, ?, ?, 'google', ?, ?, NOW())"
            );
            
            $insertStmt->execute([$name, $email, $hashedPassword, $google_id, $picture, $email_verified]);
            $newUserId = $db->lastInsertId();
            
            $_SESSION['user_id'] = $newUserId;
            $_SESSION['full_name'] = $name;
            $_SESSION['email'] = $email;
            
            echo json_encode(['success' => true, 'message' => 'Account created successfully']);
        }
    }
    
} catch (Exception $e) {
    logError("OAuth error: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'Authentication failed: ' . $e->getMessage()]);
}
?>
