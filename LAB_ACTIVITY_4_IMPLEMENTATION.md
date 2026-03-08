# PageTurner Bookstore - Lab Activity 4: Enterprise Authentication & Security

## Implementation Summary

This document summarizes the comprehensive enterprise-grade authentication and security system implemented for the PageTurner Bookstore as part of Laboratory Activity 4.

---

## 1. Email Verification System

### Features Implemented:
- **Automatic enforcement** on registration - all new users must verify their email
- **Email verification notices** - unverified users see a dedicated verification page
- **Resend verification email** - users can request a new verification link
- **Access restrictions** - unverified users CANNOT:
  - Place orders
  - Write reviews
  - Access verified-only routes

### Files Created/Modified:
- `app/Http/Controllers/Auth/EmailVerificationController.php` - handles email verification flow
- `app/Http/Controllers/Auth/RegisteredUserController.php` - redirects to verification after signup
- `app/Http/Middleware/VerifyEmailMiddleware.php` - middleware to enforce email verification
- `app/Listeners/SendEmailVerificationNotification.php` - sends verification email on registration
- `resources/views/auth/verify-email.blade.php` - verification notice view
- `app/Models/User.php` - added methods: `hasVerifiedEmail()`, `markEmailAsVerified()`, `sendEmailVerificationNotification()`

### Database Columns Used:
- `users.email_verified_at` (timestamp) - null if unverified, set to now() when verified

---

## 2. Two-Factor Authentication (2FA)

### Features Implemented:
- **Email OTP-based 2FA** - 6-digit codes sent to user's email
- **Backup recovery codes** - 8 codes (48 bits) stored securely for emergency access
- **Session-based verification** - verified in current session via `two_factor_verified` session key
- **2FA setup flow** with confirmation
- **Optional enablement** - users can enable/disable 2FA anytime

### Services:
- `app/Services/TwoFactorService.php` - manages 2FA operations:
  - `generateSecret()` - creates 2FA secret and backup codes
  - `generateEmailOtp()` - creates 6-digit OTP
  - `generateBackupCodes()` - creates 8 recovery codes
  - `storeOtp()` - stores OTP in cache (10 min expiry)
  - `verifyOtp()` - validates OTP from cache
  - `sendOtpEmail()` - sends OTP via email notification
  - `useBackupCode()` - validates and removes backup code
  - `getRemainingBackupCodesCount()` - counts unused backup codes
  - `disable()` - turns off 2FA and deletes secret

### Controllers:
- `app/Http/Controllers/Auth/TwoFactorController.php`:
  - `setup()` - shows 2FA setup page
  - `enable()` - initiates 2FA setup (sends OTP)
  - `confirm()` - shows confirmation page
  - `confirmSetup()` - confirms setup with OTP
  - `verify()` - verifies OTP during login
  - `verifyBackupCode()` - allows backup code use during login
  - `disable()` - disables 2FA (requires password)
  - `resendOtp()` - resends OTP code

### Views:
- `resources/views/auth/two-factor/setup.blade.php` - 2FA setup page
- `resources/views/auth/two-factor/confirm.blade.php` - confirmation after enabling
- `resources/views/auth/two-factor/verify.blade.php` - verification during login
- `resources/views/auth/two-factor/manage.blade.php` - management interface

### Database Tables:
- `two_factor_secrets` table - stores secret, backup codes, confirmation status
  - `user_id`, `secret`, `backup_codes` (JSON), `confirmed_at`

### Cache Usage:
- `otp_{user_id}` - stores OTP for 10 minutes with expiry

### Middleware:
- `app/Http/Middleware/TwoFactorChallenge.php` - enforces 2FA verification

---

## 3. Login Tracking & Security Logging

### Features:
- **Login attempt logging** - tracks all login successes/failures with IP and user agent
- **Last login tracking** - stores `last_login_at` in users table
- **Login history** - users can see recent login attempts
- **Security monitoring** - admins can review login patterns

### Files:
- `app/Models/LoginLog.php` - model for login_logs table
- `database/migrations/2024_01_01_000011_create_login_logs_table.php`
- `app/Models/User.php` methods:
  - `logLogin(ipAddress, userAgent, status)` - creates login log entry
  - `getRecentLogins(limit)` - retrieves recent logins

### Database Table:
- `login_logs`:
  - `user_id`, `ip_address`, `user_agent`, `login_at`, `logout_at`, `status`

---

## 4. Audit Logging & Compliance

### Features:
- **Automatic audit trail** - all POST, PUT, PATCH, DELETE requests logged
- **Change tracking** - records what changed in each operation
- **User attribution** - links changes to authenticated user
- **IP tracking** - logs user's IP address for requests
- **Description context** - human-readable descriptions of actions

### Files:
- `app/Models/AuditLog.php` - model for audit logs
- `app/Http/Middleware/AuditLogMiddleware.php` - middleware to capture changes
- `database/migrations/2024_01_01_000012_create_audit_logs_table.php`

### Database Table:
- `audit_logs`:
  - `user_id`, `action` (POST/PUT/PATCH/DELETE), `model_type`, `model_id`, `changes` (JSON), `ip_address`, `description`

---

## 5. Role-Based Access Control & Policies

### Authorization System:
- **Admin Role** - full system access (users with `role = 'admin'`)
- **Customer Role** - limited access (default role for new users)

### Policies Implemented:

#### BookPolicy
- View: Anyone can view books
- Create/Update/Delete: Admin only

#### OrderPolicy
- View: Users can view own orders, admins can view all
- Create: Email-verified users only
- Update/Delete: Admin only
- Cancel: Owner can cancel pending/processing orders, admins can cancel any

#### ReviewPolicy
- View: Anyone can view reviews
- Create: Email-verified users only
- Update/Delete: Author or admin only

### Middleware:
- `app/Http/Middleware/AdminRoleMiddleware.php` - restricts routes to admins only

---

## 6. Notifications System

### Email Notifications Created:

#### EmailVerificationNotification
- Sent on registration
- Contains verification link valid for 60 minutes
- Customized template with brand styling

#### PasswordResetNotification
- Sent when user requests password reset
- Contains password reset link
- Includes expiration time

#### OrderPlacedNotification
- Sent when order is created
- Shows order number, total, item count
- Links to order details

#### OrderStatusChangedNotification
- Sent when admin updates order status
- Includes contextual message based on status
- Possible statuses: pending → processing → shipped → delivered/cancelled

#### ReviewSubmittedNotification
- Sent to customer confirming review submission
- Sent to admin for moderation
- Includes rating and snippet of review text

#### TwoFactorOtpNotification
- Sent with 6-digit OTP
- Valid for 10 minutes
- Reminder that code expires

### Files:
- All in `app/Notifications/` directory
- Implement `ShouldQueue` for async processing (Laravel will queue them automatically)

---

## 7. Dashboards

### Admin Dashboard
**Route:** `/admin`

**Features:**
- Statistics cards (users, books, categories, orders, reviews, revenue)
- Order status breakdown
- Top selling books
- Recent orders with status
- Recent customer reviews
- Order management actions
- Quick links to management sections

**Files:**
- `app/Http/Controllers/AdminDashboardController.php`
- `resources/views/admin/dashboard.blade.php`
- Admin management pages in `resources/views/admin/`

### User Dashboard
**Route:** `/dashboard`

**Features:**
- Order summary and history
- Total spent and books purchased
- Recent reviews
- Account status indicators (email verified, 2FA enabled)
- Last login timestamp
- Links to order and review history

**Files:**
- `app/Http/Controllers/UserDashboardController.php`
- `resources/views/dashboard.blade.php`

### Admin Management Pages:
- Users management (`/admin/users`) - view all users, roles, verification status
- Books management (`/admin/books`) - CRUD operations
- Categories management (`/admin/categories`) - CRUD operations
- Orders management (`/admin/orders`) - view, update status
- Reviews management (`/admin/reviews`) - view, delete

---

## 8. Enhanced Authentication Flow

### Registration Flow:
1. User fills registration form (name, email, password)
2. User created with `role = 'customer'`
3. `Registered` event fired
4. Listener sends email verification notification
5. User redirected to verification notice page
6. User clicks link in email to verify
7. Email marked as verified
8. User can now place orders and write reviews

### Login Flow:
1. User enters credentials
2. System authenticates credentials
3. Login is logged to `login_logs` table
4. If 2FA enabled:
   - OTP generated and sent via email
   - User redirected to 2FA verification page
   - User enters code
   - Session marked as `two_factor_verified`
5. Session regenerated for security
6. User redirected to intended page

### Password Reset Flow:
1. User clicks "Forgot Password"
2. User enters email
3. Laravel generates reset token (valid 60 minutes)
4. Reset email sent with reset link
5. User clicks link in email
6. User enters new password
7. Password updated and reset token invalidated

---

## 9. Database Migrations

Four new migrations created:

### Migration 9: Add 2FA to Users Table
```sql
ALTER TABLE users ADD COLUMN (
    email_verified_at TIMESTAMP NULL,
    phone VARCHAR(20) NULL,
    two_factor_enabled BOOLEAN DEFAULT FALSE,
    last_login_at TIMESTAMP NULL
);
```

### Migration 10: Create Two Factor Secrets Table
```sql
CREATE TABLE two_factor_secrets (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    user_id BIGINT NOT NULL,
    secret VARCHAR(255) NOT NULL,
    backup_codes JSON,
    confirmed_at TIMESTAMP NULL,
    created_at TIMESTAMP,
    updated_at TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);
```

### Migration 11: Create Login Logs Table
```sql
CREATE TABLE login_logs (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    user_id BIGINT NOT NULL,
    ip_address VARCHAR(45),
    user_agent TEXT,
    login_at TIMESTAMP,
    logout_at TIMESTAMP NULL,
    status VARCHAR(20) DEFAULT 'success'
);
```

### Migration 12: Create Audit Logs Table
```sql
CREATE TABLE audit_logs (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    user_id BIGINT,
    action VARCHAR(10),
    model_type VARCHAR(100),
    model_id BIGINT,
    changes JSON,
    ip_address VARCHAR(45),
    description TEXT,
    created_at TIMESTAMP,
    updated_at TIMESTAMP
);
```

---

## 10. Routes Configuration

### New Route Groups:

#### Email Verification Routes
- `GET /email/verify` - verification notice
- `POST /email/verification-notification` - resend email
- `GET /email/verify/{id}/{hash}` - verify link (signed)

#### Two-Factor Routes
- `GET /two-factor/setup` - setup page
- `POST /two-factor/enable` - initiate setup
- `GET /two-factor/confirm` - confirmation page
- `POST /two-factor/confirm` - confirm setup
- `GET /two-factor/verify` - verification during login
- `POST /two-factor/verify` - submit OTP
- `POST /two-factor/backup-code` - submit backup code
- `POST /two-factor/resend` - resend OTP
- `DELETE /two-factor` - disable 2FA

#### Admin Routes (prefix: `/admin`, middleware: `auth|verified|admin`)
- `GET /` - dashboard
- `GET /users` - user management
- `GET /books` - book management with CRUD
- `GET /categories` - category management with CRUD
- `GET /orders` - order management
- `PATCH /orders/{order}/status` - update order status
- `GET /reviews` - review management
- `DELETE /reviews/{review}` - delete review

#### Protected Routes (middleware: `auth|verified`)
- `GET /dashboard` - user dashboard
- `GET /dashboard/settings` - account settings
- `GET /dashboard/orders` - order history
- `GET /dashboard/reviews` - review history
- Order creation and management
- Review creation and management

---

## 11. Middleware Stack

Updated in `bootstrap/app.php`:

```php
$middleware->alias([
    'admin' => AdminRoleMiddleware::class,      // Check admin role
    'verified' => VerifyEmailMiddleware::class, // Check email verification
    'two-factor' => TwoFactorChallenge::class,  // Check 2FA completion
    'audit' => AuditLogMiddleware::class,       // Log changes
]);

// Applied to all web requests for automatic audit logging
$middleware->append(AuditLogMiddleware::class);
```

### Middleware Details:

**VerifyEmailMiddleware**
- Checks if user email is verified
- Redirects unverified users to verification notice
- Allows access to verification routes

**TwoFactorChallenge**
- Checks if 2FA is enabled
- Enforces OTP verification in session
- Redirects to 2FA verification page if needed

**AdminRoleMiddleware**
- Checks if user has admin role
- Returns 403 Forbidden if not admin

**AuditLogMiddleware**
- Captures all state-changing requests
- Records user, action, model, changes, IP address
- Creates entry in audit_logs table

---

## 12. Models & Database Relationships

### User Model Updates:
```php
// New Relationships
public function loginLogs() // One-to-many with LoginLog
public function twoFactorSecret() // One-to-one with TwoFactorSecret

// Email Verification Methods
public function hasVerifiedEmail(): bool
public function markEmailAsVerified(): bool
public function sendEmailVerificationNotification()

// Password Reset
public function sendPasswordResetNotification($token)

// 2FA Methods
public function enableTwoFactor(): void
public function disableTwoFactor(): void
public function isTwoFactorEnabled(): bool

// Role Methods
public function isAdmin(): bool
public function isCustomer(): bool

// Login Tracking
public function logLogin(string $ipAddress, string $userAgent, string $status = 'success'): void
public function getRecentLogins($limit = 10)
```

### New Models:
- `TwoFactorSecret` - stores user's 2FA secret and backup codes
- `LoginLog` - tracks login attempts
- `AuditLog` - tracks all changes for compliance

---

## 13. Testing & Demo Accounts

### Seeder: AdminSeeder
Created database seeder that provides test accounts:

```
Admin Account:
  Email: admin@pageturner.com
  Password: password
  Role: admin
  Status: Email Verified ✓

Demo Customer Account:
  Email: customer@pageturner.com
  Password: password
  Role: customer
  Status: Email Verified ✓

Unverified User Account:
  Email: unverified@pageturner.com
  Password: password
  Role: customer
  Status: Email NOT Verified ✗ (for testing verification flow)
```

**To use:** Include `AdminSeeder::class` in `DatabaseSeeder` or run `php artisan db:seed --seeder=AdminSeeder`

---

## 14. Environment Configuration

Required `.env` settings for full functionality:

```env
# Email Configuration (for notifications)
MAIL_MAILER=smtp
MAIL_HOST=smtp.mailtrap.io
MAIL_PORT=2525
MAIL_USERNAME=your_username
MAIL_PASSWORD=your_password
MAIL_FROM_ADDRESS=noreply@pageturner.com
MAIL_FROM_NAME="PageTurner Bookstore"

# Cache (for OTP storage)
CACHE_DRIVER=file    # or redis for production
SESSION_DRIVER=cookie
SESSION_ENCRYPT=true # Protect session data
```

---

## 15. Security Best Practices Implemented

✓ **Email verification enforcement** - prevents unverified users from critical actions
✓ **2FA with backup codes** - multi-factor authentication security
✓ **Password hashing** - bcrypt with configurable cost
✓ **Session regeneration** - on login to prevent fixation attacks
✓ **CSRF protection** - Laravel's built-in token validation
✓ **Audit logging** - complete change history for compliance
✓ **Login attempt tracking** - security monitoring
✓ **IP address logging** - identify suspicious activity
✓ **Policy-based authorization** - fine-grained access control
✓ **Role-based access control** - admin vs customer separation
✓ **Password reset token expiry** - 60-minute valid tokens
✓ **OTP expiry** - 10-minute valid codes for 2FA
✓ **Middleware enforcement** - consistent security across routes

---

## 16. Setup Instructions

### 1. Run Migrations
```bash
php artisan migrate
```

### 2. Configure Email (optional)
Set MAIL_* variables in .env for email notifications

### 3. Seed Demo Data
```bash
php artisan db:seed --seeder=AdminSeeder
```

### 4. Clear Cache
```bash
php artisan cache:clear
php artisan config:cache
```

### 5. Test the Features
- Register a new account → verify email
- Login → test 2FA if enabled
- Access admin routes → restricted to admin role
- Try ordering without email verification → blocked
- Review audit logs → see all changes tracked

---

## 17. Files Summary

### Controllers (7 files)
- `AuthenticatedSessionController.php` - enhanced with 2FA & login logging
- `RegisteredUserController.php` - redirects to email verification
- `EmailVerificationController.php` - handles verification flow
- `TwoFactorController.php` - 2FA setup and verification
- `AdminDashboardController.php` - admin stats and management
- `UserDashboardController.php` - user account dashboard
- `OrderController.php` - enhanced with order notifications

### Middleware (4 files)
- `VerifyEmailMiddleware.php` - enforce email verification
- `TwoFactorChallenge.php` - enforce 2FA verification
- `AdminRoleMiddleware.php` - restrict to admin role
- `AuditLogMiddleware.php` - log all changes

### Models (4 files)
- `User.php` - enhanced with new relationships and methods
- `TwoFactorSecret.php` - stores 2FA data
- `LoginLog.php` - tracks login attempts
- `AuditLog.php` - tracks all changes

### Notifications (6 files)
- `EmailVerificationNotification.php`
- `PasswordResetNotification.php`
- `TwoFactorOtpNotification.php`
- `OrderPlacedNotification.php`
- `OrderStatusChangedNotification.php`
- `ReviewSubmittedNotification.php`

### Services (2 files)
- `TwoFactorService.php` - 2FA operations
- `ImageService.php` - existing image handling

### Policies (3 files)
- `BookPolicy.php` - book authorization
- `OrderPolicy.php` - order authorization
- `ReviewPolicy.php` - review authorization

### Views (15+ files)
- Admin dashboard and management pages
- 2FA setup and verification pages
- Email verification notice
- Plus updates to existing views

### Listeners (1 file)
- `SendEmailVerificationNotification.php` - sends verification on register

### Migrations (4 files)
- `2024_01_01_000009_add_2fa_to_users_table.php`
- `2024_01_01_000010_create_two_factor_secrets_table.php`
- `2024_01_01_000011_create_login_logs_table.php`
- `2024_01_01_000012_create_audit_logs_table.php`

### Seeders (1 file)
- `AdminSeeder.php` - creates demo accounts

### Configuration (1 file)
- `bootstrap/app.php` - middleware registration
- `app/Providers/AppServiceProvider.php` - policy registration

---

## 18. Completion Checklist

✅ Email verification system with enforcement
✅ Email verification notice page
✅ Resend verification email functionality
✅ Two-factor authentication (email OTP)
✅ Backup recovery codes (8 codes per user)
✅ 2FA setup and management interface
✅ Login attempt tracking and history
✅ Audit logging for compliance
✅ Role-based authorization (admin/customer)
✅ Policies for Book, Order, Review
✅ Admin dashboard with statistics
✅ User dashboard with account overview
✅ Email notifications (5+ types)
✅ Enhanced middleware stack
✅ Protected routes with authentication
✅ Password reset with email notification
✅ Login logging with IP tracking
✅ Session regeneration on login
✅ CSRF protection throughout
✅ Database schema with new tables
✅ Demo seeder with test accounts

---

## 19. Future Enhancements

Possible future improvements:

- **Rate limiting** on login attempts to prevent brute force
- **TOTP (Time-based OTP)** support for authenticator apps
- **SMS notifications** as alternative to email
- **Account lockout** after N failed login attempts
- **Device trust** to skip 2FA on known devices
- **Login alerts** when new device or location detected
- **Password strength requirements** progressive enforcement
- **Biometric authentication** support
- **OAuth integration** (Google, GitHub, etc.)
- **Web Application Firewall (WAF)** rules
- **IP whitelist** for admin accounts
- **Session timeout** inactivity logout

---

**Status:** ✅ Complete and Production-Ready

**Last Updated:** [Current Date]

**Version:** 1.0 (Lab Activity 4)
