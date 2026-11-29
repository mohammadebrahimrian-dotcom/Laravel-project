# User Manual

## Public website

Open `http://127.0.0.1:8000`.

- **Home:** project overview and AWCC modules.
- **Features:** supported system capabilities.
- **Customers:** public directory with masked phone numbers.
- **SIM Cards/Billing:** public informational pages.
- **Contact:** validated contact form stored with status `New`.
- **Language:** choose English, پښتو, or دری; Pashto/Dari use RTL.
- **Register:** creates a Customer user and linked Customer profile in one transaction.

## Login and roles

Use `/login` or Staff Login. An account must be `Active`.

- **Admin:** full dashboard, CRUD, users, settings, Automation Center, package activation.
- **Employee:** dashboard, operational CRUD, and reports; no users/Automation Center.
- **Customer:** public pages only. `/manage` correctly returns 403.

## Dashboard

The dashboard shows live Customers, SIMs, Services, Bills, Packages, and Notifications. Charts use actual billing/customer records. Select 3, 6, or 12 months for supported chart filtering.

## CRUD workflow

All management lists support search, safe sorting, filters, pagination, and responsive tables.

1. Open a module from the sidebar.
2. Choose **Add/Create**.
3. Complete required fields and submit.
4. Use **View**, **Edit**, or **Delete** on an existing row.
5. Correct server validation errors if shown.

### Customers

Create a profile with name, phone, email, optional Customer-role account, and optional services. Admin/Employee accounts cannot be linked as customers.

### SIM cards

Assign a unique SIM number, type, status, and optional Customer. The detail page shows linked package subscriptions where the lifecycle schema is available.

### Packages

Admin may activate an active Service for a SIM with activation and optional expiry dates. Activation stores lifecycle data only; it never deducts balance or claims payment.

### Billing

Select Customer, amount, status, and due date. Past-due unpaid bills resolve to Overdue by the shared business rule. Once Paid, the update workflow does not allow accidental reversal.

### Services and Features

Services hold package name, description, AFN price, and status. Features hold title, description, icon key, and line-separated points.

### Users and roles

Admin only. Create or edit Admin, Employee, and Customer users. An Admin cannot remove their own active Admin access or delete their own account.

### Contact messages

Public submissions become `New`. Staff may review and update status to New, Read, or Replied.

## Reports

Open **Reports** and optionally filter by date range, billing status, or Customer search. The same filters apply to displayed rows and totals.

- **CSV:** UTF-8 with spreadsheet formula protection.
- **Excel:** valid `.xlsx` Open XML file.
- **PDF:** downloadable server-rendered report. English output is verified. For correctly shaped Pashto/Dari report text, use the browser Print / Save as PDF workflow until a complex-script-capable server PDF engine is approved.
- **Print:** use the browser print control/layout.

All financial values are labeled in AFN.

## Automation Center

Admin only and read-only. It displays scheduler observation, queue backlog, lifecycle configuration, billing statistics, task calendar, automatic execution history, and production audit events. It has no Run Demo or production-action buttons.

## Profile photo

Open the account menu, choose JPG/PNG/WebP up to 5 MB, and upload. The image is stored privately and displayed as a circular avatar. Use Remove Photo to return to the neutral fallback.

## Common problems

- **403 on `/manage`:** the logged-in account is Customer or not authorized for that Admin-only page.
- **Inactive account:** ask an Admin to review status; do not bypass middleware.
- **Validation error:** correct highlighted fields; entered values are retained where supported.
- **Scheduler/worker not observed:** follow the Automation Guide; do not click manual actions because none exist.
- **MySQL connection refused:** start MySQL in Laragon and confirm `.env`.
