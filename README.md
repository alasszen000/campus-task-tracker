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
Debian Linux (VirtualBox VM), Apache, PHP 8 (PDO), MariaDB, phpMyAdmin, HTML/CSS, Git/GitHub, Powershell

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
Prepared statements (PDO) for all queries, `htmlspecialchars` on all output, CSRF tokens on every form, server-side validation, password hashing, session ID regeneration at login, ownership checks on every edit/delete, and a least privilege database user.

## AI Use
I used Claude to help generate the initial application code, schema, and README structure. I reviewed the code, tested every feature on  Debian VM, and fixed any issues we found later on. Also with any issues I ran into - I either did research or uploaded error messages to Claude. Youtube was ab big help though when studying ahead of time on how to make this. Debian was giving me some trouble so i was able to find a way to link powershell to it so I could effectively code. 
---
## Project Check-In 1 — December 1, 2026

### Updated Project Description
Campus Task Tracker is a database driven web app that helps college students keep up with their course load without a paper planner or constantly checking Canvas. Students organize assignments by course, mark them complete, and see alerts when work is due soon or overdue. The next phase focuses on making the interface more modern and appealing to students.

### Completed Work
- Debian VM running Apache, PHP 8.4, MariaDB, and phpMyAdmin
- Website fully running and deployed on the VM
- Database designed and created (`students`, `courses`, `assignments`)
- PHP connected to MariaDB using PDO
- Registration, login, and logout
- Course management (add, edit, delete)
- Assignment management (add, edit, delete, mark complete) with a date/time picker for due dates
- Dashboard alerts for assignments due within 48 hours and overdue assignments

### Current Feature List
1. Account registration and login with hashed passwords
2. Add, rename, and delete courses
3. Add, view, edit, and delete assignments for each course
4. Date/time picker (calendar drop-down) for due dates
5. Mark assignments complete or incomplete
6. Color-coded dashboard rows: red for overdue, yellow for due within 48 hours, struck-through for completed

### Database Changes
No schema changes since the initial design. Three related tables: `students` (1) → `courses` (many) → `assignments` (many), linked by foreign keys with `ON DELETE CASCADE`. See [schema.sql](schema.sql).

### Evidence
**LAMP stack running**

![Apache](screenshots/01-apache.png)
![PHP version](screenshots/02-php-version.png)
![MariaDB status](screenshots/03-mariadb-status.png)
![phpMyAdmin](screenshots/04-phpmyadmin.png)
![Apache status](screenshots/05-apache-status.png)

**Database tables**

![Tables](screenshots/06-phpmyadmin-tables.png)
![Structure](screenshots/07-phpmyadmin-structure.png)

**PHP and MariaDB connected** (rows created through the app appear in the database)

![Assignments rows](screenshots/08-phpmyadmin-browse-assignments.png)

**Working pages**

![Login](screenshots/09-login.png)
![Register](screenshots/10-register.png)
![Dashboard](screenshots/11-dashboard.png)
![Courses](screenshots/12-courses.png)
![Add assignment](screenshots/13-add-assignment.png)

### What Is Complete / Incomplete
- **Complete:** all core features and CRUD workflows listed above are working.
- **Incomplete:** the visual design. The current interface is clean and functional but basic. Canvas has a more polished, modern look, and the goal is to make this app feel just as appealing to students

### Planned Design Improvements (Aesthetics)
- A modern color palette and consistent typography
- Card style assignment layout instead of a plain table
- Color coded course tags so each class is easy to spot at a glance
- Progress summary on the dashboard (for example, "3 of 7 assignments complete")
- Cleaner buttons and icons, with hover effects
- Better spacing and a mobile-friendly responsive layout
- Optional dark mode

### Known Issues
- The interface looks plain compared to Canvas and needs a visual redesign.
- phpMyAdmin shows harmless Twig deprecation warnings (a phpMyAdmin/PHP 8.4 version mismatch, not part of this app).

### Blockers / Help Needed
Making this possible to have on phone..?  Interface design feedback is welcome.

### Next Steps
1. Redesign the  layout (the aesthetics plan above)
2. Test all features again after the redesign
3. Document validation and security practices for Check In 2
4. Prepare the final presentation

---
## Project Check-In 2 — 12/01/26
- **Completed work: I added a way for students to update their passwords and profile information. The top of the tool bar is now black and the characters are centered. Also the website looks a lot more user friendly and vibrant. **
- **Screenshots: screenshots have been added to the screenshot folder ** 
- **Working CRUD workflow:**
- **Validation and security notes:**
- **Remaining tasks: I think I will still work on some more aesthetic changes. I do like the progress toolbar as its a good way to visually see how you've been doing so far. A good accountabilty checker if you will. Also dark mode! I hate having apps in light mode it is very blinding so I believe dark mode would be best suited.**
- **Known issues: I want to make this so you can access the database on your phone. I think this is what I will primarily work on throughout the week as a lot of students dont want to carry a laptop with them at all times.**
