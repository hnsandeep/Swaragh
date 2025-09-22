# Swaragh PHP App

Core PHP + MySQL app using jQuery/AJAX, JSON REST APIs, Bootstrap, sessions and cookies.

## Requirements
- PHP >= 7.4 (or 8.x)
- MySQL 5.7+/8.x
- Web server pointing document root to `public/` (or run `php -S localhost:8000 -t public`)

## Setup
1. Copy `config/config.sample.php` to `config/config.php` and fill DB credentials and base URL.
2. Create database and import schema:
   - mysql -u <user> -p -e "CREATE DATABASE swaragh CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
   - mysql -u <user> -p swaragh < sql/schema.sql
3. Start the server:
   - php -S localhost:8000 -t public
4. First login (auto-bootstrap):
   - Email: admin@example.com
   - Password: Admin@123
   On first successful admin login, the app will create the default admin user.

## Structure
- `public/` public pages and assets
- `api/` JSON endpoints
- `lib/` shared PHP libraries
- `config/` configuration
- `sql/` schema
- `task2/` Task 2 solution
