# Feasibility Study

## 1. Document Information

| Item          | Description              |
| ------------- | ------------------------ |
| Project Name  | RupeeTrack               |
| Project Title | Personal Expense Manager |
| Document Name | Feasibility Study        |
| Document ID   | RT-DOC-02                |
| Version       | 1.0                      |
| Status        | Initial Assessment       |
| Prepared Date | 22 November 2026         |

---

## 2. Introduction

### 2.1 Purpose

The purpose of this feasibility study is to evaluate whether the proposed RupeeTrack Personal Expense Manager can be successfully developed and implemented using the available technologies, resources, and development environment.

This assessment examines the technical, economic, operational, schedule, and legal feasibility of the project.

### 2.2 Project Overview

RupeeTrack is a web-based personal expense management application designed to help individuals record, organize, and monitor their daily expenses.

The system will provide features such as expense management, category management, monthly budget tracking, dashboard summaries, and basic expense reports.

---

## 3. Technical Feasibility

### 3.1 Assessment

The technical feasibility evaluates whether the required technologies, software, hardware, and technical skills are available to develop RupeeTrack.

### 3.2 Proposed Technologies

| Component               | Technology            |
| ----------------------- | --------------------- |
| Frontend                | HTML, CSS, JavaScript |
| Backend                 | PHP                   |
| Database                | PostgreSQL 18         |
| Database Connectivity   | PDO                   |
| Charts                  | Chart.js              |
| Web Server              | Apache                |
| Development Environment | XAMPP                 |
| Database Management     | pgAdmin 4             |
| Code Editor             | Visual Studio Code    |
| Version Control         | Git and GitHub        |
| Operating System        | Windows 11            |

### 3.3 Technical Requirements

The development environment requires:

- A Windows-based computer.
- PHP installed and configured.
- Apache web server.
- PostgreSQL database server.
- PDO PostgreSQL driver enabled in PHP.
- Visual Studio Code or another code editor.
- Git for source code management.
- A modern web browser.

### 3.4 Technical Evaluation

The selected technologies are suitable for developing a basic web-based expense management system.

PHP provides server-side application functionality, while PostgreSQL manages structured financial records.

HTML, CSS, and JavaScript will be used to develop the user interface.

PDO will provide secure communication between PHP and PostgreSQL using parameterized queries.

The selected tools are available for local development without requiring paid software licenses.

### 3.5 Conclusion

The project is technically feasible because the required technologies and development tools are available.

**Status: Feasible**

---

## 4. Economic Feasibility

### 4.1 Assessment

Economic feasibility evaluates whether the project can be developed within the available financial resources.

### 4.2 Estimated Development Costs

| Resource             |      Estimated Cost |
| -------------------- | ------------------: |
| PHP                  |               Rs. 0 |
| PostgreSQL           |               Rs. 0 |
| Visual Studio Code   |               Rs. 0 |
| XAMPP                |               Rs. 0 |
| pgAdmin 4            |               Rs. 0 |
| Git                  |               Rs. 0 |
| Chart.js             |               Rs. 0 |
| Development Hardware |  Existing equipment |
| Internet Access      | Existing connection |

### 4.3 Cost Analysis

The proposed application will use free and open-source technologies.

Development will initially take place on an existing personal computer.

No paid APIs, commercial database licenses, or external development services are required for the initial version.

Hosting and domain registration expenses may arise if the application is deployed publicly in the future. These costs are not included in the initial local development budget.

### 4.4 Conclusion

The project can be developed without significant additional software expenses by using existing hardware and freely available development tools.

**Status: Feasible**

---

## 5. Operational Feasibility

### 5.1 Assessment

Operational feasibility evaluates whether the proposed application can be used effectively by its intended users.

### 5.2 Target Users

The primary target users are individuals who want to manage their personal expenses.

### 5.3 Operational Requirements

The application should:

- Provide a simple and understandable interface.
- Allow users to register and log in.
- Support easy expense entry and management.
- Display understandable expense summaries.
- Provide category-wise expense information.
- Allow users to monitor monthly budgets.
- Protect each user's personal financial records.

### 5.4 User Benefits

RupeeTrack is expected to help users:

- Maintain organized expense records.
- Understand their spending patterns.
- Monitor monthly expenditure.
- Identify major spending categories.
- Manage monthly spending limits.

### 5.5 Conclusion

The application is designed around common personal expense management activities and should be straightforward for ordinary users to operate.

**Status: Feasible**

---

## 6. Schedule Feasibility

### 6.1 Assessment

Schedule feasibility evaluates whether the proposed project can be completed within the estimated development period.

### 6.2 Estimated Duration

The initial development estimate is eight weeks.

| Week   | Planned Activity                           |
| ------ | ------------------------------------------ |
| Week 1 | Project planning and requirements analysis |
| Week 2 | System design and database design          |
| Week 3 | User authentication                        |
| Week 4 | Expense management                         |
| Week 5 | Dashboard and category management          |
| Week 6 | Budget management and reports              |
| Week 7 | Testing and bug fixing                     |
| Week 8 | Deployment and documentation               |

### 6.3 Schedule Evaluation

The project has a limited and clearly defined initial scope.

The selected technologies are suitable for a small web application.

Development will follow an incremental approach, allowing individual modules to be implemented and tested progressively.

The estimated eight-week schedule is reasonable, provided that the project scope remains controlled and development progresses consistently.

### 6.4 Conclusion

The project is expected to be completed within the proposed eight-week development period.

**Status: Feasible**

---

## 7. Legal Feasibility

### 7.1 Assessment

Legal feasibility evaluates whether the project can be developed and operated while respecting relevant software licensing, privacy, and data protection requirements.

### 7.2 Software Licensing

The project will use technologies and libraries according to their applicable licenses.

These include:

- PHP
- PostgreSQL
- Apache
- Chart.js
- Visual Studio Code
- Git

The applicable license conditions will be reviewed before distribution or deployment.

### 7.3 Data Privacy and Security

The application will store personal information and financial transaction records.

The system should:

- Store passwords using secure password hashing.
- Restrict users to their own financial records.
- Use parameterized SQL queries.
- Validate user inputs.
- Protect database credentials.
- Avoid exposing sensitive information.

If the application is deployed publicly, applicable Sri Lankan data protection and privacy requirements must be reviewed.

### 7.4 Conclusion

The proposed project can be developed using available technologies while following their licensing requirements and implementing appropriate privacy and security measures.

**Status: Feasible, subject to compliance during implementation and deployment.**

---

## 8. Overall Feasibility Assessment

| Feasibility Area        | Result                          |
| ----------------------- | ------------------------------- |
| Technical Feasibility   | Feasible                        |
| Economic Feasibility    | Feasible                        |
| Operational Feasibility | Feasible                        |
| Schedule Feasibility    | Feasible                        |
| Legal Feasibility       | Feasible, subject to compliance |

---

## 9. Identified Constraints

The project has the following initial constraints:

1. Development will initially be limited to a web application.
2. The application will use PostgreSQL as its database system.
3. Development will use locally available resources.
4. Advanced features such as bank integration and AI-based analysis are excluded from Version 1.0.
5. The estimated development period is eight weeks.
6. Public deployment will require additional configuration and security assessment.

---

## 10. Feasibility Conclusion

Based on the assessment of technical, economic, operational, schedule, and legal factors, the RupeeTrack Personal Expense Manager is considered feasible for development.

The project can be implemented using the selected technologies and available development resources.

The proposed scope is manageable, and the initial development schedule is reasonable.

Therefore, the project is recommended to proceed to the next SDLC phase: Requirements Analysis.

---

## 11. Document Approval

| Item              | Description                      |
| ----------------- | -------------------------------- |
| Project Name      | RupeeTrack                       |
| Document          | Feasibility Study                |
| Version           | 1.0                              |
| Assessment Result | Feasible                         |
| Project Decision  | Proceed to Requirements Analysis |
| Document Status   | Initial Assessment               |
