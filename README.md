# HomeyHub

An intelligent student housing and roommate matching platform with capacity-based listings, compatibility scoring, and structured lifecycle management.

## Tech stack

- **Backend:** PHP 8+ (MVC, custom router, PDO, MySQL)
- **Frontend:** Vanilla JS (modular), CSS (Booking-style UI)
- **Auth:** Session-based with roles (student, owner)

## Requirements

- PHP 8.0+
- MySQL 5.7+ / MariaDB
- Composer (for autoload)

## Setup

1. **Clone and install**
   ```bash
   cd Colocation2
   composer install
   ```

2. **Environment**
   ```bash
   cp .env.example .env
   ```
   Edit `.env` and set your database credentials (`DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`).

3. **Database**
   Create the database and tables (run once, or whenever you need a clean DB):
   ```bash
   php create_database.php   # creates DB if missing
   php install_fresh.php     # drops all tables, runs all migrations + seed
   ```
   Or run migrations only (if DB already has no tables): `php migrate.php`  
   To roll back: `php migrate.php down`

4. **Web server**
   Point the document root to the `public` directory.
   - **PHP built-in:** `php -S localhost:8000 -t public`
   - **Apache:** Use the provided `public/.htaccess` and set `DocumentRoot` to `public`.

5. **Open**
   Visit `http://localhost:8000` (or your configured URL).

## Project structure

```
├── app/
│   ├── Controllers/     # REST-style controllers
│   ├── Middleware/     # Auth, guest, role
│   ├── Models/         # PDO-based models
│   ├── Services/       # Auth, Compatibility, Availability
│   ├── Helpers/        # View, auth_user, e(), csrf
│   ├── App.php         # Simple container (pdo, config)
│   └── Router.php      # Custom router + middleware
├── config/             # app.php, database.php
├── migrations/         # SQL migrations (run with migrate.php)
├── public/            # index.php, .htaccess, css/, js/
├── routes/            # web.php
├── views/             # Layouts and view templates
├── bootstrap.php      # PDO, config, session
└── migrate.php        # Migration runner
```

## Features

- **Capacity-based listings:** Availability = `total_spots - COUNT(student_housing)` (never store "full").
- **Gender rule:** Students can apply only if `allowed_gender` matches their gender or is `mixed`.
- **Compatibility scoring:** Same city 30%, same governorate 15%, age ≤2 diff 15%, budget overlap 20%, cleanliness 10%, sleep 10%.
- **Owner dashboard:** Listings, occupancy, ranked applications, accept/reject.
- **Student dashboard:** Profile, applications, colocation offers/requests.
- **Privacy:** Roommate preview shows only age, origin, and habits; no direct contact until accepted.

## Security

- No direct tenant-to-tenant messaging until accepted; no personal contact info exposed; owner has final say on acceptance.
