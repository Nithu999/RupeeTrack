# 04 – Integration Testing

## Objective
Verify that related RupeeTrack modules work correctly when used together.

| ID | Integration scenario | Procedure | Expected result | Actual result | Status |
|---|---|---|---|---|---|
| INT-01 | Registration and default categories | Register a test account and inspect its categories | Account and default categories are created | | NOT TESTED |
| INT-02 | Expense and category | Create expense under a category | Expense is associated with selected category | | NOT TESTED |
| INT-03 | Expense and payment method | Create expense with payment method | Correct method is stored and displayed | | NOT TESTED |
| INT-04 | Expense and dashboard | Create expense, open dashboard | Dashboard totals reflect expense | | NOT TESTED |
| INT-05 | Expense and budget | Add expense under budgeted category/month | Budget spent/remaining values reflect expense | | NOT TESTED |
| INT-06 | Expense and reports | Create expense and generate matching report | Report includes expense | | NOT TESTED |
| INT-07 | Category deletion restrictions | Attempt to delete category used by expense or budget | Deletion is prevented as designed | | NOT TESTED |
| INT-08 | User isolation | Create records for two accounts and compare pages | Each account sees only its own private records | | PARTIALLY PASSED – selected cross-user ID tests reported complete |

## Execution Record
- Date:
- Tester:
- Test ID:
- Test data:
- Actual result:
- Status:
- Evidence filename:
- Defect ID, if any:
