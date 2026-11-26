# RupeeTrack — Phase 3: System Design

## Purpose
This folder contains the System Design deliverables for RupeeTrack Version 1.0. These documents translate the approved requirements into an implementation plan.

## Technology decisions
- Frontend: HTML, CSS, JavaScript
- Backend: PHP
- Database: PostgreSQL 18
- Database access: PDO with the PDO_PGSQL driver
- Web server: Apache through XAMPP
- Charts: Chart.js
- Version control: Git and GitHub

## Design decision: categories
The requirements allow both predefined categories and user-created custom categories. To keep ownership simple and enforceable, each new user receives their own copies of the predefined categories. Custom categories are also owned by that user. The `categories` table therefore always has a non-null `user_id`.

This design allows PostgreSQL to enforce that an expense or budget can only reference a category belonging to the same user.

## Deliverables
1. `01_System_Architecture.md` — architecture and component responsibilities.
2. `02_Database_Design.md` — tables, fields, keys, constraints and indexes.
3. `03_ERD.md` — entity relationship diagram.
4. `04_UML_Diagrams.md` — use-case, activity and sequence diagrams.
5. `05_UI_Wireframes.md` — low-fidelity page layouts.
6. `06_Navigation_Design.md` — page map and navigation rules.
7. `sql/rupeetrack_schema.sql` — PostgreSQL 18 database schema.

## Important
- These are design deliverables, not the completed application.
- Do not store database passwords in Git.
- Create the database `rupeetrack` in pgAdmin before running the SQL file.
- Review the documents and schema before implementation. If the requirements change, update the design and SQL together.
