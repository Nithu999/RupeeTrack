# UML and Process Diagrams

## 1. Document Information

| Item | Description |
|---|---|
| Project | RupeeTrack |
| Document ID | RT-DES-04 |
| Version | 1.0 |
| Status | Design Draft |

## 2. Use-Case Overview

```mermaid
flowchart LR
    Guest([Guest])
    User([Registered User])
    subgraph RT[RupeeTrack]
      Register((Register))
      Login((Log in))
      Logout((Log out))
      Dashboard((View dashboard))
      Expense((Manage expenses))
      Category((Manage own categories))
      Budget((Manage monthly budgets))
      Report((View reports))
    end
    Guest --> Register
    Guest --> Login
    User --> Logout
    User --> Dashboard
    User --> Expense
    User --> Category
    User --> Budget
    User --> Report
```

## 3. Activity Diagram — Add Expense

```mermaid
flowchart TD
    A([Start]) --> B[Open Add Expense page]
    B --> C[Enter amount, category, payment method, date and optional description]
    C --> D[Submit form]
    D --> E{Input valid?}
    E -- No --> F[Show validation errors]
    F --> C
    E -- Yes --> G{Category belongs to current user?}
    G -- No --> H[Reject request]
    H --> C
    G -- Yes --> I[Insert expense using PDO prepared statement]
    I --> J{Insert successful?}
    J -- No --> K[Show safe error message and log details]
    J -- Yes --> L[Show success message]
    K --> M([End])
    L --> M
```

## 4. Sequence Diagram — Login

```mermaid
sequenceDiagram
    actor User
    participant Browser
    participant PHP as PHP Application
    participant DB as PostgreSQL

    User->>Browser: Enter email and password
    Browser->>PHP: Submit login form
    PHP->>PHP: Validate input
    PHP->>DB: Find user by normalized email
    DB-->>PHP: User record and password hash
    PHP->>PHP: password_verify()
    alt Credentials valid
        PHP->>PHP: Regenerate session ID and set user_id
        PHP-->>Browser: Redirect to dashboard
        Browser-->>User: Show dashboard
    else Credentials invalid
        PHP-->>Browser: Generic login error
        Browser-->>User: Show error message
    end
```

## 5. Sequence Diagram — Save Expense

```mermaid
sequenceDiagram
    actor User
    participant Browser
    participant PHP as PHP Application
    participant DB as PostgreSQL

    User->>Browser: Complete expense form
    Browser->>PHP: Submit form with CSRF token
    PHP->>PHP: Check session and CSRF token
    PHP->>PHP: Validate amount, date and required fields
    PHP->>DB: Verify category belongs to session user
    DB-->>PHP: Ownership result
    PHP->>DB: Insert expense with session user_id
    DB-->>PHP: Insert result
    PHP-->>Browser: Redirect with success/error message
    Browser-->>User: Display result
```

## 6. Notes

- These diagrams describe intended behavior, not source-code implementation.
- The current authenticated user's ID must come from the server-side session.
- Never trust a user ID supplied by a browser form or URL.
- Use POST for state-changing operations and CSRF protection.
