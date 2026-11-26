# Database Design

## 1. Document Information

| Item | Description |
|---|---|
| Project | RupeeTrack — Personal Expense Manager |
| Document ID | RT-DES-02 |
| Version | 1.0 |
| Database | PostgreSQL 18 |
| Status | Design Draft |

## 2. Design Overview

The initial database contains five main tables:

1. `users`
2. `categories`
3. `payment_methods`
4. `expenses`
5. `budgets`

The schema uses primary keys, foreign keys, unique constraints, check constraints and indexes to protect data integrity.

## 3. Important Design Decisions

### 3.1 User-owned categories
The requirements include predefined categories and user-created custom categories. Each user will receive their own copies of the predefined categories when their account is created. Any custom category is also associated with that user. Therefore, `categories.user_id` is mandatory.

This permits composite foreign keys from expenses and budgets to `(user_id, category_id)`, preventing a user from attaching another user's category to a record.

### 3.2 Payment methods
The initial payment methods are shared system values. Users can select them but cannot create or modify payment methods in Version 1.0.

### 3.3 Budget month
`budgets.budget_month` stores the first day of the relevant month. For example, a budget for November 2026 is stored as `2026-11-01`. A check constraint enforces this convention.

### 3.4 Monetary precision
Amounts use `NUMERIC(12,2)` to avoid floating-point rounding issues. The application displays the currency as LKR.

## 4. Table Design

### 4.1 users

| Column | Type | Rules | Description |
|---|---|---|---|
| user_id | BIGINT GENERATED ALWAYS AS IDENTITY | PK | User identifier |
| full_name | VARCHAR(100) | NOT NULL | User's full name |
| email | VARCHAR(255) | NOT NULL | Login email |
| password_hash | VARCHAR(255) | NOT NULL | Secure password hash |
| created_at | TIMESTAMPTZ | NOT NULL, default current timestamp | Account creation time |
| updated_at | TIMESTAMPTZ | NOT NULL, default current timestamp | Last update time |

A unique index on `LOWER(email)` prevents duplicate email addresses regardless of letter case.

### 4.2 categories

| Column | Type | Rules | Description |
|---|---|---|---|
| category_id | BIGINT GENERATED ALWAYS AS IDENTITY | PK | Category identifier |
| user_id | BIGINT | NOT NULL, FK to users | Owner |
| category_name | VARCHAR(60) | NOT NULL | Category name |
| is_default | BOOLEAN | NOT NULL, default FALSE | True for a predefined category |
| created_at | TIMESTAMPTZ | NOT NULL, default current timestamp | Creation time |

`(user_id, category_id)` is unique to support ownership-enforcing composite foreign keys. Category names are unique per user without case sensitivity.

### 4.3 payment_methods

| Column | Type | Rules | Description |
|---|---|---|---|
| payment_method_id | SMALLINT GENERATED ALWAYS AS IDENTITY | PK | Payment method identifier |
| method_name | VARCHAR(50) | NOT NULL, UNIQUE | Payment method name |

Initial values: Cash, Debit Card, Credit Card, Bank Transfer and Digital Wallet.

### 4.4 expenses

| Column | Type | Rules | Description |
|---|---|---|---|
| expense_id | BIGINT GENERATED ALWAYS AS IDENTITY | PK | Expense identifier |
| user_id | BIGINT | NOT NULL, FK to users | Owner |
| category_id | BIGINT | NOT NULL | Selected user-owned category |
| payment_method_id | SMALLINT | NOT NULL, FK to payment_methods | Payment method |
| amount | NUMERIC(12,2) | NOT NULL, CHECK > 0 | Expense amount in LKR |
| description | VARCHAR(500) | NULL | Optional description |
| expense_date | DATE | NOT NULL | Date of expense |
| created_at | TIMESTAMPTZ | NOT NULL, default current timestamp | Record creation time |
| updated_at | TIMESTAMPTZ | NOT NULL, default current timestamp | Last update time |

The composite foreign key `(user_id, category_id)` ensures that an expense can only use a category owned by the same user.

### 4.5 budgets

| Column | Type | Rules | Description |
|---|---|---|---|
| budget_id | BIGINT GENERATED ALWAYS AS IDENTITY | PK | Budget identifier |
| user_id | BIGINT | NOT NULL, FK to users | Owner |
| category_id | BIGINT | NOT NULL | Budget category |
| budget_month | DATE | NOT NULL, first day of month | Budget month |
| budget_amount | NUMERIC(12,2) | NOT NULL, CHECK > 0 | Planned amount in LKR |
| created_at | TIMESTAMPTZ | NOT NULL, default current timestamp | Creation time |
| updated_at | TIMESTAMPTZ | NOT NULL, default current timestamp | Last update time |

A unique constraint on `(user_id, category_id, budget_month)` prevents duplicate budgets for the same category and month.

## 5. Relationships

- One user can have many categories.
- One user can have many expenses.
- One user can have many budgets.
- One category can be referenced by many expenses.
- One category can have many budgets across different months.
- One payment method can be used by many expenses.
- Each expense belongs to exactly one user, one category and one payment method.
- Each budget belongs to exactly one user and one category.

## 6. Indexing Strategy

The SQL schema creates indexes for:
- Case-insensitive unique user email.
- Case-insensitive category name per user.
- Expenses by user and date.
- Expenses by user and category.
- Budgets by user and month.

These indexes support login, expense listing, filtering, dashboard summaries and budget lookup.

## 7. Deletion Rules

- Deleting a user cascades to that user's categories, expenses and budgets.
- A category cannot be deleted while expenses or budgets reference it (`RESTRICT`). The PHP application should show a clear message and allow deletion only when it is unused.
- Payment methods referenced by expenses are protected from deletion.
- Version 1.0 does not provide a user-facing account deletion feature unless added to the requirements.

## 8. Business Logic Not Fully Enforced by the Schema

The application must additionally:
- Check that the authenticated user owns the expense/budget being viewed, updated or deleted.
- Use the session user ID in queries.
- Calculate budget usage by summing expenses for the same user, category and calendar month.
- Reject invalid date ranges and invalid form input.
- Use transactions where multiple related database operations must succeed together.

## 9. SQL Implementation

The corresponding PostgreSQL 18 DDL and initial reference data are provided in:

`sql/rupeetrack_schema.sql`
