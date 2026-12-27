# BASSIPROG DIGITAL SOLUTIONS

A Laravel website for BASSIPROG DIGITAL SOLUTIONS, with Blade pages and a validated project-enquiry form.

## Requirements

- PHP 8.3 or later
- Composer
- SQLite (or another Laravel-supported database configured in `.env`)

## Local setup

```powershell
composer install
Copy-Item .env.example .env
php artisan key:generate
New-Item -ItemType File -Force database\database.sqlite
php artisan migrate
php artisan serve
```

Open the URL shown by `php artisan serve`. The contact form stores validated enquiries in the `contact_enquiries` table. Configure your database settings in `.env` before deployment.
