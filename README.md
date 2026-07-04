# Library Management ERP System

A professional, responsive Library Management ERP built with **PHP 8**, **MySQL**, **Bootstrap 5**, and custom **MVC architecture** — designed to run on **XAMPP**.

## Features

- **Authentication** — Secure login/logout, session management, bcrypt password hashing, CSRF protection
- **Role-Based Access** — Admin, Librarian, and Member roles
- **Book Catalogue** — Full CRUD, ISBN support, genre filter, search, pagination
- **Member Management** — Auto-generated member IDs, renewal, suspend, borrowing history
- **Borrowing & Returns** — Issue/return/reserve, 14-day auto due date, 3-book limit, fine blocks
- **Fine Management** — Rs.5/day auto calculation, payment recording, paid/unpaid status
- **Dashboard & Reports** — KPI cards, Chart.js charts, 5 printable reports

## Requirements

- XAMPP (Apache + PHP 8+ + MySQL)
- Modern web browser

---

## Step-by-Step Setup Guide (XAMPP)

### Step 1: Install XAMPP

1. Download XAMPP from [https://www.apachefriends.org/](https://www.apachefriends.org/)
2. Install with **Apache**, **MySQL**, and **PHP 8+** components enabled
3. Open **XAMPP Control Panel**

### Step 2: Place Project Files

**Option A — Use Desktop folder directly:**

Copy or move the entire `ESDLMS` folder to:
```
C:\xampp\htdocs\ESDLMS
```

**Option B — Keep on Desktop:**

Create a symbolic link or configure a virtual host (see Step 7).

Your project structure should look like:
```
C:\xampp\htdocs\ESDLMS\
├── app/
├── database/
├── public/          ← Web root
├── storage/
└── .env
```

### Step 3: Start Services

1. Open **XAMPP Control Panel**
2. Click **Start** for **Apache**
3. Click **Start** for **MySQL**

Both should show green "Running" status.

### Step 4: Create Database

1. Open browser and go to: `http://localhost/phpmyadmin`
2. Click **Import** tab
3. Import `database/schema.sql` — creates database `esdlms_library` and all tables
4. Import `database/seeds.sql` — inserts sample users, books, members, borrowings, and fines

**Alternative (SQL tab):**
```sql
SOURCE C:/xampp/htdocs/ESDLMS/database/schema.sql;
SOURCE C:/xampp/htdocs/ESDLMS/database/seeds.sql;
```

### Step 5: Configure Environment

1. Copy `.env.example` to `.env` (if not already present)
2. Edit `.env` with your MySQL credentials:

```env
DB_HOST=localhost
DB_NAME=esdlms_library
DB_USER=root
DB_PASS=
```

> Default XAMPP MySQL user is `root` with **empty password**.

3. Update `BASE_URL` in `app/config/app.php` if your path differs:

```php
'BASE_URL' => '/esdlms/public',
```

### Step 6: Set Folder Permissions

Ensure the logs directory is writable:
```
storage/logs/
```

On Windows/XAMPP this is usually automatic.

### Step 7: Access the Application

Open your browser:
```
http://localhost/esdlms/public/
```

### Step 8: Login

| Role      | Username         | Password     |
|-----------|------------------|--------------|
| Admin     | `admin`          | `Admin@123`  |
| Librarian | `librarian`      | `Admin@123`  |
| Member    | `suhair@gmail.com` | `Suhair@123` |

---

## Optional: Apache Virtual Host

For cleaner URLs like `http://library.local/`:

1. Edit `C:\xampp\apache\conf\extra\httpd-vhosts.conf`:

```apache
<VirtualHost *:80>
    DocumentRoot "C:/xampp/htdocs/ESDLMS/public"
    ServerName library.local
    <Directory "C:/xampp/htdocs/ESDLMS/public">
        AllowOverride All
        Require all granted
    </Directory>
</VirtualHost>
```

2. Add to `C:\Windows\System32\drivers\etc\hosts`:
```
127.0.0.1 library.local
```

3. Restart Apache and visit `http://library.local/`

4. Update `BASE_URL` in `app/config/app.php` to `''` or `/`

---

## Project Structure

```
ESDLMS/
├── public/                 # Web root (point Apache here)
│   ├── index.php           # Front controller
│   ├── .htaccess           # URL rewriting
│   └── assets/             # CSS, JS
├── app/
│   ├── config/             # App & database config
│   ├── core/               # MVC framework (Router, Auth, etc.)
│   ├── controllers/        # Request handlers
│   ├── models/             # Database logic (PDO prepared statements)
│   ├── views/              # HTML templates
│   └── helpers/            # Validation, Flash, Pagination
├── database/
│   ├── schema.sql          # CREATE TABLE queries
│   └── seeds.sql           # Sample data
└── storage/logs/           # Error logs
```

---

## Database Tables

| Table       | Description                              |
|-------------|------------------------------------------|
| `users`     | Authentication and role management       |
| `members`   | Library member profiles                  |
| `books`     | Book catalogue with copy tracking        |
| `borrowings`| Issue, return, and reservation records   |
| `fines`     | Overdue fine calculations and payments   |

---

## Business Rules

- **Loan period:** 14 days (auto due date)
- **Max borrowings:** 3 active books per member
- **Fine rate:** Rs.5 per overdue day
- **Borrowing blocked if:** Member suspended, membership expired, 3 active books, or unpaid fines
- **Reservation:** Only when no copies available

---

## URL Routes

| URL                              | Description          |
|----------------------------------|----------------------|
| `/auth/login`                    | Login page           |
| `/dashboard`                     | Dashboard with charts|
| `/book`                          | Book catalogue       |
| `/member`                        | Member management    |
| `/borrowing`                     | Borrow/return list   |
| `/borrowing/issue`               | Issue book           |
| `/borrowing/returnPage`          | Return book          |
| `/borrowing/reserve`             | Reserve book         |
| `/fine`                          | Fine management      |
| `/report`                        | Reports menu         |
| `/report/mostBorrowed`           | Most borrowed report |
| `/report/overdue`                | Overdue books report |
| `/report/monthly`                | Monthly activity     |
| `/report/inventory`              | Inventory status     |
| `/report/outstandingFines`       | Outstanding fines    |

---

## Troubleshooting

**Blank page or 500 error:**
- Check `storage/logs/error.log`
- Verify PHP 8+ is active in XAMPP
- Confirm database credentials in `.env`

**CSS/JS not loading:**
- Verify `BASE_URL` in `app/config/app.php` matches your folder path

**Login fails:**
- Re-import `database/seeds.sql`
- Password is case-sensitive: `Admin@123`

**URL rewriting not working:**
- Enable `mod_rewrite` in Apache
- Ensure `AllowOverride All` is set for the public directory

---

## License

This project is provided for educational and development purposes.
