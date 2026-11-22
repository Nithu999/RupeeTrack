# Use Cases

## 1. Document Information

| Item          | Description   |
| ------------- | ------------- |
| Project Name  | RupeeTrack    |
| Document ID   | RT-DOC-07     |
| Document Name | Use Cases     |
| Version       | 1.0           |
| Status        | Initial Draft |

---

## 2. Introduction

### 2.1 Purpose

The purpose of this document is to describe the interactions between users and the RupeeTrack Personal Expense Manager.

It identifies the system actors, use cases, and interaction sequences required to achieve the application's main functions.

### 2.2 Scope

This document covers the use cases included in RupeeTrack Version 1.0.

---

## 3. Actors

An actor represents a person or external entity that interacts with the system.

### 3.1 Guest

A visitor who has not authenticated.

Responsibilities:

- Register an account.
- Log in to an existing account.

### 3.2 Registered User

An authenticated individual who manages personal financial information.

Responsibilities:

- View dashboard.
- Manage expenses.
- View expense categories.
- Manage custom categories.
- Select payment methods.
- Manage monthly budgets.
- Generate expense reports.
- Log out.

---

## 4. Use-Case List

| Use Case ID | Use Case Name              | Primary Actor   |
| ----------- | -------------------------- | --------------- |
| UC-01       | Register Account           | Guest           |
| UC-02       | Log In                     | Guest           |
| UC-03       | Log Out                    | Registered User |
| UC-04       | View Dashboard             | Registered User |
| UC-05       | Add Expense                | Registered User |
| UC-06       | View Expenses              | Registered User |
| UC-07       | Update Expense             | Registered User |
| UC-08       | Delete Expense             | Registered User |
| UC-09       | Manage Categories          | Registered User |
| UC-10       | Select Payment Method      | Registered User |
| UC-11       | Manage Monthly Budget      | Registered User |
| UC-12       | View Budget Usage          | Registered User |
| UC-13       | Generate Expense Report    | Registered User |
| UC-14       | Search and Filter Expenses | Registered User |

---

## 5. Use-Case Diagram

The following diagram illustrates the major interactions between the actors and the system.

```mermaid
flowchart LR
    Guest([Guest])
    User([Registered User])

    subgraph System["RupeeTrack Personal Expense Manager"]
        UC1((Register Account))
        UC2((Log In))
        UC3((Log Out))
        UC4((View Dashboard))
        UC5((Add Expense))
        UC6((View Expenses))
        UC7((Update Expense))
        UC8((Delete Expense))
        UC9((Manage Categories))
        UC10((Select Payment Method))
        UC11((Manage Monthly Budget))
        UC12((View Budget Usage))
        UC13((Generate Expense Report))
        UC14((Search and Filter Expenses))
    end

    Guest --> UC1
    Guest --> UC2

    User --> UC3
    User --> UC4
    User --> UC5
    User --> UC6
    User --> UC7
    User --> UC8
    User --> UC9
    User --> UC10
    User --> UC11
    User --> UC12
    User --> UC13
    User --> UC14
```

---

## 6. Detailed Use-Case Descriptions

### UC-01: Register Account

**Primary Actor:** Guest

**Description:** A new user creates an account in RupeeTrack.

**Preconditions:**

- The user is not logged in.
- The registration page is accessible.

**Main Flow:**

1. The guest opens the registration page.
2. The system displays the registration form.
3. The guest enters their full name, email address, and password.
4. The guest submits the registration form.
5. The system validates the provided information.
6. The system checks whether the email address is already registered.
7. The system securely hashes the password.
8. The system creates the new user account.
9. The system displays a registration success message.

**Alternative Flows:**

- If required fields are missing, the system displays validation errors.
- If the email address is already registered, the system displays an appropriate error.
- If the information is invalid, the system requests corrections.

**Postconditions:**

- A new user account is created successfully.

---

### UC-02: Log In

**Primary Actor:** Guest

**Description:** A registered user authenticates to access the application.

**Preconditions:**

- The user has an existing account.
- The user is not currently authenticated.

**Main Flow:**

1. The user opens the login page.
2. The system displays the login form.
3. The user enters their email address and password.
4. The user submits the form.
5. The system validates the credentials.
6. The system creates an authenticated session.
7. The system redirects the user to the dashboard.

**Alternative Flows:**

- If credentials are incorrect, the system displays an authentication error.
- If required fields are empty, the system displays validation messages.

**Postconditions:**

- The user is authenticated and can access protected application pages.

---

### UC-03: Log Out

**Primary Actor:** Registered User

**Description:** The authenticated user ends their application session.

**Preconditions:**

- The user is logged in.

**Main Flow:**

1. The user selects the logout option.
2. The system terminates the authenticated session.
3. The system redirects the user to the login page.

**Postconditions:**

- The user is logged out.
- Protected pages are no longer accessible through the terminated session.

---

### UC-04: View Dashboard

**Primary Actor:** Registered User

**Description:** The user views a summary of personal expenses.

**Preconditions:**

- The user is authenticated.

**Main Flow:**

1. The user opens the dashboard.
2. The system retrieves the user's expense records.
3. The system calculates today's expenditure.
4. The system calculates the current month's expenditure.
5. The system calculates the number of monthly transactions.
6. The system retrieves category-wise expense summaries.
7. The system displays recent transactions.
8. The dashboard presents the calculated information.

**Postconditions:**

- The user views the latest available expense summary.

---

### UC-05: Add Expense

**Primary Actor:** Registered User

**Description:** The user records a new personal expense.

**Preconditions:**

- The user is authenticated.
- Available categories and payment methods exist.

**Main Flow:**

1. The user opens the expense management page.
2. The user selects the Add Expense option.
3. The system displays the expense form.
4. The user enters the expense amount.
5. The user selects an expense category.
6. The user selects a payment method.
7. The user enters an optional description.
8. The user selects the expense date.
9. The user submits the form.
10. The system validates the expense information.
11. The system stores the expense associated with the authenticated user.
12. The system displays a success message.

**Alternative Flows:**

- If the amount is zero or negative, the system rejects the entry.
- If the date is invalid, the system displays an error.
- If required information is missing, the system requests corrections.
- If saving fails, the system displays an appropriate error message.

**Postconditions:**

- The expense is stored in the database.

---

### UC-06: View Expenses

**Primary Actor:** Registered User

**Description:** The user views previously recorded expenses.

**Preconditions:**

- The user is authenticated.

**Main Flow:**

1. The user opens the expense history page.
2. The system retrieves expenses belonging to the authenticated user.
3. The system displays the expense records.
4. The user can navigate through the available records.

**Postconditions:**

- The user's expense history is displayed.

---

### UC-07: Update Expense

**Primary Actor:** Registered User

**Description:** The user modifies an existing expense.

**Preconditions:**

- The user is authenticated.
- The selected expense belongs to the user.

**Main Flow:**

1. The user opens the expense history.
2. The user selects an expense.
3. The user chooses Edit.
4. The system displays the existing expense information.
5. The user modifies the required fields.
6. The user submits the updated information.
7. The system validates the changes.
8. The system updates the expense record.
9. The system displays a success message.

**Alternative Flows:**

- If the expense does not exist, the system displays an error.
- If the expense belongs to another user, access is denied.
- If the updated information is invalid, the system requests corrections.

**Postconditions:**

- The selected expense is updated.

---

### UC-08: Delete Expense

**Primary Actor:** Registered User

**Description:** The user removes an existing expense record.

**Preconditions:**

- The user is authenticated.
- The selected expense belongs to the user.

**Main Flow:**

1. The user opens the expense history.
2. The user selects an expense.
3. The user chooses Delete.
4. The system requests confirmation.
5. The user confirms the deletion.
6. The system verifies ownership.
7. The system deletes the expense.
8. The system displays a success message.

**Alternative Flows:**

- If the user cancels, the expense remains unchanged.
- If the expense does not belong to the user, deletion is denied.

**Postconditions:**

- The selected expense is deleted.

---

### UC-09: Manage Categories

**Primary Actor:** Registered User

**Description:** The user manages personal expense categories.

**Preconditions:**

- The user is authenticated.

**Main Flow:**

1. The user opens category management.
2. The system displays default and custom categories available to the user.
3. The user chooses to add, edit, or delete a custom category.
4. The system validates the requested operation.
5. The system stores the change.
6. The system displays an appropriate confirmation message.

**Alternative Flows:**

- Duplicate category names are rejected.
- Default categories cannot be modified or deleted by users.
- Categories associated with existing expenses or budgets cannot be deleted.

**Postconditions:**

- The user's category list is updated when the operation succeeds.

---

### UC-10: Select Payment Method

**Primary Actor:** Registered User

**Description:** The user selects a payment method when recording an expense.

**Preconditions:**

- The user is authenticated.
- Available payment methods exist.

**Main Flow:**

1. The user opens the Add Expense form.
2. The system displays available payment methods.
3. The user selects a payment method.
4. The selected method is associated with the expense.

**Postconditions:**

- The expense contains the selected payment method.

---

### UC-11: Manage Monthly Budget

**Primary Actor:** Registered User

**Description:** The user creates, updates, or deletes monthly category budgets.

**Preconditions:**

- The user is authenticated.
- Available expense categories exist.

**Main Flow:**

1. The user opens the budget management page.
2. The system displays existing budgets.
3. The user chooses to create or update a budget.
4. The user selects a category and month.
5. The user enters a budget amount.
6. The system validates the information.
7. The system saves the budget.
8. The system displays a confirmation message.

**Alternative Flows:**

- If the budget amount is zero or negative, the system rejects it.
- If a budget already exists for the same user, category, and month, the system prevents duplicate creation.
- The user can choose to update the existing budget instead.

**Postconditions:**

- The budget information is saved or updated.

---

### UC-12: View Budget Usage

**Primary Actor:** Registered User

**Description:** The user monitors expenditure against monthly budgets.

**Preconditions:**

- The user is authenticated.
- At least one budget exists.

**Main Flow:**

1. The user opens the budget page.
2. The system retrieves the user's monthly budgets.
3. The system calculates expenses for each budget category.
4. The system compares expenditure with budget limits.
5. The system displays the budget amount, spent amount, and remaining amount.
6. The system displays a warning when expenditure exceeds the budget.

**Postconditions:**

- The user can understand their current budget usage.

---

### UC-13: Generate Expense Report

**Primary Actor:** Registered User

**Description:** The user generates a summary of personal expenses.

**Preconditions:**

- The user is authenticated.

**Main Flow:**

1. The user opens the reports page.
2. The user selects a report type.
3. The user selects a month or date range when required.
4. The system retrieves relevant expense records.
5. The system calculates expense totals.
6. The system displays the report.

**Alternative Flows:**

- If no expenses exist for the selected period, the system displays an appropriate message.

**Postconditions:**

- The requested expense report is displayed.

---

### UC-14: Search and Filter Expenses

**Primary Actor:** Registered User

**Description:** The user searches and filters personal expense records.

**Preconditions:**

- The user is authenticated.

**Main Flow:**

1. The user opens the expense history page.
2. The user selects filtering criteria such as category or date range.
3. The user submits the filter.
4. The system retrieves matching records belonging to the user.
5. The system displays the filtered results.

**Alternative Flows:**

- If no matching records exist, the system displays a no-results message.

**Postconditions:**

- The matching expense records are displayed.

---

## 7. Actor and Use-Case Relationships

| Actor           | Associated Use Cases |
| --------------- | -------------------- |
| Guest           | UC-01, UC-02         |
| Registered User | UC-03 to UC-14       |

---

## 8. Security Considerations

1. Only authenticated users can access protected functionality.
2. Every private record operation must verify user ownership.
3. Passwords must never be stored in plain text.
4. Unauthorized access attempts must be rejected.
5. User input must be validated before database operations.

---

## 9. Document Approval

| Item     | Description   |
| -------- | ------------- |
| Project  | RupeeTrack    |
| Document | Use Cases     |
| Version  | 1.0           |
| Status   | Initial Draft |
