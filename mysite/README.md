# Library Management ERP — Laravel Edition

This is the Laravel migration of the ESDLMS Library Management system. All features from the original custom PHP MVC app are preserved.

## Requirements

- PHP 8.2+
- Composer
- MySQL (XAMPP)
- Apache with `mod_rewrite`

## Setup

### 1. Start XAMPP

Start **Apache** and **MySQL** in XAMPP Control Panel.

### 2. Database

If you already imported `database/schema.sql` and `database/seeds.sql` from the project root, skip this step.

Otherwise, in phpMyAdmin:

1. Import `../database/schema.sql`
2. Import `../database/seeds.sql`

### 3. Configure environment

Edit `.env` in this folder:

```env
APP_URL=http://localhost/ESDLMS/mysite/public
DB_DATABASE=esdlms_library
DB_USERNAME=root
DB_PASSWORD=
```

### 4. Run the app

**Option A — XAMPP Apache**

Point your browser to:

```
http://localhost/ESDLMS/mysite/public/
```

**Option B — Laravel dev server**

```bash
php artisan serve
```

Then open `http://127.0.0.1:8000`

### 5. Login

| Role      | Username      | Password    |
|-----------|---------------|-------------|
| Admin     | `admin`       | `Admin@123` |
| Librarian | `librarian`   | `Admin@123` |
| Member    | `john_member` | `Admin@123` |

## Project structure

```
mysite/
├── app/
│   ├── Http/Controllers/   # All feature controllers
│   ├── Http/Middleware/    # Role-based access (EnsureRole)
│   └── Models/             # Eloquent models with business logic
├── config/library.php      # FINE_RATE, LOAN_DAYS, MAX_BORROWINGS
├── database/migrations/    # Schema matching original SQL
├── public/assets/          # CSS, JS (copied from legacy app)
├── resources/views/        # Blade templates
└── routes/web.php          # All web routes
```

## Migrated modules

- Authentication (username login, session, RBAC)
- Dashboard (KPIs, Chart.js)
- Books (CRUD, search, pagination)
- Members (CRUD, renew, suspend/activate, history)
- Borrowings (issue, return, reserve)
- Fines (list, pay)
- Reports (5 printable reports)

## Business rules (config/library.php)

- Loan period: 14 days
- Max borrowings: 3 per member
- Fine rate: Rs. 5/day

## Legacy app

The original custom MVC app remains in the parent `app/` folder for reference. The Laravel app in `mysite/` is the new production target.
