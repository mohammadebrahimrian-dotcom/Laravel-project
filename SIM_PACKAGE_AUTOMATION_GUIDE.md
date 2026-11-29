# AWCC SIM & Package Lifecycle Automation

## 1. Architecture

The lifecycle module extends the existing AWCC Laravel application without replacing the current SIM, customer, service, billing, authentication, or authorization modules.

The design has five layers:

1. `SimActivityProvider` supplies activity from an explicitly authorized telecom integration.
2. `SimLifecycleService` evaluates verified activity, 75-day warnings, and 90-day dormant candidates.
3. `PackageLifecycleService` manages SIM-to-service subscriptions, warnings, expiration, and verified renewal failures.
4. Unique queued jobs and unique audit keys prevent duplicate processing.
5. The Admin-only Automation Center displays configuration, statistics, audit history, and an in-memory university simulation.

The default provider is `NullSimActivityProvider`. It returns no events. Until a real provider is installed, allowlisted, and explicitly enabled, real SIM activity is not imported.

## 2. Database design

Three additive migrations were applied to the existing `awcc_management` MySQL database after a verified backup on 2026-11-21.

### SIM lifecycle columns

`2026_11_21_020000_add_lifecycle_fields_to_simcards_table.php` adds:

- `last_activity_at`
- `last_activity_source`
- `last_activity_verified_at`
- `inactivity_warning_sent_at`
- `dormant_candidate_at`
- `inactivation_approved_at`
- `inactivation_approved_by`
- `inactivated_at`
- `inactivation_reason`
- `automatic_inactivation_exempt`

Existing SIMs receive no inferred activity date and remain protected because the exemption defaults to `true`.

### SIM-package pivot

`2026_11_21_020100_create_service_simcard_table.php` creates `service_simcard` with:

- SIM and service foreign keys
- activation and expiration timestamps
- auto-renew preference
- lifecycle status
- renewal and warning timestamps
- renewal failure reason
- timestamps
- a unique SIM/service pair

The existing `customer_service` table remains unchanged.

### Audit history

`2026_11_21_020200_create_automation_audit_logs_table.php` creates an append-only operational history with category, event, source, simulation/production mode, actor, subject, before/after state, metadata, and a unique deduplication key.

## 3. Exact implementation files

### Models

- `app/Models/Simcard.php`
- `app/Models/Service.php`
- `app/Models/ServiceSimcard.php`
- `app/Models/AutomationAuditLog.php`

### Activity integration and services

- `app/Contracts/SimActivityProvider.php`
- `app/Data/VerifiedSimActivity.php`
- `app/Services/SimActivity/NullSimActivityProvider.php`
- `app/Services/AutomationAuditLogger.php`
- `app/Services/SimLifecycleService.php`
- `app/Services/PackageLifecycleService.php`
- `app/Providers/AppServiceProvider.php`

### Jobs and notifications

- `app/Jobs/ProcessSimInactivityWarning.php`
- `app/Jobs/ProcessSimDormantCandidate.php`
- `app/Jobs/ProcessPackageExpirationWarning.php`
- `app/Jobs/ProcessPackageExpiration.php`
- `app/Jobs/GenerateLifecycleAuditReport.php`
- `app/Notifications/SimLifecycleAdminNotification.php`
- `app/Notifications/PackageLifecycleAdminNotification.php`

### Commands, routes, and UI

- `app/Console/Commands/RunSimPackageLifecycleDemo.php`
- `app/Http/Controllers/AutomationCenterController.php`
- `app/Http/Controllers/SimcardController.php`
- `app/Http/Controllers/SimcardPackageController.php`
- `routes/console.php`
- `routes/web.php`
- `resources/views/manage/automation.blade.php`
- `resources/views/simcards/show.blade.php`
- `public/css/management.css`

### Configuration and tests

- `config/awcc_lifecycle.php`
- `.env.example`
- `tests/Feature/SimPackageLifecycleTest.php`
- `tests/Feature/AutomationCenterTest.php`

## 4. Scheduled jobs

All schedules use `Asia/Kabul`, `onOneServer()`, and `withoutOverlapping()`.

| Time | Command/job | Purpose |
|---|---|---|
| 01:00 | `awcc:sim-activity-validate` | Validate activity from the authorized provider |
| 01:15 | `awcc:sim-inactivity-warnings` | Queue 75-day warning evaluations |
| 01:30 | `awcc:sim-dormant-candidates` | Queue 90-day candidate evaluations without deactivation |
| 02:00 | `awcc:package-expiration-reminders` | Queue expiration-warning evaluations |
| 02:15 | `awcc:package-expire` | Evaluate package expiry without payment actions |
| 23:40 | `awcc:lifecycle-audit-report` | Generate the lifecycle audit CSV |

The existing billing schedules are unchanged.

## 5. Safety controls

- The default mode is `simulation`.
- All production lifecycle flags default to `false`.
- Existing SIMs default to automatic-inactivation exemption.
- `updated_at` is never used as telecom activity.
- Activity requires production mode, an enabled import flag, an allowlisted source, and a source reference.
- A verified activity event clears pending warning, dormant, and approval state.
- Activity never automatically reactivates an inactive SIM.
- There is no scheduled real-SIM deactivation job.
- Email and SMS delivery default to disabled.
- Admin alerts use Laravel database notifications only.
- Auto-renew never charges a balance, extends expiry, or sets `last_renewed_at` without a future verified payment integration.
- Expiration processing affects only `service_simcard`, never the SIM itself.
- Unique queued jobs, row locks, and audit keys prevent duplicate work.
- Package activation and lifecycle demo routes are Admin-only and rate-limited.

## 6. Production versus simulation

### Simulation

Simulation evaluates the same thresholds and records simulation decisions when explicitly invoked, but does not change SIM warning/candidate fields or package status.

The web university demo writes only `simulation`-labeled events to `automation_audit_logs`. It does not create or update SIM, Service, Customer, Billing, User, or package-subscription records.

### Production

Production mutation requires both:

1. `AWCC_LIFECYCLE_MODE=production`
2. The individual feature flag for that action

Verified SIM activity additionally requires an installed provider whose source appears in `AWCC_SIM_AUTHORIZED_ACTIVITY_SOURCES`.

Real SIM deactivation remains unavailable even when warning and dormant detection are enabled.

## 7. University live demonstration

The migrations are applied, so the live demonstration is available:

```powershell
cd D:\phpLaravel\server
php artisan serve
```

1. Sign in with an active Admin account.
2. Open `http://127.0.0.1:8000/manage/automation`.
3. Show the Billing Automation, SIM Lifecycle, Package Lifecycle, Queue Health, and Audit History sections.
4. Point out that mode is `Simulation`, automatic inactivation is disabled, and SMS/email/paid renewal are disabled.
5. Explain that the page is intentionally read-only: the retired manual simulation button and command cannot label a manual run as automatic.
6. Show the timestamped scheduler/queue execution history and the persisted lifecycle audit records already present in `automation_audit_logs`.
7. Open a SIM detail page to demonstrate the SIM ↔ Service `belongsToMany` relationship and lifecycle fields.
8. Run `php artisan schedule:list` to show configured unattended tasks without executing them.
9. Run the isolated lifecycle tests to demonstrate the 75-day warning, 90-day candidate, activity cancellation, expiration, and duplicate prevention without changing MySQL records.

```powershell
php artisan test --filter=SimPackageLifecycleTest
```

The tests use SQLite `:memory:` and do not change production business records.

## 8. Verified results

The implementation and approved live migration were verified:

```text
Laravel Pint: passed
Blade compilation: passed
Focused SIM/package lifecycle tests: 14 passed, 77 assertions
Complete Laravel suite: 100 passed, 836 assertions
Migration dry-runs: passed for all three migrations
Live migration status: Ran in batches 5, 6 and 7
Pre/post protected record fingerprints: unchanged
New service_simcard records: 0
New automation_audit_logs records: 0
```

Tests use SQLite `:memory:` through Laravel `RefreshDatabase`; they do not modify `awcc_management`.

## Migration preview commands used before approval

```powershell
php artisan migrate --pretend --path=database/migrations/2026_11_21_020000_add_lifecycle_fields_to_simcards_table.php
php artisan migrate --pretend --path=database/migrations/2026_11_21_020100_create_service_simcard_table.php
php artisan migrate --pretend --path=database/migrations/2026_11_21_020200_create_automation_audit_logs_table.php
```

The approved migrations were applied individually by path; no destructive migration command was used.
