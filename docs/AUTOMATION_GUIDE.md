# Automation Guide

## Current architecture

Laravel Scheduler selects due work; the database queue stores asynchronous jobs; a queue worker executes them. Scheduler and queue events are appended to `storage/logs/automation-executions.jsonl` and displayed read-only at `/manage/automation` for Admin users.

## Registered schedule — Asia/Kabul

| Time | Task | Purpose |
|---|---|---|
| Every minute | `awcc:automation-heartbeat` | Non-destructive scheduler evidence |
| 00:05 | `awcc:billing-update-overdue-statuses` | Normalize overdue billing status |
| 01:00 | `awcc:sim-activity-validate` | Validate authorized telecom activity |
| 01:15 | `awcc:sim-inactivity-warnings` | Evaluate 75-day warnings |
| 01:30 | `awcc:sim-dormant-candidates` | Identify 90-day candidates; no deactivation |
| 02:00 | `awcc:package-expiration-reminders` | Exact three-calendar-day reminders |
| 02:15 | `awcc:package-expire` | Expire eligible packages if enabled |
| 08:00 | `awcc:notify-due-bills` | Optional customer due reminders |
| 08:00 | `awcc:notify-overdue-admins` | Deduplicated Admin in-app reminders |
| 23:40 | `awcc:lifecycle-audit-report` | Daily lifecycle audit CSV |
| 23:55 | `awcc:daily-billing-report` | Daily billing CSV |

Tasks use overlap locks; lifecycle tasks also use single-server locks. Notification jobs use unique IDs and database deduplication rows/keys.

## Verified safety configuration

- Lifecycle mode: simulation
- Activity import: disabled
- SIM warnings/dormant processing: disabled
- Automatic SIM inactivation: disabled
- Package warning/expiration processing: disabled
- Paid automatic renewal: disabled
- External email and SMS: disabled
- Database notifications: supported

Only verified activity from an allowlisted provider may influence SIM lifecycle logic. `updated_at` is never interpreted as usage.

## Current operational finding

The PHP executable exists at:

```text
C:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe
```

No matching Windows scheduler task or active PHP worker was observed during the final audit. The database queue contains six unattempted `NotifyAdminsOfOverdueBilling` jobs and zero failed jobs. Review those six records before enabling a worker; this audit intentionally did not process them.

## Proposed Windows Scheduler task

Create only after operational approval. Configure a task named `AWCC Laravel Scheduler`:

- Trigger: repeat every 1 minute indefinitely
- Program: `C:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe`
- Arguments: `artisan schedule:run`
- Start in: `D:\phpLaravel\server`
- Run whether the user is logged on or not
- Do not start a second instance
- Restart on failure

Equivalent administrator command:

```powershell
schtasks /Create /TN "AWCC Laravel Scheduler" /SC MINUTE /MO 1 /TR "\"C:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe\" \"D:\phpLaravel\server\artisan\" schedule:run" /F
```

Review the command and account permissions before execution.

## Queue worker plan

Use a supervised startup task or a Windows service wrapper. Recommended worker command:

```powershell
Set-Location D:\phpLaravel\server
& "C:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe" artisan queue:work database --sleep=3 --tries=3 --timeout=90 --max-time=3600
```

The supervisor should restart the process after its one-hour `--max-time` exit and after machine reboot. Do not start it until the six queued jobs have been reviewed.

## Safe university demonstration

The previous manual `awcc:automation-demo` runner and web Run Demo buttons are intentionally retired. Historical records remain isolated in `automation_demo_bills` and are not production billing records.

Use this safe demonstration:

1. Open `/manage/automation` as Admin and show that it is read-only.
2. Run `php artisan schedule:list` to show exact tasks and times.
3. Run `php artisan awcc:billing-overdue-notifications` without `--dispatch`; it is a read-only preview.
4. Run the isolated tests:

```powershell
php artisan test --compact tests\Feature\AutomationCenterTest.php
php artisan test --compact tests\Feature\AutomationExecutionHistoryTest.php
php artisan test --compact tests\Feature\SimPackageLifecycleTest.php
```

5. Explain that tests use in-memory SQLite and do not touch `awcc_management`.
6. Do not run `queue:work`, `schedule:run`, or the `--dispatch` option during the presentation unless separately approved.

## Troubleshooting

- `Scheduler not observed`: verify the Windows task, working directory, PHP path, cache database, and execution log permissions.
- `Queue worker not observed`: verify the supervised process and database queue connection.
- Pending jobs increase: stop dispatching, inspect job classes, and check worker/logs.
- Duplicate notification: verify unique job ID plus `billing_reminder_cycles` or lifecycle deduplication key.
- MySQL connection refused: start MySQL in Laragon before serving requests or running workers.
