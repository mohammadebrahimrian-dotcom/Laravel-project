# Installation Guide

## Requirements

- Windows 11 and Laragon, or equivalent environment
- PHP 8.3 with PDO MySQL, fileinfo, GD, mbstring, OpenSSL, XML, and Zip
- Composer 2, Node.js/npm, MySQL 8
- Project directory `D:\phpLaravel\server`

## Install dependencies

```powershell
Set-Location D:\phpLaravel\server
composer install
npm install
Copy-Item .env.example .env
php artisan key:generate
```

## Configure environment

Set these values in `.env` without committing the file:

```dotenv
APP_NAME="AWCC Telecom Management System"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://127.0.0.1:8000
APP_TIMEZONE=Asia/Kabul

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=awcc_management
DB_USERNAME=<local-user>
DB_PASSWORD=<local-password>

QUEUE_CONNECTION=database
CACHE_STORE=database
SESSION_DRIVER=database
```

Keep lifecycle production actions and external delivery flags disabled unless explicitly approved.

## Database

Use only `awcc_management`. For an existing installation:

```powershell
php artisan migrate:status
```

Apply only pending migrations after backup and review:

```powershell
php artisan migrate
```

Never execute `migrate:fresh`, `migrate:refresh`, `migrate:reset`, `db:wipe`, or unreviewed seeding against the existing database.

## Build and run

The application currently serves browser-ready assets from `public`. For source asset development:

```powershell
npm run build
```

Start locally:

```powershell
php artisan serve
```

Open:

- Public: `http://127.0.0.1:8000`
- Management: `http://127.0.0.1:8000/manage`
- Automation: `http://127.0.0.1:8000/manage/automation` (Admin only)

## First Admin

Register a normal account, then use the secure hidden prompt locally:

```powershell
php artisan awcc:make-admin admin@example.com
```

This command changes the selected existing account to active Admin. Confirm the intended account before use.

## Verification

```powershell
php artisan migrate:status
php artisan route:list --except-vendor
php artisan schedule:list
php artisan test --compact
vendor\bin\pint --test
php artisan view:cache
composer validate --no-check-publish
```

Expected verified result for this submission: 100 tests, 100 passed, 0 failed, 836 assertions.

## Production preparation

- Use `APP_ENV=production`, `APP_DEBUG=false`, HTTPS, secure cookies, and least-privilege database credentials.
- Run `php artisan optimize` only after environment configuration is final.
- Back up database and uploaded private files.
- Configure scheduler/worker only after reviewing the six pending queue jobs.
- Ensure `storage` and `bootstrap/cache` are writable by the application account.
