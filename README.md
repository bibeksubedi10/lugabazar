# LUGA BAZAR

LUGA BAZAR is a PHP/MySQL clothing-store website created as a first-year academic project. It includes product pages, registration, login, a shopping-cart interface, and basic user-management pages.

## Requirements

- PHP 8.0 or newer
- MySQL/MariaDB
- XAMPP, WAMP, or another PHP web server

## Local setup

1. Copy this project into your web server directory, for example:
   `C:\xampp\htdocs\lugabazar`
2. Start Apache and MySQL.
3. Open phpMyAdmin.
4. Import [`database.sql`](database.sql).
5. Confirm that `config/db.php` uses the database name `lugabazar`.
6. Open:
   `http://localhost/lugabazar/`

The sample administrator account is:

- Email: `admin@lugabazar.com`
- Password: `admin123`

Change or remove this sample account before using the application outside a local demo.

## Project structure

```text
config/db.php       MySQL connection
database.sql        Database schema and sample data
users/              User-management pages
*.php               Store pages
logo.JPG            Site logo
```

## Academic-project note

The cart is currently a frontend demonstration and the project is intended for local learning use. Before production use, add authentication controls for admin pages, CSRF protection, prepared statements everywhere, server-side cart/order processing, and proper environment-based database credentials.
