# Wanderly implementation upgrade pack

This pack adds reusable security, CRUD, SMTP, upload, API and front-end helpers, plus a Postman collection and Git workflow guide.

## Setup
1. Back up your existing `C:\xampp\htdocs\wanderly` folder and database.
2. Copy these upgrade files into your existing project, preserving the folders.
3. Import `database_upgrade.sql` into the **wanderly** database only (one-time schema change).
4. In the project directory run `composer install` (Composer must be installed) to install PHPMailer.
5. Set SMTP/JWT environment variables based on `smtp.env.example`; do not publish secrets. Gmail uses an App Password when 2-Step Verification is enabled.
6. Test API route `http://localhost/wanderly/api/route.php?resource=destinations`.
7. Import the Postman collection and run the public destinations test first.

## Added functions
- `includes/security.php`: CSRF, registration/login helpers, HS256 JWT creation/verification and admin-token checks.
- `includes/crud.php`: destinations/trips/profile CRUD helpers and budget sum.
- `includes/email.php`: PHPMailer SMTP, OTP creation, recovery and OTP verification helpers.
- `includes/media.php`: size/MIME-validated image uploads.
- `api/route.php`: REST-style destination and token-protected trips endpoints.
- `api/upload.php`: login-required media endpoint.
- `assets/js/functions.js`: AJAX helper, form validation, DOM rendering, budget sum, filtering and JSON/XML conversion.

## Important
The upgrade pack adds reusable components and sample endpoints, but the existing UI forms are not all wired to these helpers yet. OTP recovery requires a reset form and a password-change handler before it is end-to-end usable. CSRF fields must be added to each mutating HTML form and checked in its handler. JWT secrets and SMTP credentials must be configured before those services can work. Test locally and do not treat this as production-ready without a security review.
