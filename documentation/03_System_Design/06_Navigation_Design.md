# Navigation Design

## 1. Document Information

| Item | Description |
|---|---|
| Project | RupeeTrack |
| Document ID | RT-DES-06 |
| Version | 1.0 |
| Status | Design Draft |

## 2. Navigation Structure

```mermaid
flowchart TD
    Start([Open RupeeTrack]) --> Auth{Authenticated?}
    Auth -- No --> Login[Login]
    Login -->|New user| Register[Register]
    Register --> Login
    Login -->|Valid credentials| Dashboard[Dashboard]
    Auth -- Yes --> Dashboard
    Dashboard --> Expenses[Expenses]
    Dashboard --> Categories[Categories]
    Dashboard --> Budgets[Budgets]
    Dashboard --> Reports[Reports]
    Expenses --> Add[Add Expense]
    Expenses --> Edit[Edit Expense]
    Expenses --> View[View / Filter Expenses]
    Categories --> ManageCat[Add / Edit / Delete Custom Category]
    Budgets --> ManageBudget[Create / Edit / Delete Budget]
    Reports --> ReportView[Monthly / Category / Date-Range Report]
    Dashboard --> Logout[Logout]
    Expenses --> Logout
    Categories --> Logout
    Budgets --> Logout
    Reports --> Logout
    Logout --> Login
```

## 3. Guest Navigation

A guest can access:
- Login
- Registration

A guest cannot access:
- Dashboard
- Expenses
- Categories
- Budgets
- Reports

Attempting to open a protected page without a valid session redirects the guest to the login page.

## 4. Registered User Navigation

The main navigation menu contains:
1. Dashboard
2. Expenses
3. Categories
4. Budgets
5. Reports
6. Logout

## 5. Page-Level Navigation Rules

| Current Page | Action | Destination |
|---|---|---|
| Login | Create account | Registration |
| Registration | Already registered | Login |
| Login | Successful login | Dashboard |
| Dashboard | Expenses | Expense list |
| Dashboard | Categories | Category list |
| Dashboard | Budgets | Budget list |
| Dashboard | Reports | Reports |
| Expense list | Add Expense | Add expense form |
| Expense list | Edit | Edit expense form |
| Any protected page | Logout | Login |

## 6. Navigation and Authorization

Navigation visibility is not a security control. Every protected PHP page and every state-changing endpoint must independently check the user's authenticated session and record ownership.

## 7. Usability Rules

- Keep the main navigation consistent across authenticated pages.
- Show the current page or selected menu item.
- Provide a clear way to return from forms to the relevant list.
- After a successful create/update/delete operation, show a status message and redirect to a sensible page.
- Preserve safe filter selections when navigating between expense list pages where practical.
