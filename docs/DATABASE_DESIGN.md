# Database Design

## Verified database

- MySQL 8.4.3
- Database `awcc_management`
- All 10 migrations reported `Ran`
- Verification was read-only; existing records were not changed.

## ERD

```mermaid
erDiagram
    USERS ||--o| CUSTOMERS : owns
    CUSTOMERS ||--o{ SIMCARDS : has
    CUSTOMERS ||--o{ BILLINGS : receives
    CUSTOMERS ||--o{ CUSTOMER_SERVICE : subscribes
    SERVICES ||--o{ CUSTOMER_SERVICE : assigned
    SIMCARDS ||--o{ SERVICE_SIMCARD : activates
    SERVICES ||--o{ SERVICE_SIMCARD : package
    USERS ||--o{ AUTOMATION_AUDIT_LOGS : acts
    BILLINGS ||--o{ BILLING_REMINDER_CYCLES : deduplicates
    USERS ||--o{ NOTIFICATIONS : receives

    USERS {
        bigint id PK
        string email UK
        string password
        string phone
        string role
        string status
        string profile_photo_path
    }
    CUSTOMERS {
        bigint id PK
        bigint user_id FK_UK
        string name
        string phone
        string email
    }
    SIMCARDS {
        bigint id PK
        bigint customer_id FK
        string number UK
        string type
        string status
        timestamp last_activity_at
        timestamp last_activity_verified_at
        boolean automatic_inactivation_exempt
    }
    SERVICES {
        bigint id PK
        string name
        decimal price
        string status
    }
    BILLINGS {
        bigint id PK
        bigint customer_id FK
        string customer_name
        decimal amount
        string status
        date due_date
        timestamp notified_at
    }
    CUSTOMER_SERVICE {
        bigint customer_id FK
        bigint service_id FK
    }
    SERVICE_SIMCARD {
        bigint simcard_id FK
        bigint service_id FK
        timestamp activated_at
        timestamp expires_at
        boolean auto_renew
        string status
        timestamp expiration_warning_sent_at
    }
    BILLING_REMINDER_CYCLES {
        bigint billing_id FK
        date reminder_date
    }
    AUTOMATION_AUDIT_LOGS {
        string category
        string event_type
        string deduplication_key UK
        json before_state
        json after_state
        timestamp occurred_at
    }
```

## Relationships and constraints

- User `hasOne` Customer; linked Customer accounts are restricted to the Customer role.
- Customer `hasMany` SIM cards and billings.
- Customer `belongsToMany` Services through `customer_service`.
- Simcard `belongsToMany` Services through `service_simcard` with lifecycle pivot fields.
- `users.email` and `simcards.number` are unique.
- `customers.user_id` is nullable and unique.
- Customer-Service and SIM-Service pairs are unique.
- Billing reminder `(billing_id, reminder_date)` and automation `deduplication_key` values are unique.
- Ownership foreign keys use `SET NULL` where history must survive; dependent pivot/cycle rows use `CASCADE`.

## Live integrity snapshot — 25 November 2026

| Table | Rows |
|---|---:|
| users | 20 |
| customers | 21 |
| simcards | 15 |
| services | 15 |
| customer_service | 3 |
| service_simcard | 0 |
| billings | 14 |
| contact_messages | 9 |
| features | 14 |
| automation_audit_logs | 27 |
| automation_demo_bills | 8 |
| notifications | 6 |
| billing_reminder_cycles | 6 |
| jobs | 6 |
| failed_jobs | 0 |

Integrity checks found zero orphan Customers, SIMs, or Billings; zero duplicate SIM numbers; zero invalid roles, user statuses, or billing statuses; and zero negative billing amounts.

## Billing calculations

- Total bills: 14
- Total billed: 39,992.91 AFN
- Paid revenue: 23,340.01 AFN
- Pending/Overdue outstanding: 16,652.90 AFN

Dashboard and reports query live `billings`. Revenue is Paid only; outstanding is Pending plus Overdue. Report arithmetic normalizes monetary values to cents before presenting two-decimal AFN totals.
