# Laravel Authentication System - Complete Guide

A comprehensive Laravel 11+ authentication system with advanced features including OTP verification, OAuth login (Google & Facebook), and password reset functionality.

## 🚀 Features

### ✅ User Registration
- Register with name, email, phone, and password
- Email validation and uniqueness check
- Phone number validation (10-15 digits)
- Strong password requirements
- OTP verification after registration

### ✅ OTP Verification
- 6-digit OTP code generation
- Email delivery of OTP codes
- 10-minute expiration time
- Resend OTP functionality
- Used for registration, password reset, and 2FA

### ✅ User Login
- Login with email OR phone number
- Password authentication
- "Remember me" functionality
- Account verification check
- Session management

### ✅ Password Reset
- Forgot password via email
- OTP-based verification
- Secure password reset form
- Email notifications

### ✅ OAuth Social Login
- Google OAuth integration
- Facebook OAuth integration
- Account linking/unlinking
- Auto-verification for OAuth users
- Profile picture sync

### ✅ Security Features
- OTP verification middleware
- Protected routes for verified users only
- Session regeneration on login
- CSRF protection
- Password hashing
- Secure token generation

## 📋 Installation & Setup

### 1. Install Dependencies

```bash
composer install
npm install
```

### 2. Configure Environment

Copy `.env.example` to `.env`:

```bash
cp .env.example .env
```

### 3. Configure Database

Update your `.env` file with database credentials:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=your_database_name
DB_USERNAME=your_username
DB_PASSWORD=your_password
```

### 4. Configure Mail Service

**Option A: Using Mailtrap (for testing)**

```env
MAIL_MAILER=smtp
MAIL_HOST=sandbox.smtp.mailtrap.io
MAIL_PORT=2525
MAIL_USERNAME=your_mailtrap_username
MAIL_PASSWORD=your_mailtrap_password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS="noreply@yourapp.com"
MAIL_FROM_NAME="${APP_NAME}"
```

**Option B: Using Gmail (for production)**

```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=your-email@gmail.com
MAIL_PASSWORD=your-app-specific-password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS="noreply@yourapp.com"
MAIL_FROM_NAME="${APP_NAME}"
```

### 5. Configure OAuth Providers

#### Google OAuth Setup:

1. Go to [Google Cloud Console](https://console.cloud.google.com/apis/credentials)
2. Create a new project or select existing
3. Create OAuth 2.0 credentials
4. Add authorized redirect URI: `http://localhost:8000/oauth/google/callback`
5. Copy Client ID and Client Secret to `.env`:

```env
GOOGLE_CLIENT_ID=your_google_client_id
GOOGLE_CLIENT_SECRET=your_google_client_secret
GOOGLE_REDIRECT_URL=http://localhost:8000/oauth/google/callback
```

#### Facebook OAuth Setup:

1. Go to [Facebook Developers](https://developers.facebook.com/apps/)
2. Create a new app
3. Add Facebook Login product
4. Configure OAuth Redirect URI: `http://localhost:8000/oauth/facebook/callback`
5. Copy App ID and App Secret to `.env`:

```env
FACEBOOK_CLIENT_ID=your_facebook_app_id
FACEBOOK_CLIENT_SECRET=your_facebook_app_secret
FACEBOOK_REDIRECT_URL=http://localhost:8000/oauth/facebook/callback
```

### 6. Run Migrations

```bash
php artisan key:generate
php artisan migrate
```

### 7. Start Development Server

```bash
php artisan serve
```

Visit: `http://localhost:8000`

## 📁 Project Structure

### Controllers
- `RegisterController.php` - User registration with OTP
- `LoginController.php` - Email/phone login
- `OtpController.php` - OTP verification
- `PasswordResetController.php` - Password reset flow
- `OAuthController.php` - Google & Facebook OAuth
- `DashboardController.php` - Protected dashboard

### Models
- `User.php` - Enhanced with OAuth and OTP fields
- `Otp.php` - OTP code management

### Middleware
- `EnsureOtpIsVerified.php` - Protects routes requiring verification

### Migrations
- `add_auth_fields_to_users_table.php` - Adds phone, is_verified, google_id, facebook_id, avatar
- `create_otps_table.php` - OTP storage
- `create_password_reset_tokens_table.php` - Password reset tokens

### Views
- `auth/register.blade.php` - Registration form
- `auth/login.blade.php` - Login form
- `auth/verify-otp.blade.php` - OTP verification
- `auth/forgot-password.blade.php` - Forgot password
- `auth/reset-password.blade.php` - Reset password form
- `dashboard.blade.php` - User dashboard
- `emails/otp.blade.php` - OTP email template

### Routes
- `web.php` - Web authentication routes
- `api.php` - API authentication endpoints

## 🔐 Authentication Flow

### Registration Flow:
1. User fills registration form (name, email, phone, password)
2. Account created with `is_verified = false`
3. OTP generated and sent to email
4. User enters OTP code
5. Account verified → Auto-login → Redirect to dashboard

### Login Flow:
1. User enters email/phone + password
2. Credentials validated
3. Verification status checked
4. If not verified → Redirect to OTP verification
5. If verified → Login → Redirect to dashboard

### Password Reset Flow:
1. User enters email on forgot password page
2. OTP generated and sent to email
3. User enters OTP code
4. OTP verified → Redirect to reset password form
5. User enters new password
6. Password updated → Redirect to login

### OAuth Flow:
1. User clicks "Continue with Google/Facebook"
2. Redirected to OAuth provider
3. User authorizes app
4. Callback receives user data
5. User found or created with `is_verified = true`
6. Auto-login → Redirect to dashboard

## 🛡️ Security Best Practices

1. **OTP Expiration**: OTPs expire after 10 minutes
2. **Rate Limiting**: Implement rate limiting on login/register endpoints
3. **Password Hashing**: All passwords are hashed using bcrypt
4. **CSRF Protection**: All forms include CSRF tokens
5. **Session Regeneration**: Sessions regenerated on login
6. **Middleware Protection**: Routes protected by auth and verified.otp middleware

## 📧 Email Configuration

The system sends emails for:
- OTP verification (registration)
- OTP verification (password reset)
- Welcome emails (optional)

Configure your mail settings in `.env` before testing.

## 🔑 Environment Variables Reference

```env
# Application
APP_NAME="Laravel Auth"
APP_URL=http://localhost:8000

# Database
DB_CONNECTION=mysql
DB_DATABASE=your_database
DB_USERNAME=root
DB_PASSWORD=

# Mail
MAIL_MAILER=smtp
MAIL_HOST=sandbox.smtp.mailtrap.io
MAIL_PORT=2525
MAIL_USERNAME=
MAIL_PASSWORD=
MAIL_FROM_ADDRESS="noreply@yourapp.com"

# Google OAuth
GOOGLE_CLIENT_ID=
GOOGLE_CLIENT_SECRET=
GOOGLE_REDIRECT_URL=http://localhost:8000/oauth/google/callback

# Facebook OAuth
FACEBOOK_CLIENT_ID=
FACEBOOK_CLIENT_SECRET=
FACEBOOK_REDIRECT_URL=http://localhost:8000/oauth/facebook/callback
```

## 🧪 Testing

### Test Registration:
1. Go to `/register`
2. Fill in the form
3. Check email for OTP
4. Verify OTP at `/verify-otp`

### Test Login:
1. Go to `/login`
2. Enter email/phone and password
3. Check "Remember me" (optional)
4. Login

### Test OAuth:
1. Configure Google/Facebook credentials
2. Click "Continue with Google/Facebook"
3. Authorize the app
4. Auto-login to dashboard

### Test Password Reset:
1. Go to `/forgot-password`
2. Enter your email
3. Check email for OTP
4. Verify OTP
5. Enter new password

## 📚 API Endpoints

### Authentication API Routes (Prefix: `/api`)

```
POST /api/register          - Register new user
POST /api/login             - Login user
POST /api/logout            - Logout user (authenticated)
POST /api/otp/verify        - Verify OTP code
POST /api/otp/resend        - Resend OTP
POST /api/password/forgot   - Request password reset OTP
POST /api/password/reset    - Reset password
GET  /api/user              - Get authenticated user (authenticated)
```

### OAuth Routes

```
GET  /oauth/{provider}/redirect  - Redirect to OAuth provider
GET  /oauth/{provider}/callback  - OAuth callback
POST /oauth/{provider}/link      - Link OAuth account (authenticated)
POST /oauth/{provider}/unlink    - Unlink OAuth account (authenticated)
```

## 🐛 Troubleshooting

### OTP Emails Not Sending:
- Check `.env` mail configuration
- Verify mail credentials
- Check `storage/logs/laravel.log` for errors
- Use Mailtrap for testing

### OAuth Not Working:
- Verify OAuth credentials in `.env`
- Check redirect URLs match OAuth provider settings
- Ensure `APP_URL` is correct
- Clear config cache: `php artisan config:clear`

### Database Errors:
- Run migrations: `php artisan migrate`
- Check database connection in `.env`
- Verify database user permissions

### Session Issues:
- Clear cache: `php artisan cache:clear`
- Clear config: `php artisan config:clear`
- Check session driver in `.env`

## 📝 License

This project is open-sourced software licensed under the MIT license.

## 👨‍💻 Support

For issues and questions, please check the documentation or create an issue in the repository.

---

**Built with Laravel 11+ | Complete Authentication System**
