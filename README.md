# RupeeTrack – Personal Expense Manager

RupeeTrack is a web application for recording and managing personal expenses in Sri Lankan Rupees (LKR). Users can organise expenses by category, set monthly budgets and review their spending through reports.

> **Project status:** Personal learning project – under development. The repository contains the application source code and project documentation. Testing is not yet complete, and the application has not been verified as production-ready.

## Features

The current codebase includes:

- User registration, login and logout.
- A dashboard with expense summaries.
- Add, view, edit and delete expense records.
- Create and manage personal expense categories.
- Choose a payment method for each expense.
- Create, edit and delete monthly category budgets.
- Generate reports for daily, weekly, monthly or custom date ranges.
- View spending summaries by category and payment method.
- Export expense report data as a CSV file.

These features are implemented in the source code, but the full application workflows still need further testing.

## Technology Stack

| Area | Technology |
|---|---|
| Frontend | HTML, CSS, JavaScript |
| Backend | PHP |
| Database | PostgreSQL |
| Database connection | PHP PDO with PDO_PGSQL |
| Local web server | Apache |
| Version control | Git and GitHub |

## How the application is organised

The application uses PHP pages for the user-facing features. Shared files handle database access, session management, authentication and common functions. PostgreSQL stores user accounts, categories, payment methods, expenses and budgets.

Main folders:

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
│   ├── report_helpers.php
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

## Run the project locally

### Requirements

- PHP with the PDO and PDO_PGSQL extensions enabled.
- PostgreSQL.
- Apache.
- A web browser.
- Git (to clone the repository).

### 1. Clone the repository

```bash
git clone https://github.com/Nithu999/RupeeTrack.git
```

### 2. Create the PostgreSQL database

Create an empty database named `rupeetrack` using pgAdmin or the PostgreSQL command line.

Run the SQL file below against that database:

```text
sql/rupeetrack_schema.sql
```

The schema creates the main tables, relationships, constraints, indexes, payment method records and a trigger that adds default expense categories when a new user is registered.

### 3. Configure the database connection

Copy `config/database.example.php` and create a local file named:

```text
config/database.local.php
```

Update the values in that file to match your PostgreSQL setup:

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

Keep your real database password private. Do not commit `database.local.php` or other files containing credentials.

### 4. Configure the application URL

Open `config/app.php` and update `BASE_URL` to match the folder where you placed the project under your Apache web root.

The repository currently contains a local folder-specific value, so this setting will normally need to be changed on another computer.

### 5. Start the application

Start Apache and PostgreSQL. Place the project in your Apache web root and open its `public` directory in your browser.

For example, if the project folder is directly inside the web root:

```text
http://localhost/RupeeTrack/public/
```

The exact URL depends on your local folder and `BASE_URL` setting.

## Database overview

The database schema defines five main tables:

| Table | Purpose |
|---|---|
| `users` | Stores user account details |
| `categories` | Stores each user's expense categories |
| `payment_methods` | Stores available payment methods |
| `expenses` | Stores expense records |
| `budgets` | Stores monthly category budgets |

The schema uses primary keys, foreign keys, unique constraints, check constraints and indexes. Expense and budget amounts use PostgreSQL `NUMERIC` columns.

## Security-related implementation

The codebase includes several security-related measures:

- PDO is used for database connections, and prepared statements are used in the report queries inspected.
- Session-based login checks protect pages that require authentication.
- CSRF token generation and verification helpers are included.
- Output-escaping and session-cookie settings are included in shared helper code.
- Database credentials are kept in a separate local configuration file.

These measures do not mean the application has passed a complete security audit. The testing documentation records remaining review work, so the application should not be used with real financial information or deployed publicly without further testing and review.

## Testing status

The repository includes a database connection test at:

```text
tests/test_database.php
```

It also includes a test plan, test cases and a test execution report under `documentation/05_Testing/`.

**Testing is incomplete.** The test execution report identifies areas that still need evidence or further review, including complete report and CSV-export workflows, output-escaping checks and parts of the security review. The database test checks whether the application can connect to PostgreSQL; it does not test every application feature.

## Project documentation

The `documentation/` folder contains project planning, requirements, system design, database design, diagrams, testing documents and security-review material.

## Current scope and limitations

The project focuses on manually entered personal expenses and basic monthly budgeting. The initial scope does not include:

- Direct bank account integration.
- Automatic transaction extraction from SMS messages.
- Receipt scanning using OCR.
- AI-based financial recommendations.
- Automatic bank transaction synchronisation.
- Native Android or iOS applications.

## Learning and development

I developed this project as a way to practise PHP web development and working with a relational database. It has helped me explore user authentication, database relationships, CRUD operations, session handling and report generation.

I used AI tools to assist with parts of the implementation. I am continuing to review the code, understand how the different parts work and improve the application. The project is still a learning project, and I do not claim that every part is production-ready.

## Possible next improvements

- Complete and record end-to-end tests for the main user workflows.
- Review authentication, authorisation and input validation.
- Improve error handling and user feedback.
- Add screenshots or a short demonstration after verifying the interface.
- Test the installation steps on a clean development environment.

---

**Repository:** [Nithu999/RupeeTrack](https://github.com/Nithu999/RupeeTrack)
