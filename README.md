# Laravel User Authentication System

A complete Laravel authentication system with email verification, social media login, and modern responsive design. Built with security and user experience in mind.

## Features

### 🔐 Authentication Features
- **User Registration & Login** - Complete user registration and login system
- **Email Verification** - Secure email verification with customizable templates
- **Password Reset** - Secure password reset functionality
- **Social Login** - One-click login with Google, Facebook, and GitHub
- **Account Management** - Profile editing and account deletion
- **Security Features** - Built-in protection against common vulnerabilities

### 🎨 UI/UX Features
- **Responsive Design** - Mobile-first design that works on all devices
- **Modern Interface** - Beautiful, clean interface using Tailwind CSS
- **User-Friendly** - Intuitive navigation and user experience
- **Accessibility** - Built with accessibility best practices

### 🛡️ Security Features
- **CSRF Protection** - Built-in CSRF token protection
- **Password Hashing** - Secure password hashing using Laravel's built-in methods
- **Session Management** - Secure session handling
- **Input Validation** - Comprehensive input validation
- **Rate Limiting** - Protection against brute force attacks

## Installation

### Prerequisites
- PHP 8.1 or higher
- Composer
- MySQL/PostgreSQL/SQLite
- Node.js and NPM (for frontend assets)

### Step 1: Clone the Repository
```bash
git clone <repository-url>
cd laravel-user-authentication-system
```

### Step 2: Install Dependencies
```bash
composer install
npm install
```

### Step 3: Environment Configuration
```bash
cp env.example .env
```

Edit the `.env` file with your configuration:

```env
APP_NAME="Laravel Auth System"
APP_ENV=local
APP_KEY=
APP_DEBUG=true
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=laravel_auth
DB_USERNAME=root
DB_PASSWORD=

MAIL_MAILER=smtp
MAIL_HOST=smtp.mailtrap.io
MAIL_PORT=2525
MAIL_USERNAME=your_username
MAIL_PASSWORD=your_password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS="noreply@yourapp.com"
MAIL_FROM_NAME="${APP_NAME}"

# Social Login Configuration
GOOGLE_CLIENT_ID=your_google_client_id
GOOGLE_CLIENT_SECRET=your_google_client_secret
GOOGLE_REDIRECT_URI=http://localhost:8000/auth/google/callback

FACEBOOK_CLIENT_ID=your_facebook_client_id
FACEBOOK_CLIENT_SECRET=your_facebook_client_secret
FACEBOOK_REDIRECT_URI=http://localhost:8000/auth/facebook/callback

GITHUB_CLIENT_ID=your_github_client_id
GITHUB_CLIENT_SECRET=your_github_client_secret
GITHUB_REDIRECT_URI=http://localhost:8000/auth/github/callback
```

### Step 4: Generate Application Key
```bash
php artisan key:generate
```

### Step 5: Database Setup
```bash
php artisan migrate
```

### Step 6: Build Frontend Assets
```bash
npm run build
```

### Step 7: Start the Development Server
```bash
php artisan serve
```

Visit `http://localhost:8000` to see your application.

## Social Login Setup

### Google OAuth Setup
1. Go to [Google Cloud Console](https://console.cloud.google.com/)
2. Create a new project or select an existing one
3. Enable the Google+ API
4. Create OAuth 2.0 credentials
5. Add your redirect URI: `http://localhost:8000/auth/google/callback`
6. Copy the Client ID and Client Secret to your `.env` file

### Facebook OAuth Setup
1. Go to [Facebook Developers](https://developers.facebook.com/)
2. Create a new app
3. Add Facebook Login product
4. Set Valid OAuth Redirect URIs: `http://localhost:8000/auth/facebook/callback`
5. Copy the App ID and App Secret to your `.env` file

### GitHub OAuth Setup
1. Go to GitHub Settings > Developer settings > OAuth Apps
2. Create a new OAuth App
3. Set Authorization callback URL: `http://localhost:8000/auth/github/callback`
4. Copy the Client ID and Client Secret to your `.env` file

## Usage

### Registration
1. Visit `/register`
2. Fill in the registration form
3. Verify your email address
4. Access the dashboard

### Social Login
1. Visit `/login`
2. Click on your preferred social platform
3. Authorize the application
4. Access the dashboard

### Profile Management
1. Log in to your account
2. Visit `/profile` to manage your information
3. Update your profile or change password
4. Delete your account if needed

## File Structure

```
app/
├── Http/
│   ├── Controllers/
│   │   ├── Auth/
│   │   │   ├── AuthenticatedSessionController.php
│   │   │   ├── RegisteredUserController.php
│   │   │   └── SocialLoginController.php
│   │   ├── DashboardController.php
│   │   └── ProfileController.php
│   └── Middleware/
├── Models/
│   └── User.php
└── Providers/

config/
├── auth.php
├── database.php
├── mail.php
├── services.php
└── session.php

database/
└── migrations/
    └── 2014_10_12_000000_create_users_table.php

resources/
└── views/
    ├── auth/
    │   ├── login.blade.php
    │   ├── register.blade.php
    │   ├── verify-email.blade.php
    │   ├── forgot-password.blade.php
    │   └── reset-password.blade.php
    ├── layouts/
    │   └── app.blade.php
    ├── dashboard.blade.php
    ├── profile/
    │   └── show.blade.php
    └── welcome.blade.php

routes/
├── web.php
└── auth.php
```

## Customization

### Styling
The application uses Tailwind CSS for styling. You can customize the appearance by:
1. Modifying the Tailwind classes in the Blade templates
2. Adding custom CSS in `resources/css/app.css`
3. Updating the color scheme in the templates

### Email Templates
Email templates can be customized in `app/Providers/AuthServiceProvider.php`:
- Email verification emails
- Password reset emails

### Social Providers
To add more social providers:
1. Install the provider package
2. Add configuration to `config/services.php`
3. Add routes in `routes/web.php`
4. Update the `SocialLoginController.php`

## Security Considerations

1. **Environment Variables**: Never commit sensitive information to version control
2. **HTTPS**: Use HTTPS in production
3. **Database Security**: Use strong database credentials
4. **Session Security**: Configure secure session settings
5. **Rate Limiting**: Implement rate limiting for authentication endpoints

## Testing

Run the test suite:
```bash
php artisan test
```

## Contributing

1. Fork the repository
2. Create a feature branch
3. Make your changes
4. Add tests for new functionality
5. Submit a pull request

## License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

## Support

If you encounter any issues or have questions, please:
1. Check the documentation
2. Search existing issues
3. Create a new issue with detailed information

## Changelog

### Version 1.0.0
- Initial release
- User registration and login
- Email verification
- Social login (Google, Facebook, GitHub)
- Password reset functionality
- Profile management
- Responsive design
- Security features

---

Built with ❤️ using Laravel and Tailwind CSS
