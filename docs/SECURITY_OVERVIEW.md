# Security Overview

## Verified controls

| Area | Implementation |
|---|---|
| Authentication | Laravel session authentication with regenerated session ID after login |
| Passwords | Laravel `hashed` cast and `Password::defaults()` validation |
| Authorization | `auth`, `active`, and strict `role` middleware |
| Admin routes | Users, Automation Center, Admin panel, and package activation protected appropriately |
| CSRF | Laravel web middleware and `@csrf` on state-changing forms |
| Validation | Server-side validation and enumerated status/role values |
| SQL injection | Eloquent/query builder bindings; sort/filter columns allowlisted |
| XSS | Escaped Blade output; raw SVG icon markup comes only from a fixed internal map |
| Sessions | Logout/inactive login invalidates session and regenerates CSRF token |
| Rate limiting | Login 5/min, registration 10/min, contact 5/min, package activation 10/min |
| Reports | CSV formula-injection neutralization; PDF remote resources disabled |
| Uploads | Private local disk; image MIME/size/dimension validation; authenticated owner route |
| Secrets | `.env` ignored; example values contain no real keys |

## Defensive fixes in the final review

1. Public Customer phone numbers are masked while staff views retain complete values.
2. Customer profiles may link only to accounts whose role is Customer.
3. Inactive login attempts now invalidate the session and regenerate the token.
4. Successful registration now preserves the authenticated session and redirects to the public application instead of displaying a login page to an already logged-in user.

## Role matrix

| Capability | Admin | Employee | Customer/Guest |
|---|---:|---:|---:|
| Management dashboard | Yes | Yes | No |
| Operational CRUD | Yes | Yes | No |
| Reports | Yes | Yes | No |
| Users and roles | Yes | No | No |
| Automation Center | Yes | No | No |
| Package activation | Yes | No | No |
| Public pages/contact | Yes | Yes | Yes |

## Production hardening checklist

- Set `APP_ENV=production` and `APP_DEBUG=false`.
- Use HTTPS and `SESSION_SECURE_COOKIE=true`.
- Set a non-root least-privilege MySQL account and strong password.
- Cache configuration/routes only after environment settings are final.
- Keep `.env`, backups, logs, reports, and `storage/app/private` outside public access.
- Configure log rotation, backup encryption, retention, and restore testing.
- Review the existing queue before starting its worker.
- Do not enable SMS/email until credentials, consent, delivery receipts, and failure handling are approved.
- Do not enable real SIM deactivation or paid renewal without verified network/payment integration and authorization.

## Residual risks

- Windows scheduler and queue supervision are not currently observed, so automation is not yet unattended.
- Six old Admin-notification jobs remain pending.
- The university environment uses local HTTP; production requires HTTPS.
- Historical demonstration tables/data remain for audit history and should not be confused with production billing.
