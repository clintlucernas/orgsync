# OrgSync+ Student Organization Management System

<p align="center">
  <strong>Version 3.0.1</strong>
</p>

A comprehensive student organization management system built with Laravel, featuring organization registration, event management, letter approval routing, digital signatures, and multi-role dashboards.

## Table of Contents

- [About the Project](#about-the-project)
- [System Architecture](#system-architecture)
- [Features](#features)
- [Installation](#installation)
- [Configuration](#configuration)
- [User Roles](#user-roles)
- [Approval Workflows](#approval-workflows)
- [Event Management](#event-management)
- [Letter Approval Routing](#letter-approval-routing)
- [Signature System](#signature-system)
- [Email System](#email-system)
- [API Endpoints](#api-endpoints)
- [Troubleshooting](#troubleshooting)
- [License](#license)

---

## About the Project

OrgSync+ is a comprehensive student organization management platform designed for educational institutions. It streamlines the process of organization registration, event management, document approval, and multi-stakeholder coordination.

### Key Capabilities
- Multi-role user management (Students, Advisers, SAS Admin, College Dean, Campus Director, IT Admin)
- Organization registration and accreditation workflows
- Event management with document signing
- Digital signature system with PIN verification
- Email notifications at every workflow step
- Data export and reporting

---

## System Architecture

### Visual Architecture

```
[Frontend (Blade/JS)] <-> [Laravel Backend] <-> [MySQL Database]
                              |
                              v
                    [Python Signature Service]
                              |
                              v
                        [PDF Output]
```

### Letter Approval Flow
```
[Student] -> [Application] -> [Adviser] -> [College Dean] -> [SAS Admin] -> [CD] -> [Complete]
```

### Event Approval Flow
```
[Organization] -> [Event Request] -> [Adviser Sign] -> [SAS Sign] -> [CD Sign] -> [Approved]
```

### Core Components
- `LetterRoutingService` - Core routing logic
- `SignatureController` - Signature handling
- `EventSignatoryService` - Event-specific signing
- `AdminController` - User and organization management

### Database Tables
- `organizations` - Core organization data
- `organization_details` - Extended organization information
- `applications` - Application/accreditation request data
- `users` - User account information
- `letter_approvals` - Letter approval tracking
- `signatures` - Digital signatures
- `approval_history` - Audit trail

---

## Features

### Organization Management
- **Departmental Organizations**: Affiliated with specific college, requires college dean approval
- **Unified Organizations**: Campus-wide scope, SAS Admin approval only
- College affiliation with visual badges
- Duplicate prevention with database triggers

### User Management
- Automatic account creation for advisers
- Bulk account creation via CSV upload
- Password reset requests and management
- Role-based access control

### Event Management
- **Inside Events**: On-campus events
- **Outside Events**: Off-campus events (requires Campus Director approval)
- SDG alignment selection
- Document management with signatory workflow

### Data Export
- CSV export for organizations
- PDF reports for applications
- Excel export for user data
- Date range and status filtering

### Dashboard Analytics
- Total organizations count
- Active vs inactive breakdown
- Pending approvals count
- Recent activity feed

---

## Installation

### Requirements
- PHP 8.1+
- MySQL 8.0+
- Composer
- Node.js 16+
- Python 3.8+ (for signature service)

### Steps

1. Clone the repository
```bash
git clone <repository-url>
cd orgsync-laravel
```

2. Install PHP dependencies
```bash
composer install
```

3. Install Node dependencies
```bash
npm install
```

4. Copy environment file
```bash
cp .env.example .env
```

5. Generate application key
```bash
php artisan key:generate
```

6. Configure database in `.env`
```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=orgsync
DB_USERNAME=root
DB_PASSWORD=
```

7. Run migrations
```bash
php artisan migrate
```

8. Build assets
```bash
npm run build
```

9. Start the server
```bash
php artisan serve
```

---

## Configuration

### Email Configuration (SMTP)
```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=your_email@gmail.com
MAIL_PASSWORD=app_password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=noreply@orgsync.edu
MAIL_FROM_NAME="OrgSync+"
```

### SMS Configuration (Optional)
```env
SMS_PROVIDER=semaphore
SEMAPHORE_API_KEY=your_key
SEMAPHORE_SENDER_NAME=OrgSync
```

### Queue Configuration
```env
QUEUE_CONNECTION=database
```

Start the queue worker:
```bash
php artisan queue:work
```

---

## User Roles

| Role | Description | Access Level |
|------|-------------|--------------|
| Student | Organization members | Limited - organization dashboard |
| Adviser | Organization advisers | Review applications, sign documents |
| SAS Admin | Student Affairs Staff | Manage organizations, approve applications |
| College Dean | College administrators | Approve departmental organizations |
| Campus Director | Campus head | Final approval for outside events |
| IT Admin | System administrator | Full system access |

---

## Approval Workflows

### Organization Application Workflow

#### Departmental Organizations
1. Student submits application
2. Adviser reviews and approves
3. College Dean approves
4. SAS Admin final approval
5. Campus Director (if applicable)

#### Unified Organizations
1. Student submits application
2. Adviser reviews and approves
3. SAS Admin approval
4. Campus Director (if applicable)

### Student Organization Experience Flow

1. **Application Submission**: Student fills form and uploads documents
2. **Adviser Review**: Adviser receives notification and reviews
3. **SAS Admin Review**: SAS Admin verifies and approves
4. **Campus Director** (if applicable): Final approval and signing
5. **Dashboard Access**: Organization approved, full functionality available

---

## Event Management

### Event Types
- **Inside Events**: On-campus activities
- **Outside Events**: Off-campus activities (additional approval required)

### Event Approval Flow

#### Inside Events
1. Organization Adviser signs
2. SAS Admin signs
3. Complete

#### Outside Events
1. Organization Adviser signs
2. SAS Admin signs
3. Campus Director signs
4. Complete

### Event Status Progression
- `pending` - Initial state
- `adviser_signed` - Adviser has signed
- `sas_signed` - SAS Admin has signed
- `completed` - All signatures complete
- `rejected` - Rejected by any signatory

### SDG Alignment
Events can be tagged with applicable UN Sustainable Development Goals for reporting.

---

## Letter Approval Routing

### Four Routing Scenarios

#### Scenario 1: Departmental Org, Inside Event
1. Organization Adviser
2. College Dean
3. SAS Admin
4. Complete

#### Scenario 2: Departmental Org, Outside Event
1. Organization Adviser
2. College Dean
3. SAS Admin
4. Campus Director
5. Complete

#### Scenario 3: Unified Org, Inside Event
1. Organization Adviser
2. SAS Admin
3. Complete

#### Scenario 4: Unified Org, Outside Event
1. Organization Adviser
2. SAS Admin
3. Campus Director
4. Complete

---

## Signature System

### PIN-Based Approval

#### Generation
- 6-digit numeric PIN
- Generated when adviser account is created
- Can be reset by admin or adviser

#### Usage
1. Adviser views pending document
2. Clicks "Approve" or "Sign"
3. PIN entry modal appears
4. Adviser enters 6-digit PIN
5. System verifies PIN
6. Signature is applied to document
7. Confirmation message shown

### Security Features
- PIN is hashed in database
- Limited attempts (3)
- Lockout after failed attempts
- Reset requires admin intervention

### PDF Signature Embedding
- Two-pass rendering ensures signatures appear above watermarks
- Proper layer ordering for professional appearance
- Canvas validation for signature capture

---

## Email System

### Email Templates
- Account creation notification
- New application alert
- Approval confirmation
- Rejection notification
- Password reset
- Event status updates

### Email Optimization
Gmail clipping prevention:
- Compressed images
- Simplified CSS (gradients to solid colors)
- Reduced HTML nesting
- Email size reduced by 60%

---

## API Endpoints

### Organization Endpoints
- `GET /api/organizations` - List organizations
- `GET /api/organizations/{id}` - Get organization details
- `POST /api/organizations/{id}/status` - Update status

### User Management
- `GET /api/users` - List users
- `GET /api/users/{id}` - Get user details
- `PUT /api/users/{id}` - Update user
- `POST /api/users/{id}/reset-password` - Reset password

### Bulk Operations
- `POST /api/users/bulk-activate` - Bulk activate users
- `POST /api/users/bulk-deactivate` - Bulk deactivate users
- `POST /api/users/bulk-reset-passwords` - Bulk reset passwords

---

## Troubleshooting

### Common Issues

#### Login Issues
**Problem**: Users unable to log in after account creation
**Solution**: Ensure password is hashed correctly and account status is 'active'
```php
$user->password = Hash::make($plainPassword);
$user->account_status = 'active';
```

#### Email Not Sending
**Problem**: Email credentials not being sent to new users
**Solution**: 
1. Start queue worker: `php artisan queue:work`
2. Verify SMTP configuration in `.env`

#### Network Errors
**Problem**: AJAX requests failing
**Solution**:
- Check CORS configuration in `config/cors.php`
- Increase timeout settings
- Add retry logic for failed requests

#### Duplicate Organizations
**Problem**: Duplicate organization records being created
**Solution**: Database trigger with existence check prevents duplicates

#### Signature Not Visible
**Problem**: Signatures appearing under watermarks
**Solution**: Two-pass PDF rendering ensures proper layering

#### User Icon Not Working
**Problem**: User icon button not responding
**Solution**:
1. Check browser console for JavaScript errors
2. Verify `dashboard_ui.js` is loading
3. Clear browser cache (Ctrl+F5)
4. Check CSS pointer-events and z-index

#### SystemLog 500 Errors
**Problem**: Errors during SystemLog operations
**Solution**: Added try-catch wrappers and null handling for nullable fields

### Browser Compatibility
- ✅ Chrome 120+
- ✅ Firefox 120+
- ✅ Edge 120+
- ✅ Safari 17+

---

## Accreditation Portal Integration

### Overview
OrgSync+ integrates with the Accreditation Portal for organization data sharing.

### Integration Points
1. **Organization Data Sync**: OrgSync+ creates records, Portal reads for verification
2. **User Account Sharing**: Single sign-on through shared user table
3. **Approval Workflow**: Initial approval in OrgSync+, verification in Portal

### Security
- API authentication via tokens
- CORS configuration for cross-origin requests
- Database credentials shared via environment variables

---

## OTP Verification System

### Features
- 6-digit numeric code
- 10-minute expiration
- Single use only
- SMS delivery with email fallback
- 3 attempt limit with lockout

### Usage
```php
$otp = OtpService::generate($user);
OtpService::send($user->phone, $otp);
$verified = OtpService::verify($user, $inputOtp);
```

---

## ID System

### Organization ID Formats
- Organization ID: `ORGS0001`
- Organization Details ID: `ORGSDET0001`

---

## College Dean Invitation System

### Features
- QR code generation with unique invitation
- Secure token-based URLs (one-time use)
- 7-day expiration
- Pre-filled registration with department assignment

---

## Visual Guide

### Organization Type Badges
- **Departmental Organization**: Blue background (#667eea)
- **Unified Organization**: Light blue background (#e3f2fd)

### Status Badges
- **Pending**: Amber (#ffc107)
- **Under Review**: Blue (#2196F3)
- **Approved**: Green (#28a745)
- **Rejected**: Red (#dc3545)

---

## License

This project is built on the Laravel framework which is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
