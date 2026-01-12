-- OAuth Support Migration
-- Add columns for Google OAuth and email-based login

-- Add OAuth support columns
ALTER TABLE users 
ADD COLUMN IF NOT EXISTS google_id VARCHAR(255) NULL UNIQUE,
ADD COLUMN IF NOT EXISTS oauth_provider VARCHAR(50) NULL,
ADD COLUMN IF NOT EXISTS profile_picture VARCHAR(500) NULL,
ADD COLUMN IF NOT EXISTS email_verified BOOLEAN DEFAULT FALSE;

-- Add index for google_id for faster lookups
ALTER TABLE users 
ADD INDEX IF NOT EXISTS idx_google_id (google_id);

-- Display updated structure
DESCRIBE users;
