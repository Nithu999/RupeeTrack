# UI / UX Wireframes

## 1. Document Information

| Item | Description |
|---|---|
| Project | RupeeTrack |
| Document ID | RT-DES-05 |
| Version | 1.0 |
| Status | Low-Fidelity Design Draft |

## 2. Design Goals

- Keep the interface simple for a personal finance application.
- Make the main actions easy to find.
- Display amounts in LKR.
- Provide consistent navigation across authenticated pages.
- Show clear validation and success/error messages.
- Support desktop, tablet and mobile layouts.

## 3. Shared Authenticated Layout

```text
+---------------------------------------------------------------+
| RupeeTrack                                      User | Logout |
+----------------------+----------------------------------------+
| Dashboard            |                                        |
| Expenses             |             PAGE CONTENT               |
| Categories           |                                        |
| Budgets              |                                        |
| Reports              |                                        |
|                      |                                        |
+----------------------+----------------------------------------+
|                         Footer                                |
+---------------------------------------------------------------+
```

On small screens, the sidebar may collapse into a menu button.

## 4. Login Page

```text
+---------------------------------------+
|               RupeeTrack              |
|          Personal Expense Manager     |
|                                       |
|  Email                                |
|  [_______________________________]    |
|                                       |
|  Password                             |
|  [_______________________________]    |
|                                       |
|  [             Log In             ]   |
|                                       |
|  New user? Create an account          |
+---------------------------------------+
```

## 5. Registration Page

```text
+---------------------------------------+
|             Create Account            |
|                                       |
|  Full name                            |
|  [_______________________________]    |
|  Email                                |
|  [_______________________________]    |
|  Password                             |
|  [_______________________________]    |
|                                       |
|  [          Create Account         ]   |
|  Already registered? Log in           |
+---------------------------------------+
```

## 6. Dashboard Page

```text
+---------------------------------------------------------------+
| RupeeTrack                                      User | Logout |
+----------------------+----------------------------------------+
| Dashboard            | Dashboard                               |
| Expenses             |                                        |
| Categories           | +-------------+ +-------------+        |
| Budgets              | | Today's     | | This Month  |        |
| Reports              | | LKR 0.00    | | LKR 0.00    |        |
|                      | +-------------+ +-------------+        |
|                      | +-------------+                        |
|                      | | Transactions|                        |
|                      | | 0           |                        |
|                      | +-------------+                        |
|                      |                                        |
|                      | Category Breakdown  | Recent Expenses  |
|                      | [Chart]              | Date/Amount      |
+----------------------+----------------------------------------+
```

## 7. Expense List Page

```text
+---------------------------------------------------------------+
| Expenses                                      [+ Add Expense]  |
|                                                               |
| From [date] To [date] Category [All v] [Apply] [Reset]         |
|                                                               |
| Date       Category       Description       Payment   Amount  |
| ---------- -------------- ----------------- --------- ------- |
| ...                                                          |
|                                                               |
|                         [Previous] [Next]                      |
+---------------------------------------------------------------+
```

## 8. Add / Edit Expense Form

```text
+-----------------------------------------------+
| Add Expense                                   |
|                                               |
| Amount (LKR)     [________________________]   |
| Category         [Select category        v]   |
| Payment method   [Select payment method  v]   |
| Expense date     [YYYY-MM-DD             ]    |
| Description      [________________________]   |
|                  [________________________]   |
|                                               |
| [Save Expense]  [Cancel]                     |
+-----------------------------------------------+
```

## 9. Categories Page

```text
+---------------------------------------------------------------+
| Categories                                  [+ Add Category]   |
|                                                               |
| Category name       Type          Action                      |
| Food & Groceries    Default       Edit*                       |
| Transport           Default       Edit*                       |
| My category         Custom        Edit | Delete               |
+---------------------------------------------------------------+
```

`*` Product decision to confirm: predefined categories should not be renamed or deleted by users. Users can manage their own custom categories. If the requirement is to allow editing defaults, update the requirements and design accordingly.

## 10. Budgets Page

```text
+---------------------------------------------------------------+
| Monthly Budgets                            [+ Set Budget]      |
| Month [November 2026 v]                                        |
|                                                               |
| Category       Budget       Spent        Remaining   Status    |
| Food           LKR 20,000   LKR 12,000   LKR 8,000   Within    |
| Transport      LKR 8,000    LKR 9,000    -LKR 1,000  Exceeded  |
+---------------------------------------------------------------+
```

## 11. Reports Page

```text
+---------------------------------------------------------------+
| Expense Reports                                                |
| Month [November 2026 v]  From [date] To [date] [Generate]      |
|                                                               |
| Total expenses: LKR 0.00                                      |
|                                                               |
| [Monthly trend chart]       [Category breakdown chart]         |
|                                                               |
| Expense summary table                                         |
+---------------------------------------------------------------+
```

## 12. UI Validation and Accessibility

- Every input must have a visible label.
- Required fields must be identified.
- Validation errors should appear near the relevant field.
- Do not rely on color alone to communicate budget status.
- Confirm before deleting an expense or custom category.
- Use readable contrast, keyboard-accessible controls and responsive layouts.
- Format money consistently with two decimal places and the LKR label.
