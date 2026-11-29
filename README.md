# AWCC Telecom Management System

An academic, production-oriented telecom management application built with Laravel 13. It combines a public AWCC website with a protected management dashboard for customers, SIM cards, packages, billing, users, contact messages, automation monitoring, and financial reports.

## Verified status

- Framework: Laravel 13.34.0 on PHP 8.3.30
- Database: MySQL 8.4, database `awcc_management`
- Timezone: `Asia/Kabul`
- Roles: Admin, Employee, Customer
- Final automated verification: **100 tests passed, 0 failed, 836 assertions**
- Verification date: 25 November 2026

The test suite uses in-memory SQLite and does not reset or alter the configured MySQL database.

## Main features

- Responsive public website in English, Pashto, and Dari
- Authenticated Admin/Employee dashboard with live MySQL statistics
- Role- and status-based access control
- Customer, SIM card, billing, service, feature, user, and contact-message CRUD
- Customer-to-Service and SIM-to-Service many-to-many relationships
- SIM inactivity and package lifecycle services with simulation-first safety controls
- Scheduled overdue billing detection and duplicate-safe Admin notifications
- CSV, XLSX, server PDF, and browser print reports
- Private Admin profile-photo storage
- Read-only Automation Center with queue and scheduler monitoring
- AWCC blue `#0068B7`, orange `#F58220`, charcoal `#231F20`, white, and black visual system

## Technology stack

- PHP 8.3+, Laravel 13, Eloquent ORM, Blade
- MySQL 8, database sessions/cache/queues
- CSS, JavaScript, responsive SVG charts
- Dompdf and a native Open XML XLSX writer
- PHPUnit 12 and Laravel Pint
- Windows 11 and Laragon for the verified local environment

## Quick installation

```powershell
Set-Location D:\phpLaravel\server
composer install
npm install
Copy-Item .env.example .env
php artisan key:generate
```

Create or select only the existing `awcc_management` database and configure `.env`. Review migration state before applying pending migrations:

```powershell
php artisan migrate:status
php artisan migrate
```

Never use `migrate:fresh`, `migrate:refresh`, `migrate:reset`, or `db:wipe` against an existing project database.

Start the web application:

```powershell
php artisan serve
```

Open `http://127.0.0.1:8000` and use `/manage` for authorized staff.

## Scheduler and queue

Laravel schedules eleven billing/lifecycle tasks. In production, `schedule:run` must execute every minute and a supervised `queue:work` process must remain running. The final audit found the definitions correct, but no matching Windows scheduled task or active PHP queue worker was observed. Six existing `NotifyAdminsOfOverdueBilling` jobs remain pending and must be reviewed before starting a worker.

See [Automation Guide](docs/AUTOMATION_GUIDE.md) for the safe deployment plan.

## Quality commands

```powershell
php artisan test --compact
vendor\bin\pint --test
php artisan view:cache
php artisan route:list --except-vendor
php artisan schedule:list
php artisan migrate:status
composer validate --no-check-publish
git diff --check
```

## Documentation

- [Project Requirements](docs/PROJECT_REQUIREMENTS.md)
- [System Architecture](docs/SYSTEM_ARCHITECTURE.md)
- [Database Design and ERD](docs/DATABASE_DESIGN.md)
- [Automation Guide](docs/AUTOMATION_GUIDE.md)
- [User Manual](docs/USER_MANUAL.md)
- [Installation Guide](docs/INSTALLATION_GUIDE.md)
- [Security Overview](docs/SECURITY_OVERVIEW.md)
- [Final Project Report](docs/FINAL_PROJECT_REPORT.md)
- [Final Comprehensive Audit](docs/FINAL_COMPREHENSIVE_AUDIT.md)
- [University Assessment](docs/UNIVERSITY_ASSESSMENT.md)
- [Pashto Live Demonstration](docs/LIVE_DEMONSTRATION_PS.md)
- [Pashto Presentation Guide](docs/PRESENTATION_GUIDE_PS.md)

## Safety notes

- `.env`, database backups, uploaded profile photos, and secrets must never be committed.
- External SMS/email, real SIM deactivation, and paid package renewal are disabled until verified providers and explicit operational approval exist.
- Historical demo records remain isolated in `automation_demo_bills`; the old manual web/CLI demo runner is intentionally retired.
- Do not process the current queue backlog without reviewing its six jobs.
- English direct PDF export is verified; use browser Print-to-PDF for correctly shaped Pashto/Dari until a complex-script-capable server PDF engine is approved.
