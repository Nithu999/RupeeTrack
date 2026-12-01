# 05 – Database Testing

## Objective
Verify database constraints, relationships, and data integrity.

## Database objects
- `users`
- `categories`
- `payment_methods`
- `expenses`
- `budgets`
- `login_attempts` (authentication rate-limiting support)

## Test cases

| ID | Test | Expected result | Actual result | Status |
|---|---|---|---|---|
| DB-01 | Verify expected tables exist | Required tables are present | | NOT TESTED |
| DB-02 | Verify user email uniqueness | Duplicate email rejected case-insensitively | | NOT TESTED |
| DB-03 | Verify default-category trigger | New user receives nine default categories | | NOT TESTED |
| DB-04 | Verify expense amount constraint | Zero/negative amount cannot be stored | | NOT TESTED |
| DB-05 | Verify budget amount constraint | Zero/negative amount cannot be stored | | NOT TESTED |
| DB-06 | Verify budget month constraint | Month is stored as first day of month | | NOT TESTED |
| DB-07 | Verify expense-category ownership | Expense cannot reference another user's category | | NOT TESTED |
| DB-08 | Verify foreign-key restrictions | Restricted referenced rows cannot be deleted | | NOT TESTED |
| DB-09 | Verify user deletion cascade in disposable DB | Related user-owned records cascade as defined | | NOT TESTED |
| DB-10 | Verify unique monthly category budget | Duplicate user/category/month budget rejected | | NOT TESTED |

## Safe testing guidance
- Prefer SELECT queries for inspection.
- Do not run DELETE, TRUNCATE, or DROP against real project data.
- Use a disposable test database for destructive constraint tests.
- Never include database passwords in this document.

## Evidence
Record the SQL query or pgAdmin operation, observed result, and screenshot/output filename.
