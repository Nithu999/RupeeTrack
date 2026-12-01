# 03 – Functional Testing Checklist

## Authentication
- [ ] Register a new test account.
- [ ] Try registering with an already-used email.
- [ ] Log in with valid credentials.
- [ ] Try an incorrect password.
- [ ] Log out.
- [ ] Open a private page while logged out.

## Expenses
- [ ] Create an expense with valid data.
- [ ] Verify it appears in the list.
- [ ] Edit it and verify updated values.
- [ ] Delete a disposable test expense.
- [ ] Verify the deleted expense is no longer listed.
- [ ] Test invalid amounts and date (see `02_Test_Cases.md`).

## Categories
- [ ] Verify default categories.
- [ ] Create a custom category.
- [ ] Try creating a duplicate category.
- [ ] Edit a custom category.
- [ ] Verify default categories cannot be changed or deleted.
- [ ] Delete a disposable custom category that is not in use.

## Budgets
- [ ] Create a monthly budget.
- [ ] Verify it appears in the list.
- [ ] Verify spent and remaining values.
- [ ] Edit the budget.
- [ ] Delete a disposable test budget.
- [ ] Test invalid amount and month inputs.

## Dashboard
- [ ] Verify dashboard loads after login.
- [ ] Compare totals with expense records.
- [ ] Verify monthly summaries.
- [ ] Verify budget summaries.

## Reports
- [ ] Open reports.
- [ ] Test available date filters.
- [ ] Compare report totals with expense records.
- [ ] Export CSV and inspect the downloaded file.

## Test safety
Use disposable test records. Do not delete existing `Uni` category, its `Batch Photo` expense, or its December 2026 budget unless you explicitly decide to do so.
