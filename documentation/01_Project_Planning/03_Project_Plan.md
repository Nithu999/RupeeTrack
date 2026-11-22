# Project Plan

## 1. Document Information

| Item               | Description              |
| ------------------ | ------------------------ |
| Project Name       | RupeeTrack               |
| Project Title      | Personal Expense Manager |
| Document Name      | Project Plan             |
| Document ID        | RT-DOC-03                |
| Version            | 1.0                      |
| Status             | Initial Plan             |
| Estimated Duration | 8 Weeks                  |
| Prepared Date      | 22 November 2026         |

---

## 2. Introduction

### 2.1 Purpose

The purpose of this project plan is to define the activities, schedule, resources, milestones, risks, and development approach required to successfully develop the RupeeTrack Personal Expense Manager.

### 2.2 Project Overview

RupeeTrack is a web-based application that allows individuals to record, categorize, and monitor their personal expenses.

The application will be developed using PHP, PostgreSQL, HTML, CSS, and JavaScript.

The project will follow an incremental Software Development Life Cycle approach.

---

## 3. Project Objectives

The main objectives are:

1. Develop a functional personal expense management web application.
2. Implement secure user registration and authentication.
3. Provide expense recording and management functionality.
4. Organize expenses using categories and payment methods.
5. Display daily and monthly expenditure summaries.
6. Implement monthly budget management.
7. Generate basic expense reports.
8. Test and document the completed application.

---

## 4. Project Scope

### 4.1 Included Modules

| Module             | Description                                 |
| ------------------ | ------------------------------------------- |
| Authentication     | User registration, login, and logout        |
| Dashboard          | Expense summaries and recent transactions   |
| Expense Management | Add, view, update, and delete expenses      |
| Categories         | Organize expenses into categories           |
| Payment Methods    | Record the method used for payments         |
| Budget Management  | Define monthly category budgets             |
| Reports            | Display monthly and category-wise summaries |

### 4.2 Excluded Features

The following features are excluded from Version 1.0:

- Bank account integration.
- Automatic SMS transaction extraction.
- Receipt scanning.
- AI-based expense predictions.
- Native mobile applications.
- Automatic financial advice.

---

## 5. Development Methodology

The project will follow an Incremental SDLC approach.

The application will be divided into smaller functional modules.

Each module will be designed, implemented, tested, and integrated progressively.

### Development Process

1. Planning and requirements analysis.
2. System and database design.
3. Module implementation.
4. Module testing.
5. Integration.
6. System testing.
7. Deployment.
8. Maintenance.

This approach allows development progress to be evaluated continuously.

---

## 6. Project Schedule

The initial estimated development duration is eight weeks.

| Week   | SDLC Phase     | Planned Activities                                                |
| ------ | -------------- | ----------------------------------------------------------------- |
| Week 1 | Planning       | Project Charter, Feasibility Study, Project Plan, SRS preparation |
| Week 2 | Design         | Architecture, ERD, database design, UI wireframes                 |
| Week 3 | Implementation | Database connection and authentication                            |
| Week 4 | Implementation | Expense management                                                |
| Week 5 | Implementation | Dashboard and category management                                 |
| Week 6 | Implementation | Budget management and reports                                     |
| Week 7 | Testing        | Functional testing, integration testing, bug fixing               |
| Week 8 | Deployment     | Final deployment, user documentation, GitHub release              |

The schedule is an initial estimate and may be adjusted based on development progress.

---

## 7. Project Milestones

| Milestone                               | Expected Completion |
| --------------------------------------- | ------------------- |
| M1 - Planning Completed                 | End of Week 1       |
| M2 - Requirements and Design Completed  | End of Week 2       |
| M3 - Authentication Completed           | End of Week 3       |
| M4 - Expense Management Completed       | End of Week 4       |
| M5 - Dashboard and Categories Completed | End of Week 5       |
| M6 - Budgets and Reports Completed      | End of Week 6       |
| M7 - Testing Completed                  | End of Week 7       |
| M8 - Project Release                    | End of Week 8       |

---

## 8. Resource Planning

### 8.1 Human Resources

| Role              | Responsibility                          |
| ----------------- | --------------------------------------- |
| Developer         | Design, coding, testing, and deployment |
| Database Designer | Database structure and relationships    |
| Tester            | Test case preparation and testing       |

For this basic project, these responsibilities may be handled by one developer.

### 8.2 Hardware Resources

- Personal computer or laptop.
- Internet connection.
- Sufficient local storage.

### 8.3 Software Resources

| Software           | Purpose                          |
| ------------------ | -------------------------------- |
| Windows 11         | Operating system                 |
| Visual Studio Code | Source code development          |
| XAMPP              | Local Apache and PHP environment |
| PostgreSQL 18      | Database management              |
| pgAdmin 4          | Database administration          |
| Git                | Version control                  |
| GitHub             | Remote repository hosting        |
| Web Browser        | Application testing              |

---

## 9. Risk Management

The following risks have been identified.

| Risk ID | Risk                           | Impact | Mitigation                                                  |
| ------- | ------------------------------ | ------ | ----------------------------------------------------------- |
| R01     | Database connection problems   | High   | Verify PHP PostgreSQL driver and PDO connection early       |
| R02     | Incorrect expense calculations | High   | Implement calculation validation and test cases             |
| R03     | Unauthorized data access       | High   | Implement user ownership checks                             |
| R04     | Data loss                      | High   | Maintain database backups                                   |
| R05     | Scope expansion                | Medium | Keep Version 1.0 requirements controlled                    |
| R06     | Development delays             | Medium | Follow weekly milestones                                    |
| R07     | Security vulnerabilities       | High   | Use password hashing, validation, and parameterized queries |

---

## 10. Quality Management

The application will be evaluated using the following quality considerations:

### Functionality

All essential features should work according to the approved requirements.

### Usability

The interface should be simple and understandable.

### Reliability

The application should handle invalid inputs and unexpected situations appropriately.

### Security

Passwords and personal financial records should be protected.

### Maintainability

The source code should be organized into meaningful modules and documented.

---

## 11. Version Control Strategy

Git will be used to maintain the development history.

GitHub will be used to store the remote project repository.

### Commit Guidelines

Commits should describe meaningful development activities.

Examples:

- `Add RupeeTrack project charter`
- `Add RupeeTrack feasibility study`
- `Add RupeeTrack project plan`
- `Design initial PostgreSQL database schema`
- `Implement user registration`

Documentation and source code should be committed regularly.

---

## 12. Communication and Progress Monitoring

Project progress will be monitored through:

- Weekly milestone reviews.
- Git commit history.
- Project documentation updates.
- Functional testing results.
- Risk and issue tracking.

Each completed module should be reviewed before proceeding to the next major development activity.

---

## 13. Change Management

Any proposed change to the original project scope should be evaluated before implementation.

Changes should be documented with:

- Description of the requested change.
- Reason for the change.
- Expected impact on the project.
- Approval decision.
- Updated project documentation.

Major changes should be reflected in the project plan and requirements documentation.

---

## 14. Project Completion Criteria

RupeeTrack Version 1.0 will be considered complete when:

1. Users can register and log in securely.
2. Users can manage their own expense records.
3. Expenses can be categorized.
4. The dashboard displays correct expenditure summaries.
5. Users can set monthly budgets.
6. Basic expense reports are available.
7. Essential functional and security tests pass.
8. Technical and user documentation is completed.
9. The project is available in its GitHub repository.

---

## 15. Expected Deliverables

| Deliverable           | Description                         |
| --------------------- | ----------------------------------- |
| Project Documentation | SDLC documents                      |
| Database              | PostgreSQL database schema          |
| Source Code           | PHP, HTML, CSS, and JavaScript      |
| Web Application       | Functional RupeeTrack application   |
| Test Documentation    | Test plan and test cases            |
| User Documentation    | Instructions for application users  |
| GitHub Repository     | Source code and development history |

---

## 16. Project Approval

| Item                    | Description      |
| ----------------------- | ---------------- |
| Project Name            | RupeeTrack       |
| Document                | Project Plan     |
| Version                 | 1.0              |
| Estimated Duration      | 8 Weeks          |
| Development Methodology | Incremental SDLC |
| Project Status          | Planning         |
