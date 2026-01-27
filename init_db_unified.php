<?php
/**
 * Database Initialization Script
 * Wipes and Recreates the Unified Schema (Robust Version)
 */

$host = 'localhost';
$user = 'root';
$password = '';
$dbname = 'airesume';

// Enable error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h1>Database Initialization</h1>";

try {
    // 1. Try connecting directly to the database (Shared Hosting / Existing DB)
    try {
        $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $user, $password, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
        ]);
        echo "<span style='color:green'>✔ Connected to existing database '$dbname'</span><br>";
    } catch (PDOException $e) {
        // 2. Fallback: Connect to host only and create database (Localhost / New DB)
        $pdo = new PDO("mysql:host=$host;charset=utf8mb4", $user, $password, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
        ]);
        
        // Create database
        $pdo->exec("CREATE DATABASE IF NOT EXISTS `$dbname` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
        $pdo->exec("USE `$dbname`");
        echo "<span style='color:green'>✔ Database '$dbname' checked/created</span><br>";
    }
    
    // Check for Reset Mode
    if (isset($_GET['mode']) && $_GET['mode'] === 'reset') {
        echo "<h3 style='color:red'>⚠ RESET MODE: Dropping all tables...</h3>";
        $pdo->exec("SET FOREIGN_KEY_CHECKS = 0");
        $tables = ['certifications', 'resume_languages', 'projects', 'experiences', 'educations', 'skills', 'password_resets', 'resume_templates', 'resumes', 'users', 'user_sessions', 'activity_logs'];
        foreach ($tables as $table) {
            $pdo->exec("DROP TABLE IF EXISTS $table");
            echo "Dropped table $table<br>";
        }
        $pdo->exec("SET FOREIGN_KEY_CHECKS = 1");
    }

    // Define SQL statements in order
    // Note: We use engine=InnoDB explicitly.
    $sqls = [
        // 1. Users Table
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
            INDEX idx_google_id (google_id)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",

        // 2. Resumes Table
        "CREATE TABLE IF NOT EXISTS resumes (
            id INT AUTO_INCREMENT PRIMARY KEY,
            user_id INT NOT NULL,
            resume_title VARCHAR(255) DEFAULT 'My Resume',
            first_name VARCHAR(100) NOT NULL,
            last_name VARCHAR(100) NOT NULL,
            email VARCHAR(255) NOT NULL,
            phone VARCHAR(50) NOT NULL,
            address VARCHAR(255) NULL,
            linkedin VARCHAR(255) NULL,
            website VARCHAR(255) NULL,
            github_url VARCHAR(255) NULL,
            summary TEXT NULL,
            certifications TEXT NULL,
            languages TEXT NULL,
            projects TEXT NULL,
            personal_info JSON NULL,
            resume_status ENUM('draft', 'published', 'archived') DEFAULT 'draft',
            is_public BOOLEAN DEFAULT FALSE,
            pdf_path VARCHAR(500) NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE,
            INDEX idx_user_id (user_id)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",

        // 3. Experiences Table
        "CREATE TABLE IF NOT EXISTS experiences (
            id INT AUTO_INCREMENT PRIMARY KEY,
            resume_id INT NOT NULL,
            job_title VARCHAR(255) NULL,
            company VARCHAR(255) NULL,
            start_date DATE NULL,
            end_date DATE NULL,
            location VARCHAR(255) NULL,
            job_description TEXT NULL,
            FOREIGN KEY (resume_id) REFERENCES resumes(id) ON DELETE CASCADE,
            INDEX idx_resume_id (resume_id)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",

        // 4. Educations Table
        "CREATE TABLE IF NOT EXISTS educations (
            id INT AUTO_INCREMENT PRIMARY KEY,
            resume_id INT NOT NULL,
            degree VARCHAR(255) NULL,
            institution VARCHAR(255) NULL,
            start_year VARCHAR(20) NULL,
            graduation_year VARCHAR(20) NULL,
            gpa DECIMAL(3,2) NULL,
            location VARCHAR(255) NULL,
            description TEXT NULL,
            FOREIGN KEY (resume_id) REFERENCES resumes(id) ON DELETE CASCADE,
            INDEX idx_resume_id (resume_id)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",

        // 5. Skills Table
        "CREATE TABLE IF NOT EXISTS skills (
            id INT AUTO_INCREMENT PRIMARY KEY,
            resume_id INT NOT NULL,
            skill VARCHAR(255) NOT NULL,
            category VARCHAR(100) NULL DEFAULT 'Soft Skills',
            FOREIGN KEY (resume_id) REFERENCES resumes(id) ON DELETE CASCADE,
            INDEX idx_resume_id (resume_id)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",

        // 6. Certifications Table
        "CREATE TABLE IF NOT EXISTS certifications (
            id INT AUTO_INCREMENT PRIMARY KEY,
            resume_id INT NOT NULL,
            name VARCHAR(255) NOT NULL,
            issued_by VARCHAR(255) NULL,
            url VARCHAR(500) NULL,
            issue_date DATE NULL,
            description TEXT NULL,
            FOREIGN KEY (resume_id) REFERENCES resumes(id) ON DELETE CASCADE,
            INDEX idx_resume_id (resume_id)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",

        // 7. Resume Languages Table
        "CREATE TABLE IF NOT EXISTS resume_languages (
            id INT AUTO_INCREMENT PRIMARY KEY,
            resume_id INT NOT NULL,
            language VARCHAR(100) NOT NULL,
            proficiency ENUM('Native', 'Fluent', 'Advanced', 'Intermediate', 'Beginner') NULL,
            FOREIGN KEY (resume_id) REFERENCES resumes(id) ON DELETE CASCADE,
            INDEX idx_resume_id (resume_id)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",

        // 8. Projects Table
        "CREATE TABLE IF NOT EXISTS projects (
            id INT AUTO_INCREMENT PRIMARY KEY,
            resume_id INT NOT NULL,
            name VARCHAR(255) NOT NULL,
            hosted_url VARCHAR(500) NULL,
            description TEXT NULL,
            tech_stack VARCHAR(500) NULL,
            github_url VARCHAR(500) NULL,
            FOREIGN KEY (resume_id) REFERENCES resumes(id) ON DELETE CASCADE,
            INDEX idx_resume_id (resume_id)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",

        // 9. Resume Templates Table
        "CREATE TABLE IF NOT EXISTS resume_templates (
            template_id INT AUTO_INCREMENT PRIMARY KEY,
            template_name VARCHAR(255) NOT NULL,
            template_description TEXT NULL,
            template_category VARCHAR(100) NULL,
            is_active BOOLEAN DEFAULT TRUE,
            is_premium BOOLEAN DEFAULT FALSE,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",

        // 10. Password Resets Table
        "CREATE TABLE IF NOT EXISTS password_resets (
            reset_id INT AUTO_INCREMENT PRIMARY KEY,
            user_id INT NOT NULL,
            reset_token VARCHAR(255) NOT NULL UNIQUE,
            token_expiry TIMESTAMP NOT NULL,
            is_used BOOLEAN DEFAULT FALSE,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE,
            INDEX idx_reset_token (reset_token)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci"
    ];

    // Execute Table Creations
    echo "<h3>Creating Tables...</h3>";
    foreach ($sqls as $sql) {
        // Extract table name for logging
        preg_match('/CREATE TABLE IF NOT EXISTS (\w+)/', $sql, $matches);
        $tableName = $matches[1] ?? 'unknown';
        
        try {
            $pdo->exec($sql);
            echo "<span style='color:green'>✔ Table '$tableName' checked/created.</span><br>";
        } catch (PDOException $e) {
            echo "<span style='color:red'>✘ Error creating '$tableName': " . $e->getMessage() . "</span><br>";
        }
    }

    // --- MIGRATION LOGIC (Add missing columns to existing tables) ---
    echo "<h3>Running Migrations (Updating existing tables)...</h3>";
    $migrations = [
        'resumes' => [
            'github_url' => "ALTER TABLE resumes ADD COLUMN github_url VARCHAR(255) NULL AFTER website"
        ],
        'certifications' => [
            'issued_by' => "ALTER TABLE certifications ADD COLUMN issued_by VARCHAR(255) NULL AFTER name",
            'description' => "ALTER TABLE certifications ADD COLUMN description TEXT NULL AFTER issue_date"
        ],
        'educations' => [
            'start_year' => "ALTER TABLE educations MODIFY COLUMN start_year VARCHAR(20) NULL",
            'graduation_year' => "ALTER TABLE educations MODIFY COLUMN graduation_year VARCHAR(20) NULL"
        ],
        'skills' => [
            'category' => "ALTER TABLE skills ADD COLUMN category VARCHAR(100) NULL DEFAULT 'Soft Skills' AFTER skill"
        ]
    ];

    foreach ($migrations as $table => $columns) {
        foreach ($columns as $column => $sql) {
            try {
                // If it's a MODIFY command, run it directly to ensure type changes
                if (strpos($sql, 'MODIFY') !== false) {
                    $pdo->exec($sql);
                    echo "<span style='color:green'>✔ Updated column type for '$column' in '$table'.</span><br>";
                    continue;
                }

                // Check if column exists for ADD commands
                $check = $pdo->query("SHOW COLUMNS FROM `$table` LIKE '$column'");
                if ($check->rowCount() == 0) {
                    $pdo->exec($sql);
                    echo "<span style='color:green'>✔ Added column '$column' to '$table'.</span><br>";
                } else {
                    echo "<span>ℹ Column '$column' already exists in '$table'.</span><br>";
                }
            } catch (Exception $e) {
                echo "<span style='color:orange'>⚠ Migration error on '$table.$column': " . $e->getMessage() . "</span><br>";
            }
        }
    }

    // Insert Default Templates (Ignore if exist)
    echo "<h3>Inserting Defaults...</h3>";
    try {
        $count = $pdo->query("SELECT COUNT(*) FROM resume_templates")->fetchColumn();
        if ($count == 0) {
            $pdo->exec("INSERT INTO resume_templates (template_name, template_description, template_category, is_active) VALUES
                ('Modern Professional', 'Clean and modern template', 'Professional', TRUE),
                ('Creative Designer', 'Bold and creative template', 'Creative', TRUE),
                ('Technical Expert', 'Technical-focused template', 'Technical', TRUE),
                ('Executive Premium', 'Premium template for executives', 'Executive', TRUE),
                ('Simple Clean', 'Minimalist template', 'Basic', TRUE)");
            echo "<span style='color:green'>✔ Default templates inserted.</span><br>";
        } else {
            echo "<span>ℹ Templates already exist, skipping insert.</span><br>";
        }
    } catch (Exception $e) {
        echo "<span style='color:red'>✘ Template insert error: " . $e->getMessage() . "</span><br>";
    }

    // Create Scheduled Events (Optional)
    try {
        $pdo->exec("SET GLOBAL event_scheduler = ON");
        $pdo->exec("CREATE EVENT IF NOT EXISTS clean_tokens_daily
            ON SCHEDULE EVERY 1 DAY
            STARTS CURRENT_TIMESTAMP
            DO DELETE FROM password_resets WHERE token_expiry < NOW() OR is_used = TRUE");
        echo "<span style='color:green'>✔ Scheduled events set up.</span><br>";
    } catch (Exception $e) {
        echo "<span style='color:orange'>⚠ Could not set scheduled events (might require admin privileges): " . $e->getMessage() . "</span><br>";
    }

    echo "<h2>Done! Database is ready.</h2>";
    echo "<div style='margin-top: 20px;'>";
    echo "<a href='index.html' style='display:inline-block; padding:10px 20px; background:#4f46e5; color:white; text-decoration:none; border-radius:5px; margin-right:10px;'>Go to Home</a>";
    echo "<a href='init_db_unified.php?mode=reset' style='display:inline-block; padding:10px 20px; background:#ef4444; color:white; text-decoration:none; border-radius:5px;' onclick='return confirm(\"Are you sure? This will delete ALL data!\")'>⚠ Reset Database (Fix Errors)</a>";
    echo "</div>";
    
} catch (PDOException $e) {
    die("DB Connection Error: " . $e->getMessage());
}
?>
