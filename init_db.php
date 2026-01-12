<?php
// Script to initialize the database (Robust Version)
require_once 'config/database.php';

try {
    echo "<h2>Initializing Database...</h2>";

    // 1. Connect to MySQL Server
    $host = 'localhost';
    $username = 'root';
    $password = '';
    
    $pdo = new PDO("mysql:host=$host", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "✅ Connected to MySQL Server<br>";

    // 2. Create Database
    $pdo->exec("CREATE DATABASE IF NOT EXISTS airesume CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    echo "✅ Database 'airesume' checked/created<br>";
    
    // 3. Select Database
    $pdo->exec("USE airesume");
    echo "✅ Database selected<br>";

    // 4. Define Table Queries (Explicitly)
    $queries = [
        "DROP TABLE IF EXISTS user_resume_stats", // Drop view if exists
        
        "CREATE TABLE IF NOT EXISTS users (
            user_id INT AUTO_INCREMENT PRIMARY KEY,
            full_name VARCHAR(255) NOT NULL,
            email VARCHAR(255) NOT NULL UNIQUE,
            password VARCHAR(255) NOT NULL,
            mobile VARCHAR(15) NULL,
            google_id VARCHAR(255) NULL UNIQUE,
            oauth_provider VARCHAR(50) NULL,
            profile_picture VARCHAR(500) NULL,
            email_verified BOOLEAN DEFAULT FALSE,
            is_active BOOLEAN DEFAULT TRUE,
            account_status ENUM('active', 'suspended', 'deleted') DEFAULT 'active',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            last_login TIMESTAMP NULL,
            INDEX idx_email (email),
            INDEX idx_google_id (google_id),
            INDEX idx_account_status (account_status),
            INDEX idx_created_at (created_at)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",

        "CREATE TABLE IF NOT EXISTS resumes (
            resume_id INT AUTO_INCREMENT PRIMARY KEY,
            user_id INT NOT NULL,
            resume_title VARCHAR(255) NOT NULL,
            template_id INT NULL,
            personal_info JSON NULL,
            education JSON NULL,
            experience JSON NULL,
            skills JSON NULL,
            projects JSON NULL,
            certifications JSON NULL,
            languages JSON NULL,
            resume_status ENUM('draft', 'published', 'archived') DEFAULT 'draft',
            is_public BOOLEAN DEFAULT FALSE,
            pdf_path VARCHAR(500) NULL,
            latex_code TEXT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE,
            INDEX idx_user_id (user_id),
            INDEX idx_resume_status (resume_status)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",

        "CREATE TABLE IF NOT EXISTS resume_templates (
            template_id INT AUTO_INCREMENT PRIMARY KEY,
            template_name VARCHAR(255) NOT NULL,
            template_description TEXT NULL,
            template_category VARCHAR(100) NULL,
            latex_template TEXT NULL,
            preview_image VARCHAR(500) NULL,
            is_active BOOLEAN DEFAULT TRUE,
            is_premium BOOLEAN DEFAULT FALSE,
            usage_count INT DEFAULT 0,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            INDEX idx_template_category (template_category),
            INDEX idx_is_active (is_active)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",

        "CREATE TABLE IF NOT EXISTS password_resets (
            reset_id INT AUTO_INCREMENT PRIMARY KEY,
            user_id INT NOT NULL,
            reset_token VARCHAR(255) NOT NULL UNIQUE,
            token_expiry TIMESTAMP NOT NULL,
            is_used BOOLEAN DEFAULT FALSE,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE,
            INDEX idx_reset_token (reset_token)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",

        "CREATE TABLE IF NOT EXISTS user_sessions (
            session_id INT AUTO_INCREMENT PRIMARY KEY,
            user_id INT NOT NULL,
            session_token VARCHAR(255) NOT NULL UNIQUE,
            ip_address VARCHAR(45) NULL,
            user_agent TEXT NULL,
            expires_at TIMESTAMP NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE,
            INDEX idx_session_token (session_token),
            INDEX idx_user_id (user_id)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",

        "CREATE TABLE IF NOT EXISTS activity_logs (
            log_id INT AUTO_INCREMENT PRIMARY KEY,
            user_id INT NULL,
            activity_type VARCHAR(100) NOT NULL,
            activity_description TEXT NULL,
            ip_address VARCHAR(45) NULL,
            user_agent TEXT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE SET NULL,
            INDEX idx_user_id (user_id),
            INDEX idx_activity_type (activity_type)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci"
    ];

    // 5. Execute Queries
    foreach ($queries as $index => $sql) {
        $pdo->exec($sql);
        echo "✅ Table query " . ($index + 1) . " executed<br>";
    }
    
    // 6. Insert Default Templates (Safe Insert)
    $pdo->exec("INSERT IGNORE INTO resume_templates (template_id, template_name, template_category) VALUES
        (1, 'Modern Professional', 'Professional'),
        (2, 'Creative Designer', 'Creative'),
        (3, 'Technical Expert', 'Technical'),
        (4, 'Executive Premium', 'Executive'),
        (5, 'Academic Scholar', 'Academic')
    ");
    echo "✅ Default templates inserted<br>";

    echo "<h3>🎉 Database Initialization Complete!</h3>";
    echo "<p>Please <a href='signup.php'>Try Signing Up Again</a>.</p>";
    
} catch (PDOException $e) {
    echo "<h3 style='color:red'>Error: " . $e->getMessage() . "</h3>";
    echo "<pre>" . $e->getTraceAsString() . "</pre>";
}
?>
