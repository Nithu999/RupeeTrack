# System Architecture

## 1. Document Information

| Item | Description |
|---|---|
| Project | RupeeTrack — Personal Expense Manager |
| Document ID | RT-DES-01 |
| Version | 1.0 |
| SDLC Phase | System Design |
| Status | Design Draft |

## 2. Architecture Style

RupeeTrack will use a simple three-layer web application architecture:

1. Presentation layer — HTML, CSS and JavaScript rendered in the browser.
2. Application layer — PHP handles requests, validation, authentication and business rules.
3. Data layer — PostgreSQL stores user, category, payment method, expense and budget data.

The browser communicates with the PHP application through HTTP requests. PHP accesses PostgreSQL using PDO and the PDO_PGSQL driver. The database is not accessed directly by browser-side JavaScript.

## 3. High-Level Architecture

```mermaid
flowchart TB
    U[Registered User / Guest]
    B[Web Browser]
    P[Apache Web Server]
    APP[PHP Application]
    AUTH[Authentication and Session]
    SVC[Application Services and Validation]
    DAL[Data Access Layer - PDO]
    DB[(PostgreSQL 18)]
    CH[Chart.js]

    U --> B
    B <-->|HTTP requests and HTML responses| P
    P --> APP
    APP --> AUTH
    APP --> SVC
    SVC --> DAL
    DAL <-->|SQL queries| DB
    APP --> CH
    CH --> B
```

## 4. Component Responsibilities

| Component | Responsibility |
|---|---|
| Browser UI | Display pages and collect user input |
| Apache | Serve the PHP application |
| PHP page/controller | Receive requests and select the required operation |
| Authentication/session component | Register, authenticate, authorize and log out users |
| Validation/business logic | Validate inputs and apply expense/budget rules |
| PDO data access | Execute parameterized SQL statements |
| PostgreSQL | Persist records and enforce relational constraints |
| Chart.js | Render dashboard/report charts using data returned by PHP |

## 5. Request Flow

1. A user opens a page in a browser.
2. Apache routes the request to the relevant PHP file.
3. PHP checks whether authentication is required.
4. PHP validates the request data.
5. PHP performs the business operation.
6. PHP uses PDO prepared statements to communicate with PostgreSQL.
7. PostgreSQL returns the result.
8. PHP builds the response and returns HTML (and, where needed, chart data).
9. The browser displays the result.

## 6. Suggested Application Structure

```text
RupeeTrack/
├── assets/
│   ├── css/
│   ├── js/
│   └── images/
├── config/
│   ├── database.php
│   └── app.php
├── includes/
│   ├── auth.php
│   ├── functions.php
│   ├── header.php
│   └── footer.php
├── public/
│   ├── index.php
│   ├── login.php
│   ├── register.php
│   ├── logout.php
│   ├── dashboard.php
│   ├── expenses/
│   ├── categories/
│   ├── budgets/
│   └── reports/
├── sql/
│   └── rupeetrack_schema.sql
├── documentation/
└── README.md
```

This is a proposed structure. The actual folder structure can be adjusted during implementation while preserving the separation of responsibilities. If XAMPP's `htdocs` serves the project root directly, configure Apache's document root or keep sensitive configuration files outside the publicly served directory where practical.

## 7. Security Architecture

- Store password hashes using PHP `password_hash()` and verify with `password_verify()`.
- Regenerate the session ID after successful login.
- Destroy the session during logout.
- Protect every private page with an authentication check.
- Obtain the current user ID from the authenticated session, not from a submitted form field.
- Include the current user's ID in all private-record queries.
- Verify ownership before update or delete operations.
- Use PDO prepared statements for user-supplied values.
- Escape output before rendering it in HTML.
- Use CSRF tokens for state-changing forms.
- Keep database credentials out of source control.
- Display generic errors to users and log technical details privately.

## 8. Deployment View

### Development environment
- Windows 11
- XAMPP Apache
- PHP with PDO_PGSQL enabled
- PostgreSQL 18 running locally
- Modern browser
- Git

### Initial deployment assumption
Version 1.0 is designed and tested first in a local development environment. Public hosting and production server configuration are outside the initial design unless separately approved.

## 9. Design Constraints and Assumptions

- The system uses LKR only.
- Users manually enter expenses.
- The system has no administrator role in Version 1.0.
- Chart.js is used only for visual presentation; calculations are performed by PHP/SQL.
- All dates are stored as PostgreSQL `DATE` values.
- Monetary values use `NUMERIC(12,2)`, not floating-point types.
