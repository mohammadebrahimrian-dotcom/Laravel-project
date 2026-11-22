# AWCC Telecom Services Management System

An academic Laravel 13 application for AWCC customer, SIM card, billing, service, feature, user, and contact-message management. It combines a public website with a protected dashboard, live analytics, report exports, scheduled billing automation, and English/Pashto/Dari localization.

## Objectives and main features

- Maintain validated telecom records and Eloquent relationships.
- Enforce Admin, Employee, Customer, and guest access boundaries.
- Provide complete CRUD with search, filters, sorting, pagination, messages, empty states, and responsive tables.
- Display live customer, SIM, service, billing, revenue, collection, and chart data.
- Export filtered CSV, XLSX, and PDF billing reports.
- Run overdue-status updates, deduplicated Admin reminders, optional customer email reminders, and daily report generation.
- Present an AWCC-branded responsive interface with LTR/RTL support.

## Technology stack and requirements

- PHP 8.3+, Laravel 13, and MySQL 8
- Blade, CSS, JavaScript, Dompdf, and Open XML XLSX generation
- PHPUnit 12, Composer, npm, Vite, Tailwind tooling, and Laravel Pint
- Windows 11 with Laragon, or an equivalent PHP/MySQL environment
- Required Laravel extensions, PDO MySQL, and Zip enabled

The configured database name is `awcc_management`.

## Installation

```powershell
composer install
npm install
Copy-Item .env.example .env
php artisan key:generate
```

Create `awcc_management`, configure `.env` for MySQL, and keep `APP_TIMEZONE=Asia/Kabul` for the intended deployment. Never commit `.env`.

Inspect migration state and apply only pending migrations:

```powershell
php artisan migrate:status
php artisan migrate
```

Do not use `migrate:fresh`, `migrate:refresh`, `migrate:reset`, or `db:wipe` on an existing project database.

Register a normal account, then create the first administrator through the secure password prompt:

```powershell
php artisan awcc:make-admin admin@example.com
```

The seeder imports legacy JSON records and adds demonstration records. Review it before running `php artisan db:seed`; do not seed an existing database without approval.

## Starting the application

Run these in separate Laragon terminals:

```powershell
php artisan serve
php artisan queue:work
php artisan schedule:work
```

Open `http://127.0.0.1:8000`. The protected management area is `/manage`. Run `npm run dev` for frontend development or `npm run build` for production assets.

## User roles

- **Admin:** dashboard, all CRUD modules, reports, user management, and Admin panel.
- **Employee:** permitted management modules and reports, excluding user management and Admin panel.
- **Customer:** public application only; management access is forbidden.

Public registration creates a Customer-role user and matching Customer profile in one transaction. Login and registration are throttled. Inactive accounts cannot authenticate or remain in management sessions.

## Reporting

The Reports page applies validated start date, end date, payment status, and customer filters consistently to rows and totals.

- CSV uses UTF-8 and spreadsheet-formula injection protection.
- XLSX uses the Open XML spreadsheet content type.
- PDF uses Dompdf with remote resources disabled.

## Scheduler and notifications

- `00:05` — normalize overdue billing statuses.
- `08:00` — optional customer due-bill email reminders.
- `08:00` — deduplicated database notifications for active Admin users.
- `23:55` — create `storage/app/reports/billing-YYYY-MM-DD.csv`.

Preview overdue candidates without dispatching work:

```powershell
php artisan awcc:billing-overdue-notifications
```

Queue Admin notification jobs only after reviewing the preview:

```powershell
php artisan awcc:billing-overdue-notifications --dispatch
```

Customer email reminders are disabled by default. Enable `AWCC_BILLING_EMAIL_REMINDERS=true` only with an approved mail configuration. The example mailer writes to logs.

## Testing and quality checks

```powershell
php artisan test
php artisan route:list --except-vendor
php artisan migrate:status
php artisan config:show app
php artisan schedule:list
vendor\bin\pint --test
composer validate --no-check-publish
git diff --check
```

Tests use in-memory SQLite and do not reset the configured MySQL database.

## Project structure

```text
app/Http/Controllers     CRUD, authentication, dashboard, and reporting
app/Http/Middleware      active-account, role, and locale middleware
app/Models               Eloquent models and relationships
app/Jobs                 billing reminders and daily reports
database                 migrations, factories, seeder, and legacy source data
public                   browser-ready CSS and JavaScript
resources                Blade templates, translations, and source assets
routes                   web routes, commands, and scheduled tasks
tests                    unit and feature regression tests
```

Submission documentation:

- [Project report](PROJECT_REPORT.md)
- [Final audit checklist](PROJECT_AUDIT.md)
- [Screenshots checklist](SCREENSHOTS_CHECKLIST.md)
