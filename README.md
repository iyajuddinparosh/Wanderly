# Wanderly — Travel Discovery & Trip Planner

PHP + MySQL + jQuery AJAX starter project.

## Setup (XAMPP)
1. Copy the `wanderly` folder into `xampp/htdocs/`.
2. Start Apache and MySQL in XAMPP.
3. Open phpMyAdmin and import `database.sql`.
4. Check database credentials in `includes/config.php` (default local XAMPP values).
5. Visit http://localhost/wanderly/.

## Implemented in this foundation
- Responsive home and explore pages; destinations loaded dynamically via AJAX.
- MySQL schema for users, categories, destinations, trips, itinerary, favorites, reviews, stories/comments, expenses.
- Registration, login, logout, session regeneration and password hashing.
- Search/filter endpoint with prepared statements.
- Wishlist AJAX toggle (login required).
- Destination details and review submission.
- Trip creation, itinerary items and expense tracking.
- Profile editing and saved destinations.
- Stories publishing.

## Course topic integration roadmap
- AJAX and jQuery AJAX: live destination search, wishlist interactions.
- GET/POST: query-based discovery and form/action submissions.
- OOP: next stage will refactor data and feature logic into PHP classes.
- Constructor/destructor and static methods: planned demonstration classes in the PHP OOP stage.
- JSON/XML: JSON destination API implemented; XML endpoint to be added in the networking/API stage.
- Email working procedure: registration/reset mail workflow integration stage.
- Proxy/firewall/DNS/HTTP(S): architecture and demonstrator pages for course explanation stage.
- SQL Injection/XSS: PDO prepared statements and HTML output escaping used in the foundation.

This is an educational starter, not production-ready. Add HTTPS, CSRF tokens, rate limits, email verification, secure cookie settings and role-based admin controls before public deployment.


## Admin panel setup
1. Register a normal account on the website.
2. In phpMyAdmin, select the `wanderly` database and open the SQL tab.
3. Run: `UPDATE users SET role='admin' WHERE email='YOUR_EMAIL';` (replace with your registered email).
4. Log out and log back in to refresh the role in your session.
5. Visit `http://localhost/wanderly/admin/`.
Admin panel includes overview metrics, destination creation/deletion, user role management, and story/review moderation.


## Blank-page troubleshooting (XAMPP)

1. Confirm Apache and MySQL are running.
2. In phpMyAdmin, select the `wanderly` database and confirm tables such as `users`, `categories`, and `destinations` exist.
3. Check `includes/config.php` for DB_HOST, DB_NAME, DB_USER, and DB_PASS.
4. Check `C:/xampp/apache/logs/error.log` after refreshing the page; use the newest PHP error.
5. Use only the `wanderly` database for project imports; do not modify the MySQL system database.
