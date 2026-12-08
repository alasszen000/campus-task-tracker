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
- Profile page: edit username and email, change password (current password required)
- Card style dashboard with course color tags, status badges and a progress bar
- Dark mode toggle that remembers the student's choice

## Technology Stack
Debian Linux (VirtualBox VM), Apache, PHP 8 (PDO), MariaDB, phpMyAdmin, HTML/CSS, Git/GitHub, Powershell

## Database
Three tables: `students` (1) -> `courses` (many) -> `assignments` (many), with foreign keys and `ON DELETE CASCADE`. See `schema.sql` for the CREATE TABLE statements. No seed data is required. Register an account, add a course, then add assignments. Optional sample data is included as comments at the bottom of `schema.sql`.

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
## Project Check-In 2 — December 1, 2026

### Completed Work
- Added a student **profile page**: students can update their username and email and change their password (the current password is required).
- Redesigned the interface. The header is now a centered purple gradient with pill style navigation, and assignments are shown as cards instead of a table. Each course gets its own color tag, with overdue, due soon and done badges.
- Added a **progress bar** on the dashboard ("X of Y complete"). It works as a quick accountability check on how you're doing so far.
- All core features and full CRUD on courses and assignments are working.

### Updated Screenshots
![Dashboard](screenshots/11-dashboard.png)
![Courses](screenshots/12-courses.png)
![Add assignment](screenshots/13-add-assignment.png)

### Working CRUD Workflow (Assignments)
**Create:** the student fills out the Add Assignment form and the new card appears on the dashboard.

![Create form](screenshots/14-create-assignment-form.png)
![After create](screenshots/15-dashboard-after-create.png)

**Read:** the dashboard lists every assignment with its course, due date and status.

**Update:** the student edits an assignment. The dashboard shows the new description and due date.

![Edit form](screenshots/16-edit-assignment-form.png)
![After edit](screenshots/17-dashboard-after-edit.png)

**Delete:** the student confirms in a popup and the assignment is removed.

![Delete confirmation](screenshots/18-delete-confirmation.png)
![After delete](screenshots/19-dashboard-after-delete.png)

Courses support the same four operations on the Courses page. Students can also update their own account on the Profile page.

![Profile page](screenshots/24-profile-page.png)
![Profile updated](screenshots/25-profile-updated.png)

### Database Records
![Assignments](screenshots/22-phpmyadmin-final-records.png)
![Students, with hashed password](screenshots/23-phpmyadmin-students-hashed.png)

### Validation and Security Notes
- **Validation:** required fields are checked in the browser and again on the server. Usernames must be 330 letters, numbers or underscores, emails must be valid, and passwords must be at least 8 characters or it will not let you create an account.

  ![Empty title](screenshots/20-validation-empty-title.png)
  ![Short password](screenshots/21-validation-short-password.png)
- **SQL injection:** all queries use PDO prepared statements.
- **XSS:** user text is escaped with `htmlspecialchars` before display.
- **CSRF:** every form includes a session token that is checked on submit.
- **Passwords:** hashed with `password_hash` (the `password_hash` column above shows the scrambled value not the real password).
- **Sessions and access control:** the session ID is regenerated at login and every edit or delete checks that the data belongs to the logged in student.

### Remaining Tasks Before the Final Presentation
1. **Dark mode.** Light mode can be very blinding, so a dark theme would suit students studying at night. (done as of 12/08)
2. More aesthetic issues to fix. (done as of 12/08)
3. Make the app easier to use on a phone (see Known Issues for more). (not possible due to OracleVbox only able to be ran on computers. resolved as of 12/08)
4. Retest every feature and prepare for the final presentation. (done as of 12/08)

### Known Issues / Limitations
- The layout is responsive, but the app currently runs on a VirtualBox VM at `localhost`, so it can't be opened from a phone. The next step is to explore hosting it so it's reachable from any device since many students like myself don't carry a laptop around.
- Alerts only appear on the dashboard (no email or push notifications).
- No password reset by email i should add that next time., 
- phpMyAdmin shows Twig deprecation warnings (unrelated to this app) but they're not really harmful
