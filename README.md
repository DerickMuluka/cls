# Coast Digital Learning Centre

A complete academic management platform for Coast Digital Learning Centre, Mombasa County, Kenya.

## Overview

Single-installation PHP application for running a learning institution. All data is stored in MySQL and accessed via PDO prepared statements. Four roles share one login page and are routed to their correct dashboard automatically.

## Roles

- **Admin** - full control: users, departments, courses, units, course enrollment, unit enrollment, results, notes, exams, announcements, activity log.
- **Principal** - same user management, enrollment and results powers as admin, plus reports. Cannot delete users or assign the admin role.
- **Lecturer** - manages assigned units only (a unit can have one or more lecturers). Uploads notes, creates assignments, runs online classes and exams, and enters CAT1, CAT2 and MAIN marks. Enrolls approved students into the units they teach.
- **Student** - views enrolled courses, assigned units, learning materials, assignments, online classes, and exam results. Takes proctored exams during scheduled windows. Prints personal academic report.

## Marks and Grading

- CAT1: out of 30
- CAT2: out of 30
- MAIN EXAM: out of 70
- Final mark = (CAT1 + CAT2) / 2 + MAIN, out of 100

Grade scale: A (70-100), B (60-69), C (50-59), D (40-49), E (0-39).

All marks changes are stored in `marks_audit` with the previous and new values, the user who changed them, and a reason.

## Proctored Exams

Multiple-choice exams run inside the browser. The proctoring module uses free, built-in browser APIs:

- Webcam preview via `getUserMedia` with periodic snapshots saved to `uploads/proctor/`
- Tab-switch detection via `visibilitychange`
- Copy, paste and right-click blocked
- Devtools-open heuristic
- Auto-submit on timer expiry
- Two tab-switch/fullscreen-exit events auto-flag the attempt as `cheating`

## Requirements

- PHP 8.0 or later
- MySQL 5.7 or later
- Apache with `mod_rewrite` (optional)
- A browser with WebRTC support (Chrome, Edge, Firefox, Safari 15+)

## Setup

1. Copy the project into `C:\xampp\htdocs\COAST`.
2. Open `database/schema.sql` in phpMyAdmin and run it.
3. Run the migration SQL from the latest update to add `unit_lecturers`, `marks_audit`, `announcements`, and updated `unit_results` columns.
4. Open `setup-admin.php` once to set the default admin password, then delete that file.
5. Edit `includes/auth.php` and set `BASE_URL` to your folder name.
6. Visit `http://localhost/COAST/login.php` and sign in as the administrator.

## Folder layout
includes/ shared config, auth, helpers, sidebars
process/ form-processing endpoints
admin/ administrator dashboard and CRUD pages
principal/ principal dashboard
lecturer/ lecturer dashboard and unit tools
student/ student dashboard and exams
assets/ CSS and JavaScript
uploads/ notes, assignments, submissions, proctor snapshots
database/ SQL schema


## Default admin

- Email: `admin@coastlearning.ac.ke`
- Password: set by `setup-admin.php` (default `Admin@2025`)

Change the password immediately after first login.

## License

Educational project. Replace the sample contact details and review privacy and security before public deployment.