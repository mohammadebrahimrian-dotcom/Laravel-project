# System Architecture

## Architectural style

The project follows Laravel MVC with a service/job layer for domain automation.

```mermaid
flowchart LR
    B[Browser] --> R[Laravel Routes]
    R --> M[Auth / Active / Role / Locale Middleware]
    M --> C[Controllers]
    C --> S[Domain Services]
    C --> E[Eloquent Models]
    S --> E
    E --> DB[(awcc_management)]
    C --> V[Blade Views]
    V --> B
    SCH[Laravel Scheduler] --> CMD[Commands and closures]
    CMD --> Q[(Database Queue)]
    Q --> J[Queue Jobs]
    J --> S
    EVT[Scheduler and Queue Events] --> LOG[AutomationExecutionStore]
```

## Layers

- `routes/web.php` defines public routes and the protected `/manage` group.
- `routes/console.php` defines Artisan commands and scheduled tasks.
- Middleware enforces authentication, active status, roles, and locale.
- Resource controllers provide CRUD; dedicated controllers provide dashboard, reports, automation, profile photo, and locale behavior.
- Models define ownership, pivots, casts, constants, and shared billing rules.
- `SimLifecycleService` and `PackageLifecycleService` isolate lifecycle decisions.
- Queue jobs isolate notification, expiry, and report work.
- Blade escapes dynamic content by default; CSS and JavaScript are local assets.

## Module map

| Module | Controller/service | Primary models |
|---|---|---|
| Authentication | `LoginController` | User, Customer |
| Dashboard | `DashboardController` | Customer, Simcard, Service, Billing |
| Customers | `CustomerController` | Customer, User, Service |
| SIM cards | `SimcardController` | Simcard, Customer |
| Packages | `SimcardPackageController`, `PackageLifecycleService` | ServiceSimcard, Simcard, Service |
| Billing | `BillingController` | Billing, Customer |
| Reports | `ReportsController` | Billing, Customer |
| Users | `UserController` | User |
| Contact | `ContactMessageController` | ContactMessage |
| Automation | `AutomationCenterController`, jobs/services | Billing, ServiceSimcard, AutomationAuditLog |

## Authorization flow

```mermaid
flowchart TD
    A[Request /manage] --> B{Authenticated?}
    B -- No --> L[Redirect login]
    B -- Yes --> C{Active?}
    C -- No --> O[Logout and invalidate session]
    C -- Yes --> D{Admin or Employee?}
    D -- No --> F[403]
    D -- Yes --> G{Admin-only route?}
    G -- Employee --> F
    G -- Admin or normal management --> I[Allow]
```

## Deployment boundary

The application registers all schedules, but Windows must invoke `schedule:run` every minute and supervise `queue:work`. Neither runner was observed in the final audit. This is a deployment requirement, not missing Laravel logic.
