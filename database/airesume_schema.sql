-- ============================================
-- AI Resume Builder - Complete Database Schema
-- Database Name: airesume
-- Version: 2.0 Professional
-- ============================================

-- Create database
CREATE DATABASE IF NOT EXISTS airesume CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE airesume;

-- ============================================
-- Table: users
-- Stores user account information
-- ============================================
CREATE TABLE IF NOT EXISTS users (
    user_id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    mobile VARCHAR(15) NULL,
    
    -- OAuth fields
    google_id VARCHAR(255) NULL UNIQUE,
    oauth_provider VARCHAR(50) NULL,
    profile_picture VARCHAR(500) NULL,
    email_verified BOOLEAN DEFAULT FALSE,
    
    -- Account status
    is_active BOOLEAN DEFAULT TRUE,
    account_status ENUM('active', 'suspended', 'deleted') DEFAULT 'active',
    
    -- Timestamps
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    last_login TIMESTAMP NULL,
    
    -- Indexes
    INDEX idx_email (email),
    INDEX idx_google_id (google_id),
    INDEX idx_account_status (account_status),
    INDEX idx_created_at (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- Table: resumes
-- Stores user resumes
-- ============================================
CREATE TABLE IF NOT EXISTS resumes (
    resume_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    
    -- Resume details
    resume_title VARCHAR(255) NOT NULL,
    template_id INT NULL,
    
    -- Personal information
    personal_info JSON NULL,
    
    -- Resume sections (stored as JSON for flexibility)
    education JSON NULL,
    experience JSON NULL,
    skills JSON NULL,
    projects JSON NULL,
    certifications JSON NULL,
    languages JSON NULL,
    
    -- Resume metadata
    resume_status ENUM('draft', 'published', 'archived') DEFAULT 'draft',
    is_public BOOLEAN DEFAULT FALSE,
    
    -- File storage
    pdf_path VARCHAR(500) NULL,
    latex_code TEXT NULL,
    
    -- Timestamps
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    -- Foreign keys
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE,
    
    -- Indexes
    INDEX idx_user_id (user_id),
    INDEX idx_resume_status (resume_status),
    INDEX idx_created_at (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- Table: resume_templates
-- Stores resume templates
-- ============================================
CREATE TABLE IF NOT EXISTS resume_templates (
    template_id INT AUTO_INCREMENT PRIMARY KEY,
    template_name VARCHAR(255) NOT NULL,
    template_description TEXT NULL,
    template_category VARCHAR(100) NULL,
    
    -- Template files
    latex_template TEXT NULL,
    preview_image VARCHAR(500) NULL,
    
    -- Template metadata
    is_active BOOLEAN DEFAULT TRUE,
    is_premium BOOLEAN DEFAULT FALSE,
    usage_count INT DEFAULT 0,
    
    -- Timestamps
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    -- Indexes
    INDEX idx_template_category (template_category),
    INDEX idx_is_active (is_active)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- Table: password_resets
-- Stores password reset tokens
-- ============================================
CREATE TABLE IF NOT EXISTS password_resets (
    reset_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    reset_token VARCHAR(255) NOT NULL UNIQUE,
    token_expiry TIMESTAMP NOT NULL,
    is_used BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE,
    INDEX idx_reset_token (reset_token),
    INDEX idx_token_expiry (token_expiry)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- Table: user_sessions
-- Stores active user sessions
-- ============================================
CREATE TABLE IF NOT EXISTS user_sessions (
    session_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    session_token VARCHAR(255) NOT NULL UNIQUE,
    ip_address VARCHAR(45) NULL,
    user_agent TEXT NULL,
    expires_at TIMESTAMP NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE,
    INDEX idx_session_token (session_token),
    INDEX idx_user_id (user_id),
    INDEX idx_expires_at (expires_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- Table: activity_logs
-- Stores user activity for security and analytics
-- ============================================
CREATE TABLE IF NOT EXISTS activity_logs (
    log_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NULL,
    activity_type VARCHAR(100) NOT NULL,
    activity_description TEXT NULL,
    ip_address VARCHAR(45) NULL,
    user_agent TEXT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE SET NULL,
    INDEX idx_user_id (user_id),
    INDEX idx_activity_type (activity_type),
    INDEX idx_created_at (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- Insert Default Data
-- ============================================

-- Insert default resume templates
INSERT INTO resume_templates (template_name, template_description, template_category, is_active, is_premium) VALUES
('Modern Professional', 'Clean and modern template suitable for all industries', 'Professional', TRUE, FALSE),
('Creative Designer', 'Bold and creative template for designers and artists', 'Creative', TRUE, FALSE),
('Technical Expert', 'Technical-focused template for developers and engineers', 'Technical', TRUE, FALSE),
('Executive Premium', 'Premium template for senior executives', 'Executive', TRUE, TRUE),
('Academic Scholar', 'Academic-focused template for researchers and professors', 'Academic', TRUE, FALSE);

-- ============================================
-- Views for easier data access
-- ============================================

-- View: User resume count
CREATE OR REPLACE VIEW user_resume_stats AS
SELECT 
    u.user_id,
    u.full_name,
    u.email,
    COUNT(r.resume_id) as total_resumes,
    SUM(CASE WHEN r.resume_status = 'published' THEN 1 ELSE 0 END) as published_resumes,
    SUM(CASE WHEN r.resume_status = 'draft' THEN 1 ELSE 0 END) as draft_resumes,
    MAX(r.updated_at) as last_resume_update
FROM users u
LEFT JOIN resumes r ON u.user_id = r.user_id
GROUP BY u.user_id, u.full_name, u.email;

-- ============================================
-- Stored Procedures
-- ============================================

DELIMITER //

-- Procedure: Clean expired password reset tokens
CREATE PROCEDURE clean_expired_tokens()
BEGIN
    DELETE FROM password_resets 
    WHERE token_expiry < NOW() OR is_used = TRUE;
END //

-- Procedure: Clean expired sessions
CREATE PROCEDURE clean_expired_sessions()
BEGIN
    DELETE FROM user_sessions 
    WHERE expires_at < NOW();
END //

DELIMITER ;

-- ============================================
-- Events for automatic cleanup
-- ============================================

SET GLOBAL event_scheduler = ON;

-- Event: Clean expired tokens daily
CREATE EVENT IF NOT EXISTS clean_tokens_daily
ON SCHEDULE EVERY 1 DAY
STARTS CURRENT_TIMESTAMP
DO CALL clean_expired_tokens();

-- Event: Clean expired sessions hourly
CREATE EVENT IF NOT EXISTS clean_sessions_hourly
ON SCHEDULE EVERY 1 HOUR
STARTS CURRENT_TIMESTAMP
DO CALL clean_expired_sessions();

-- ============================================
-- Database Information
-- ============================================

SELECT 'Database airesume created successfully!' as Status;
SELECT COUNT(*) as 'Total Tables' FROM information_schema.tables WHERE table_schema = 'airesume';
SELECT table_name as 'Tables' FROM information_schema.tables WHERE table_schema = 'airesume' ORDER BY table_name;
