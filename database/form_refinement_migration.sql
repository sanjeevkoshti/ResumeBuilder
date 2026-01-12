-- Form Refinement Migration
-- Update users table for full name support

-- Add full_name column
ALTER TABLE users 
ADD COLUMN IF NOT EXISTS full_name VARCHAR(255) NULL AFTER user_name;

-- For existing users, copy username to full_name if null
UPDATE users SET full_name = user_name WHERE full_name IS NULL;

-- Mobile is now optional (already exists, just documenting)
ALTER TABLE users 
MODIFY COLUMN mobile VARCHAR(15) NULL;

-- Display updated structure
DESCRIBE users;
