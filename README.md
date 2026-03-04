<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## SSO Implementation with Laravel Socialite

This project includes a full SSO setup using [Laravel Socialite](https://laravel.com/docs/socialite), supporting GitHub, Google, Facebook, and Apple out of the box.

### Prerequisites

- PHP 8.2+
- Composer
- A Social OAuth application (GitHub, Google, etc.)

### Installation & Setup

1. **Install Dependencies**
   ```bash
   composer install
   ```

2. **Environment Configuration**
   Copy `.env.example` to `.env` and fill in your OAuth credentials:
   ```env
   GITHUB_CLIENT_ID=your-github-client-id
   GITHUB_CLIENT_SECRET=your-github-client-secret
   GITHUB_REDIRECT_URI="${APP_URL}/auth/github/callback"

   GOOGLE_CLIENT_ID=your-google-client-id
   GOOGLE_CLIENT_SECRET=your-google-client-secret
   GOOGLE_REDIRECT_URI="${APP_URL}/auth/google/callback"

   FACEBOOK_CLIENT_ID=your-facebook-client-id
   FACEBOOK_CLIENT_SECRET=your-facebook-client-secret
   FACEBOOK_REDIRECT_URI="${APP_URL}/auth/facebook/callback"

   APPLE_CLIENT_ID=your-apple-client-id
   APPLE_CLIENT_SECRET=your-apple-client-secret
   APPLE_REDIRECT_URI="${APP_URL}/auth/apple/callback"
   APPLE_KEY_ID=your-apple-key-id
   APPLE_TEAM_ID=your-apple-team-id
   APPLE_PRIVATE_KEY=your-apple-private-key
   ```

3. **Database Migration**
   Run the migrations to add SSO fields to the `users` table:
   ```bash
   php artisan migrate
   ```

### SSO Usage

The following routes are available:

- `GET /auth/{provider}`: Redirects the user to the provider's authentication page.
- `GET /auth/{provider}/callback`: Handles the callback from the provider.

Replace `{provider}` with `github`, `google`, `facebook`, or `apple`.

Example links:
- [Login with GitHub](http://localhost/auth/github)
- [Login with Google](http://localhost/auth/google)
- [Login with Facebook](http://localhost/auth/facebook)
- [Login with Apple](http://localhost/auth/apple)

### Testing

The SSO implementation is covered by feature tests using Mockery to simulate Socialite's behavior.

Run the tests using Artisan:
```bash
php artisan test tests/Feature/Auth/SocialiteAuthTest.php
```

### SSO Logic Details

- **Controller**: `app/Http/Controllers/Auth/SocialAuthController.php`
- **Routes**: `routes/web.php`
- **Model**: `app/Models/User.php` (updated with `provider_id`, `provider_name`, etc.)
- **Migration**: `database/migrations/xxxx_xx_xx_xxxxxx_add_social_fields_to_users_table.php`

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework. You can also check out [Laravel Learn](https://laravel.com/learn), where you will be guided through building a modern Laravel application.

If you don't feel like reading, [Laracasts](https://laracasts.com) can help. Laracasts contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

## Laravel Sponsors

We would like to extend our thanks to the following sponsors for funding Laravel development. If you are interested in becoming a sponsor, please visit the [Laravel Partners program](https://partners.laravel.com).

### Premium Partners

- **[Vehikl](https://vehikl.com)**
- **[Tighten Co.](https://tighten.co)**
- **[Kirschbaum Development Group](https://kirschbaumdevelopment.com)**
- **[64 Robots](https://64robots.com)**
- **[Curotec](https://www.curotec.com/services/technologies/laravel)**
- **[DevSquad](https://devsquad.com/hire-laravel-developers)**
- **[Redberry](https://redberry.international/laravel-development)**
- **[Active Logic](https://activelogic.com)**

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
