# Software Requirements Specification (SRS)

## 1. Document Information

| Item          | Description                         |
| ------------- | ----------------------------------- |
| Project Name  | RupeeTrack                          |
| Project Title | Personal Expense Manager            |
| Document Name | Software Requirements Specification |
| Document ID   | RT-DOC-04                           |
| Version       | 1.0                                 |
| Status        | Initial Draft                       |
| SDLC Phase    | Requirements Analysis               |

---

## 2. Introduction

### 2.1 Purpose

The purpose of this Software Requirements Specification (SRS) is to define the functional and non-functional requirements of the RupeeTrack Personal Expense Manager.

This document describes the system's intended functionality, users, operating environment, constraints, assumptions, and requirements.

It will serve as a reference for system design, implementation, and testing.

### 2.2 Scope

RupeeTrack is a web-based personal expense management application.

The application will allow registered users to record, organize, manage, and monitor their personal expenses.

The system will provide expense management, category management, payment method selection, monthly budget tracking, dashboard summaries, and basic expense reports.

### 2.3 Intended Audience

This document is intended for:

- Project developer.
- System designer.
- Database designer.
- Software tester.
- Project reviewer.

### 2.4 Definitions and Abbreviations

| Term | Meaning                             |
| ---- | ----------------------------------- |
| SRS  | Software Requirements Specification |
| FR   | Functional Requirement              |
| NFR  | Non-Functional Requirement          |
| UI   | User Interface                      |
| DB   | Database                            |
| CRUD | Create, Read, Update, Delete        |
| LKR  | Sri Lankan Rupee                    |
| PDO  | PHP Data Objects                    |

---

## 3. Overall System Description

### 3.1 Product Perspective

RupeeTrack is a standalone web-based application.

Users will access the application through a web browser.

The application will communicate with a PostgreSQL database through a PHP backend.

### 3.2 Product Functions

The system will provide the following major functions:

1. User registration and authentication.
2. Personal expense management.
3. Expense category management.
4. Payment method selection.
5. Dashboard and expense summaries.
6. Monthly budget management.
7. Basic expense reporting.

### 3.3 User Classes

| User Type       | Description                                                                   |
| --------------- | ----------------------------------------------------------------------------- |
| Registered User | An individual who creates an account and manages personal expenses.           |
| Guest           | A visitor who has not logged in and cannot access personal financial records. |

There is no separate administrator role in Version 1.0.

### 3.4 Operating Environment

The application will initially operate in the following environment:

| Component             | Environment                          |
| --------------------- | ------------------------------------ |
| Operating System      | Windows 11 (development environment) |
| Web Browser           | Modern web browser                   |
| Web Server            | Apache                               |
| Backend               | PHP                                  |
| Database              | PostgreSQL 18                        |
| Database Connectivity | PDO_PGSQL                            |
| Frontend              | HTML, CSS, JavaScript                |

### 3.5 Design and Implementation Constraints

- The application must use PHP for backend development.
- PostgreSQL must be used as the database system.
- PDO must be used for database connectivity.
- The application must support LKR currency.
- Each registered user must access only their own financial records.
- The initial version must remain within the approved project scope.

---

## 4. System Requirements Overview

The system requirements are divided into two major categories:

### 4.1 Functional Requirements

Functional requirements describe the operations and services that the application must provide.

These include authentication, expense management, categories, payment methods, budgets, dashboards, and reports.

Detailed functional requirements are documented in:

`02_Functional_Requirements.md`

### 4.2 Non-Functional Requirements

Non-functional requirements describe the quality attributes and operational constraints of the application.

These include security, usability, performance, reliability, maintainability, and compatibility.

Detailed non-functional requirements are documented in:

`03_Non_Functional_Requirements.md`

---

## 5. Business Rules

The application must follow these initial business rules:

1. A user must register and log in before managing personal expenses.
2. Each expense must belong to one registered user.
3. Each expense must be associated with one category.
4. Each expense must have one payment method.
5. Expense amounts must be greater than zero.
6. Expense dates must be valid dates.
7. Each budget must belong to one user and one expense category.
8. A user cannot create duplicate budgets for the same category and month.
9. Expenses must be included in summaries according to their recorded dates.
10. Users must not access another user's private financial records.
11. All monetary amounts must be recorded in Sri Lankan Rupees (LKR).

---

## 6. Data Requirements

The initial database will contain five primary tables:

| Table           | Purpose                                |
| --------------- | -------------------------------------- |
| users           | Store registered user information.     |
| categories      | Store expense categories.              |
| payment_methods | Store available payment methods.       |
| expenses        | Store individual expense transactions. |
| budgets         | Store monthly category budgets.        |

Detailed database design will be documented during the System Design phase.

---

## 7. Assumptions and Dependencies

### 7.1 Assumptions

- Users have access to a modern web browser.
- Users provide valid registration information.
- Users manually enter their expense transactions.
- Users have basic knowledge of using web applications.
- The application initially uses LKR as its currency.

### 7.2 Dependencies

- PHP runtime.
- Apache web server.
- PostgreSQL database server.
- PDO PostgreSQL extension.
- Web browser.
- Chart.js library for graphical reports.

---

## 8. Limitations

The initial version will not support:

- Automatic bank transaction imports.
- SMS-based expense extraction.
- Receipt image scanning.
- AI-based spending predictions.
- Multiple currencies.
- Native mobile applications.

These features may be considered for future versions.

---

## 9. Acceptance Overview

The application will be considered acceptable when:

1. Users can register, log in, and log out.
2. Users can manage their own expense transactions.
3. Expense categories and payment methods can be selected.
4. The dashboard displays correct expense summaries.
5. Users can create and monitor monthly budgets.
6. Basic expense reports can be generated.
7. Unauthorized access to other users' records is prevented.
8. The application passes the approved test cases.

Detailed acceptance criteria will be established during testing.

---

## 10. Document Approval

| Item        | Description                         |
| ----------- | ----------------------------------- |
| Project     | RupeeTrack                          |
| Document    | Software Requirements Specification |
| Version     | 1.0                                 |
| Status      | Initial Draft                       |
| Next Review | Before System Design                |
