<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## Tinder API (Laravel)

This repository contains a Laravel-based backend for a Tinder-like application. It provides APIs for user authentication, profile management, photo uploads, swiping, matching, messaging, phone verification, blocking/unmatching, and reporting.

The project follows Laravel best practices: Form Requests for validation, API Resources for responses, Observers for side-effects (e.g. match creation), and Pest for tests.

## Main features

- User registration, login, logout (Sanctum tokens).
- Profile CRUD and photo uploads (Spatie Media Library integration supported).
- Swiping (like/pass/super-like) with match creation when likes are reciprocal.
- Rewind endpoint to undo the last swipe.
- Messaging between matched users with authorization checks.
- Phone verification (OTP flow).
- Block / Unblock and Unmatch functionality.
- Reporting users for moderation.
- Observers (e.g. SwipeObserver), FormRequests, Resources, and Pest feature tests.

## Prerequisites

- PHP 8.4+
- Composer
- Node/npm (optional for frontend assets)
- A database (MySQL, Postgres, or SQLite for tests)

## Quick start (development)

1. Install PHP dependencies:

```bash
composer install
```

2. Copy the environment file and update values:

```bash
cp .env.example .env
# Edit .env: set DB_CONNECTION, DB_DATABASE, APP_URL, etc.
```

3. Generate an application key:

```bash
php artisan key:generate
```

4. Run migrations and seeders (this will create test data used by the feature tests):

```bash
php artisan migrate --force
php artisan db:seed
```

5. (Optional) Install and configure Spatie Media Library if you want media conversions or custom storage behavior:

```bash
composer require spatie/laravel-medialibrary:^11.0
# publish config if needed
php artisan vendor:publish --provider="Spatie\MediaLibrary\MediaLibraryServiceProvider" --tag=config
```

6. Run the development server:

```bash
php artisan serve
```

The API routes are defined in `routes/api.php` and are named with the `api.` prefix (for example `api.register`, `api.profile.show`).

## Running tests

This project uses Pest for testing. To run the feature tests created for main flows:

```bash
php artisan test --filter=FlowTest
```

Or run the entire test suite:

```bash
php artisan test
```

## API documentation

See `docs/api_endpoints.md` for endpoint details (headers, request bodies, responses). I can also export this to OpenAPI or Postman if you'd like.

## Notes for maintainers

- Code style: follow repository conventions and run `vendor/bin/pint` when editing PHP.
- When adding database columns, ensure migrations include all attributes to avoid accidental attr loss.
- Use FormRequest classes for validation and API Resources for responses to keep controllers thin.

If you want, I can convert `docs/api_endpoints.md` into an OpenAPI spec and wire a dev-only Swagger UI route for easier testing.

