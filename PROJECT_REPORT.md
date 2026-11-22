# AWCC Telecom Services Management System — Project Report

## 1. Project Title

AWCC Telecom Services Management System

## 2. Abstract

This project is a web-based telecom operations system developed with Laravel 13. It combines a public website with protected customer, SIM card, billing, service, feature, user, and message management; live database analytics; report exports; scheduled billing automation; and English, Pashto, and Dari localization.

## 3. Introduction

Telecom operations depend on consistent customer, service, SIM, and billing information. This application centralizes those records in a relational database and provides role-appropriate interfaces for operational work and reporting.

## 4. Problem Statement

Manual or disconnected records make it difficult to enforce access rules, track outstanding bills, calculate collection performance, and prepare reliable reports. The system addresses these problems through relational storage, validated CRUD workflows, live aggregates, scheduled overdue processing, and exports.

## 5. Objectives

- Build a maintainable Laravel application around real relational data.
- Protect management functions with authentication, status, and role checks.
- Support complete and validated operational CRUD workflows.
- Present useful dashboard metrics and trends.
- Produce filtered reports and automate safe overdue processing.

## 6. Scope

The system covers a public AWCC presentation site, authentication and registration, Admin/Employee management, seven CRUD modules, dashboard analytics, billing reports, scheduled billing tasks, notifications, and three-language presentation. External payment processing and real SMS delivery are outside the implemented scope.

## 7. Technologies Used

PHP 8.3+, Laravel 13, MySQL 8.4, Eloquent ORM, Blade, CSS, JavaScript, Dompdf, Open XML XLSX generation, PHPUnit 12, Composer, npm, Vite, Tailwind tooling, and Laravel Pint.

## 8. System Architecture

The application follows Laravel MVC. Routes map requests to controllers; controllers validate input and coordinate Eloquent models; models define relationships and casts; Blade renders responses. Middleware enforces locale, authentication, active-account status, and roles. Jobs and scheduled callbacks handle billing automation.

## 9. Database Design

The configured database contains 18 tables. User has one optional Customer; Customer has many SIM cards and bills; Customer belongs to many Services through a timestamped pivot; and Billing belongs to an optional Customer while retaining a customer-name snapshot. A unique billing/reminder-date pair deduplicates Admin reminders.

Foreign-key behavior preserves operational data: deleting users nulls linked customer accounts, deleting customers nulls billing/SIM ownership and removes service pivots, and deleting services removes their pivots.

## 10. Authentication and Authorization

Registration creates a Customer-role user and Customer profile inside a transaction. Passwords use Laravel's hashed cast. Login and registration are rate limited. Login regenerates the session; logout invalidates it and renews the CSRF token. Inactive accounts are rejected.

The `/manage` group requires authenticated, active Admin or Employee users. User management and the Admin Panel require Admin. Customers receive HTTP 403 for management resources, while guests are redirected to login.

## 11. System Modules

- Customers: account linkage, service assignment, related records, and table tooling.
- SIM Cards: customer ownership, unique number, type, and status.
- Billing: amount, due date, status normalization, filters, and relationships.
- Services: description, AFN price, status, and customer subscriptions.
- Features: public content and structured point lists.
- Users: Admin-only role/status/password management and self-lockout protection.
- Contact Messages: message lifecycle with New, Read, and Replied states.

## 12. Dashboard and Reporting

The dashboard calculates customer, SIM, service, bill, payment-status, billed amount, paid amount, revenue, and collection-rate values from live queries. Recent bills and four 12-month chart series handle empty data explicitly.

Reports apply validated date, payment-status, and customer filters consistently to rows and totals. CSV uses UTF-8 and formula-injection protection; XLSX uses Open XML; PDF uses Dompdf with remote resources disabled.

## 13. Security Features

CSRF protection, request validation, allowlisted roles/statuses/formats/sort columns, password hashing, hidden credentials, route throttling, authentication/status/role middleware, secure session lifecycle, mass-assignment allowlists, CSV formula protection, and restricted PDF resources are implemented.

## 14. Testing Methodology

The automated suite uses in-memory SQLite and Laravel feature tests for authentication, authorization, relationships, CRUD behavior, filters, pagination, dashboard calculations, exports, billing rules, scheduler registration, notification deduplication, and localization. Read-only MySQL metadata, route, migration, configuration, scheduler, Composer, Pint, and Git checks supplement the suite.

## 15. Results

On 19 November 2026, 64 tests passed with 599 assertions. All five migrations were applied, 67 application routes registered, and four daily tasks appeared in the scheduler. Composer validation and Git's diff check passed. No destructive database command or live notification dispatch was used.

## 16. Limitations

Package Management is represented by Services. Currency Management, database-backed System Settings, and dedicated Activity Logs are not implemented. Payment timestamps are not stored, so monthly revenue uses bill creation month. Real email/SMS delivery and final cross-device evidence remain outside automated verification.

## 17. Conclusion

The system demonstrates a stable Laravel application with relational design, role-based security, complete operational modules, live analytics, exports, automation, localization, responsive presentation, and substantial regression coverage. It is suitable for university submission after final screenshots and a presentation-machine smoke test.

## 18. Future Improvements

Add rubric-required package/currency/settings/activity modules, payment timestamps and transaction references, password reset and optional email verification, browser end-to-end and accessibility tests, report retention policies, and approved notification gateways.
