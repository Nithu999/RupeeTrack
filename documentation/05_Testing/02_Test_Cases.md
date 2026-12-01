# 02 – Test Cases

Execute each test and fill in Actual Result, Status, and Evidence. Do not assume a test passed merely because the code appears correct.

## A. Authentication

| ID | Test scenario | Action | Expected result | Actual result | Status |
|---|---|---|---|---|---|
| AUTH-01 | Register valid account | Enter valid name, email, password | Account is created | | NOT TESTED |
| AUTH-02 | Duplicate email | Reuse registered test email | Registration is rejected | | NOT TESTED |
| AUTH-03 | Invalid email | Enter malformed email | Validation rejects email | | NOT TESTED |
| AUTH-04 | Valid login | Use test account credentials | User is logged in | | NOT TESTED |
| AUTH-05 | Incorrect password | Use valid email and wrong password | Login is rejected | | NOT TESTED |
| AUTH-06 | Logout | Use logout action | Session ends | | NOT TESTED |
| AUTH-07 | Private page while logged out | Open dashboard URL directly | Redirect or access denied | | NOT TESTED |

## B. Expenses

| ID | Test scenario | Test data / action | Expected result | Actual result | Status |
|---|---|---|---|---|---|
| EXP-01 | Create valid expense | Enter valid details | Expense is saved | | NOT TESTED |
| EXP-02 | Negative amount | `-100` | Rejected | | PASS – user reported test complete; retain evidence |
| EXP-03 | Zero amount | `0` | Rejected | | PASS – user reported test complete; retain evidence |
| EXP-04 | Non-numeric amount | `abc` | Rejected | | PASS – user reported test complete; retain evidence |
| EXP-05 | More than two decimals | `100.999` | Rejected | | PASS – user reported test complete; retain evidence |
| EXP-06 | Invalid calendar date | `2026-02-30` | Rejected | | PASS – user reported test complete; retain evidence |
| EXP-07 | Edit expense | Change an owned expense | Updated values displayed | | NOT TESTED |
| EXP-08 | Delete expense | Delete disposable test expense | Expense removed | | NOT TESTED |
| EXP-09 | Access another user's expense | Use another account's expense ID | Record not disclosed or modified | | PASS – selected cross-user test reported complete |

## C. Categories

| ID | Test scenario | Action | Expected result | Actual result | Status |
|---|---|---|---|---|---|
| CAT-01 | Default categories | Register a test account | Nine default categories created | | NOT TESTED |
| CAT-02 | Create custom category | Enter new category name | Category created for current user | | NOT TESTED |
| CAT-03 | Duplicate category | Reuse name for same user | Duplicate rejected | | NOT TESTED |
| CAT-04 | Edit custom category | Change owned custom category | Category updated | | NOT TESTED |
| CAT-05 | Protect default category | Attempt edit/delete | Operation prevented | | NOT TESTED |
| CAT-06 | Access another user's category | Use another account's category ID | Record not disclosed or modified | | PASS – selected cross-user test reported complete |

## D. Budgets

| ID | Test scenario | Test data / action | Expected result | Actual result | Status |
|---|---|---|---|---|---|
| BUD-01 | Create valid budget | Valid category, month, positive amount | Budget saved | | NOT TESTED |
| BUD-02 | Negative amount | `-500` | Rejected | | PASS – user reported test complete |
| BUD-03 | Zero amount | `0` | Rejected | | PASS – user reported test complete |
| BUD-04 | Invalid month | `2026-13` | Rejected | | PASS – user reported test complete |
| BUD-05 | Duplicate monthly budget | Same user/category/month | Duplicate prevented | | NOT TESTED |
| BUD-06 | Edit budget | Change owned budget | Budget updated | | NOT TESTED |
| BUD-07 | Delete budget | Delete disposable test budget | Budget removed | | NOT TESTED |
| BUD-08 | Access another user's budget | Use another account's budget ID | Record not disclosed or modified | | PASS – selected cross-user test reported complete |

## E. Dashboard and Reports

| ID | Test scenario | Action | Expected result | Actual result | Status |
|---|---|---|---|---|---|
| DASH-01 | Dashboard loads | Login and open dashboard | Dashboard loads | | NOT TESTED |
| DASH-02 | Expense totals | Compare dashboard with expense records | Totals are consistent | | NOT TESTED |
| DASH-03 | Budget summary | Compare spent and remaining values | Values are correct | | NOT TESTED |
| REP-01 | Open reports | Select reporting period | Report loads | | NOT TESTED |
| REP-02 | Date filters | Select custom date range | Results match range | | NOT TESTED |
| REP-03 | CSV export | Export report | CSV downloads with expected data | | NOT TESTED |

## F. Technical Checks

| ID | Test | Expected result | Actual result | Status |
|---|---|---|---|---|
| TECH-01 | PHP syntax checks | No syntax errors | | NOT TESTED – user reported command completed; output not retained |
| TECH-02 | Prepared statements | User input is bound as parameters | | PARTIALLY REVIEWED |
| TECH-03 | CSRF runtime test | Missing/invalid token is rejected | | NOT TESTED – code calls reviewed |
| TECH-04 | XSS escaping review | User-controlled output is escaped | | NOT TESTED – review skipped |
