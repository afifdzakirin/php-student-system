# Training Provider Management System

A PHP web application for a training provider, instructors, and students to manage and participate in online courses.

## Assignment and purpose

The degree project is to build a database-backed training management system. It brings course administration, student learning activity, and feedback/certification workflows into a role-oriented website.

## Main areas

- Students can register, sign in, browse courses, access lessons, submit course answers/feedback, and view course certificates.
- Instructors have course and profile views.
- Training providers manage course listings and provider information.
- `tpms.sql` defines and seeds the MySQL tables for students, instructors, training providers, courses, saved-course progress, and feedback.
- TCPDF is bundled for PDF output.

## Technology

- PHP with MySQLi
- MySQL
- HTML, CSS, and JavaScript
- TCPDF for PDF generation

## Run locally

1. Create a MySQL database named `tpms` and import `tpms.sql` using a local MySQL tool (for example, phpMyAdmin).
2. Update the connection values in `codes/dataconnection.php` to match your local MySQL account.
3. Serve the `codes/` directory with a PHP-capable web server. For PHP's built-in server, run this from the repository root:

   ```powershell
   php -S 127.0.0.1:8000 -t codes
   ```

4. Open `http://127.0.0.1:8000/main/home.php` in a browser.

The PHP MySQLi extension must be enabled. The TCPDF library under `codes/student/tcpdf/` is a bundled dependency and retains its own README.
