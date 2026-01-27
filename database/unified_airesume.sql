-- ============================================
-- AI Resume Builder - Unified Database Schema
-- Database Name: airesume
-- Version: 3.0 (Unified & Normalized)
-- ============================================

-- Create Database
CREATE DATABASE IF NOT EXISTS airesume CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE airesume;

-- ============================================
-- Table: users
-- Stores user account information (compatible with Google OAuth)
-- ============================================
CREATE TABLE IF NOT EXISTS users (
    user_id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,  -- hashed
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
    
    INDEX idx_email (email),
    INDEX idx_google_id (google_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- Table: resumes
-- Stores main resume details (Normalized Structure)
-- ============================================
CREATE TABLE IF NOT EXISTS resumes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    resume_title VARCHAR(255) DEFAULT 'My Resume',
    
    -- Personal Information
    first_name VARCHAR(100) NOT NULL,
    last_name VARCHAR(100) NOT NULL,
    email VARCHAR(255) NOT NULL,
    phone VARCHAR(50) NOT NULL,
    address VARCHAR(255) NULL,
    linkedin VARCHAR(255) NULL,
    website VARCHAR(255) NULL,
    github_url VARCHAR(255) NULL,
    
    -- Sections (Text blobs for simple sections)
    summary TEXT NULL,
    certifications TEXT NULL,
    languages TEXT NULL,
    projects TEXT NULL,
    
    -- Legacy / Compatibility (Optional)
    personal_info JSON NULL, -- For backward compatibility if needed
    
    -- Metadata
    resume_status ENUM('draft', 'published', 'archived') DEFAULT 'draft',
    is_public BOOLEAN DEFAULT FALSE,
    pdf_path VARCHAR(500) NULL,
    
    -- Timestamps
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE,
    INDEX idx_user_id (user_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- Table: experiences
-- Stores work experience entries (One-to-Many)
-- ============================================
CREATE TABLE IF NOT EXISTS experiences (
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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- Table: educations
-- Stores education entries (One-to-Many)
-- ============================================
CREATE TABLE IF NOT EXISTS educations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    resume_id INT NOT NULL,
    degree VARCHAR(255) NULL,
    institution VARCHAR(255) NULL,
    start_year VARCHAR(20) NULL,
    graduation_year VARCHAR(20) NULL,
    gpa DECIMAL(3,2) NULL,
    location VARCHAR(255) NULL,
    
    FOREIGN KEY (resume_id) REFERENCES resumes(id) ON DELETE CASCADE,
    INDEX idx_resume_id (resume_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- Table: skills
-- Stores skills (One-to-Many)
-- ============================================
CREATE TABLE IF NOT EXISTS skills (
    id INT AUTO_INCREMENT PRIMARY KEY,
    resume_id INT NOT NULL,
    skill VARCHAR(255) NOT NULL,
    category VARCHAR(100) NULL DEFAULT 'Soft Skills',
    
    FOREIGN KEY (resume_id) REFERENCES resumes(id) ON DELETE CASCADE,
    INDEX idx_resume_id (resume_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- Table: certifications
-- Stores certification entries (One-to-Many)
-- ============================================
CREATE TABLE IF NOT EXISTS certifications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    resume_id INT NOT NULL,
    name VARCHAR(255) NOT NULL,
    issued_by VARCHAR(255) NULL,
    url VARCHAR(500) NULL,
    issue_date DATE NULL,
    description TEXT NULL,
    
    FOREIGN KEY (resume_id) REFERENCES resumes(id) ON DELETE CASCADE,
    INDEX idx_resume_id (resume_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- Table: languages
-- Stores language entries (One-to-Many)
-- ============================================
CREATE TABLE IF NOT EXISTS resume_languages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    resume_id INT NOT NULL,
    language VARCHAR(100) NOT NULL,
    proficiency ENUM('Native', 'Fluent', 'Advanced', 'Intermediate', 'Beginner') NULL,
    
    FOREIGN KEY (resume_id) REFERENCES resumes(id) ON DELETE CASCADE,
    INDEX idx_resume_id (resume_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- Table: projects
-- Stores project entries (One-to-Many)
-- ============================================
CREATE TABLE IF NOT EXISTS projects (
    id INT AUTO_INCREMENT PRIMARY KEY,
    resume_id INT NOT NULL,
    name VARCHAR(255) NOT NULL,
    hosted_url VARCHAR(500) NULL,
    description TEXT NULL,
    tech_stack VARCHAR(500) NULL,
    github_url VARCHAR(500) NULL,
    
    FOREIGN KEY (resume_id) REFERENCES resumes(id) ON DELETE CASCADE,
    INDEX idx_resume_id (resume_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- Table: resume_templates
-- Stores available templates (for potential future use)
-- ============================================
CREATE TABLE IF NOT EXISTS resume_templates (
    template_id INT AUTO_INCREMENT PRIMARY KEY,
    template_name VARCHAR(255) NOT NULL,
    template_description TEXT NULL,
    template_category VARCHAR(100) NULL,
    is_active BOOLEAN DEFAULT TRUE,
    is_premium BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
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
    INDEX idx_reset_token (reset_token)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- Default Data: Templates
-- ============================================
INSERT INTO resume_templates (template_name, template_description, template_category, is_active) VALUES
('Modern Professional', 'Clean and modern template', 'Professional', TRUE),
('Creative Designer', 'Bold and creative template', 'Creative', TRUE),
('Technical Expert', 'Technical-focused template', 'Technical', TRUE),
('Executive Premium', 'Premium template for executives', 'Executive', TRUE),
('Simple Clean', 'Minimalist template', 'Basic', TRUE);

-- ============================================
-- Cleanup Procedures & Events
-- ============================================
DELIMITER //

CREATE PROCEDURE IF NOT EXISTS clean_expired_tokens()
BEGIN
    DELETE FROM password_resets WHERE token_expiry < NOW() OR is_used = TRUE;
END //

DELIMITER ;

SET GLOBAL event_scheduler = ON;
CREATE EVENT IF NOT EXISTS clean_tokens_daily
ON SCHEDULE EVERY 1 DAY
STARTS CURRENT_TIMESTAMP
DO CALL clean_expired_tokens();

SELECT 'Unified Database Schema Created Successfully' as Status;
