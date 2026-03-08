# PageTurner Lab Activity 4 - Quick Start Guide

## 🚀 Quick Setup (5 Minutes)

### Step 1: Run Migrations
```bash
php artisan migrate
```

This creates 4 new database tables:
- `two_factor_secrets` - stores 2FA secrets
- `login_logs` - tracks login attempts
- `audit_logs` - compliance audit trail
- Updates `users` table with 4 new columns

### Step 2: Seed Demo Accounts (Optional but Recommended)
```bash
php artisan db:seed --seeder=AdminSeeder
```

This creates 3 test accounts:
- **Admin** (admin@pageturner.com / password)
- **Verified Customer** (customer@pageturner.com / password)  
- **Unverified User** (unverified@pageturner.com / password) - for testing verification flow

### Step 3: Test the Features

#### Test Email Verification:
1. Go to `/register`
2. Create new account
3. Redirected to verification notice
4. (In dev: check email; in production: would receive real email)
5. Click verification link in email
6. Account now verified
7. Can now place orders & write reviews

#### Test 2FA (Optional):
1. Login to verified account
2. Go to `/two-factor/setup`
3. Click "Enable Two-Factor Authentication"
4. Check email for 6-digit code
5. Enter code on confirmation page
6. Now on next login, 2FA required

#### Test Admin Dashboard:
1. Login as admin@pageturner.com
2. Visit `/admin`
3. See statistics, recent orders, top books
4. Click management links:
   - `/admin/users` - manage users
   - `/admin/books` - manage books
   - `/admin/categories` - manage categories
   - `/admin/orders` - manage orders
   - `/admin/reviews` - manage reviews

#### Test Protected Routes:
1. Logout
2. Try to access `/dashboard`, `/orders`, etc.
3. Redirected to login
4. Create unverified account
5. Try to place order or write review
6. Blocked - see verification notice

---

## 📋 Key Features

### Authentication & Security
✅ Email verification enforcement (unverified users can't order/review)
✅ 2FA with email OTP (optional, user-configurable)
✅ Backup recovery codes (8 codes per user)
✅ Login attempt tracking (IP, user agent, timestamp)
✅ Session regeneration on login

### Authorization
✅ Admin role with full system access
✅ Customer role with limited access
✅ Policy-based authorization (BookPolicy, OrderPolicy, ReviewPolicy)
✅ Unverified users blocked from sensitive actions

### Notifications
✅ Email verification notification
✅ Password reset notification
✅ Order placed notification
✅ Order status changed notification
✅ Review submitted notification
✅ 2FA OTP notification

### Dashboards
✅ Admin dashboard (`/admin`) - statistics, management, analytics
✅ User dashboard (`/dashboard`) - account overview, order history, reviews

### Compliance & Audit
✅ Audit logging - all changes tracked (user, action, model, IP)
✅ Login history - view all login attempts
✅ Implicit audit trail via timestamps

---

## 🔌 Email Configuration (For Real Emails)

To send real emails in production, update `.env`:

```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com          # or your email provider
MAIL_PORT=587
MAIL_USERNAME=your-email@gmail.com
MAIL_PASSWORD=your-app-password   # Generate app-specific password
MAIL_FROM_ADDRESS=noreply@pageturner.com
MAIL_FROM_NAME="PageTurner Bookstore"
MAIL_ENCRYPTION=tls
```

For development/testing, leave as default (logs emails to `storage/logs/`):
```env
MAIL_DRIVER=log
```

---

## 📍 Default Routes

### Public Routes
- `GET /` - Home page
- `GET /books` - Browse books
- `GET /books/{id}` - View book details
- `GET /categories` - Browse categories
- `GET /categories/{id}` - View category

### Auth Routes (No Login Required)
- `GET /register` - Registration form
- `POST /register` - Submit registration
- `GET /login` - Login form
- `POST /login` - Submit login
- `GET /forgot-password` - Password reset form
- `POST /forgot-password` - Request password reset
- `GET /reset-password/{token}` - Reset form
- `POST /reset-password` - Submit new password

### Email Verification Routes (Requires Auth)
- `GET /email/verify` - Verification notice
- `POST /email/verification-notification` - Resend email
- `GET /email/verify/{id}/{hash}` - Verify email link

### 2FA Routes (Requires Auth)
- `GET /two-factor/setup` - Setup page
- `POST /two-factor/enable` - Enable 2FA
- `GET /two-factor/confirm` - Confirm setup
- `POST /two-factor/confirm` - Confirm OTP
- `GET /two-factor/verify` - Verify during login
- `POST /two-factor/verify` - Submit OTP
- `POST /two-factor/backup-code` - Use backup code
- `POST /two-factor/resend` - Resend OTP
- `DELETE /two-factor` - Disable 2FA

### User Routes (Requires Auth + Email Verified)
- `GET /dashboard` - User dashboard
- `GET /dashboard/settings` - Account settings
- `GET /dashboard/orders` - Order history
- `GET /dashboard/reviews` - Review history
- `GET /orders` - User's orders
- `GET /orders/create` - Checkout form
- `POST /orders` - Create order
- `GET /orders/{id}` - Order details
- `POST /books/{id}/reviews` - Post review
- `DELETE /reviews/{id}` - Delete review
- `GET /cart` - Shopping cart view
- `POST /cart/{id}` - Add to cart
- `PATCH /cart/{id}` - Update quantity
- `DELETE /cart/{id}` - Remove from cart

### Admin Routes (Requires Auth + Email Verified + Admin Role)
- `GET /admin` - Dashboard
- `GET /admin/users` - Manage users
- `GET /admin/books` - Manage books
- `GET /admin/books/create` - Create book form
- `POST /admin/books` - Store book
- `GET /admin/books/{id}/edit` - Edit book form
- `PUT /admin/books/{id}` - Update book
- `DELETE /admin/books/{id}` - Delete book
- `GET /admin/categories` - Manage categories
- `GET /admin/categories/create` - Create category form
- `POST /admin/categories` - Store category
- `GET /admin/categories/{id}/edit` - Edit category form
- `PUT /admin/categories/{id}` - Update category
- `DELETE /admin/categories/{id}` - Delete category
- `GET /admin/orders` - Manage orders
- `GET /admin/orders/{id}` - Order details
- `PATCH /admin/orders/{id}/status` - Update order status
- `GET /admin/reviews` - Manage reviews
- `DELETE /admin/reviews/{id}` - Delete review

---

## 🔐 User Roles

### Customer (Default)
- Can browse books and categories
- Can add items to cart
- **MUST verify email to:**
  - Place orders
  - Write reviews
- Cannot access admin routes

### Admin
- All customer permissions
- Can create/edit/delete books
- Can create/edit/delete categories
- Can manage all orders and update status
- Can manage all reviews
- Can view user list
- Can access admin dashboard
- Cannot be deleted by users

---

## 🧪 Testing Scenarios

### Scenario 1: New User Registration & Email Verification
1. Navigate to `/register`
2. Fill form with name, email, password
3. Submit
4. Auto-redirected to email verification page
5. Email with verification link sent
6. Click link in email
7. Email verified ✓
8. Can now place orders

### Scenario 2: Unverified User Blocked from Orders
1. Create account and DON'T verify
2. Try to go to `/orders/create`
3. Redirected to verification notice
4. Try to click "Place Order"
5. Blocked - see "Unverified" error

### Scenario 3: Enable 2FA
1. Login to verified account
2. Go to `/two-factor/setup`
3. Click "Enable"
4. OTP sent to email
5. Enter code on confirm page
6. 2FA enabled
7. On next login, must enter OTP

### Scenario 4: Admin Dashboard & Management
1. Login as admin
2. Visit `/admin`
3. See dashboard with stats
4. Click "Manage Books"
5. See all books, can create/edit/delete
6. Click on order, can update status
7. Order updated, customer gets email notification

### Scenario 5: Audit Trail
1. Make any change (create/update/delete)
2. Check `audit_logs` table
3. See who changed what, when, from which IP

---

## 📊 Database Schema

### New/Modified Tables

#### users (modified)
```sql
- email_verified_at (nullable timestamp)
- phone (varchar 20, nullable)
- two_factor_enabled (boolean, default false)
- last_login_at (nullable timestamp)
```

#### two_factor_secrets (new)
```sql
- id (primary key)
- user_id (foreign key → users)
- secret (string) - 2FA secret
- backup_codes (json) - array of backup codes
- confirmed_at (nullable timestamp) - when confirmed
- created_at, updated_at
```

#### login_logs (new)
```sql
- id (primary key)
- user_id (foreign key → users)
- ip_address (varchar 45)
- user_agent (text)
- login_at (timestamp)
- logout_at (nullable timestamp)
- status (varchar 20) - 'success', 'failed', etc.
```

#### audit_logs (new)
```sql
- id (primary key)
- user_id (foreign key → users, nullable)
- action (varchar 10) - POST, PUT, PATCH, DELETE
- model_type (varchar 100) - 'Book', 'Order', etc.
- model_id (integer) - ID of changed record
- changes (json) - what changed
- ip_address (varchar 45)
- description (text)
- created_at, updated_at
```

---

## 📚 Key Classes

### Controllers
- `AdminDashboardController` - admin dashboard and management
- `UserDashboardController` - user dashboard
- `TwoFactorController` - 2FA setup and verification
- `EmailVerificationController` - email verification
- `OrderController` - enhanced with notifications
- `AuthenticatedSessionController` - enhanced with login logging

### Services
- `TwoFactorService` - all 2FA operations
- `ImageService` - image upload handling

### Models
- `User` - enhanced with auth methods
- `TwoFactorSecret` - 2FA data storage
- `LoginLog` - login attempt tracking
- `AuditLog` - change audit trail

### Notifications
- `EmailVerificationNotification`
- `PasswordResetNotification`
- `TwoFactorOtpNotification`
- `OrderPlacedNotification`
- `OrderStatusChangedNotification`
- `ReviewSubmittedNotification`

### Middleware
- `VerifyEmailMiddleware` - enforce email verification
- `TwoFactorChallenge` - enforce 2FA verification
- `AdminRoleMiddleware` - restrict to admin role
- `AuditLogMiddleware` - log changes

### Policies
- `BookPolicy` - book authorization
- `OrderPolicy` - order authorization
- `ReviewPolicy` - review authorization

---

## 🐛 Troubleshooting

### Emails not sending?
- Check `MAIL_DRIVER` in `.env` (should be `smtp` or `log`)
- In development, emails logged to `storage/logs/laravel.log`
- To test with real email, get SMTP credentials from email provider

### 2FA not working?
- Make sure migrations ran: `php artisan migrate`
- Clear config cache: `php artisan config:cache`
- Check OTP hasn't expired (valid 10 minutes)
- Try "Resend" to get new OTP

### Admin routes blocked?
- Make sure user has `role = 'admin'`
- Make sure user email is verified
- Check middleware alias in `bootstrap/app.php`

### Audit logs not recording?
- Check `AuditLogMiddleware` in `bootstrap/app.php`
- Manual actions won't be logged, only HTTP requests
- Check request method (POST, PUT, PATCH, DELETE)

---

## 🎓 Lab Requirements Checklist

✅ Email verification system
✅ Unverified user restrictions (can't order/review)
✅ Email verification notice page
✅ Forgot password flow with secure token
✅ Email notifications on auth events
✅ 2FA (email OTP) implementation
✅ Backup recovery codes
✅ Login tracking and history
✅ Audit logging and compliance
✅ Role-based authorization
✅ Policies for protected models
✅ Admin dashboard
✅ User dashboard
✅ Account protection features
✅ Enhanced middleware

---

## 📞 Support

For issues or questions, refer to:
1. `LAB_ACTIVITY_4_IMPLEMENTATION.md` - detailed documentation
2. Code comments in each file
3. Laravel official documentation: https://laravel.com/docs

---

**Happy coding! 🚀**
