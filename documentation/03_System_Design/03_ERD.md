# Entity Relationship Diagram (ERD)

## 1. Document Information

| Item | Description |
|---|---|
| Project | RupeeTrack |
| Document ID | RT-DES-03 |
| Version | 1.0 |
| Status | Design Draft |

## 2. ER Diagram

```mermaid
erDiagram
    USERS ||--o{ CATEGORIES : owns
    USERS ||--o{ EXPENSES : records
    USERS ||--o{ BUDGETS : sets
    CATEGORIES ||--o{ EXPENSES : classifies
    CATEGORIES ||--o{ BUDGETS : limits
    PAYMENT_METHODS ||--o{ EXPENSES : used_for

    USERS {
        bigint user_id PK
        varchar full_name
        varchar email UK
        varchar password_hash
        timestamptz created_at
        timestamptz updated_at
    }

    CATEGORIES {
        bigint category_id PK
        bigint user_id FK
        varchar category_name
        boolean is_default
        timestamptz created_at
    }

    PAYMENT_METHODS {
        smallint payment_method_id PK
        varchar method_name UK
    }

    EXPENSES {
        bigint expense_id PK
        bigint user_id FK
        bigint category_id FK
        smallint payment_method_id FK
        numeric amount
        varchar description
        date expense_date
        timestamptz created_at
        timestamptz updated_at
    }

    BUDGETS {
        bigint budget_id PK
        bigint user_id FK
        bigint category_id FK
        date budget_month
        numeric budget_amount
        timestamptz created_at
        timestamptz updated_at
    }
```

## 3. Relationship Explanation

| Relationship | Cardinality | Explanation |
|---|---|---|
| USERS — CATEGORIES | 1 to many | Each user receives predefined categories and may add custom categories |
| USERS — EXPENSES | 1 to many | A user can record many expenses |
| USERS — BUDGETS | 1 to many | A user can define many monthly budgets |
| CATEGORIES — EXPENSES | 1 to many | A category can classify many expenses |
| CATEGORIES — BUDGETS | 1 to many | A category can have budgets for different months |
| PAYMENT_METHODS — EXPENSES | 1 to many | A payment method can be selected for many expenses |

## 4. Referential Integrity

`expenses` and `budgets` use composite foreign keys `(user_id, category_id)` referencing `categories(user_id, category_id)`. This ensures a record cannot refer to a category owned by a different user.

The ERD represents the logical design. The executable constraints are defined in `sql/rupeetrack_schema.sql`.
