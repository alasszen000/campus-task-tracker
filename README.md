# Campus Task Tracker

**Author:** Zenaba Alassani | **Course:** CMPSC 395, Fall 2026

## Purpose
Campus Task Tracker helps college students keep up with their course load without a paper planner or constantly checking Canvas. Students log in, organize assignments by course, mark them complete, and see a warning when something is due soon or overdue.

## Features
- Register / log in / log out (passwords hashed with `password_hash`)
- Courses: create, view, edit, delete
- Assignments: create, view, edit, delete (title, description, due date, course)
- Mark assignments complete / incomplete
- Dashboard alerts for assignments due within 48 hours and overdue assignments
- Each student sees only their own data

## Technology Stack
Debian Linux (VirtualBox VM), Apache, PHP 8 (PDO), MariaDB, phpMyAdmin, HTML/CSS, Git/GitHub

## Database
Three tables: `students` (1) -> `courses` (many) -> `assignments` (many), with foreign keys and `ON DELETE CASCADE`. See `schema.sql` for the CREATE TABLE statements.

## Installation
1. Install the LAMP stack (`sudo apt install apache2 php php-mysql mariadb-server phpmyadmin`).
2. Clone the repo into the web root:
   `cd /var/www/html && sudo git clone <REPO-URL> task-tracker`
3. Create the database, tables, and app user:
   `sudo mariadb < /var/www/html/task-tracker/schema.sql`
4. Change the password in `schema.sql` (CREATE USER line) and in `db.php` so they match.
5. Visit `http://<vm-ip>/task-tracker/`, register an account, add a course, then add assignments.

## Security Practices
Prepared statements (PDO) for all queries, `htmlspecialchars` on all output, CSRF tokens on every form, server-side validation, password hashing, session ID regeneration at login, ownership checks on every edit/delete, and a least-privilege database user.

## AI Use
We used Claude to help generate the initial application code, schema, and README structure. We reviewed the code, tested every feature on our Debian VM, and fixed any issues we found. (Edit this to describe what you personally changed or debugged.)

---
## Project Check-In 1 — (date)
- **Completed work:**
- **Current features:**
- **Database changes:** (paste schema or link to schema.sql)
- **Screenshots/evidence:** phpMyAdmin tables, PHP connected to MariaDB, working pages
- **Incomplete / known issues:**
- **Blockers / help needed:**
- **Next steps:**

## Project Check-In 2 — (date)
- **Completed work:**
- **Screenshots:** application pages and database records
- **Working CRUD workflow:** (describe + screenshot)
- **Validation and security notes:**
- **Remaining tasks:**
- **Known issues:**
