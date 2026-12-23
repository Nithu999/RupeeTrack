# RupeeTrack — Personal Expense Manager

RupeeTrack is a web-based personal expense management application designed to help users record and organize daily expenses in Sri Lankan Rupees (LKR). It includes features for managing expense categories, setting monthly budgets, and reviewing spending summaries and reports.

> **Project status:** Personal project — currently under development. The repository contains the application source code and project documentation. The application has not been independently deployed or verified as production-ready.

## Features

The current source code includes pages and supporting logic for:

- User registration, login and logout.
- Dashboard with expense summaries.
- Adding, viewing, editing and deleting expense records.
- Managing expense categories.
- Selecting payment methods.
- Creating and managing monthly category budgets.
- Viewing expense reports and exporting report data.
- Session-based authentication and CSRF token helpers.

Feature availability and behaviour should be checked in the running application; the presence of source files does not by itself mean every workflow has been fully tested.

## Technology Stack

| Area | Technology |
|---|---|
| Frontend | HTML, CSS, JavaScript |
| Backend | PHP |
| Database | PostgreSQL |
| Database access | PHP PDO (PDO_PGSQL) |
| Charts | Chart.js (project documentation) |
| Local development server | Apache |
| Version control | Git and GitHub |

## Project Structure

```text
RupeeTrack/
├── assets/
│   ├── css/
│   └── js/
├── config/
│   ├── app.php
│   ├── database.php
│   └── database.example.php
├── documentation/
│   ├── 01_Project_Planning/
│   ├── 02_Requirements/
│   ├── 03_System_Design/
│   ├── 05_Testing/
│   └── 14_Security_Review/
├── includes/
│   ├── auth.php
│   ├── functions.php
│   ├── header.php
│   └── footer.php
├── public/
│   ├── auth/
│   ├── budgets/
│   ├── categories/
│   ├── expenses/
│   ├── reports/
│   ├── dashboard.php
│   └── index.php
├── sql/
│   └── rupeetrack_schema.sql
└── tests/
    └── test_database.php
```

## Local Setup

The following is a starting guide for running the project locally. The exact steps may need adjustment for your PHP, Apache and PostgreSQL installation.

### Prerequisites

- PHP with the PDO and PDO_PGSQL extensions enabled.
- PostgreSQL.
- Apache (for example, through XAMPP).
- A web browser.
- Git (optional, for cloning the repository).

### 1. Clone the repository

```bash
git clone https://github.com/Nithu999/RupeeTrack.git
```

Open the project folder in your development environment.

### 2. Create the database

Create a PostgreSQL database named `rupeetrack`.

Then run the SQL schema file:

```text
sql/rupeetrack_schema.sql
```

You can execute this file using pgAdmin or the PostgreSQL command-line tools.

### 3. Configure the database connection

Use `config/database.example.php` as the configuration reference. Create the local configuration file expected by `config/database.php`:

```text
config/database.local.php
```

Set the correct host, port, database name, username and password for your local PostgreSQL installation. Do not commit real database passwords or other secrets.

Example configuration:

```php
<?php

return [
    'host' => 'localhost',
    'port' => '5432',
    'database' => 'rupeetrack',
    'username' => 'postgres',
    'password' => 'your_local_password',
];
```

### 4. Configure the application URL

Check `config/app.php` and update `BASE_URL` to match the location where you place the project under your Apache web root.

The current value in the repository is configured for a local folder named `MY_PROJECTS_2026_NOV/RupeeTrack`, so it may need changing on another computer.

### 5. Start the application

Start Apache and PostgreSQL, then open the project's `public` directory through your local web server. For example, if the project is placed at the Apache document root under `RupeeTrack`, the URL may be:

```text
http://localhost/RupeeTrack/public/
```

Adjust the URL to match your local folder and `BASE_URL` configuration.

## Database Overview

The initial database design describes five main tables:

| Table | Purpose |
|---|---|
| `users` | Registered user accounts |
| `categories` | Expense categories owned by users |
| `payment_methods` | Available payment methods |
| `expenses` | Expense transactions |
| `budgets` | Monthly category budgets |

The schema uses primary keys, foreign keys, constraints and indexes to support data integrity and user-owned records. Monetary values are stored using PostgreSQL `NUMERIC` types and displayed as LKR.

## Security and Data Handling

The codebase includes session-based authentication helpers and CSRF token generation/verification. Database access is handled through PDO, and the database configuration is separated from the example configuration.

These code-level measures should not be interpreted as a complete security audit. Before using real financial information or deploying the application, review authentication, authorization, input validation, session settings, error handling and database permissions.

## Testing

A database test file is available at:

```text
tests/test_database.php
```

The repository also contains testing documentation under `documentation/05_Testing/`. Test the application locally with your own database configuration before relying on any feature.

## Project Documentation

Additional planning, requirements, design and testing documents are available in the `documentation/` directory, including:

- Project charter and feasibility study.
- Software Requirements Specification (SRS).
- Functional and non-functional requirements.
- System architecture and database design.
- Entity Relationship Diagram (ERD) and UML diagrams.
- Test plan, test cases and testing reports.

## Scope and Limitations

The initial project scope focuses on manually entered personal expenses and basic budgeting. The project documentation lists the following as outside the initial scope:

- Direct bank account integration.
- Automatic SMS transaction extraction.
- Receipt scanning using OCR.
- AI-based financial recommendations.
- Automatic bank transaction synchronization.
- Native Android or iOS applications.

## Learning and Development

This personal project is helping me learn web application development. It has given me an opportunity to work with PHP, PostgreSQL, database relationships, authentication flows and the structure of a multi-page web application.

Some implementation work was completed with the assistance of AI tools. I am continuing to review the code, understand the design decisions and improve my ability to explain and maintain the application.

## Future Improvements

Possible future improvements include:

- Complete end-to-end testing of the main user workflows.
- Improve validation and user-facing error messages.
- Review security and access-control behaviour.
- Add screenshots and a short demonstration.
- Improve installation instructions after testing them on a clean environment.

---

**Repository:** [Nithu999/RupeeTrack](https://github.com/Nithu999/RupeeTrack)
