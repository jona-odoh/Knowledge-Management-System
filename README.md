# Knowledge Management System (KMS) for Organizational Learning — PHP + MySQL

A flat-PHP system for managing knowledge articles, documents, lessons learned, and discussions to support organizational learning.

## Features
- Auth: Login, Register, Logout
- Roles: admin, manager, staff
- Articles with versioning, categories, tags
- Comments & Ratings
- Document Library (file uploads)
- Lessons Learned
- Discussions (threads & replies)
- Search across content
- Activity Log & simple analytics
- CSRF protection, prepared statements, password hashing

## Setup
1. Create a MySQL database, e.g. `km_organizational_learning`.
2. Import `database/init_db.sql` into the database.
3. Place this project in your web root, e.g. `htdocs/km_organizational_learning_php`.
4. Copy `config/config.sample.php` to `config/config.php` and adjust DB credentials and base_url.
5. Ensure `uploads/` is writable by the web server (for file uploads).
6. Open `login.php`. Use seed admin: `admin@admin.com` / `Admin`.

## Notes
- This is demo-grade but functional. Add HTTPS, input validation, more granular permissions, and production hardening before deployment.
- To restrict public registration, remove the `register.php` link or protect it by role.

## Tech
- PHP 8+ (tested syntactically), MySQL 5.7+/MariaDB 10.4+
- Bootstrap 5 via CDN
