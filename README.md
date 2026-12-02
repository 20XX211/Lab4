<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework.

In addition, [Laracasts](https://laracasts.com) contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

You can also watch bite-sized lessons with real-world projects on [Laravel Learn](https://laravel.com/learn), where you will be guided through building a Laravel application from scratch while learning PHP fundamentals.

## Agentic Development

Laravel's predictable structure and conventions make it ideal for AI coding agents like Claude Code, Cursor, and GitHub Copilot. Install [Laravel Boost](https://laravel.com/docs/ai) to supercharge your AI workflow:

```bash
composer require laravel/boost --dev

php artisan boost:install
```

Boost provides your agent 15+ tools and skills that help agents build Laravel applications while following best practices.

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

## Lab 4: CRUD Operations Setup & Verification
# Campus Events Management System (SSW3308 - Lab 4: CRUD Operations)

A Laravel 12 web application for managing campus events and participant registrations, featuring full CRUD operations, MySQL database persistence, pessimistic locking (`lockForUpdate`), database transactions, and automated feature tests.

## Environment & Tech Stack

- **PHP**: 8.2+
- **Laravel**: 12.x
- **Database**: MySQL 8.x
- **Frontend**: Blade Templates, Bootstrap 5.3

## Features Implemented

- **Events CRUD**: Create, read, update, and delete events with server-side validation and confirmation prompts.
- **Event Registration**: Participants can register for published events with real-time remaining seat calculation.
- **Data Integrity & Concurrency Control**:
  - Database-level foreign key (`CASCADE` on delete) and composite unique constraint (`event_id`, `email`).
  - Transaction-wrapped registration (`DB::transaction` + `lockForUpdate`) to prevent duplicate registrations and over-capacity bookings.
- **Automated Feature Tests**: Comprehensive test suite covering page rendering, full CRUD lifecycle, duplicate/full-capacity rejection, and transaction rollback.

## Installation & Setup Instructions

1. **Clone the repository and install dependencies**:
   `git clone <your-github-repository-url>`
   `cd <repository-folder>`
   `composer install`

2. **Configure environment variables**:
   `cp .env.example .env`
   `php artisan key:generate`
   Update the database credentials in `.env`:
   `DB_CONNECTION=mysql`
   `DB_HOST=127.0.0.1`
   `DB_PORT=3306`
   `DB_DATABASE=campus_events`
   `DB_USERNAME=root`
   `DB_PASSWORD=`

3. **Run database migrations and seed sample data**:
   `php artisan migrate:fresh --seed`

4. **Start the local development server**:
   `php artisan serve`
   Visit `http://127.0.0.1:8000` in your browser.

## Verification & Automated Testing

- **Run Lab 4 Feature Tests**:
  `php artisan test --filter=EventCrudTest`

- **Inspect MySQL Schema & Constraints**:
  `php artisan tinker --execute="dump(\Illuminate\Support\Facades\DB::select('SHOW CREATE TABLE events')[0]->{'Create Table'}); dump(\Illuminate\Support\Facades\DB::select('SHOW CREATE TABLE registrations')[0]->{'Create Table'});"`

