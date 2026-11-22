# Non-Functional Requirements

## 1. Document Information

| Item          | Description                 |
| ------------- | --------------------------- |
| Project Name  | RupeeTrack                  |
| Document ID   | RT-DOC-06                   |
| Document Name | Non-Functional Requirements |
| Version       | 1.0                         |
| Status        | Initial Draft               |

---

## 2. Introduction

### 2.1 Purpose

This document defines the non-functional requirements of the RupeeTrack Personal Expense Manager.

These requirements describe the quality attributes, performance expectations, security measures, usability standards, and operational constraints of the application.

### 2.2 Scope

The requirements apply to the initial web-based version of RupeeTrack.

---

## 3. Performance Requirements

### NFR-01: Page Loading Performance

The system should load normal application pages within 3 seconds under normal local development conditions.

### NFR-02: Database Query Performance

The system should retrieve and display ordinary expense records within 2 seconds under normal local development conditions.

### NFR-03: Dashboard Performance

The dashboard should calculate and display expense summaries without unnecessary delays for ordinary personal expense records.

---

## 4. Security Requirements

### NFR-04: Password Protection

The system shall store user passwords using secure password hashing.

### NFR-05: Authentication Security

The system shall protect authenticated pages against unauthorized access.

### NFR-06: Database Query Security

The system shall use parameterized SQL queries through PDO to reduce the risk of SQL injection.

### NFR-07: User Data Isolation

The system shall ensure that users cannot access or modify another user's private financial records.

### NFR-08: Session Security

The system shall use secure session management and destroy the authenticated session during logout.

### NFR-09: Input Validation

The system shall validate and sanitize user input appropriately before processing or storing it.

### NFR-10: Database Credential Protection

Database credentials shall not be exposed in publicly accessible application files or GitHub repositories.

---

## 5. Usability Requirements

### NFR-11: User-Friendly Interface

The application shall provide a simple and understandable user interface.

### NFR-12: Consistent Navigation

The application shall provide consistent navigation across its main pages.

### NFR-13: Clear Error Messages

The system shall display understandable validation and error messages.

### NFR-14: Responsive Interface

The application should provide a usable layout on desktop, tablet, and mobile screen sizes.

### NFR-15: Currency Presentation

The application shall display monetary values using Sri Lankan Rupees (LKR).

---

## 6. Reliability Requirements

### NFR-16: Data Integrity

The system shall maintain the accuracy and consistency of stored expense and budget records.

### NFR-17: Input Error Handling

The system shall handle invalid inputs without causing application failure.

### NFR-18: Database Error Handling

The system shall handle database connection and query errors appropriately without exposing sensitive technical information to users.

### NFR-19: Data Persistence

Successfully saved expense records shall remain available after the user logs out and logs in again, provided the database remains intact.

---

## 7. Maintainability Requirements

### NFR-20: Modular Code Structure

The application source code shall be organized into meaningful directories and reusable components.

### NFR-21: Code Readability

The source code shall use consistent naming conventions and appropriate comments where necessary.

### NFR-22: Documentation

Important application components, database structures, and development procedures shall be documented.

### NFR-23: Version Control

Git shall be used to track source code and documentation changes.

---

## 8. Compatibility Requirements

### NFR-24: Browser Compatibility

The application should operate in modern versions of commonly used web browsers, including Google Chrome and Microsoft Edge.

### NFR-25: Operating Environment

The application shall support the planned local development environment using Windows 11, Apache, PHP, and PostgreSQL 18.

---

## 9. Scalability Requirements

### NFR-26: Multi-User Support

The application shall support multiple registered users while maintaining separation of their personal records.

### NFR-27: Database Expansion

The database structure should allow additional features and tables to be introduced in future versions without unnecessarily redesigning the existing system.

---

## 10. Backup and Recovery Requirements

### NFR-28: Database Backup

The database should be backed up periodically during development.

### NFR-29: Database Recovery

The database should be restorable using a valid backup.

---

## 11. Requirement Summary

| Category            | Requirement IDs  |
| ------------------- | ---------------- |
| Performance         | NFR-01 to NFR-03 |
| Security            | NFR-04 to NFR-10 |
| Usability           | NFR-11 to NFR-15 |
| Reliability         | NFR-16 to NFR-19 |
| Maintainability     | NFR-20 to NFR-23 |
| Compatibility       | NFR-24 to NFR-25 |
| Scalability         | NFR-26 to NFR-27 |
| Backup and Recovery | NFR-28 to NFR-29 |

---

## 12. Acceptance Overview

The non-functional requirements will be evaluated through:

- Performance testing.
- Security testing.
- Usability checks.
- Database integrity testing.
- Browser compatibility testing.
- Code and documentation reviews.
- Backup and restoration testing.

---

## 13. Document Approval

| Item     | Description                 |
| -------- | --------------------------- |
| Project  | RupeeTrack                  |
| Document | Non-Functional Requirements |
| Version  | 1.0                         |
| Status   | Initial Draft               |
