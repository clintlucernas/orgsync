-- ============================================================
-- ORGSYNC DATABASE STRUCTURE SYNCHRONIZATION SCRIPT
-- ============================================================
-- Run this script to ensure all required columns exist for the
-- integrated credential flow between Accreditation Portal and OrgSync+
-- 
-- NOTE: Both systems share the same 'orgsync' database
-- ============================================================

USE orgsync;

-- ============================================================
-- PART 1: USERS TABLE COLUMNS
-- ============================================================

-- Add must_change_password column to users table if not exists
SET @col_exists = (SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS 
                   WHERE TABLE_SCHEMA = 'orgsync' 
                   AND TABLE_NAME = 'users' 
                   AND COLUMN_NAME = 'must_change_password');
                   
SET @query = IF(@col_exists = 0, 
    'ALTER TABLE users ADD COLUMN must_change_password TINYINT(1) DEFAULT 0 AFTER user_password',
    'SELECT "must_change_password column already exists" AS status');
PREPARE stmt FROM @query;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- Add account_status column to users table if not exists
SET @col_exists = (SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS 
                   WHERE TABLE_SCHEMA = 'orgsync' 
                   AND TABLE_NAME = 'users' 
                   AND COLUMN_NAME = 'account_status');
                   
SET @query = IF(@col_exists = 0, 
    'ALTER TABLE users ADD COLUMN account_status ENUM("active", "inactive", "suspended") DEFAULT "active" AFTER user_role',
    'SELECT "account_status column already exists" AS status');
PREPARE stmt FROM @query;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- Add last_login_at column to users table if not exists
SET @col_exists = (SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS 
                   WHERE TABLE_SCHEMA = 'orgsync' 
                   AND TABLE_NAME = 'users' 
                   AND COLUMN_NAME = 'last_login_at');
                   
SET @query = IF(@col_exists = 0, 
    'ALTER TABLE users ADD COLUMN last_login_at TIMESTAMP NULL DEFAULT NULL',
    'SELECT "last_login_at column already exists" AS status');
PREPARE stmt FROM @query;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- Add organization column to users table if not exists (for organization name)
SET @col_exists = (SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS 
                   WHERE TABLE_SCHEMA = 'orgsync' 
                   AND TABLE_NAME = 'users' 
                   AND COLUMN_NAME = 'organization');
                   
SET @query = IF(@col_exists = 0, 
    'ALTER TABLE users ADD COLUMN organization VARCHAR(255) NULL DEFAULT NULL',
    'SELECT "organization column already exists" AS status');
PREPARE stmt FROM @query;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- ============================================================
-- PART 2: ACCOUNT_PORTAL_CREDENTIALS TABLE COLUMNS
-- ============================================================

-- Add password_changed column to account_portal_credentials if not exists
SET @col_exists = (SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS 
                   WHERE TABLE_SCHEMA = 'orgsync' 
                   AND TABLE_NAME = 'account_portal_credentials' 
                   AND COLUMN_NAME = 'password_changed');
                   
SET @query = IF(@col_exists = 0, 
    'ALTER TABLE account_portal_credentials ADD COLUMN password_changed TINYINT(1) DEFAULT 0 AFTER password',
    'SELECT "password_changed column already exists" AS status');
PREPARE stmt FROM @query;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- Add abbreviation column to account_portal_credentials if not exists
SET @col_exists = (SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS 
                   WHERE TABLE_SCHEMA = 'orgsync' 
                   AND TABLE_NAME = 'account_portal_credentials' 
                   AND COLUMN_NAME = 'abbreviation');
                   
SET @query = IF(@col_exists = 0, 
    'ALTER TABLE account_portal_credentials ADD COLUMN abbreviation VARCHAR(255) NULL AFTER organization_name',
    'SELECT "abbreviation column already exists" AS status');
PREPARE stmt FROM @query;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- Add temp_password column for renewal functionality if not exists
SET @col_exists = (SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS 
                   WHERE TABLE_SCHEMA = 'orgsync' 
                   AND TABLE_NAME = 'account_portal_credentials' 
                   AND COLUMN_NAME = 'temp_password');
                   
SET @query = IF(@col_exists = 0, 
    'ALTER TABLE account_portal_credentials ADD COLUMN temp_password VARCHAR(255) NULL DEFAULT NULL AFTER password_changed',
    'SELECT "temp_password column already exists" AS status');
PREPARE stmt FROM @query;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- Add temp_password_expires_at column if not exists
SET @col_exists = (SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS 
                   WHERE TABLE_SCHEMA = 'orgsync' 
                   AND TABLE_NAME = 'account_portal_credentials' 
                   AND COLUMN_NAME = 'temp_password_expires_at');
                   
SET @query = IF(@col_exists = 0, 
    'ALTER TABLE account_portal_credentials ADD COLUMN temp_password_expires_at TIMESTAMP NULL DEFAULT NULL AFTER temp_password',
    'SELECT "temp_password_expires_at column already exists" AS status');
PREPARE stmt FROM @query;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- Add cd_approved_at column if not exists (for tracking when CD approved)
SET @col_exists = (SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS 
                   WHERE TABLE_SCHEMA = 'orgsync' 
                   AND TABLE_NAME = 'account_portal_credentials' 
                   AND COLUMN_NAME = 'cd_approved_at');
                   
SET @query = IF(@col_exists = 0, 
    'ALTER TABLE account_portal_credentials ADD COLUMN cd_approved_at TIMESTAMP NULL DEFAULT NULL',
    'SELECT "cd_approved_at column already exists" AS status');
PREPARE stmt FROM @query;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- Add orgsync_synced_at column if not exists (for tracking sync with OrgSync+)
SET @col_exists = (SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS 
                   WHERE TABLE_SCHEMA = 'orgsync' 
                   AND TABLE_NAME = 'account_portal_credentials' 
                   AND COLUMN_NAME = 'orgsync_synced_at');
                   
SET @query = IF(@col_exists = 0, 
    'ALTER TABLE account_portal_credentials ADD COLUMN orgsync_synced_at TIMESTAMP NULL DEFAULT NULL',
    'SELECT "orgsync_synced_at column already exists" AS status');
PREPARE stmt FROM @query;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- ============================================================
-- PART 3: CREATE INDEX FOR BETTER PERFORMANCE
-- ============================================================

-- Create index on organization_email in account_portal_credentials if not exists
SET @index_exists = (SELECT COUNT(*) FROM INFORMATION_SCHEMA.STATISTICS 
                     WHERE TABLE_SCHEMA = 'orgsync' 
                     AND TABLE_NAME = 'account_portal_credentials' 
                     AND INDEX_NAME = 'idx_organization_email');
                     
SET @query = IF(@index_exists = 0, 
    'ALTER TABLE account_portal_credentials ADD INDEX idx_organization_email (organization_email)',
    'SELECT "idx_organization_email index already exists" AS status');
PREPARE stmt FROM @query;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- ============================================================
-- VERIFICATION QUERIES
-- ============================================================

-- Show users table structure
SELECT 'USERS TABLE STRUCTURE:' AS verification;
DESCRIBE users;

-- Show account_portal_credentials table structure  
SELECT 'ACCOUNT_PORTAL_CREDENTIALS TABLE STRUCTURE:' AS verification;
DESCRIBE account_portal_credentials;

-- ============================================================
-- DONE
-- ============================================================
SELECT 'Database structure synchronization complete!' AS status;
