# 01 – Test Plan

## 1. Project Information
- Project: RupeeTrack – Personal Expense Manager
- Phase: Phase 5 – Testing
- Application: Web application
- Backend: PHP
- Database: PostgreSQL
- Development environment: Windows, XAMPP, PHP, PostgreSQL, and a desktop browser

## 2. Objectives
- Verify implemented features against requirements.
- Verify users can access only their own private data.
- Verify data is stored and retrieved correctly.
- Verify application modules work together.
- Identify, record, fix, and retest defects.

## 3. Scope

### In scope
- Registration, login, and logout
- Expense CRUD
- Category CRUD
- Monthly budget CRUD
- Dashboard summaries
- Reports and CSV export
- Input validation and error handling
- Database relationships and constraints
- Cross-user access control

### Out of scope for this phase
- Production deployment testing
- Large-scale load testing
- Formal third-party penetration testing
- External payment gateway testing

## 4. Testing Types
- Functional testing
- Integration testing
- Database testing
- User acceptance testing
- Basic security-related checks performed or planned during development

## 5. Test Environment
| Component | Environment |
|---|---|
| Operating system | Windows |
| Web server / PHP | XAMPP and PHP |
| Database | PostgreSQL |
| Database administration | pgAdmin |
| Browser | Desktop web browser |
| Source control | Git and GitHub |

Record exact versions in the final report.

## 6. Test Data
Use dedicated test accounts and sample records. Include valid and invalid registration inputs, expense amounts and dates, default and custom categories, monthly budgets, and records belonging to multiple test accounts. Never record passwords.

## 7. Entry Criteria
- Main application modules are implemented.
- Database schema is available.
- Application can connect to the database.
- Test accounts can be used.

## 8. Exit Criteria
- Planned test cases are executed or explicitly marked not tested.
- Defects are recorded with severity and status.
- Critical defects are fixed and retested.
- Test execution report is updated.

## 9. Result Definitions
- PASS: Actual result matches expected result.
- FAIL: Actual result differs from expected result.
- BLOCKED: Test cannot be completed because of another issue.
- NOT TESTED: Test has not been executed.
- NOT APPLICABLE: Test does not apply.

## 10. Risks
- Incorrect test data may affect results.
- Environment configuration may differ between machines.
- Browser differences may affect behaviour.
- Testing with only one account may miss ownership problems.

## 11. Responsibilities
The developer/tester prepares test data, executes tests, records evidence, reports defects, fixes defects, and retests.

## 12. Approval
- Prepared by:
- Reviewed by:
- Date:
