# Database Structure Synchronization Guide

## Overview
This document explains the database structure needed for the integrated credential flow between **Accreditation Portal** and **OrgSync+ System**.

**Important**: Both systems share the SAME `orgsync` database. The `accreditation` connection in OrgSync+ points to the same database for accessing `account_portal_credentials` table.

## Credential Flow

### New Organizations
1. Organization creates account in **Accreditation Portal** with email + password
2. Same credentials used throughout the application process
3. After **Campus Director (CD) approval**, same credentials work in **OrgSync+**

### Renewing Organizations
1. Organization enters email in "Renew Organization" modal
2. System sends temporary password via email
3. Organization uses temp password to login to OrgSync+
4. Must change password upon first login

---

## Database Configuration

### OrgSync+ Database Connection (config/database.php)

The following connections are configured in OrgSync+:

```php
// Primary connection to accreditation portal database
// Points to the same orgsync database since both systems share it
'accreditation_portal' => [
    'driver' => 'mysql',
    'host' => env('ACCREDITATION_DB_HOST', '127.0.0.1'),
    'port' => env('ACCREDITATION_DB_PORT', '3306'),
    'database' => env('ACCREDITATION_DB_DATABASE', 'orgsync'), // Same database
    'username' => env('ACCREDITATION_DB_USERNAME', 'root'),
    'password' => env('ACCREDITATION_DB_PASSWORD', ''),
    // ...
],

// Alias (same connection)
'accreditation' => [
    // Same configuration as accreditation_portal
],
```

### .env Configuration

Add these to your OrgSync+ `.env` file:

```env
# Accreditation Portal Database Connection
# Both systems use the same orgsync database
ACCREDITATION_DB_HOST=127.0.0.1
ACCREDITATION_DB_PORT=3306
ACCREDITATION_DB_DATABASE=orgsync
ACCREDITATION_DB_USERNAME=root
ACCREDITATION_DB_PASSWORD=
```

---

## Database Tables

### Shared Database (`orgsync`)

Both OrgSync+ and Accreditation Portal use the same database with the following key tables:

#### `users` Table Required Columns

| Column | Type | Default | Description |
|--------|------|---------|-------------|
| user_id | VARCHAR(255) | - | Primary key |
| orgs_id | VARCHAR(255) | NULL | Links to organizations table |
| personnel_id | VARCHAR(255) | NULL | Links to personnel |
| complete_name | VARCHAR(255) | - | Full name |
| username | VARCHAR(255) | - | Login username |
| user_email | VARCHAR(255) | - | Email address |
| user_password | VARCHAR(255) | - | Hashed password |
| must_change_password | TINYINT(1) | 0 | Force password change flag |
| user_role | VARCHAR(255) | - | Role (organization, admin, etc.) |
| account_status | ENUM | 'active' | active, inactive, suspended |
| last_login_at | TIMESTAMP | NULL | Last login timestamp |
| organization | VARCHAR(255) | NULL | Organization name |

#### `account_portal_credentials` Table Required Columns

| Column | Type | Default | Description |
|--------|------|---------|-------------|
| id | BIGINT | auto | Primary key |
| organization_name | VARCHAR(255) | - | Organization name |
| abbreviation | VARCHAR(255) | NULL | Organization abbreviation |
| organization_email | VARCHAR(255) | - | Email address |
| username | VARCHAR(255) | UNIQUE | Login username |
| password | VARCHAR(255) | - | Hashed password |
| password_changed | TINYINT(1) | 0 | Has user changed password |
| temp_password | VARCHAR(255) | NULL | Temporary password for renewal |
| temp_password_expires_at | TIMESTAMP | NULL | Temp password expiry |
| cd_approved_at | TIMESTAMP | NULL | When CD approved |
| orgsync_synced_at | TIMESTAMP | NULL | When synced to OrgSync+ |
| created_at | TIMESTAMP | - | Created timestamp |
| updated_at | TIMESTAMP | - | Updated timestamp |

---

## Running Migrations / Scripts

### Option 1: Run PHP Scripts (Recommended)

**OrgSync+ (verify columns exist):**
```bash
cd "c:\xampp\htdocs\orgsync-laravel (ver.3.0.1)"
php add_users_columns.php
```

**Accreditation Portal (add new columns):**
```bash
cd "c:\xampp\htdocs\accreditation-portal-laravel"
php add_columns.php
```

### Option 2: Run SQL Script Directly

Import the SQL script via phpMyAdmin or MySQL CLI:

```bash
mysql -u root -p < "c:\xampp\htdocs\orgsync-laravel (ver.3.0.1)\database\sql\sync_database_structure.sql"
```

Or run in phpMyAdmin:
- Open phpMyAdmin
- Click on "Import"
- Select `sync_database_structure.sql`
- Click "Go"

---

## Verification

After running scripts, verify the structure:

```sql
-- Check users table
USE orgsync;
DESCRIBE users;

-- Check account_portal_credentials table
DESCRIBE account_portal_credentials;
```

Expected columns should include all columns listed in the tables above.

---

## Troubleshooting

### Error: "Database connection [accreditation] not configured"
- Ensure `config/database.php` has both `accreditation_portal` AND `accreditation` connections
- Run `php artisan config:clear` after updating configuration

### Error: "Unknown database 'accreditation_portal'"
- Update `.env` to use `ACCREDITATION_DB_DATABASE=orgsync` (both systems share same database)
- Run `php artisan config:clear`

### Error: "Column 'must_change_password' not found"
- Run: `php add_users_columns.php` in OrgSync+ directory

### Error: "Column 'temp_password' not found"
- Run: `php add_columns.php` in Accreditation Portal directory

---

## Files Modified

### OrgSync+ System
- `config/database.php` - Added `accreditation` connection alias
- `.env` - Updated `ACCREDITATION_DB_DATABASE=orgsync`
- `app/Services/OrganizationAccountService.php` - Sync timestamps on credential sync
- `app/Http/Controllers/AuthController.php` - Check accreditation portal for org login
- `database/sql/sync_database_structure.sql` - SQL script for manual setup
- `add_users_columns.php` - Script to add/verify user columns

### Accreditation Portal
- `app/Models/AccountPortalCredential.php` - Added new fields to fillable
- `app/Http/Controllers/AccreditationController.php` - Save temp password to database
- `database/migrations/2026_01_15_000001_add_renewal_sync_columns_to_account_portal_credentials.php` - New columns migration
- `add_columns.php` - Script to add new columns
