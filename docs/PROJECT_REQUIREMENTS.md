# Project Requirements

## Introduction and problem

The AWCC Telecom Management System demonstrates how Laravel can organize telecom customer, SIM, package, billing, reporting, and automation data in one secure application. It addresses the inconsistency and limited visibility of disconnected manual records.

## Objectives

1. Centralize AWCC management records in MySQL.
2. Apply Laravel MVC and Eloquent relationships correctly.
3. Provide secure CRUD workflows for authorized staff.
4. Show live operational and financial statistics.
5. Automate repeatable billing and lifecycle checks safely.
6. Support English, Pashto, Dari, LTR, and RTL.
7. Produce exportable and printable reports.
8. Demonstrate security, testing, and maintainable architecture.

## Functional requirements

| ID | Requirement | Verified implementation |
|---|---|---|
| FR-01 | Register and authenticate users | Customer registration, staff/customer login, logout |
| FR-02 | Enforce roles and account status | Admin, Employee, Customer; Active/Inactive middleware |
| FR-03 | Manage customers | Resource CRUD, search, sorting, pagination, service assignment |
| FR-04 | Manage SIM cards | Resource CRUD, unique number, customer ownership |
| FR-05 | Manage services/packages | Service CRUD and SIM-Service lifecycle pivot |
| FR-06 | Manage billing | Validated amounts, statuses, due dates, customer snapshot |
| FR-07 | Manage users | Admin-only CRUD and self-lockout protection |
| FR-08 | Manage contact messages | Public validated submission and staff CRUD |
| FR-09 | Display analytics | Live customer, SIM, service, billing, revenue, chart queries |
| FR-10 | Export reports | CSV, XLSX, PDF, and print layout |
| FR-11 | Schedule billing automation | Overdue status, reminders, Admin notices, daily report |
| FR-12 | Monitor automation | Read-only Admin Automation Center and execution logs |
| FR-13 | Localize UI | English, Pashto, Dari with RTL/LTR switching |
| FR-14 | Upload profile photo | Private validated JPG/PNG/WebP storage with fallback |

## Non-functional requirements

- **Security:** authentication, strict role checks, CSRF, validation, hashing, throttling, escaped output, private files.
- **Reliability:** constraints, transactions, deduplication keys, idempotent jobs, overlap prevention.
- **Performance:** indexed statuses/dates, eager loading, pagination, chunked automation queries.
- **Usability:** responsive layout, accessible labels, visible validation, multilingual content.
- **Maintainability:** Laravel conventions, business services, isolated jobs, documented schedules.
- **Safety:** no real SIM deactivation, external messaging, balance deduction, or paid renewal without verified integration and approval.

## Actors

| Actor | Main access |
|---|---|
| Guest | Public pages, registration, login, contact form |
| Customer | Public authenticated experience; no `/manage` access |
| Employee | Dashboard, operational CRUD, reports; no users or Automation Center |
| Admin | All Employee access plus users, settings, automation monitoring, package activation |

## Acceptance evidence

- 73 application routes registered.
- All 10 migrations report `Ran` in `awcc_management`.
- Final suite: 100 passed, 0 failed, 836 assertions.
- Composer validation, Pint, Blade compilation, and Git whitespace checks passed.
