# AWCC Telecom Management System — Official University Assessment

**Assessment date:** 2026-11-25
**Framework:** Laravel 13.34.0 / PHP 8.3.30
**Database verified:** `awcc_management` (MySQL 8.4.3)
**Assessment basis:** source inspection, route and schema inspection, isolated automated tests, safe scheduler execution, and real PDF/XLSX file validation.

## Result

| Section | Official requirement | Verified implementation and evidence | Mark |
|---|---|---|---:|
| Authentication & Authorization | Login, Register and Logout | Named GET/POST routes in `routes/web.php`; `LoginController::authenticate`, `register`, and `logout`; passwords use `Hash`; sessions regenerate on login/logout. Covered by `ExampleTest::test_active_admin_can_log_in_and_log_out` and registration tests. | 1/1 |
| Authentication & Authorization | User Roles | `User` supports Admin, Employee, and Customer roles; role/status validation is enforced by controllers and database-backed users. Customer registration creates only a Customer account and linked profile. | 1/1 |
| Authentication & Authorization | Middleware | The `/manage` group uses `auth`, `active`, and `role:Admin,Employee`. `EnsureUserIsActive` and `EnsureUserHasRole` enforce state and exact allowed roles. Aliases are registered in `bootstrap/app.php`. | 1/1 |
| Authentication & Authorization | Permissions and Access Control | User management, Admin panel, Automation Center, and package activation have stricter Admin-only rules. Guests redirect to login; Customers and unauthorized Employees receive 403. Feature tests cover every role boundary. | 1/1 |
| Dashboard & Data Tables | Dashboard Statistics | `DashboardController::__invoke` calculates customers, SIMs, services, bills, statuses, revenue, collection rate, packages, notifications, and automation status from database queries. `resources/views/manage/dashboard.blade.php` renders the results. | 1/1 |
| Dashboard & Data Tables | Charts and Graphs | Real monthly revenue, bill counts, customer growth, billing status, SIM status, and collection-rate datasets are produced by `DashboardController` and rendered by the dashboard chart JavaScript. No demonstration-only statistics are substituted. Dashboard aggregation tests cover real records and empty states. | 1/1 |
| Dashboard & Data Tables | Search and Filtering | `App\Support\TableQuery`, resource controllers, and report filters implement server-side search, whitelist filters, due-date ranges, period filters, and validated status values. Tests cover customer, SIM, billing, and report filters. | 1/1 |
| Dashboard & Data Tables | Pagination and Sorting | `TableQuery::paginate` restricts sortable columns/direction, uses ten-row Laravel pagination, and preserves query parameters. Customers, SIMs, bills, services, users, features, and messages use the shared pattern. Tests verify order and pagination query preservation. | 1/1 |
| Models & Relationships | Database Migrations | Ten migrations are in `database/migrations`; all are recorded as `Ran` in `awcc_management`. They define primary keys, foreign keys, unique constraints, notification tables, lifecycle fields, pivot tables, and audit logs. | 1/1 |
| Models & Relationships | Eloquent Models | Models exist for User, Customer, Simcard, Service, Billing, Feature, ContactMessage, ServiceSimcard, AutomationAuditLog, and AutomationDemoBill, with fillable fields, casts, scopes, factories, and typed relationships. | 1/1 |
| Models & Relationships | One-to-One / One-to-Many | User ↔ Customer is an inverse one-to-one profile association. Customer → Simcards and Customer → Billings are one-to-many; Simcard/Billing belong to Customer. Foreign-key behavior and relationship isolation are tested. | 1/1 |
| Models & Relationships | Many-to-Many | Genuine telecom package subscriptions use `service_simcard`: FK `simcard_id`, FK `service_id`, unique pair, lifecycle fields and timestamps. `Simcard::services` and `Service::simcards` are reciprocal `belongsToMany` relations using `ServiceSimcard`. `SimcardPackageController::store`, `PackageLifecycleService::activate`, the SIM detail page, scheduled lifecycle jobs, and `SimPackageLifecycleTest` use the relationship in practice. Customer ↔ Service also uses `customer_service`. | 1/1 |
| Automation | Laravel Scheduler | `routes/console.php` registers overdue updates (00:05), due and overdue notifications (08:00), daily report (23:55), lifecycle tasks, audit report, and heartbeat. Tasks use timezone, overlap protection, and appropriate safety flags. `schedule:list` and scheduler tests verify registration. | 1/1 |
| Automation | Queue Jobs and Notifications | Eight queue job classes implement billing and lifecycle work. Billing jobs use `ShouldQueue`; overdue Admin work also uses `ShouldBeUnique`. Laravel database notifications target linked customers or active Admins. Six live queued jobs were inspected as `NotifyAdminsOfOverdueBilling`, attempts 0, and were deliberately not processed. | 1/1 |
| Automation | Automatic billing/report workflows | `awcc:billing-update-overdue-statuses` uses the Billing due-date rule; due/overdue notification jobs recheck state before delivery; `billing_reminder_cycles` prevents same-cycle duplicates; `GenerateDailyBillingReport` writes a daily CSV. Feature tests cover overdue changes, rechecks, notifications, deduplication, and report generation behavior. | 1/1 |
| Automation | Logs and practical demonstration | `AutomationExecutionStore` records timestamp, source, status, runtime, processed count, output/error, queue and job metadata in JSONL. A real safe Scheduler run executed only `awcc:automation-heartbeat` at `2026-11-25T14:43:57+04:30`, returned success, and logged `processed_count: 0`. Automation Center displays scheduler/queue history read-only. | 1/1 |
| Reporting, Export & Testing | Generate Reports | `ReportsController::index` provides validated date/status/customer filtering, exact AFN totals, status summaries, recent bills, and printable output. Reports are available only to authorized management roles. | 1/1 |
| Reporting, Export & Testing | PDF Export | `ReportsController::export('pdf')` uses `barryvdh/laravel-dompdf`, local Blade view `reports/pdf.blade.php`, A4 portrait, remote assets disabled, and an attachment response. A fresh 880,646-byte English PDF opened in Poppler as PDF 1.7, one A4 page, no JavaScript, not encrypted. This is direct server PDF generation. The separate Print button invokes browser Print-to-PDF and is not counted as the direct export. Pashto/Dari complex-script shaping in direct DomPDF is separately recorded as partial. | 1/1 |
| Reporting, Export & Testing | Excel Export | `ReportsController::export('xlsx')` uses `SimpleXlsx` to build a genuine OOXML ZIP workbook with workbook relationships and worksheet XML. A generated 2,651-byte XLSX opened successfully through `ZipArchive`; required parts existed and parsed as valid XML. CSV export is also provided with UTF-8 BOM and spreadsheet-formula injection protection. | 1/1 |
| Reporting, Export & Testing | Unit / Feature Testing | Final suite: **100 tests passed, 0 failed, 836 assertions**. It covers authentication, roles, middleware, CRUD, relationships, filtering, pagination, dashboard data, reports/exports, automation, lifecycle safety, localization, contact forms, profile photos, and security regressions. | 1/1 |
|  | **Total** | **All official requirements have executable implementation and verification evidence.** | **20/20** |

## Key evidence map

### Authentication and authorization

- Routes: `routes/web.php`
- Authentication: `app/Http/Controllers/LoginController.php`
- Roles: `app/Models/User.php`
- Middleware: `app/Http/Middleware/EnsureUserHasRole.php`, `EnsureUserIsActive.php`
- User permissions: `app/Http/Controllers/UserController.php`
- Tests: `tests/Feature/ExampleTest.php`, `FinalSecurityReviewTest.php`, `AutomationCenterTest.php`

### Dashboard and resource tables

- Dashboard data: `app/Http/Controllers/DashboardController.php`
- Dashboard view: `resources/views/manage/dashboard.blade.php`
- Query helper: `app/Support/TableQuery.php`
- CRUD controllers: Customer, Simcard, Billing, Service, Features, User, and ContactMessage controllers
- Resource routes: `routes/web.php`

### Relationships

- Pivot migration: `database/migrations/2026_11_21_020100_create_service_simcard_table.php`
- Models: `app/Models/Simcard.php`, `Service.php`, `ServiceSimcard.php`
- Practical activation: `app/Http/Controllers/SimcardPackageController.php`
- Business workflow: `app/Services/PackageLifecycleService.php`
- Tests: `tests/Feature/SimPackageLifecycleTest.php`

### Automation

- Scheduler and commands: `routes/console.php`
- Jobs: `app/Jobs/`
- Notifications: `app/Notifications/`
- Duplicate prevention: `billing_reminder_cycles`, unique queue IDs, audit deduplication keys, and lifecycle timestamps
- Execution history: `app/Services/AutomationExecutionStore.php`
- Monitoring page: `app/Http/Controllers/AutomationCenterController.php`, `resources/views/manage/automation.blade.php`
- Tests: `AutomationCenterTest.php`, `AutomationExecutionHistoryTest.php`, `SimPackageLifecycleTest.php`, and billing automation tests in `ExampleTest.php`

### Reports and exports

- Controller: `app/Http/Controllers/ReportsController.php`
- Direct PDF template: `resources/views/reports/pdf.blade.php`
- XLSX writer: `app/Support/SimpleXlsx.php`
- Printable browser report: `resources/views/reports/index.blade.php`
- Export tests: `tests/Feature/ExampleTest.php::test_billing_exports_apply_date_filters_and_include_consistent_totals`

## Missing requirements

No official 20-mark implementation requirement is missing.

The following is an operational deployment limitation, not a missing Laravel feature: Windows Task Scheduler and a supervised queue worker are not currently installed/running continuously. Laravel Scheduler registration, queue jobs, safe execution, and logging are implemented and demonstrable locally. Enabling unattended Windows execution requires separate operational approval because six existing jobs can create real Admin in-app notifications and reminder-cycle records.

Direct server PDF export fully satisfies the PDF-export rubric in English. Pashto/Dari HTML and browser Print-to-PDF render RTL correctly, but DomPDF does not correctly shape every complex Arabic-script glyph; multilingual direct PDF output is therefore partial pending an approved shaping-capable engine.

## Changes made during this assessment

- Corrected one stale test name so it accurately describes the implemented direct PDF download.
- Added this evidence-based assessment report.
- Added a Pashto live-demonstration guide.
- No production controller, model, route, migration, or database record was changed.
- No queue job was processed, and no commit or push was performed.

## Final evaluator conclusion

The project earns **20/20 against the stated rubric**. This score is supported by actual controllers, routes, relationships, database constraints, automation code, generated files, and passing tests—not by visual placeholders. Production deployment of the Windows scheduler/worker remains a separate operations step and must not be confused with the completeness of the assessed Laravel implementation.
