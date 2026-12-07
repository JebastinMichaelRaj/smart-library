# Smart Library Management System: full source

## File tree

~~~~text
smart-library/
├── admin/
│   ├── book_form.php
│   ├── books.php
│   ├── fines.php
│   ├── index.php
│   ├── issue.php
│   ├── lookup.php
│   ├── member_form.php
│   ├── member_view.php
│   ├── members.php
│   ├── reports.php
│   ├── reservations.php
│   ├── return_book.php
│   ├── returns.php
│   ├── settings.php
│   ├── taxonomy.php
│   └── users.php
├── assets/
│   ├── css/
│   │   └── style.css
│   └── js/
│       ├── app.js
│       └── theme.js
├── config/
│   ├── .htaccess
│   └── database.php
├── docs/
│   ├── samples/
│   │   ├── catalog-search-results.html
│   │   ├── dashboard.html
│   │   ├── issue-receipt.html
│   │   └── return-with-fine-receipt.html
│   ├── .htaccess
│   └── screenshots-description.md
├── includes/
│   ├── .htaccess
│   ├── auth.php
│   ├── bootstrap.php
│   ├── catalog.php
│   ├── csrf.php
│   ├── db.php
│   ├── functions.php
│   ├── history.php
│   ├── layout.php
│   ├── library.php
│   └── upload.php
├── member/
│   ├── catalog.php
│   ├── history.php
│   └── index.php
├── sql/
│   ├── .htaccess
│   └── library.sql
├── uploads/
│   ├── covers/
│   │   └── .gitkeep
│   └── .htaccess
├── .htaccess
├── README.md
├── account.php
├── index.php
├── login.php
├── logout.php
└── receipt.php
~~~~

## File contents

### `smart-library/README.md`

~~~~markdown
# Smart Library Management System

## 1. Overview and abstract

The Smart Library Management System digitizes the daily work of a library: **book issue, return, fine calculation and catalog search**. Librarians manage books and members, lend and receive books, and collect fines. Members search the catalog, track due dates, renew loans, place holds and view their fine history. It is written in plain PHP and MySQL with HTML, CSS and JavaScript, with no framework, build step, Composer package or CDN, so it also works on a machine with no internet connection.

## 2. Features

**Accounts and roles**
- Three roles: `admin`, `librarian`, `member`
- Passwords hashed with `password_hash()` and checked with `password_verify()`
- 30-minute idle timeout; 15-minute lockout after 5 failed sign-ins

| Action | Admin | Librarian | Member |
|---|:-:|:-:|:-:|
| Catalog add / edit / delete | ✔ | ✔ | |
| Issue, return, renew, record payments | ✔ | ✔ | |
| Register, edit, deactivate members | ✔ | ✔ | |
| Reports and CSV export | ✔ | ✔ | |
| Waive fines, staff accounts, settings | ✔ | | |
| Search catalog, change own password | ✔ | ✔ | ✔ |
| Place holds, renew own loans, view own history | | | ✔ |

**Library operations**
- Catalog add, edit and delete, with cover upload, ISBN check-digit validation and multiple copies. A book with loan history is archived (and can be restored) instead of deleted.
- Authors and categories management
- Keyword search across title, author, ISBN and category; filters for category, author and availability; sorting; pagination
- Issue with availability check, per-member limit and automatic due date
- Return with overdue days, fine, optional cap, book condition, notes and payment status
- Fines: outstanding list, full or partial payments, waiving, member fine history
- Members: register, edit, reset password, deactivate and reactivate. Issuing is blocked for deactivated members and members with unpaid fines.
- Holds (reservation queue) and renewals
- Dashboard: total books, books issued, overdue items, fines collected, 14-day loan chart, most borrowed titles, recent activity
- Issued-books and overdue reports: printable and exportable to CSV
- Printable issue, return and payment receipts

**Interface**
- Responsive layout with sidebar navigation (slide-out on small screens)
- Light and dark mode
- Toast notifications and confirmation prompts
- Client-side validation (always repeated on the server)
- Debounced live search, and type-ahead member and book pickers on the issue screen
- Press `/` to jump to the search box

## 3. Technology stack

| Layer | Technology |
|---|---|
| Server | PHP 8.x with `pdo_mysql`, `mbstring`, `fileinfo` (all included in XAMPP/WAMP) |
| Database | MySQL 5.7+ / 8.x (InnoDB, utf8mb4); MariaDB also works |
| Front end | HTML5, CSS3, vanilla JavaScript |
| Web server | Apache 2.4 (XAMPP, WAMP, LAMP) |

**What was tested:** PHP 8.3 on Apache 2.4 with MySQL 8.0 and MariaDB 10.11. MySQL 5.7, PHP 8.0–8.2 / 8.4+ and Windows were not tested; the code and SQL avoid features that are specific to the tested versions.

## 4. Folder structure

```
smart-library/
├── index.php              Redirects to login or the correct dashboard
├── login.php              Sign-in page
├── logout.php             Sign-out (POST only)
├── account.php            Change password / member contact details
├── receipt.php            Issue, return and payment receipts
├── .htaccess
├── config/
│   └── database.php       ← the only file you edit
├── includes/              Shared code (not web accessible)
│   ├── bootstrap.php      Config, headers, session, CSRF check
│   ├── db.php             PDO helpers
│   ├── functions.php      Escaping, input, pagination, CSV
│   ├── csrf.php           CSRF tokens
│   ├── auth.php           Login and role checks
│   ├── library.php        Issue / return / fine / hold rules
│   ├── catalog.php        Catalog search
│   ├── history.php        Member history tables
│   ├── upload.php         Cover image upload
│   └── layout.php         Header, sidebar, footer, toasts
├── admin/                 Staff pages
│   ├── index.php          Dashboard
│   ├── books.php          Catalog list, delete, restore
│   ├── book_form.php      Add / edit book
│   ├── taxonomy.php       Authors and categories
│   ├── issue.php          Issue a book
│   ├── lookup.php         JSON for type-ahead pickers
│   ├── returns.php        Open loans, renew
│   ├── return_book.php    Process a return
│   ├── reservations.php   Hold queue
│   ├── members.php        Member list, deactivate
│   ├── member_form.php    Register / edit member
│   ├── member_view.php    Member record and fine history
│   ├── fines.php          Outstanding fines and payments
│   ├── reports.php        Printable and CSV reports
│   ├── users.php          Staff accounts (admin)
│   └── settings.php       Library settings (admin)
├── member/                Member pages
│   ├── index.php          Current loans and holds
│   ├── catalog.php        Search and place holds
│   └── history.php        Loans, fines, payments
├── assets/
│   ├── css/style.css
│   └── js/
│       ├── app.js         Validation, toasts, live search, pickers
│       └── theme.js       Applies dark/light before first paint
├── sql/library.sql        Schema and seed data
├── uploads/covers/        Uploaded cover images
└── docs/
    ├── screenshots-description.md
    └── samples/
        ├── dashboard.html
        ├── catalog-search-results.html
        ├── issue-receipt.html
        └── return-with-fine-receipt.html
```

`config/`, `includes/`, `sql/`, `docs/` and `uploads/` also contain a protective `.htaccess` file.

## 5. Installation (XAMPP / WAMP)

1. **Install** [XAMPP](https://www.apachefriends.org/) or [WampServer](https://www.wampserver.com/) with PHP 8.x.
2. **Start** Apache and MySQL (XAMPP Control Panel, or the WAMP tray icon until it turns green).
3. **Copy** the `smart-library` folder from the ZIP to:
   - XAMPP: `C:\xampp\htdocs\smart-library`
   - WAMP: `C:\wamp64\www\smart-library`
   - Linux: `/var/www/html/smart-library`
4. **Create the database and import the data.** `sql/library.sql` creates a database called `smart_library` itself.
   - phpMyAdmin: open `http://localhost/phpmyadmin`, choose **Import** without selecting a database, pick `sql/library.sql`, click **Import** (or **Go**).
   - Command line, from inside the `smart-library` folder: `mysql -u root -p < sql/library.sql` (on XAMPP the program is `C:\xampp\mysql\bin\mysql.exe`; in PowerShell use `cmd /c "C:\xampp\mysql\bin\mysql.exe -u root < sql\library.sql"`).
   - **Warning:** re-importing drops the application tables and erases your data.
   - Shared hosting with a fixed database name: delete the `CREATE DATABASE` and `USE` lines, then import into your database.
5. **Configure** `config/database.php`:
   ```php
   define('DB_HOST', 'localhost');
   define('DB_PORT', '3306');
   define('DB_NAME', 'smart_library');
   define('DB_USER', 'root');   // replaces YOUR_DB_USERNAME
   define('DB_PASS', '');       // replaces YOUR_DB_PASSWORD (empty on a default XAMPP/WAMP)
   ```
   Optionally set `APP_TIMEZONE` (for example `Asia/Kolkata`). It decides what "today" means for due dates.
6. **Linux only:** make the upload folder writable: `sudo chown -R www-data:www-data uploads`
7. **Open** `http://localhost/smart-library/`

### Default login credentials

| Role | Username | Password |
|---|---|---|
| Admin | `admin` | `Admin@123` |
| Librarian | `librarian` | `Librarian@123` |
| Members | `alice`, `brian`, `chen`, `divya`, `emeka`, `fatima`, `george` | `Member@123` |

**Change these passwords before real use** (My Account, or Staff Accounts), and delete or replace the sample data.

The seed data has 18 books, 7 members and loans dated relative to the day you import, so there are always overdue examples. `divya` has an unpaid fine (blocked from borrowing) and `george` is deactivated.

### Troubleshooting

| Symptom | Fix |
|---|---|
| "A database error occurred" | Check `config/database.php`, that MySQL is running and that the SQL was imported. For details set `APP_DEBUG` to `true` temporarily. |
| `.htaccess` has no effect | Apache needs `AllowOverride All` for the web folder (XAMPP and WAMP normally have this). |
| Cover upload fails | Make `uploads/covers` writable and enable the `fileinfo` extension. |
| "Your form has expired" | Reload the page. It also appears if an upload exceeds PHP's `post_max_size`. |

### Settings

Loan period and fine rules live in the `settings` table. Edit them as admin under **Settings**.

| Setting | Default |
|---|---|
| `library_name` | City Central Library |
| `currency_symbol` | $ |
| `loan_period_days` | 14 |
| `fine_per_day` | 0.50 |
| `fine_cap` | 25.00 (0 = no cap) |
| `max_books_per_member` | 3 |
| `max_renewals` | 2 |

## 6. Usage guide

### Librarians and admins
- **Add a book:** Catalog → *Add book*. Type an existing or new author, give a valid ISBN, optionally attach a cover (JPG, PNG or WEBP, up to 2 MB).
- **Register a member:** Members → *Register member*. Give the member their username and initial password.
- **Issue a book:** Issue Book → type to find the member and the book → *Issue book*. Print the receipt.
- **Return a book:** Loans & Returns → find the loan → *Return*. Check the date and fine, record the condition, enter any amount received, then *Complete return*. Leave the amount blank to record the fine as unpaid.
- **Take a fine payment:** Fines → enter amount and method → *Pay*. Partial payments are allowed. Admins can *Waive* the balance.
- **Holds:** Reservations shows each queue. *Issue* appears when a copy is ready.
- **Deactivate a member:** Members → *Deactivate*. Their holds are cancelled and they cannot borrow, but can still sign in to see their history.
- **Reports:** Reports → *Issued books* or *Overdue* → filter by issue date → *Print* or *Export CSV*.
- **Admin only:** Staff Accounts and Settings.

### Members
- **My Library:** current loans, due dates, holds and fines due. *Renew* extends a loan by one loan period.
- **Catalog:** search books. *Place hold* appears when no copy is free for you.
- **History & Fines:** past loans, fines, payments and receipts.
- **My Account:** change password, phone and address.
- Fines are paid at the library desk.

### Rules enforced
- A member cannot borrow if deactivated, if any fine is unpaid, if at the book limit, or if they already hold a copy of that title.
- Renewal is refused if the loan is overdue, fines are unpaid, the renewal limit is reached or another member has a hold.
- Copies are reserved for the hold queue in the order the holds were placed. Holds do not expire; staff can cancel them.

## 7. How fines are calculated

```
overdue_days = max(0, return_date − due_date)      (whole calendar days)
fine         = overdue_days × fine_per_day
if fine_cap > 0:  fine = min(fine, fine_cap)
```

**Worked example** (loan period 14 days, rate $0.50, cap $25.00):

| Step | Value |
|---|---|
| Issued | 1 March |
| Due (1 March + 14 days) | 15 March |
| Returned | 24 March |
| Overdue days | 24 − 15 = **9** |
| Fine | 9 × $0.50 = **$4.50** (below the cap) |
| Paid at the desk | $2.00 → status **Partial**, balance **$2.50** |

If the same book came back 60 days late: 60 × $0.50 = $30.00, so the cap applies and the fine is **$25.00**.

- Returning on the due date costs nothing. Every calendar day counts, including weekends and holidays.
- The fine is created when the return is processed, using the rate and cap in force then. Later settings changes do not alter existing fines.
- Status: **Unpaid** (nothing paid), **Partial**, **Paid**, or **Waived** (remaining balance forgiven).
- The overdue report shows an *estimate* for books not yet returned.

## 8. Security notes

- **SQL injection:** all values are passed through PDO prepared statements with emulation off. The only dynamic SQL fragments (sort order, filter clauses, author/category table names) come from fixed lists in the code.
- **XSS:** output is escaped with `htmlspecialchars()` through `e()`. A Content-Security-Policy blocks inline and third-party scripts.
- **CSRF:** every state-changing (POST) form carries a token, checked centrally in `includes/bootstrap.php`. Search and report filter forms use GET, change nothing and carry no token.
- **Sessions:** HttpOnly, SameSite=Lax cookie (Secure under HTTPS), strict mode, ID regenerated on login, idle timeout.
- **Access control:** each page checks the role on the server; members can open only their own receipts.
- **Uploads:** size limit, MIME detected from file contents, image check, dimension limit, random file name, script execution denied in `uploads/`.
- **Concurrency:** issue, return and payment run in transactions with row locks.
- **CSV:** cells that a spreadsheet would treat as formulas are prefixed with `'`.

**Before going live:** use HTTPS, create a dedicated database user, change all default passwords, keep `APP_DEBUG` false, and remove `sql/` and `docs/` from the server. On **nginx**, `.htaccess` is ignored: block `config/`, `includes/`, `sql/`, `docs/` and script execution in `uploads/` in the server configuration.

## 9. Limitations and possible extensions

**Current limitations**
- Fines appear only after a book is returned. A member with an overdue book still out can borrow up to the limit; the issue screen shows a warning.
- One primary author per book; copies are counted, not individually barcoded.
- No lost-book or damage charges (condition is recorded only).
- Payment methods are recorded; no online payment gateway.
- No email or SMS reminders, and no self-service password reset.
- Changing a password does not end that user's other active sessions.
- Single branch, single language.

**Possible extensions:** barcode or QR scanning, per-copy accession numbers, overdue email reminders by scheduled job, hold expiry, online payments, bulk CSV import of books, ISBN metadata lookup, multiple branches, a REST API.
~~~~

### `smart-library/config/.htaccess`

~~~~apache
Require all denied
~~~~

### `smart-library/config/database.php`

~~~~php
<?php
/**
 * Database and application configuration.
 * This is the ONLY file you need to edit to install the system.
 */

// ==================== EDIT THESE PLACEHOLDERS ====================
define('DB_HOST', 'localhost');          // database server host
define('DB_PORT', '3306');               // database server port
define('DB_NAME', 'smart_library');      // database name (see sql/library.sql)
define('DB_USER', 'YOUR_DB_USERNAME');   // XAMPP/WAMP default: root
define('DB_PASS', 'YOUR_DB_PASSWORD');   // XAMPP/WAMP default: '' (empty)
// =================================================================

define('APP_TIMEZONE', 'UTC');           // e.g. 'Asia/Kolkata', 'Europe/London'
define('APP_DEBUG', false);              // true shows error details (development only)

// Loan period, fine rate, fine cap and issue limit are stored in the
// `settings` table and edited from Admin > Settings.
~~~~

### `smart-library/sql/.htaccess`

~~~~apache
Require all denied
~~~~

### `smart-library/sql/library.sql`

~~~~sql
-- Smart Library Management System: schema and seed data
-- Compatible with MySQL 5.7+, MySQL 8.x and MariaDB 10.3+
-- WARNING: importing this file DROPS and recreates the application tables.

CREATE DATABASE IF NOT EXISTS smart_library CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE smart_library;
SET NAMES utf8mb4;

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS activity_log, reservations, fine_payments, fines, `returns`, issues,
    books, authors, categories, members, users, roles, settings;
SET FOREIGN_KEY_CHECKS = 1;

CREATE TABLE roles (
    id TINYINT UNSIGNED NOT NULL PRIMARY KEY,
    name VARCHAR(30) NOT NULL UNIQUE
) ENGINE=InnoDB;

CREATE TABLE users (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    role_id TINYINT UNSIGNED NOT NULL,
    username VARCHAR(50) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    full_name VARCHAR(120) NOT NULL,
    email VARCHAR(190) NOT NULL UNIQUE,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    failed_attempts TINYINT UNSIGNED NOT NULL DEFAULT 0,
    locked_until DATETIME NULL,
    last_login_at DATETIME NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_users_role FOREIGN KEY (role_id) REFERENCES roles(id)
) ENGINE=InnoDB;

CREATE TABLE members (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NOT NULL UNIQUE,
    member_code VARCHAR(20) NOT NULL UNIQUE,
    phone VARCHAR(20) NOT NULL DEFAULT '',
    address VARCHAR(255) NOT NULL DEFAULT '',
    joined_date DATE NOT NULL,
    status ENUM('active','inactive') NOT NULL DEFAULT 'active',
    CONSTRAINT fk_members_user FOREIGN KEY (user_id) REFERENCES users(id)
) ENGINE=InnoDB;

CREATE TABLE authors (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(150) NOT NULL UNIQUE
) ENGINE=InnoDB;

CREATE TABLE categories (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL UNIQUE
) ENGINE=InnoDB;

CREATE TABLE books (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    isbn VARCHAR(13) NOT NULL UNIQUE,
    title VARCHAR(200) NOT NULL,
    author_id INT UNSIGNED NOT NULL,
    category_id INT UNSIGNED NOT NULL,
    publisher VARCHAR(150) NOT NULL DEFAULT '',
    published_year SMALLINT UNSIGNED NULL,
    shelf_location VARCHAR(30) NOT NULL DEFAULT '',
    description TEXT NULL,
    cover_image VARCHAR(100) NULL,
    total_copies SMALLINT UNSIGNED NOT NULL DEFAULT 1,
    available_copies SMALLINT UNSIGNED NOT NULL DEFAULT 1,
    is_archived TINYINT(1) NOT NULL DEFAULT 0,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    KEY idx_books_title (title),
    CONSTRAINT fk_books_author FOREIGN KEY (author_id) REFERENCES authors(id),
    CONSTRAINT fk_books_category FOREIGN KEY (category_id) REFERENCES categories(id),
    CONSTRAINT chk_books_copies CHECK (available_copies <= total_copies)
) ENGINE=InnoDB;

CREATE TABLE issues (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    book_id INT UNSIGNED NOT NULL,
    member_id INT UNSIGNED NOT NULL,
    issued_by INT UNSIGNED NOT NULL,
    issue_date DATE NOT NULL,
    due_date DATE NOT NULL,
    renew_count TINYINT UNSIGNED NOT NULL DEFAULT 0,
    status ENUM('issued','returned') NOT NULL DEFAULT 'issued',
    KEY idx_issues_status_due (status, due_date),
    CONSTRAINT fk_issues_book FOREIGN KEY (book_id) REFERENCES books(id),
    CONSTRAINT fk_issues_member FOREIGN KEY (member_id) REFERENCES members(id),
    CONSTRAINT fk_issues_user FOREIGN KEY (issued_by) REFERENCES users(id)
) ENGINE=InnoDB;

CREATE TABLE `returns` (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    issue_id INT UNSIGNED NOT NULL UNIQUE,
    return_date DATE NOT NULL,
    overdue_days INT UNSIGNED NOT NULL DEFAULT 0,
    book_condition ENUM('good','worn','damaged') NOT NULL DEFAULT 'good',
    notes VARCHAR(255) NOT NULL DEFAULT '',
    received_by INT UNSIGNED NOT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_returns_issue FOREIGN KEY (issue_id) REFERENCES issues(id),
    CONSTRAINT fk_returns_user FOREIGN KEY (received_by) REFERENCES users(id)
) ENGINE=InnoDB;

CREATE TABLE fines (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    issue_id INT UNSIGNED NOT NULL UNIQUE,
    overdue_days INT UNSIGNED NOT NULL,
    rate_per_day DECIMAL(8,2) NOT NULL,
    amount DECIMAL(10,2) NOT NULL,
    amount_paid DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    status ENUM('unpaid','partial','paid','waived') NOT NULL DEFAULT 'unpaid',
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_fines_issue FOREIGN KEY (issue_id) REFERENCES issues(id)
) ENGINE=InnoDB;

CREATE TABLE fine_payments (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    fine_id INT UNSIGNED NOT NULL,
    amount DECIMAL(10,2) NOT NULL,
    method ENUM('cash','card','online') NOT NULL DEFAULT 'cash',
    received_by INT UNSIGNED NOT NULL,
    paid_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_payments_fine FOREIGN KEY (fine_id) REFERENCES fines(id),
    CONSTRAINT fk_payments_user FOREIGN KEY (received_by) REFERENCES users(id)
) ENGINE=InnoDB;

CREATE TABLE reservations (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    book_id INT UNSIGNED NOT NULL,
    member_id INT UNSIGNED NOT NULL,
    status ENUM('pending','fulfilled','cancelled') NOT NULL DEFAULT 'pending',
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    KEY idx_res_book (book_id, status),
    CONSTRAINT fk_res_book FOREIGN KEY (book_id) REFERENCES books(id) ON DELETE CASCADE,
    CONSTRAINT fk_res_member FOREIGN KEY (member_id) REFERENCES members(id)
) ENGINE=InnoDB;

CREATE TABLE activity_log (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NULL,
    action VARCHAR(30) NOT NULL,
    description VARCHAR(255) NOT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_log_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE settings (
    setting_key VARCHAR(50) NOT NULL PRIMARY KEY,
    setting_value VARCHAR(255) NOT NULL
) ENGINE=InnoDB;

-- ---------------------------------------------------------------- seed data
INSERT INTO settings (setting_key, setting_value) VALUES
('library_name', 'City Central Library'),
('currency_symbol', '$'),
('loan_period_days', '14'),
('fine_per_day', '0.50'),
('fine_cap', '25.00'),          -- 0 means no cap
('max_books_per_member', '3'),
('max_renewals', '2');

INSERT INTO roles (id, name) VALUES (1, 'admin'), (2, 'librarian'), (3, 'member');

-- Default passwords: Admin@123 / Librarian@123 / Member@123 (change after first login)
INSERT INTO users (id, role_id, username, password_hash, full_name, email) VALUES
(1, 1, 'admin',     '$2y$10$HWn8aUP/XEuYBzRVIyyFX./n3i1i1ZziwjXWmDUFwNscMIsJTc1TC', 'System Administrator', 'admin@library.example'),
(2, 2, 'librarian', '$2y$10$Kvo52lodz44nhLXRn1N.IuC3Nji9YB2ocMaR/jCFg3alLLUEG1y.a', 'Priya Raman',          'librarian@library.example'),
(3, 3, 'alice',     '$2y$10$vqHGLXGIrHbxFgufRTxT3u2s68WOyBpR9VmAy4RDCs5ag0ZlYc1FC', 'Alice Johnson',        'alice@example.com'),
(4, 3, 'brian',     '$2y$10$vqHGLXGIrHbxFgufRTxT3u2s68WOyBpR9VmAy4RDCs5ag0ZlYc1FC', 'Brian Okafor',         'brian@example.com'),
(5, 3, 'chen',      '$2y$10$vqHGLXGIrHbxFgufRTxT3u2s68WOyBpR9VmAy4RDCs5ag0ZlYc1FC', 'Chen Wei',             'chen@example.com'),
(6, 3, 'divya',     '$2y$10$vqHGLXGIrHbxFgufRTxT3u2s68WOyBpR9VmAy4RDCs5ag0ZlYc1FC', 'Divya Nair',           'divya@example.com'),
(7, 3, 'emeka',     '$2y$10$vqHGLXGIrHbxFgufRTxT3u2s68WOyBpR9VmAy4RDCs5ag0ZlYc1FC', 'Emeka Eze',            'emeka@example.com'),
(8, 3, 'fatima',    '$2y$10$vqHGLXGIrHbxFgufRTxT3u2s68WOyBpR9VmAy4RDCs5ag0ZlYc1FC', 'Fatima Hassan',        'fatima@example.com'),
(9, 3, 'george',    '$2y$10$vqHGLXGIrHbxFgufRTxT3u2s68WOyBpR9VmAy4RDCs5ag0ZlYc1FC', 'George Miller',        'george@example.com');

INSERT INTO members (id, user_id, member_code, phone, address, joined_date, status) VALUES
(1, 3, 'MEM-0001', '555-0101', '12 Oak Street',    DATE_SUB(CURDATE(), INTERVAL 400 DAY), 'active'),
(2, 4, 'MEM-0002', '555-0102', '48 River Road',    DATE_SUB(CURDATE(), INTERVAL 320 DAY), 'active'),
(3, 5, 'MEM-0003', '555-0103', '7 Lantern Lane',   DATE_SUB(CURDATE(), INTERVAL 210 DAY), 'active'),
(4, 6, 'MEM-0004', '555-0104', '90 Hill View',     DATE_SUB(CURDATE(), INTERVAL 150 DAY), 'active'),
(5, 7, 'MEM-0005', '555-0105', '3 Market Square',  DATE_SUB(CURDATE(), INTERVAL 90 DAY),  'active'),
(6, 8, 'MEM-0006', '555-0106', '25 Cedar Avenue',  DATE_SUB(CURDATE(), INTERVAL 45 DAY),  'active'),
(7, 9, 'MEM-0007', '555-0107', '61 Station Road',  DATE_SUB(CURDATE(), INTERVAL 500 DAY), 'inactive');

INSERT INTO categories (id, name) VALUES
(1, 'Computer Science'), (2, 'Fiction'), (3, 'Science'), (4, 'History'),
(5, 'Business'), (6, 'Self-Development');

INSERT INTO authors (id, name) VALUES
(1, 'Robert C. Martin'), (2, 'Andrew Hunt'), (3, 'Thomas H. Cormen'), (4, 'George Orwell'),
(5, 'Harper Lee'), (6, 'Jane Austen'), (7, 'Stephen Hawking'), (8, 'Carl Sagan'),
(9, 'Yuval Noah Harari'), (10, 'Eric Ries'), (11, 'James Clear'), (12, 'Daniel Kahneman'),
(13, 'Erich Gamma'), (14, 'F. Scott Fitzgerald'), (15, 'Martin Fowler'), (16, 'J.R.R. Tolkien');

INSERT INTO books (id, isbn, title, author_id, category_id, publisher, published_year, shelf_location, description, total_copies, available_copies) VALUES
(1,  '9780132350884', 'Clean Code', 1, 1, 'Prentice Hall', 2008, 'CS-01', 'A handbook of agile software craftsmanship.', 4, 4),
(2,  '9780201616224', 'The Pragmatic Programmer', 2, 1, 'Addison-Wesley', 1999, 'CS-02', 'Practical advice on the craft of programming.', 3, 3),
(3,  '9780262033848', 'Introduction to Algorithms', 3, 1, 'MIT Press', 2009, 'CS-03', 'Comprehensive text on algorithms and data structures.', 2, 2),
(4,  '9780201633610', 'Design Patterns', 13, 1, 'Addison-Wesley', 1994, 'CS-04', 'Elements of reusable object-oriented software.', 2, 2),
(5,  '9780134757599', 'Refactoring', 15, 1, 'Addison-Wesley', 2018, 'CS-05', 'Improving the design of existing code.', 2, 2),
(6,  '9780451524935', 'Nineteen Eighty-Four', 4, 2, 'Signet Classics', 1961, 'FI-01', 'A dystopian novel about surveillance and control.', 5, 5),
(7,  '9780451526342', 'Animal Farm', 4, 2, 'Signet Classics', 1996, 'FI-02', 'An allegorical novella about power.', 3, 3),
(8,  '9780061120084', 'To Kill a Mockingbird', 5, 2, 'Harper Perennial', 2006, 'FI-03', 'A story of justice and childhood in the American South.', 4, 4),
(9,  '9780141439518', 'Pride and Prejudice', 6, 2, 'Penguin Classics', 2002, 'FI-04', 'A comedy of manners and marriage.', 3, 3),
(10, '9780743273565', 'The Great Gatsby', 14, 2, 'Scribner', 2004, 'FI-05', 'Wealth and longing in the Jazz Age.', 2, 2),
(11, '9780547928227', 'The Hobbit', 16, 2, 'Houghton Mifflin', 2012, 'FI-06', 'Bilbo Baggins goes on an unexpected journey.', 1, 1),
(12, '9780553380163', 'A Brief History of Time', 7, 3, 'Bantam', 1998, 'SC-01', 'From the big bang to black holes.', 3, 3),
(13, '9780345539434', 'Cosmos', 8, 3, 'Ballantine', 2013, 'SC-02', 'A journey through space and time.', 2, 2),
(14, '9780062316097', 'Sapiens', 9, 4, 'Harper', 2015, 'HI-01', 'A brief history of humankind.', 4, 4),
(15, '9780062464316', 'Homo Deus', 9, 4, 'Harper', 2017, 'HI-02', 'A brief history of tomorrow.', 2, 2),
(16, '9780307887894', 'The Lean Startup', 10, 5, 'Crown Business', 2011, 'BU-01', 'Continuous innovation for new ventures.', 3, 3),
(17, '9780374533557', 'Thinking, Fast and Slow', 12, 5, 'Farrar, Straus and Giroux', 2013, 'BU-02', 'The two systems that drive the way we think.', 2, 2),
(18, '9780735211292', 'Atomic Habits', 11, 6, 'Avery', 2018, 'SD-01', 'Building good habits and breaking bad ones.', 5, 5);

INSERT INTO issues (id, book_id, member_id, issued_by, issue_date, due_date, status) VALUES
(1,  6,  1, 2, DATE_SUB(CURDATE(), INTERVAL 60 DAY), DATE_SUB(CURDATE(), INTERVAL 46 DAY), 'returned'),
(2,  14, 2, 2, DATE_SUB(CURDATE(), INTERVAL 45 DAY), DATE_SUB(CURDATE(), INTERVAL 31 DAY), 'returned'),
(3,  18, 4, 2, DATE_SUB(CURDATE(), INTERVAL 40 DAY), DATE_SUB(CURDATE(), INTERVAL 26 DAY), 'returned'),
(4,  1,  3, 2, DATE_SUB(CURDATE(), INTERVAL 30 DAY), DATE_SUB(CURDATE(), INTERVAL 16 DAY), 'returned'),
(5,  1,  1, 2, DATE_SUB(CURDATE(), INTERVAL 5 DAY),  DATE_ADD(CURDATE(), INTERVAL 9 DAY),  'issued'),
(6,  12, 1, 2, DATE_SUB(CURDATE(), INTERVAL 20 DAY), DATE_SUB(CURDATE(), INTERVAL 6 DAY),  'issued'),
(7,  11, 3, 2, DATE_SUB(CURDATE(), INTERVAL 10 DAY), DATE_ADD(CURDATE(), INTERVAL 4 DAY),  'issued'),
(8,  3,  5, 2, DATE_SUB(CURDATE(), INTERVAL 25 DAY), DATE_SUB(CURDATE(), INTERVAL 11 DAY), 'issued'),
(9,  8,  6, 2, DATE_SUB(CURDATE(), INTERVAL 2 DAY),  DATE_ADD(CURDATE(), INTERVAL 12 DAY), 'issued'),
(10, 16, 6, 2, CURDATE(),                            DATE_ADD(CURDATE(), INTERVAL 14 DAY), 'issued');

INSERT INTO `returns` (issue_id, return_date, overdue_days, book_condition, received_by) VALUES
(1, DATE_SUB(CURDATE(), INTERVAL 48 DAY), 0,  'good', 2),
(2, DATE_SUB(CURDATE(), INTERVAL 25 DAY), 6,  'good', 2),
(3, DATE_SUB(CURDATE(), INTERVAL 16 DAY), 10, 'worn', 2),
(4, DATE_SUB(CURDATE(), INTERVAL 8 DAY),  8,  'good', 2);

INSERT INTO fines (id, issue_id, overdue_days, rate_per_day, amount, amount_paid, status, created_at) VALUES
(1, 2, 6,  0.50, 3.00, 3.00, 'paid',    DATE_SUB(NOW(), INTERVAL 25 DAY)),
(2, 3, 10, 0.50, 5.00, 2.00, 'partial', DATE_SUB(NOW(), INTERVAL 16 DAY)),
(3, 4, 8,  0.50, 4.00, 4.00, 'paid',    DATE_SUB(NOW(), INTERVAL 8 DAY));

INSERT INTO fine_payments (fine_id, amount, method, received_by, paid_at) VALUES
(1, 3.00, 'cash',   2, DATE_SUB(NOW(), INTERVAL 25 DAY)),
(2, 2.00, 'card',   2, DATE_SUB(NOW(), INTERVAL 16 DAY)),
(3, 4.00, 'online', 2, DATE_SUB(NOW(), INTERVAL 8 DAY));

INSERT INTO reservations (book_id, member_id, status) VALUES (11, 2, 'pending');

-- Keep availability consistent with the open loans above
UPDATE books b SET b.available_copies =
    b.total_copies - (SELECT COUNT(*) FROM issues i WHERE i.book_id = b.id AND i.status = 'issued');

INSERT INTO activity_log (user_id, action, description, created_at) VALUES
(2, 'return',  'Returned "Clean Code" from Chen Wei', DATE_SUB(NOW(), INTERVAL 8 DAY)),
(2, 'payment', 'Received $4.00 from Chen Wei',        DATE_SUB(NOW(), INTERVAL 8 DAY)),
(2, 'issue',   'Issued "Clean Code" to Alice Johnson', DATE_SUB(NOW(), INTERVAL 5 DAY)),
(2, 'issue',   'Issued "To Kill a Mockingbird" to Fatima Hassan', DATE_SUB(NOW(), INTERVAL 2 DAY)),
(2, 'issue',   'Issued "The Lean Startup" to Fatima Hassan', NOW());
~~~~

### `smart-library/includes/.htaccess`

~~~~apache
Require all denied
~~~~

### `smart-library/includes/auth.php`

~~~~php
<?php
/** Authentication, session handling and role-based access control. */

const SESSION_IDLE_SECONDS = 1800;
const MAX_LOGIN_ATTEMPTS   = 5;
const LOCKOUT_MINUTES      = 15;

/** The signed-in user (re-read each request so deactivation takes effect at once). */
function current_user(): ?array
{
    static $user = false;
    if ($user === false) {
        $user = null;
        if (!empty($_SESSION['user_id'])) {
            $user = db_one(
                'SELECT u.id, u.username, u.full_name, u.email, r.name AS role, m.id AS member_id
                   FROM users u
                   JOIN roles r ON r.id = u.role_id
              LEFT JOIN members m ON m.user_id = u.id
                  WHERE u.id = ? AND u.is_active = 1',
                [(int) $_SESSION['user_id']]
            );
        }
    }
    return $user;
}

function is_staff(?array $user = null): bool
{
    $user = $user ?? current_user();
    return $user !== null && in_array($user['role'], ['admin', 'librarian'], true);
}

function is_admin(): bool
{
    return (current_user()['role'] ?? '') === 'admin';
}

function home_path(array $user): string
{
    return $user['role'] === 'member' ? 'member/index.php' : 'admin/index.php';
}

function require_login(): array
{
    $user = current_user();
    if ($user === null) {
        if (is_partial()) {
            http_response_code(401);
            exit;
        }
        flash('warning', 'Please sign in to continue.');
        redirect('login.php');
    }
    return $user;
}

function require_role(string ...$roles): array
{
    $user = require_login();
    if (!in_array($user['role'], $roles, true)) {
        http_response_code(403);
        render_error_page('Access denied', 'Your account does not have permission to view this page.');
    }
    return $user;
}

function require_staff(): array
{
    return require_role('admin', 'librarian');
}

/** Returns null on success, otherwise an error message. */
function attempt_login(string $username, string $password): ?string
{
    $generic = 'Invalid username or password.';
    $row = db_one('SELECT id, password_hash, is_active, failed_attempts, locked_until FROM users WHERE username = ?', [$username]);
    if ($row === null) {
        return $generic;
    }
    if ($row['locked_until'] !== null && strtotime($row['locked_until']) > time()) {
        return 'Too many failed attempts. Try again in a few minutes.';
    }
    if (!password_verify($password, $row['password_hash'])) {
        $attempts = (int) $row['failed_attempts'] + 1;
        $lock = $attempts >= MAX_LOGIN_ATTEMPTS ? date('Y-m-d H:i:s', time() + LOCKOUT_MINUTES * 60) : null;
        db_query('UPDATE users SET failed_attempts = ?, locked_until = ? WHERE id = ?',
            [$lock ? 0 : $attempts, $lock, (int) $row['id']]);
        return $generic;
    }
    if (!$row['is_active']) {
        return 'This account has been disabled. Please contact the library.';
    }
    if (password_needs_rehash($row['password_hash'], PASSWORD_DEFAULT)) {
        db_query('UPDATE users SET password_hash = ? WHERE id = ?',
            [password_hash($password, PASSWORD_DEFAULT), (int) $row['id']]);
    }
    session_regenerate_id(true); // prevents session fixation
    unset($_SESSION['csrf']);
    $_SESSION['user_id'] = (int) $row['id'];
    $_SESSION['last_seen'] = time();
    db_query('UPDATE users SET failed_attempts = 0, locked_until = NULL, last_login_at = NOW() WHERE id = ?', [(int) $row['id']]);
    return null;
}

function logout_user(): void
{
    $_SESSION = [];
    session_regenerate_id(true);
}

/** Password policy shared by every form that sets a password. */
function password_error(string $password): ?string
{
    if (strlen($password) < 8 || !preg_match('/[A-Za-z]/', $password) || !preg_match('/\d/', $password)) {
        return 'Password must be at least 8 characters and contain a letter and a number.';
    }
    return strlen($password) > 72 ? 'Password must be at most 72 characters.' : null;
}
~~~~

### `smart-library/includes/bootstrap.php`

~~~~php
<?php
/** Loaded first by every page: configuration, security headers, session and CSRF check. */

require_once __DIR__ . '/../config/database.php';
date_default_timezone_set(APP_TIMEZONE);
ini_set('display_errors', APP_DEBUG ? '1' : '0');
error_reporting(E_ALL);

require_once __DIR__ . '/db.php';
require_once __DIR__ . '/functions.php';
require_once __DIR__ . '/csrf.php';
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/library.php';
require_once __DIR__ . '/catalog.php';
require_once __DIR__ . '/upload.php';
require_once __DIR__ . '/layout.php';

// Last-resort handler: log the detail, show the visitor a safe message.
set_exception_handler(function (Throwable $ex) {
    error_log((string) $ex);
    if (!headers_sent()) {
        http_response_code(500);
    }
    $message = APP_DEBUG ? $ex->getMessage()
        : ($ex instanceof PDOException
            ? 'A database error occurred. Check the settings in config/database.php and that sql/library.sql has been imported.'
            : 'Something went wrong. Please try again.');
    echo '<!doctype html><meta charset="utf-8"><title>Error</title><h1>Error</h1><p>'
        . htmlspecialchars($message, ENT_QUOTES, 'UTF-8') . '</p>';
});

header('X-Frame-Options: DENY');
header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: same-origin');
header("Content-Security-Policy: default-src 'self'; style-src 'self' 'unsafe-inline'; img-src 'self' data: blob:; frame-ancestors 'none'; form-action 'self'");
header('Cache-Control: no-store');

ini_set('session.use_strict_mode', '1');
session_name('SLMSID');
session_set_cookie_params([
    'path'     => '/',
    'httponly' => true,
    'samesite' => 'Lax',
    'secure'   => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
]);
session_start();

// Sign out idle sessions.
if (!empty($_SESSION['user_id']) && time() - ($_SESSION['last_seen'] ?? 0) > SESSION_IDLE_SECONDS) {
    logout_user();
    flash('warning', 'You were signed out after 30 minutes of inactivity.');
}
$_SESSION['last_seen'] = time();

if (is_post()) {
    csrf_verify();
}
~~~~

### `smart-library/includes/catalog.php`

~~~~php
<?php
/** Catalog search shared by the staff and member views, plus cover rendering. */

function catalog_filters(): array
{
    return [
        'q'            => mb_substr(get_str('q'), 0, 100),
        'category'     => get_int('category'),
        'author'       => get_int('author'),
        'availability' => get_str('availability'),   // '', 'available', 'out'
        'sort'         => get_str('sort', 'title'),  // title, author, newest, year
        'archived'     => get_str('archived') === '1' && is_staff(),
    ];
}

function catalog_search(array $f, int $page, int $perPage = 8): array
{
    $where  = ['b.is_archived = ?'];
    $params = [$f['archived'] ? 1 : 0];

    // Every word must match at least one of title, author, ISBN or category.
    foreach (preg_split('/\s+/', $f['q'], -1, PREG_SPLIT_NO_EMPTY) as $word) {
        $isbn = preg_match('/^[\d\-]+[Xx]?$/', $word) ? str_replace('-', '', $word) : $word;
        $where[] = '(b.title LIKE ? OR a.name LIKE ? OR b.isbn LIKE ? OR c.name LIKE ?)';
        array_push($params, like_term($word), like_term($word), like_term($isbn), like_term($word));
    }
    if ($f['category'] > 0) {
        $where[] = 'b.category_id = ?';
        $params[] = $f['category'];
    }
    if ($f['author'] > 0) {
        $where[] = 'b.author_id = ?';
        $params[] = $f['author'];
    }
    if ($f['availability'] === 'available') {
        $where[] = 'b.available_copies > 0';
    } elseif ($f['availability'] === 'out') {
        $where[] = 'b.available_copies = 0';
    }

    $from = ' FROM books b JOIN authors a ON a.id = b.author_id JOIN categories c ON c.id = b.category_id
             WHERE ' . implode(' AND ', $where);
    $p = paginate((int) db_value('SELECT COUNT(*)' . $from, $params), $perPage, $page);

    // ORDER BY cannot be parameterised, so only whitelisted fragments are used.
    $orders = ['title' => 'b.title', 'author' => 'a.name, b.title', 'newest' => 'b.id DESC', 'year' => 'b.published_year DESC, b.title'];
    $order = $orders[$f['sort']] ?? $orders['title'];

    $rows = db_all("SELECT b.*, a.name AS author, c.name AS category $from ORDER BY $order LIMIT ? OFFSET ?",
        array_merge($params, [$p['per_page'], $p['offset']]));
    return ['rows' => $rows, 'p' => $p];
}

function cover_html(array $book, string $size = ''): string
{
    $class = 'cover ' . ($size ? 'cover-' . $size : '');
    if (!empty($book['cover_image'])) {
        return '<img class="' . e($class) . '" src="' . e(url('uploads/covers/' . $book['cover_image'])) . '" alt="Cover of ' . e($book['title']) . '">';
    }
    // Generated placeholder: colour chosen from the title so it stays stable.
    $tone = abs(crc32($book['title'])) % 6;
    return '<span class="' . e($class) . ' cover-gen tone-' . $tone . '" aria-hidden="true">' . e(mb_substr($book['title'], 0, 1)) . '</span>';
}

function render_catalog_filters(array $f, string $path): void
{
    $categories = db_all('SELECT id, name FROM categories ORDER BY name');
    $authors = db_all('SELECT id, name FROM authors ORDER BY name');
    ?>
    <form class="filters card" method="get" action="<?= e(url($path)) ?>" data-live-search="#results">
        <input type="search" name="q" value="<?= e($f['q']) ?>" placeholder="Search title, author, ISBN or category  ( / )" maxlength="100" data-search-input aria-label="Keyword">
        <select name="category" aria-label="Category">
            <option value="">All categories</option>
            <?php foreach ($categories as $c): ?>
                <option value="<?= (int) $c['id'] ?>" <?= $f['category'] === (int) $c['id'] ? 'selected' : '' ?>><?= e($c['name']) ?></option>
            <?php endforeach; ?>
        </select>
        <select name="author" aria-label="Author">
            <option value="">All authors</option>
            <?php foreach ($authors as $a): ?>
                <option value="<?= (int) $a['id'] ?>" <?= $f['author'] === (int) $a['id'] ? 'selected' : '' ?>><?= e($a['name']) ?></option>
            <?php endforeach; ?>
        </select>
        <select name="availability" aria-label="Availability">
            <option value="">Any availability</option>
            <option value="available" <?= $f['availability'] === 'available' ? 'selected' : '' ?>>Available now</option>
            <option value="out" <?= $f['availability'] === 'out' ? 'selected' : '' ?>>All copies out</option>
        </select>
        <select name="sort" aria-label="Sort by">
            <?php foreach (['title' => 'Sort: Title', 'author' => 'Sort: Author', 'newest' => 'Sort: Recently added', 'year' => 'Sort: Publication year'] as $k => $label): ?>
                <option value="<?= e($k) ?>" <?= $f['sort'] === $k ? 'selected' : '' ?>><?= e($label) ?></option>
            <?php endforeach; ?>
        </select>
        <?php if (is_staff()): ?>
            <label class="check"><input type="checkbox" name="archived" value="1" <?= $f['archived'] ? 'checked' : '' ?>> Archived</label>
        <?php endif; ?>
        <button class="btn btn-primary">Search</button>
        <a class="btn" href="<?= e(url($path)) ?>">Reset</a>
    </form>
    <?php
}
~~~~

### `smart-library/includes/csrf.php`

~~~~php
<?php
/** CSRF protection: one random token per session, checked on every POST request. */

function csrf_token(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">';
}

/** Called from bootstrap.php, so no page can forget the check. */
function csrf_verify(): void
{
    $sent = $_POST['csrf_token'] ?? '';
    if (!is_string($sent) || !hash_equals(csrf_token(), $sent)) {
        http_response_code(403);
        exit('Your form has expired or the upload was too large. Go back, reload the page and try again.');
    }
}
~~~~

### `smart-library/includes/db.php`

~~~~php
<?php
/** Thin PDO helpers. Every query in the application goes through a prepared statement. */

function db(): PDO
{
    static $pdo = null;
    if ($pdo === null) {
        $dsn = sprintf('mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4', DB_HOST, DB_PORT, DB_NAME);
        $pdo = new PDO($dsn, DB_USER, DB_PASS, [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]);
        // Keep MySQL's NOW() in step with PHP's clock.
        $pdo->prepare('SET time_zone = ?')->execute([date('P')]);
    }
    return $pdo;
}

function db_query(string $sql, array $params = []): PDOStatement
{
    $stmt = db()->prepare($sql);
    $i = 1;
    foreach ($params as $value) {
        // Integers must be bound as integers so LIMIT / OFFSET work with native prepares.
        $type = is_int($value) ? PDO::PARAM_INT : ($value === null ? PDO::PARAM_NULL : PDO::PARAM_STR);
        $stmt->bindValue($i++, $value, $type);
    }
    $stmt->execute();
    return $stmt;
}

function db_all(string $sql, array $params = []): array
{
    return db_query($sql, $params)->fetchAll();
}

function db_one(string $sql, array $params = []): ?array
{
    $row = db_query($sql, $params)->fetch();
    return $row === false ? null : $row;
}

/** First column of the first row (or null). */
function db_value(string $sql, array $params = [])
{
    $value = db_query($sql, $params)->fetchColumn();
    return $value === false ? null : $value;
}

/** Run $work inside a transaction, rolling back on any error. */
function db_transaction(callable $work)
{
    $pdo = db();
    $pdo->beginTransaction();
    try {
        $result = $work();
        $pdo->commit();
        return $result;
    } catch (Throwable $e) {
        $pdo->rollBack();
        throw $e;
    }
}
~~~~

### `smart-library/includes/functions.php`

~~~~php
<?php
/** General-purpose helpers: escaping, URLs, input, flash messages, formatting, pagination. */

/** Escape a value for safe HTML output. */
function e($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** Web path of the application root, so the app works from any sub-folder. */
function base_url(): string
{
    static $base = null;
    if ($base === null) {
        $root   = str_replace('\\', '/', (string) realpath(dirname(__DIR__)));
        $script = str_replace('\\', '/', (string) realpath($_SERVER['SCRIPT_FILENAME']));
        $name   = str_replace('\\', '/', $_SERVER['SCRIPT_NAME']);
        $rel    = substr($script, strlen($root));            // e.g. /admin/books.php
        $base   = str_ends_with(strtolower($name), strtolower($rel))
            ? substr($name, 0, strlen($name) - strlen($rel))
            : '';
    }
    return $base;
}

function url(string $path, array $query = []): string
{
    $url = base_url() . '/' . ltrim($path, '/');
    return $query ? $url . '?' . http_build_query($query) : $url;
}

function redirect(string $path, array $query = []): void
{
    header('Location: ' . url($path, $query));
    exit;
}

// ----- request input (arrays sent where a string is expected are ignored) -----
function get_str(string $key, string $default = ''): string
{
    return isset($_GET[$key]) && is_string($_GET[$key]) ? trim($_GET[$key]) : $default;
}

function post_str(string $key, string $default = ''): string
{
    return isset($_POST[$key]) && is_string($_POST[$key]) ? trim($_POST[$key]) : $default;
}

/** Untrimmed value, for passwords. */
function post_raw(string $key): string
{
    return isset($_POST[$key]) && is_string($_POST[$key]) ? $_POST[$key] : '';
}

function get_int(string $key, int $default = 0): int
{
    $v = filter_var(get_str($key), FILTER_VALIDATE_INT);
    return $v === false ? $default : $v;
}

function post_int(string $key, int $default = 0): int
{
    $v = filter_var(post_str($key), FILTER_VALIDATE_INT);
    return $v === false ? $default : $v;
}

function is_post(): bool
{
    return ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST';
}

/** True for live-search requests that only need the results fragment. */
function is_partial(): bool
{
    return get_str('partial') === '1';
}

/** Valid Y-m-d date string, or null. */
function valid_date(string $value): ?string
{
    $d = DateTime::createFromFormat('!Y-m-d', $value);
    return $d && $d->format('Y-m-d') === $value ? $value : null;
}

// ----- flash messages (shown as toast notifications) -----
function flash(string $type, string $message): void
{
    $_SESSION['flash'][] = ['type' => $type, 'message' => $message];
}

function take_flashes(): array
{
    $messages = $_SESSION['flash'] ?? [];
    unset($_SESSION['flash']);
    return $messages;
}

// ----- formatting -----
function today(): string
{
    return date('Y-m-d');
}

function fmt_date(?string $value): string
{
    return $value ? date('d M Y', strtotime($value)) : '—';
}

function fmt_datetime(?string $value): string
{
    return $value ? date('d M Y, H:i', strtotime($value)) : '—';
}

function money($amount): string
{
    return setting('currency_symbol', '$') . number_format((float) $amount, 2);
}

function doc_no(string $prefix, int $id): string
{
    return sprintf('%s-%06d', $prefix, $id);
}

function badge(string $text, string $tone = 'neutral'): string
{
    return '<span class="badge badge-' . e($tone) . '">' . e($text) . '</span>';
}

function fine_badge(string $status): string
{
    $tones = ['paid' => 'success', 'partial' => 'warning', 'unpaid' => 'danger', 'waived' => 'neutral'];
    return badge(ucfirst($status), $tones[$status] ?? 'neutral');
}

/** Status badge for a loan row containing `status` and `due_date`. */
function loan_badge(array $loan): string
{
    if ($loan['status'] === 'returned') {
        return badge('Returned', 'neutral');
    }
    $days = days_overdue($loan['due_date'], today());
    if ($days > 0) {
        return badge('Overdue ' . $days . 'd', 'danger');
    }
    return $loan['due_date'] === today() ? badge('Due today', 'warning') : badge('On loan', 'success');
}

/** Escape LIKE wildcards so user input is matched literally. */
function like_term(string $term): string
{
    return '%' . addcslashes($term, '%_\\') . '%';
}

// ----- pagination -----
function paginate(int $total, int $perPage, int $page): array
{
    $pages = max(1, (int) ceil($total / $perPage));
    $page  = min(max(1, $page), $pages);
    return ['total' => $total, 'per_page' => $perPage, 'page' => $page, 'pages' => $pages,
            'offset' => ($page - 1) * $perPage];
}

function pagination_links(array $p, string $path): string
{
    if ($p['pages'] <= 1) {
        return '';
    }
    $query = array_filter($_GET, 'is_string');
    unset($query['partial']);
    $link = function (int $page, string $label, bool $active = false, bool $disabled = false) use ($query, $path) {
        if ($disabled) {
            return '<span class="page disabled">' . $label . '</span>';
        }
        $query['page'] = $page;
        return '<a class="page' . ($active ? ' active' : '') . '" href="' . e(url($path, $query)) . '">' . $label . '</a>';
    };
    $html = '<nav class="pagination" aria-label="Pagination">';
    $html .= $link($p['page'] - 1, '&lsaquo; Prev', false, $p['page'] <= 1);
    for ($i = max(1, $p['page'] - 2); $i <= min($p['pages'], $p['page'] + 2); $i++) {
        $html .= $link($i, (string) $i, $i === $p['page']);
    }
    $html .= $link($p['page'] + 1, 'Next &rsaquo;', false, $p['page'] >= $p['pages']);
    return $html . '</nav>';
}

// ----- CSV export -----
function send_csv(string $filename, array $header, array $rows): void
{
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="' . $filename . '"');
    $out = fopen('php://output', 'w');
    fwrite($out, "\xEF\xBB\xBF"); // BOM so Excel detects UTF-8
    foreach (array_merge([$header], $rows) as $row) {
        // Neutralise spreadsheet formula injection.
        $safe = array_map(function ($cell) {
            $cell = (string) $cell;
            return preg_match('/^[=+\-@\t\r]/', $cell) ? "'" . $cell : $cell;
        }, $row);
        fputcsv($out, $safe, ',', '"', '');
    }
    fclose($out);
    exit;
}
~~~~

### `smart-library/includes/history.php`

~~~~php
<?php
/** Loan, fine and payment history tables shared by the staff member view and the member portal. */

function member_loans(int $memberId): array
{
    return db_all(
        'SELECT i.*, b.title, r.return_date FROM issues i JOIN books b ON b.id = i.book_id
      LEFT JOIN `returns` r ON r.issue_id = i.id WHERE i.member_id = ? ORDER BY i.issue_date DESC, i.id DESC', [$memberId]);
}

function render_history(int $memberId): void
{
    $loans = member_loans($memberId);
    $fines = db_all(
        'SELECT f.*, b.title, ' . OUTSTANDING_SQL . ' AS balance FROM fines f
           JOIN issues i ON i.id = f.issue_id JOIN books b ON b.id = i.book_id
          WHERE i.member_id = ? ORDER BY f.created_at DESC, f.id DESC', [$memberId]);
    $payments = db_all(
        'SELECT p.*, b.title FROM fine_payments p JOIN fines f ON f.id = p.fine_id
           JOIN issues i ON i.id = f.issue_id JOIN books b ON b.id = i.book_id
          WHERE i.member_id = ? ORDER BY p.paid_at DESC, p.id DESC', [$memberId]);
    ?>
    <section class="card">
        <h2>Fine history</h2>
        <?php if (!$fines): ?><p class="empty">No fines on record.</p><?php else: ?>
        <div class="table-wrap"><table>
            <thead><tr><th>Date</th><th>Book</th><th>Days late</th><th>Fine</th><th>Paid</th><th>Balance</th><th>Status</th></tr></thead>
            <tbody>
            <?php foreach ($fines as $f): ?>
                <tr>
                    <td><?= e(fmt_date($f['created_at'])) ?></td>
                    <td><a href="<?= e(url('receipt.php', ['type' => 'return', 'id' => $f['issue_id']])) ?>"><?= e($f['title']) ?></a></td>
                    <td><?= (int) $f['overdue_days'] ?></td>
                    <td><?= e(money($f['amount'])) ?></td>
                    <td><?= e(money($f['amount_paid'])) ?></td>
                    <td><?= e(money($f['balance'])) ?></td>
                    <td><?= fine_badge($f['status']) ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table></div>
        <?php endif; ?>
    </section>
    <?php if ($payments): ?>
    <section class="card">
        <h2>Payments</h2>
        <div class="table-wrap"><table>
            <thead><tr><th>Receipt</th><th>Date</th><th>Book</th><th>Method</th><th>Amount</th></tr></thead>
            <tbody>
            <?php foreach ($payments as $p): ?>
                <tr>
                    <td><a href="<?= e(url('receipt.php', ['type' => 'payment', 'id' => $p['id']])) ?>"><?= e(doc_no('PAY', (int) $p['id'])) ?></a></td>
                    <td><?= e(fmt_datetime($p['paid_at'])) ?></td>
                    <td><?= e($p['title']) ?></td>
                    <td><?= e(ucfirst($p['method'])) ?></td>
                    <td><?= e(money($p['amount'])) ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table></div>
    </section>
    <?php endif; ?>
    <section class="card">
        <h2>Loan history</h2>
        <?php if (!$loans): ?><p class="empty">No loans yet.</p><?php else: ?>
        <div class="table-wrap"><table>
            <thead><tr><th>Loan</th><th>Book</th><th>Issued</th><th>Due</th><th>Returned</th><th>Status</th></tr></thead>
            <tbody>
            <?php foreach ($loans as $l): ?>
                <tr>
                    <td><a href="<?= e(url('receipt.php', ['type' => 'issue', 'id' => $l['id']])) ?>"><?= e(doc_no('ISS', (int) $l['id'])) ?></a></td>
                    <td><?= e($l['title']) ?></td>
                    <td><?= e(fmt_date($l['issue_date'])) ?></td>
                    <td><?= e(fmt_date($l['due_date'])) ?></td>
                    <td><?= e(fmt_date($l['return_date'])) ?></td>
                    <td><?= loan_badge($l) ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table></div>
        <?php endif; ?>
    </section>
    <?php
}
~~~~

### `smart-library/includes/layout.php`

~~~~php
<?php
/** Page chrome: header with sidebar, footer, toasts and standalone error page. */

function nav_items(array $user): array
{
    if ($user['role'] === 'member') {
        return [
            'member/index.php'   => ['My Library', '⌂'],
            'member/catalog.php' => ['Catalog', '⌕'],
            'member/history.php' => ['History & Fines', '≡'],
            'account.php'        => ['My Account', '☺'],
        ];
    }
    $items = [
        'admin/index.php'        => ['Dashboard', '⌂'],
        'admin/books.php'        => ['Catalog', '⌕'],
        'admin/issue.php'        => ['Issue Book', '↗'],
        'admin/returns.php'      => ['Loans & Returns', '↙'],
        'admin/reservations.php' => ['Reservations', '◷'],
        'admin/members.php'      => ['Members', '☺'],
        'admin/fines.php'        => ['Fines', '¤'],
        'admin/reports.php'      => ['Reports', '≡'],
        'admin/taxonomy.php'     => ['Authors & Categories', '✎'],
    ];
    if ($user['role'] === 'admin') {
        $items['admin/users.php']    = ['Staff Accounts', '★'];
        $items['admin/settings.php'] = ['Settings', '⚙'];
    }
    $items['account.php'] = ['My Account', '●'];
    return $items;
}

function page_head(string $title): void
{
    ?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($title) ?> · <?= e(setting('library_name', 'Smart Library')) ?></title>
    <script src="<?= e(url('assets/js/theme.js')) ?>"></script>
    <link rel="stylesheet" href="<?= e(url('assets/css/style.css')) ?>">
</head>
    <?php
}

function render_header(string $title, string $active = ''): void
{
    $user = require_login();
    page_head($title);
    ?>
<body>
<a class="skip" href="#main">Skip to content</a>
<div class="app">
    <aside class="sidebar" id="sidebar">
        <div class="brand"><span class="brand-mark">SL</span><span><?= e(setting('library_name', 'Smart Library')) ?></span></div>
        <nav>
            <?php foreach (nav_items($user) as $path => [$label, $icon]): ?>
                <a href="<?= e(url($path)) ?>" class="<?= $active === $path ? 'active' : '' ?>"><span class="icon" aria-hidden="true"><?= $icon ?></span><?= e($label) ?></a>
            <?php endforeach; ?>
        </nav>
        <form method="post" action="<?= e(url('logout.php')) ?>" class="signout">
            <?= csrf_field() ?>
            <div><strong><?= e($user['full_name']) ?></strong><small><?= e(ucfirst($user['role'])) ?></small></div>
            <button class="btn btn-block">Sign out</button>
        </form>
    </aside>
    <div class="content">
        <header class="topbar">
            <button type="button" class="btn menu-btn" data-toggle-sidebar aria-label="Open menu">☰</button>
            <h1><?= e($title) ?></h1>
            <button type="button" class="btn" data-toggle-theme aria-label="Toggle dark mode">◐</button>
        </header>
        <main id="main">
    <?php
}

function render_toasts(): void
{
    echo '<div class="toasts" aria-live="polite">';
    foreach (take_flashes() as $f) {
        echo '<div class="toast toast-' . e($f['type']) . '" role="status"><span>' . e($f['message']) . '</span>'
            . '<button type="button" aria-label="Dismiss">×</button></div>';
    }
    echo '</div>';
}

function render_footer(): void
{
    ?>
        </main>
    </div>
</div>
<?php render_toasts(); ?>
<script src="<?= e(url('assets/js/app.js')) ?>"></script>
</body>
</html>
    <?php
}

function render_error_page(string $title, string $message): void
{
    page_head($title);
    echo '<body class="centered"><div class="card auth-card"><h1>' . e($title) . '</h1><p>' . e($message) . '</p>'
        . '<a class="btn btn-primary" href="' . e(url('index.php')) . '">Back to home</a></div></body></html>';
    exit;
}
~~~~

### `smart-library/includes/library.php`

~~~~php
<?php
/** Circulation business rules: issue, renew, return, fines, payments and holds. */

/** An error whose message is safe to show to the user. */
class LibraryException extends RuntimeException
{
}

/** SQL expression for what is still owed on a fine row aliased `f`. */
const OUTSTANDING_SQL = "CASE WHEN f.status = 'waived' THEN 0 ELSE f.amount - f.amount_paid END";

function setting(string $key, string $default = ''): string
{
    static $cache = null;
    if ($cache === null) {
        $cache = [];
        foreach (db_all('SELECT setting_key, setting_value FROM settings') as $row) {
            $cache[$row['setting_key']] = $row['setting_value'];
        }
    }
    return $cache[$key] ?? $default;
}

function log_activity(string $action, string $description): void
{
    $userId = current_user()['id'] ?? null;
    db_query('INSERT INTO activity_log (user_id, action, description) VALUES (?, ?, ?)',
        [$userId === null ? null : (int) $userId, $action, mb_substr($description, 0, 255)]);
}

/** Whole days between the due date and the return date (never negative). */
function days_overdue(string $dueDate, string $returnDate): int
{
    $diff = (new DateTime($dueDate))->diff(new DateTime($returnDate));
    return $diff->invert ? 0 : $diff->days;
}

/** fine = overdue days x daily rate, limited to the cap when the cap is above zero. */
function calculate_fine(int $days, float $rate, float $cap): float
{
    $amount = round($days * $rate, 2);
    return ($cap > 0 && $amount > $cap) ? round($cap, 2) : $amount;
}

function member_outstanding(int $memberId): float
{
    return (float) db_value(
        'SELECT COALESCE(SUM(' . OUTSTANDING_SQL . '), 0)
           FROM fines f JOIN issues i ON i.id = f.issue_id WHERE i.member_id = ?',
        [$memberId]
    );
}

function member_active_loans(int $memberId): int
{
    return (int) db_value("SELECT COUNT(*) FROM issues WHERE member_id = ? AND status = 'issued'", [$memberId]);
}

/** Reasons (if any) why a member may not borrow right now. */
function member_block_reasons(array $member): array
{
    $reasons = [];
    if ($member['status'] !== 'active') {
        $reasons[] = 'Membership is deactivated.';
    }
    $owed = member_outstanding((int) $member['id']);
    if ($owed > 0) {
        $reasons[] = 'Unpaid fines of ' . money($owed) . '.';
    }
    $limit = (int) setting('max_books_per_member', '3');
    if (member_active_loans((int) $member['id']) >= $limit) {
        $reasons[] = 'Issue limit of ' . $limit . ' books reached.';
    }
    return $reasons;
}

/**
 * Copies on the shelf that are not spoken for by the hold queue.
 * Holds placed before this member's own hold take priority over them.
 */
function copies_free_for(array $book, int $memberId): int
{
    $bookId = (int) $book['id'];
    $own = db_value("SELECT id FROM reservations WHERE book_id = ? AND member_id = ? AND status = 'pending'", [$bookId, $memberId]);
    $sql = "SELECT COUNT(*) FROM reservations r JOIN members m ON m.id = r.member_id
             WHERE r.book_id = ? AND r.status = 'pending' AND m.status = 'active' AND r.member_id <> ?";
    $params = [$bookId, $memberId];
    if ($own !== null) {
        $sql .= ' AND r.id < ?';
        $params[] = (int) $own;
    }
    return (int) $book['available_copies'] - (int) db_value($sql, $params);
}

/** Issue a book. Row locks stop two desks lending the same last copy. Returns the issue id. */
function issue_book(int $memberId, int $bookId, int $staffId): int
{
    $period = max(1, (int) setting('loan_period_days', '14'));

    return db_transaction(function () use ($memberId, $bookId, $staffId, $period) {
        $member = db_one('SELECT m.id, m.status, u.full_name FROM members m JOIN users u ON u.id = m.user_id
                           WHERE m.id = ? FOR UPDATE', [$memberId]);
        if ($member === null) {
            throw new LibraryException('Please select a valid member.');
        }
        $book = db_one('SELECT id, title, available_copies, is_archived FROM books WHERE id = ? FOR UPDATE', [$bookId]);
        if ($book === null || $book['is_archived']) {
            throw new LibraryException('Please select a valid book.');
        }
        $reasons = member_block_reasons($member);
        if ($reasons) {
            throw new LibraryException('Cannot issue: ' . implode(' ', $reasons));
        }
        if (db_value("SELECT 1 FROM issues WHERE member_id = ? AND book_id = ? AND status = 'issued'", [$memberId, $bookId])) {
            throw new LibraryException('This member already has a copy of this book.');
        }
        if ((int) $book['available_copies'] < 1) {
            throw new LibraryException('No copies of "' . $book['title'] . '" are available.');
        }
        if (copies_free_for($book, $memberId) < 1) {
            throw new LibraryException('The available copies are reserved for members ahead in the hold queue.');
        }

        $due = (new DateTime(today()))->modify("+{$period} days")->format('Y-m-d');
        db_query('INSERT INTO issues (book_id, member_id, issued_by, issue_date, due_date) VALUES (?, ?, ?, ?, ?)',
            [$bookId, $memberId, $staffId, today(), $due]);
        $issueId = (int) db()->lastInsertId();
        db_query('UPDATE books SET available_copies = available_copies - 1 WHERE id = ?', [$bookId]);
        db_query("UPDATE reservations SET status = 'fulfilled' WHERE book_id = ? AND member_id = ? AND status = 'pending'",
            [$bookId, $memberId]);
        log_activity('issue', 'Issued "' . $book['title'] . '" to ' . $member['full_name']);
        return $issueId;
    });
}

/** Extend a loan by one loan period. $memberId restricts members to their own loans. */
function renew_issue(int $issueId, ?int $memberId = null): string
{
    $period = max(1, (int) setting('loan_period_days', '14'));
    $max    = (int) setting('max_renewals', '2');

    return db_transaction(function () use ($issueId, $memberId, $period, $max) {
        $loan = db_one(
            'SELECT i.*, b.title, m.status AS member_status FROM issues i
               JOIN books b ON b.id = i.book_id JOIN members m ON m.id = i.member_id
              WHERE i.id = ? FOR UPDATE', [$issueId]);
        if ($loan === null || $loan['status'] !== 'issued' || ($memberId !== null && (int) $loan['member_id'] !== $memberId)) {
            throw new LibraryException('Loan not found.');
        }
        if ($loan['member_status'] !== 'active') {
            throw new LibraryException('Membership is deactivated.');
        }
        if (days_overdue($loan['due_date'], today()) > 0) {
            throw new LibraryException('Overdue loans cannot be renewed. Please return the book.');
        }
        if (member_outstanding((int) $loan['member_id']) > 0) {
            throw new LibraryException('Unpaid fines must be cleared before renewing.');
        }
        if ((int) $loan['renew_count'] >= $max) {
            throw new LibraryException('The maximum of ' . $max . ' renewals has been reached.');
        }
        if (db_value("SELECT 1 FROM reservations WHERE book_id = ? AND status = 'pending' LIMIT 1", [(int) $loan['book_id']])) {
            throw new LibraryException('Another member is waiting for this book.');
        }
        $due = (new DateTime($loan['due_date']))->modify("+{$period} days")->format('Y-m-d');
        db_query('UPDATE issues SET due_date = ?, renew_count = renew_count + 1 WHERE id = ?', [$due, $issueId]);
        log_activity('renew', 'Renewed "' . $loan['title'] . '" until ' . fmt_date($due));
        return $due;
    });
}

/**
 * Mark a loan returned, create the fine if overdue and optionally take payment.
 * Returns ['overdue_days' => int, 'fine' => float].
 */
function return_book(int $issueId, string $returnDate, string $condition, string $notes,
                     float $payNow, string $method, int $staffId): array
{
    $rate = max(0.0, (float) setting('fine_per_day', '0'));
    $cap  = max(0.0, (float) setting('fine_cap', '0'));

    return db_transaction(function () use ($issueId, $returnDate, $condition, $notes, $payNow, $method, $staffId, $rate, $cap) {
        $loan = db_one(
            'SELECT i.*, b.title, u.full_name FROM issues i
               JOIN books b ON b.id = i.book_id
               JOIN members m ON m.id = i.member_id
               JOIN users u ON u.id = m.user_id
              WHERE i.id = ? FOR UPDATE', [$issueId]);
        if ($loan === null || $loan['status'] !== 'issued') {
            throw new LibraryException('This loan does not exist or has already been returned.');
        }
        if (valid_date($returnDate) === null || $returnDate < $loan['issue_date'] || $returnDate > today()) {
            throw new LibraryException('Return date must be between the issue date and today.');
        }
        if (!in_array($condition, ['good', 'worn', 'damaged'], true)) {
            throw new LibraryException('Invalid book condition.');
        }

        $days = days_overdue($loan['due_date'], $returnDate);
        $fine = calculate_fine($days, $rate, $cap);

        db_query('INSERT INTO `returns` (issue_id, return_date, overdue_days, book_condition, notes, received_by) VALUES (?, ?, ?, ?, ?, ?)',
            [$issueId, $returnDate, $days, $condition, mb_substr($notes, 0, 255), $staffId]);
        db_query("UPDATE issues SET status = 'returned' WHERE id = ?", [$issueId]);
        db_query('UPDATE books SET available_copies = LEAST(total_copies, available_copies + 1) WHERE id = ?', [(int) $loan['book_id']]);
        log_activity('return', 'Returned "' . $loan['title'] . '" from ' . $loan['full_name']);

        if ($fine > 0) {
            db_query('INSERT INTO fines (issue_id, overdue_days, rate_per_day, amount) VALUES (?, ?, ?, ?)',
                [$issueId, $days, number_format($rate, 2, '.', ''), number_format($fine, 2, '.', '')]);
            $fineId = (int) db()->lastInsertId();
            if ($payNow > 0) {
                apply_payment($fineId, $payNow, $method, $staffId);
            }
        } elseif ($payNow > 0) {
            throw new LibraryException('No fine is due, so no payment can be recorded.');
        }
        return ['overdue_days' => $days, 'fine' => $fine];
    });
}

/** Must run inside a transaction. Returns the payment id. */
function apply_payment(int $fineId, float $amount, string $method, int $staffId): int
{
    $fine = db_one(
        'SELECT f.*, u.full_name FROM fines f
           JOIN issues i ON i.id = f.issue_id
           JOIN members m ON m.id = i.member_id
           JOIN users u ON u.id = m.user_id
          WHERE f.id = ? FOR UPDATE', [$fineId]);
    if ($fine === null || $fine['status'] === 'waived' || $fine['status'] === 'paid') {
        throw new LibraryException('This fine has no outstanding balance.');
    }
    if (!in_array($method, ['cash', 'card', 'online'], true)) {
        throw new LibraryException('Choose a valid payment method.');
    }
    // Compare in cents to avoid floating-point surprises.
    $owed = (int) round(((float) $fine['amount'] - (float) $fine['amount_paid']) * 100);
    $pay  = (int) round($amount * 100);
    if ($pay < 1 || $pay > $owed) {
        throw new LibraryException('Payment must be between 0.01 and the outstanding ' . money($owed / 100) . '.');
    }
    $paid = (int) round((float) $fine['amount_paid'] * 100) + $pay;
    db_query('UPDATE fines SET amount_paid = ?, status = ? WHERE id = ?',
        [number_format($paid / 100, 2, '.', ''), $pay === $owed ? 'paid' : 'partial', $fineId]);
    db_query('INSERT INTO fine_payments (fine_id, amount, method, received_by) VALUES (?, ?, ?, ?)',
        [$fineId, number_format($pay / 100, 2, '.', ''), $method, $staffId]);
    $paymentId = (int) db()->lastInsertId();
    log_activity('payment', 'Received ' . money($pay / 100) . ' from ' . $fine['full_name']);
    return $paymentId;
}

function record_payment(int $fineId, float $amount, string $method, int $staffId): int
{
    return db_transaction(fn () => apply_payment($fineId, $amount, $method, $staffId));
}

function waive_fine(int $fineId): void
{
    $count = db_query("UPDATE fines SET status = 'waived' WHERE id = ? AND status IN ('unpaid','partial')", [$fineId])->rowCount();
    if ($count !== 1) {
        throw new LibraryException('Only outstanding fines can be waived.');
    }
    log_activity('waive', 'Waived the balance of fine ' . doc_no('FIN', $fineId));
}

function place_reservation(int $bookId, int $memberId): void
{
    db_transaction(function () use ($bookId, $memberId) {
        $member = db_one('SELECT id, status FROM members WHERE id = ? FOR UPDATE', [$memberId]);
        $book = db_one('SELECT id, title, available_copies, is_archived FROM books WHERE id = ? FOR UPDATE', [$bookId]);
        if ($member === null || $member['status'] !== 'active') {
            throw new LibraryException('Only active members can reserve books.');
        }
        if (member_outstanding($memberId) > 0) {
            throw new LibraryException('Clear your unpaid fines before reserving.');
        }
        if ($book === null || $book['is_archived']) {
            throw new LibraryException('Book not found.');
        }
        if (db_value("SELECT 1 FROM issues WHERE book_id = ? AND member_id = ? AND status = 'issued'", [$bookId, $memberId])
            || db_value("SELECT 1 FROM reservations WHERE book_id = ? AND member_id = ? AND status = 'pending'", [$bookId, $memberId])) {
            throw new LibraryException('You already have this book or a hold on it.');
        }
        if (copies_free_for($book, $memberId) > 0) {
            throw new LibraryException('A copy is on the shelf now - just ask at the desk.');
        }
        db_query('INSERT INTO reservations (book_id, member_id) VALUES (?, ?)', [$bookId, $memberId]);
        log_activity('reserve', 'Hold placed on "' . $book['title'] . '"');
    });
}

function cancel_reservation(int $reservationId, ?int $memberId = null): void
{
    $sql = "UPDATE reservations SET status = 'cancelled' WHERE id = ? AND status = 'pending'";
    $params = [$reservationId];
    if ($memberId !== null) {
        $sql .= ' AND member_id = ?';
        $params[] = $memberId;
    }
    if (db_query($sql, $params)->rowCount() !== 1) {
        throw new LibraryException('Reservation not found.');
    }
}
~~~~

### `smart-library/includes/upload.php`

~~~~php
<?php
/** Cover image upload with size, MIME-type and image-content checks. */

const MAX_COVER_BYTES = 2097152; // 2 MB
const COVER_TYPES = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];

function cover_dir(): string
{
    return dirname(__DIR__) . '/uploads/covers';
}

/** Returns the stored file name, or null when no file was chosen. */
function save_cover(string $field): ?string
{
    $file = $_FILES[$field] ?? null;
    if ($file === null || !is_int($file['error']) || $file['error'] === UPLOAD_ERR_NO_FILE) {
        return null;
    }
    if ($file['error'] === UPLOAD_ERR_INI_SIZE || $file['error'] === UPLOAD_ERR_FORM_SIZE || $file['size'] > MAX_COVER_BYTES) {
        throw new LibraryException('Cover image must be 2 MB or smaller.');
    }
    if ($file['error'] !== UPLOAD_ERR_OK || !is_uploaded_file($file['tmp_name'])) {
        throw new LibraryException('The cover image could not be uploaded.');
    }
    // Trust the file contents, never the client's name or Content-Type.
    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
    $info = @getimagesize($file['tmp_name']);
    if (!isset(COVER_TYPES[$mime]) || $info === false || $info['mime'] !== $mime) {
        throw new LibraryException('Cover must be a JPG, PNG or WEBP image.');
    }
    if ($info[0] > 4000 || $info[1] > 4000) {
        throw new LibraryException('Cover dimensions must not exceed 4000 x 4000 pixels.');
    }
    $name = bin2hex(random_bytes(16)) . '.' . COVER_TYPES[$mime];
    if (!move_uploaded_file($file['tmp_name'], cover_dir() . '/' . $name)) {
        throw new LibraryException('Could not save the image. Check that uploads/covers is writable.');
    }
    return $name;
}

function delete_cover(?string $name): void
{
    if ($name && preg_match('/^[a-f0-9]{32}\.(jpg|png|webp)$/', $name)) {
        $path = cover_dir() . '/' . $name;
        if (is_file($path)) {
            unlink($path);
        }
    }
}
~~~~

### `smart-library/index.php`

~~~~php
<?php
require __DIR__ . '/includes/bootstrap.php';

$user = current_user();
redirect($user ? home_path($user) : 'login.php');
~~~~

### `smart-library/login.php`

~~~~php
<?php
require __DIR__ . '/includes/bootstrap.php';

if ($user = current_user()) {
    redirect(home_path($user));
}
$error = null;
$username = '';
if (is_post()) {
    $username = post_str('username');
    $password = post_raw('password');
    if ($username === '' || $password === '') {
        $error = 'Enter your username and password.';
    } else {
        $error = attempt_login($username, $password);
        if ($error === null) {
            $user = db_one('SELECT u.full_name, r.name AS role FROM users u JOIN roles r ON r.id = u.role_id WHERE u.id = ?', [$_SESSION['user_id']]);
            flash('success', 'Welcome back, ' . $user['full_name'] . '.');
            redirect(home_path($user));
        }
    }
}
page_head('Sign in');
?>
<body class="centered">
<div class="card auth-card">
    <div class="brand"><span class="brand-mark">SL</span><span><?= e(setting('library_name', 'Smart Library')) ?></span></div>
    <h1>Sign in</h1>
    <?php if ($error): ?><div class="alert alert-danger" role="alert"><?= e($error) ?></div><?php endif; ?>
    <form method="post" data-validate novalidate>
        <?= csrf_field() ?>
        <label>Username
            <input type="text" name="username" value="<?= e($username) ?>" required maxlength="50" autocomplete="username" autofocus>
        </label>
        <label>Password
            <input type="password" name="password" required maxlength="72" autocomplete="current-password">
        </label>
        <button class="btn btn-primary btn-block">Sign in</button>
    </form>
    <p class="muted">Members: ask the library desk for your account.</p>
</div>
<?php render_toasts(); ?>
<script src="<?= e(url('assets/js/app.js')) ?>"></script>
</body>
</html>
~~~~

### `smart-library/logout.php`

~~~~php
<?php
require __DIR__ . '/includes/bootstrap.php';

if (is_post()) {   // CSRF token already verified by bootstrap
    logout_user();
    flash('success', 'You have signed out.');
}
redirect('login.php');
~~~~

### `smart-library/account.php`

~~~~php
<?php
/** Every signed-in user: change password. Members can also update contact details. */
require __DIR__ . '/includes/bootstrap.php';
$user = require_login();
$memberId = (int) ($user['member_id'] ?? 0);

if (is_post()) {
    if (post_str('action') === 'password') {
        $current = post_raw('current_password');
        $new     = post_raw('new_password');
        $confirm = post_raw('confirm_password');
        $hash = db_value('SELECT password_hash FROM users WHERE id = ?', [(int) $user['id']]);
        if (!password_verify($current, $hash)) {
            flash('danger', 'Your current password is incorrect.');
        } elseif ($error = password_error($new)) {
            flash('danger', $error);
        } elseif ($new !== $confirm) {
            flash('danger', 'The new passwords do not match.');
        } else {
            db_query('UPDATE users SET password_hash = ? WHERE id = ?', [password_hash($new, PASSWORD_DEFAULT), (int) $user['id']]);
            session_regenerate_id(true);
            flash('success', 'Password changed.');
        }
    } elseif ($memberId) {
        $phone = post_str('phone');
        $address = post_str('address');
        if (!preg_match('/^[0-9+\-() ]{0,20}$/', $phone) || mb_strlen($address) > 255) {
            flash('danger', 'Please enter a valid phone number and an address under 255 characters.');
        } else {
            db_query('UPDATE members SET phone = ?, address = ? WHERE id = ?', [$phone, $address, $memberId]);
            flash('success', 'Contact details saved.');
        }
    }
    redirect('account.php');
}

$member = $memberId ? db_one('SELECT * FROM members WHERE id = ?', [$memberId]) : null;
render_header('My Account', 'account.php');
?>
<div class="grid grid-2">
    <section class="card">
        <h2>Change password</h2>
        <form method="post" data-validate novalidate>
            <?= csrf_field() ?>
            <input type="hidden" name="action" value="password">
            <label>Current password <input type="password" name="current_password" required autocomplete="current-password"></label>
            <label>New password <input type="password" name="new_password" required minlength="8" maxlength="72" data-password autocomplete="new-password">
                <small>At least 8 characters, with a letter and a number.</small></label>
            <label>Confirm new password <input type="password" name="confirm_password" required data-match="new_password" autocomplete="new-password"></label>
            <button class="btn btn-primary">Update password</button>
        </form>
    </section>
    <section class="card">
        <h2>Profile</h2>
        <dl class="facts">
            <dt>Name</dt><dd><?= e($user['full_name']) ?></dd>
            <dt>Username</dt><dd><?= e($user['username']) ?></dd>
            <dt>Email</dt><dd><?= e($user['email']) ?></dd>
            <dt>Role</dt><dd><?= e(ucfirst($user['role'])) ?></dd>
            <?php if ($member): ?><dt>Member code</dt><dd><?= e($member['member_code']) ?></dd><?php endif; ?>
        </dl>
        <?php if ($member): ?>
            <form method="post" data-validate novalidate>
                <?= csrf_field() ?>
                <input type="hidden" name="action" value="contact">
                <label>Phone <input type="tel" name="phone" value="<?= e($member['phone']) ?>" maxlength="20" pattern="[0-9+\-\(\) ]*"></label>
                <label>Address <input type="text" name="address" value="<?= e($member['address']) ?>" maxlength="255"></label>
                <button class="btn">Save contact details</button>
            </form>
        <?php endif; ?>
    </section>
</div>
<?php render_footer(); ?>
~~~~

### `smart-library/receipt.php`

~~~~php
<?php
/** Printable receipts: ?type=issue|return (id = issue id) or ?type=payment (id = payment id). */
require __DIR__ . '/includes/bootstrap.php';
$user = require_login();
$type = get_str('type', 'issue');
$id = get_int('id');

if (!in_array($type, ['issue', 'return', 'payment'], true)) {
    render_error_page('Not found', 'Unknown receipt type.');
}
$payment = null;
if ($type === 'payment') {
    $payment = db_one(
        'SELECT p.*, f.issue_id, s.full_name AS staff FROM fine_payments p
           JOIN fines f ON f.id = p.fine_id JOIN users s ON s.id = p.received_by WHERE p.id = ?', [$id]);
    $issueId = (int) ($payment['issue_id'] ?? 0);
} else {
    $issueId = $id;
}

$r = db_one(
    'SELECT i.*, b.title, b.isbn, a.name AS author, m.id AS member_id, m.member_code, u.full_name AS member_name,
            s.full_name AS issued_by_name, r.return_date, r.overdue_days, r.book_condition, r.notes,
            r.id AS return_id, rs.full_name AS received_by_name,
            f.id AS fine_id, f.rate_per_day, f.amount, f.amount_paid, f.status AS fine_status, f.overdue_days AS fine_days
       FROM issues i
       JOIN books b ON b.id = i.book_id
       JOIN authors a ON a.id = b.author_id
       JOIN members m ON m.id = i.member_id
       JOIN users u ON u.id = m.user_id
       JOIN users s ON s.id = i.issued_by
  LEFT JOIN `returns` r ON r.issue_id = i.id
  LEFT JOIN users rs ON rs.id = r.received_by
  LEFT JOIN fines f ON f.issue_id = i.id
      WHERE i.id = ?', [$issueId]);

// Members may only see their own receipts.
if ($r === null || (!is_staff() && (int) $r['member_id'] !== (int) $user['member_id'])
    || ($type === 'return' && $r['return_id'] === null)) {
    http_response_code(404);
    render_error_page('Not found', 'That receipt does not exist.');
}

$titles = ['issue' => 'Issue Receipt', 'return' => 'Return Receipt', 'payment' => 'Payment Receipt'];
$number = ['issue' => doc_no('ISS', $issueId), 'return' => doc_no('RET', (int) $r['return_id']), 'payment' => doc_no('PAY', $id)][$type];

render_header($titles[$type]);
?>
<div class="receipt card">
    <div class="receipt-head">
        <div><h2><?= e(setting('library_name')) ?></h2><p class="muted"><?= e($titles[$type]) ?></p></div>
        <div class="right"><strong><?= e($number) ?></strong><br><small>Printed <?= e(fmt_datetime(date('Y-m-d H:i:s'))) ?></small></div>
    </div>
    <dl class="facts">
        <dt>Member</dt><dd><?= e($r['member_name']) ?> (<?= e($r['member_code']) ?>)</dd>
        <dt>Book</dt><dd><?= e($r['title']) ?> — <?= e($r['author']) ?></dd>
        <dt>ISBN</dt><dd><?= e($r['isbn']) ?></dd>
        <dt>Issued on</dt><dd><?= e(fmt_date($r['issue_date'])) ?></dd>
        <dt>Due date</dt><dd><strong><?= e(fmt_date($r['due_date'])) ?></strong></dd>
        <?php if ($type === 'issue'): ?>
            <dt>Issued by</dt><dd><?= e($r['issued_by_name']) ?></dd>
        <?php elseif ($type === 'return'): ?>
            <dt>Returned on</dt><dd><?= e(fmt_date($r['return_date'])) ?></dd>
            <dt>Overdue days</dt><dd><?= (int) $r['overdue_days'] ?></dd>
            <dt>Condition</dt><dd><?= e(ucfirst($r['book_condition'])) ?></dd>
            <?php if ($r['notes'] !== ''): ?><dt>Notes</dt><dd><?= e($r['notes']) ?></dd><?php endif; ?>
            <dt>Received by</dt><dd><?= e($r['received_by_name']) ?></dd>
        <?php else: ?>
            <dt>Paid on</dt><dd><?= e(fmt_datetime($payment['paid_at'])) ?></dd>
            <dt>Method</dt><dd><?= e(ucfirst($payment['method'])) ?></dd>
            <dt>Received by</dt><dd><?= e($payment['staff']) ?></dd>
        <?php endif; ?>
    </dl>
    <?php if ($type !== 'issue' && $r['fine_id'] !== null):
        $balance = $r['fine_status'] === 'waived' ? 0 : $r['amount'] - $r['amount_paid']; ?>
        <table class="totals">
            <tr><td>Fine (<?= (int) $r['fine_days'] ?> days × <?= e(money($r['rate_per_day'])) ?>)</td><td><?= e(money($r['amount'])) ?></td></tr>
            <?php if ((float) $r['amount'] < round($r['fine_days'] * $r['rate_per_day'], 2)): ?>
                <tr><td colspan="2"><small>Maximum fine cap applied.</small></td></tr>
            <?php endif; ?>
            <?php if ($type === 'payment'): ?><tr><td>This payment</td><td><?= e(money($payment['amount'])) ?></td></tr><?php endif; ?>
            <tr><td>Total paid to date</td><td><?= e(money($r['amount_paid'])) ?></td></tr>
            <tr class="grand"><td>Balance due</td><td><?= e(money($balance)) ?></td></tr>
            <tr><td>Payment status</td><td><?= fine_badge($r['fine_status']) ?></td></tr>
        </table>
    <?php elseif ($type === 'return'): ?>
        <p class="alert alert-success">Returned on time. No fine is due.</p>
    <?php else: ?>
        <p class="muted">Please return or renew the book by the due date. Overdue fine: <?= e(money(setting('fine_per_day'))) ?> per day.</p>
    <?php endif; ?>
    <div class="actions no-print">
        <button type="button" class="btn btn-primary" data-print>Print receipt</button>
        <?php if (is_staff()): ?>
            <a class="btn" href="<?= e(url('admin/member_view.php', ['id' => $r['member_id']])) ?>">Member record</a>
            <a class="btn" href="<?= e(url($type === 'issue' ? 'admin/issue.php' : 'admin/returns.php')) ?>">Next transaction</a>
        <?php else: ?>
            <a class="btn" href="<?= e(url('member/history.php')) ?>">Back to history</a>
        <?php endif; ?>
    </div>
</div>
<?php render_footer(); ?>
~~~~

### `smart-library/.htaccess`

~~~~apache
Options -Indexes
DirectoryIndex index.php
~~~~

### `smart-library/admin/book_form.php`

~~~~php
<?php
/** Add or edit a book, including cover upload. */
require __DIR__ . '/../includes/bootstrap.php';
require_staff();

/** ISBN-10 or ISBN-13 checksum. */
function valid_isbn(string $isbn): bool
{
    if (preg_match('/^\d{13}$/', $isbn)) {
        $sum = 0;
        for ($i = 0; $i < 13; $i++) {
            $sum += (int) $isbn[$i] * ($i % 2 ? 3 : 1);
        }
        return $sum % 10 === 0;
    }
    if (preg_match('/^\d{9}[\dX]$/', $isbn)) {
        $sum = 0;
        for ($i = 0; $i < 10; $i++) {
            $sum += ($isbn[$i] === 'X' ? 10 : (int) $isbn[$i]) * (10 - $i);
        }
        return $sum % 11 === 0;
    }
    return false;
}

/** Find an author by name, creating it when new. */
function author_id(string $name): int
{
    $id = db_value('SELECT id FROM authors WHERE name = ?', [$name]);
    if ($id === null) {
        db_query('INSERT INTO authors (name) VALUES (?)', [$name]);
        $id = db()->lastInsertId();
    }
    return (int) $id;
}

$id = get_int('id');
$book = null;
if ($id) {
    $book = db_one('SELECT b.*, a.name AS author FROM books b JOIN authors a ON a.id = b.author_id WHERE b.id = ?', [$id]);
    if ($book === null) {
        flash('danger', 'Book not found.');
        redirect('admin/books.php');
    }
}
$form = $book ?? ['isbn' => '', 'title' => '', 'author' => '', 'category_id' => '', 'publisher' => '',
    'published_year' => '', 'shelf_location' => '', 'description' => '', 'total_copies' => 1, 'cover_image' => null];
$errors = [];

if (is_post()) {
    foreach (['title', 'author', 'publisher', 'shelf_location', 'description'] as $field) {
        $form[$field] = post_str($field);
    }
    $form['isbn'] = strtoupper(preg_replace('/[\s\-]/', '', post_str('isbn')));
    $form['category_id'] = post_int('category_id');
    $form['published_year'] = post_str('published_year');
    $form['total_copies'] = post_int('total_copies', -1);

    if ($form['title'] === '' || mb_strlen($form['title']) > 200) $errors[] = 'Title is required (maximum 200 characters).';
    if ($form['author'] === '' || mb_strlen($form['author']) > 150) $errors[] = 'Author is required (maximum 150 characters).';
    if (!valid_isbn($form['isbn'])) $errors[] = 'Enter a valid ISBN-10 or ISBN-13 (the check digit must match).';
    elseif (db_value('SELECT 1 FROM books WHERE isbn = ? AND id <> ?', [$form['isbn'], $id])) $errors[] = 'Another book (possibly archived) already uses this ISBN.';
    if (!db_value('SELECT 1 FROM categories WHERE id = ?', [$form['category_id']])) $errors[] = 'Choose a category.';
    if (mb_strlen($form['publisher']) > 150 || mb_strlen($form['shelf_location']) > 30 || mb_strlen($form['description']) > 2000) $errors[] = 'Publisher, shelf or description is too long.';
    $year = $form['published_year'] === '' ? null : filter_var($form['published_year'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1000, 'max_range' => (int) date('Y') + 1]]);
    if ($year === false) $errors[] = 'Publication year is not valid.';
    if ($form['total_copies'] < 0 || $form['total_copies'] > 999) $errors[] = 'Copies must be between 0 and 999.';

    $newCover = null;
    if (!$errors) {
        try {
            $newCover = save_cover('cover');
            $oldCover = db_transaction(function () use ($id, $form, $year, $newCover) {
                $current = $id ? db_one('SELECT * FROM books WHERE id = ? FOR UPDATE', [$id]) : null;
                $onLoan = $current ? $current['total_copies'] - $current['available_copies'] : 0;
                if ($form['total_copies'] < $onLoan) {
                    throw new LibraryException("Copies cannot be fewer than the $onLoan currently on loan.");
                }
                $cover = $newCover ?? ($current['cover_image'] ?? null);
                if (post_str('remove_cover') === '1' && !$newCover) {
                    $cover = null;
                }
                $values = [$form['isbn'], $form['title'], author_id($form['author']), $form['category_id'], $form['publisher'],
                    $year, $form['shelf_location'], $form['description'], $cover, $form['total_copies'], $form['total_copies'] - $onLoan];
                if ($id) {
                    db_query('UPDATE books SET isbn=?, title=?, author_id=?, category_id=?, publisher=?, published_year=?,
                              shelf_location=?, description=?, cover_image=?, total_copies=?, available_copies=? WHERE id=?',
                        array_merge($values, [$id]));
                } else {
                    db_query('INSERT INTO books (isbn, title, author_id, category_id, publisher, published_year,
                              shelf_location, description, cover_image, total_copies, available_copies) VALUES (?,?,?,?,?,?,?,?,?,?,?)', $values);
                }
                log_activity('catalog', ($id ? 'Updated "' : 'Added "') . $form['title'] . '"');
                $old = $current['cover_image'] ?? null;
                return $old !== $cover ? $old : null;
            });
            delete_cover($oldCover);
            flash('success', $id ? 'Book updated.' : 'Book added.');
            redirect('admin/books.php', ['q' => $form['isbn']]);
        } catch (LibraryException $ex) {
            delete_cover($newCover);
            $errors[] = $ex->getMessage();
        }
    }
}

$categories = db_all('SELECT id, name FROM categories ORDER BY name');
$authors = db_all('SELECT name FROM authors ORDER BY name');
render_header($id ? 'Edit Book' : 'Add Book', 'admin/books.php');
?>
<?php foreach ($errors as $error): ?><div class="alert alert-danger" role="alert"><?= e($error) ?></div><?php endforeach; ?>
<form class="card form-grid" method="post" enctype="multipart/form-data" data-validate novalidate>
    <?= csrf_field() ?>
    <label>Title * <input type="text" name="title" value="<?= e($form['title']) ?>" required maxlength="200"></label>
    <label>Author * <input type="text" name="author" value="<?= e($form['author']) ?>" required maxlength="150" list="authors">
        <small>Pick an existing author or type a new name.</small></label>
    <datalist id="authors"><?php foreach ($authors as $a): ?><option value="<?= e($a['name']) ?>"><?php endforeach; ?></datalist>
    <label>ISBN * <input type="text" name="isbn" value="<?= e($form['isbn']) ?>" required maxlength="20" data-isbn></label>
    <label>Category *
        <select name="category_id" required>
            <option value="">Choose…</option>
            <?php foreach ($categories as $c): ?>
                <option value="<?= (int) $c['id'] ?>" <?= (int) $form['category_id'] === (int) $c['id'] ? 'selected' : '' ?>><?= e($c['name']) ?></option>
            <?php endforeach; ?>
        </select></label>
    <label>Publisher <input type="text" name="publisher" value="<?= e($form['publisher']) ?>" maxlength="150"></label>
    <label>Publication year <input type="number" name="published_year" value="<?= e($form['published_year']) ?>" min="1000" max="<?= date('Y') + 1 ?>"></label>
    <label>Shelf location <input type="text" name="shelf_location" value="<?= e($form['shelf_location']) ?>" maxlength="30"></label>
    <label>Total copies * <input type="number" name="total_copies" value="<?= e($form['total_copies']) ?>" required min="0" max="999"></label>
    <label class="span-2">Description <textarea name="description" rows="3" maxlength="2000"><?= e($form['description']) ?></textarea></label>
    <div class="span-2 cover-field">
        <?= $book ? cover_html($book) : '' ?>
        <label>Cover image (JPG, PNG or WEBP, max 2 MB)
            <input type="file" name="cover" accept="image/jpeg,image/png,image/webp" data-max-bytes="<?= MAX_COVER_BYTES ?>" data-preview="#cover-preview"></label>
        <img id="cover-preview" class="cover" alt="Selected cover preview" hidden>
        <?php if ($book && $book['cover_image']): ?>
            <label class="check"><input type="checkbox" name="remove_cover" value="1"> Remove current cover</label>
        <?php endif; ?>
    </div>
    <div class="span-2 actions">
        <button class="btn btn-primary"><?= $id ? 'Save changes' : 'Add book' ?></button>
        <a class="btn" href="<?= e(url('admin/books.php')) ?>">Cancel</a>
    </div>
</form>
<?php render_footer(); ?>
~~~~

### `smart-library/admin/books.php`

~~~~php
<?php
/** Staff catalog: search, delete / archive / restore. Add and edit live in book_form.php. */
require __DIR__ . '/../includes/bootstrap.php';
require_staff();

if (is_post()) {
    $id = post_int('id');
    try {
        $message = db_transaction(function () use ($id) {
            $book = db_one('SELECT * FROM books WHERE id = ? FOR UPDATE', [$id]);
            if ($book === null) {
                throw new LibraryException('Book not found.');
            }
            if (post_str('action') === 'restore') {
                db_query('UPDATE books SET is_archived = 0 WHERE id = ?', [$id]);
                log_activity('catalog', 'Restored "' . $book['title'] . '"');
                return ['Book restored to the catalog.', null];
            }
            if (db_value("SELECT 1 FROM issues WHERE book_id = ? AND status = 'issued' LIMIT 1", [$id])) {
                throw new LibraryException('This book has copies on loan and cannot be deleted.');
            }
            // Books with loan history are archived so that past records stay intact.
            if (db_value('SELECT 1 FROM issues WHERE book_id = ? LIMIT 1', [$id])) {
                db_query('UPDATE books SET is_archived = 1 WHERE id = ?', [$id]);
                db_query("UPDATE reservations SET status = 'cancelled' WHERE book_id = ? AND status = 'pending'", [$id]);
                log_activity('catalog', 'Archived "' . $book['title'] . '"');
                return ['Book has loan history, so it was archived instead of deleted.', null];
            }
            db_query('DELETE FROM books WHERE id = ?', [$id]);
            log_activity('catalog', 'Deleted "' . $book['title'] . '"');
            return ['Book deleted.', $book['cover_image']];
        });
        delete_cover($message[1]);
        flash('success', $message[0]);
    } catch (LibraryException $ex) {
        flash('danger', $ex->getMessage());
    }
    redirect('admin/books.php');
}

$filters = catalog_filters();
$result = catalog_search($filters, get_int('page', 1));

function render_results(array $result): void
{
    $p = $result['p']; ?>
    <p class="muted"><?= (int) $p['total'] ?> result<?= $p['total'] === 1 ? '' : 's' ?></p>
    <?php if (!$result['rows']): ?>
        <div class="card empty">No books match your search.</div>
    <?php else: ?>
        <div class="card table-wrap"><table>
            <thead><tr><th>Cover</th><th>Title / Author</th><th>ISBN</th><th>Category</th><th>Shelf</th><th>Available</th><th>Actions</th></tr></thead>
            <tbody>
            <?php foreach ($result['rows'] as $b): ?>
                <tr>
                    <td><?= cover_html($b, 'sm') ?></td>
                    <td><strong><?= e($b['title']) ?></strong><br><small><?= e($b['author']) ?><?= $b['published_year'] ? ' · ' . (int) $b['published_year'] : '' ?></small></td>
                    <td><?= e($b['isbn']) ?></td>
                    <td><?= e($b['category']) ?></td>
                    <td><?= e($b['shelf_location']) ?></td>
                    <td><?= badge($b['available_copies'] . ' / ' . $b['total_copies'], $b['available_copies'] > 0 ? 'success' : 'danger') ?></td>
                    <td class="row-actions">
                        <?php if (!$b['is_archived']): ?>
                            <?php if ($b['available_copies'] > 0): ?>
                                <a class="btn btn-sm btn-primary" href="<?= e(url('admin/issue.php', ['book_id' => $b['id']])) ?>">Issue</a>
                            <?php endif; ?>
                            <a class="btn btn-sm" href="<?= e(url('admin/book_form.php', ['id' => $b['id']])) ?>">Edit</a>
                        <?php endif; ?>
                        <form method="post" <?= $b['is_archived'] ? '' : 'data-confirm="Delete this book?"' ?>>
                            <?= csrf_field() ?>
                            <input type="hidden" name="id" value="<?= (int) $b['id'] ?>">
                            <?php if ($b['is_archived']): ?>
                                <button class="btn btn-sm" name="action" value="restore">Restore</button>
                            <?php else: ?>
                                <button class="btn btn-sm btn-danger" name="action" value="delete">Delete</button>
                            <?php endif; ?>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table></div>
        <?= pagination_links($p, 'admin/books.php') ?>
    <?php endif;
}

if (is_partial()) {
    render_results($result);
    exit;
}

render_header('Catalog', 'admin/books.php');
?>
<div class="toolbar"><a class="btn btn-primary" href="<?= e(url('admin/book_form.php')) ?>">+ Add book</a></div>
<?php render_catalog_filters($filters, 'admin/books.php'); ?>
<div id="results"><?php render_results($result); ?></div>
<?php render_footer(); ?>
~~~~

### `smart-library/admin/fines.php`

~~~~php
<?php
/** Outstanding fines, payment recording and (admin only) waiving. */
require __DIR__ . '/../includes/bootstrap.php';
$user = require_staff();

if (is_post()) {
    try {
        if (post_str('action') === 'waive') {
            require_role('admin');
            waive_fine(post_int('fine_id'));
            flash('success', 'Fine waived.');
        } else {
            $amount = post_str('amount');
            if (!preg_match('/^\d{1,7}(\.\d{1,2})?$/', $amount)) {
                throw new LibraryException('Enter the payment as a number with up to 2 decimals.');
            }
            $paymentId = record_payment(post_int('fine_id'), (float) $amount, post_str('method'), (int) $user['id']);
            flash('success', 'Payment recorded.');
            redirect('receipt.php', ['type' => 'payment', 'id' => $paymentId]);
        }
    } catch (LibraryException $ex) {
        flash('danger', $ex->getMessage());
    }
    redirect('admin/fines.php');
}

$q = mb_substr(get_str('q'), 0, 100);
$status = get_str('status', 'outstanding');
$where = ['1 = 1'];
$params = [];
if ($status === 'outstanding') {
    $where[] = "f.status IN ('unpaid','partial')";
} elseif (in_array($status, ['paid', 'waived'], true)) {
    $where[] = 'f.status = ?';
    $params[] = $status;
}
if ($q !== '') {
    $where[] = '(u.full_name LIKE ? OR m.member_code LIKE ? OR b.title LIKE ?)';
    array_push($params, like_term($q), like_term($q), like_term($q));
}
$from = ' FROM fines f JOIN issues i ON i.id = f.issue_id JOIN books b ON b.id = i.book_id
          JOIN members m ON m.id = i.member_id JOIN users u ON u.id = m.user_id WHERE ' . implode(' AND ', $where);
$p = paginate((int) db_value('SELECT COUNT(*)' . $from, $params), 10, get_int('page', 1));
$fines = db_all('SELECT f.*, b.title, u.full_name, m.member_code, m.id AS member_id, ' . OUTSTANDING_SQL . " AS balance $from
                 ORDER BY f.created_at DESC, f.id DESC LIMIT ? OFFSET ?", array_merge($params, [$p['per_page'], $p['offset']]));
$totalOwed = (float) db_value('SELECT COALESCE(SUM(' . OUTSTANDING_SQL . '),0) FROM fines f');

function render_results(array $fines, array $p): void
{ ?>
    <?php if (!$fines): ?>
        <div class="card empty">No fines match.</div>
    <?php else: ?>
        <div class="card table-wrap"><table>
            <thead><tr><th>Fine</th><th>Member</th><th>Book</th><th>Days</th><th>Amount</th><th>Balance</th><th>Status</th><th>Record payment</th></tr></thead>
            <tbody>
            <?php foreach ($fines as $f): ?>
                <tr>
                    <td><?= e(doc_no('FIN', (int) $f['id'])) ?></td>
                    <td><a href="<?= e(url('admin/member_view.php', ['id' => $f['member_id']])) ?>"><?= e($f['full_name']) ?></a><br><small><?= e($f['member_code']) ?></small></td>
                    <td><?= e($f['title']) ?></td>
                    <td><?= (int) $f['overdue_days'] ?></td>
                    <td><?= e(money($f['amount'])) ?></td>
                    <td><strong><?= e(money($f['balance'])) ?></strong></td>
                    <td><?= fine_badge($f['status']) ?></td>
                    <td class="row-actions">
                        <?php if ($f['balance'] > 0): ?>
                            <form method="post" class="inline-form" data-validate novalidate>
                                <?= csrf_field() ?>
                                <input type="hidden" name="fine_id" value="<?= (int) $f['id'] ?>">
                                <input type="number" name="amount" value="<?= e(number_format((float) $f['balance'], 2, '.', '')) ?>" min="0.01"
                                       max="<?= e(number_format((float) $f['balance'], 2, '.', '')) ?>" step="0.01" required aria-label="Amount">
                                <select name="method" aria-label="Method"><option value="cash">Cash</option><option value="card">Card</option><option value="online">Online</option></select>
                                <button class="btn btn-sm btn-primary">Pay</button>
                            </form>
                            <?php if (is_admin()): ?>
                                <form method="post" data-confirm="Waive the remaining balance?">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="fine_id" value="<?= (int) $f['id'] ?>">
                                    <button class="btn btn-sm" name="action" value="waive">Waive</button>
                                </form>
                            <?php endif; ?>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table></div>
        <?= pagination_links($p, 'admin/fines.php') ?>
    <?php endif;
}

if (is_partial()) {
    render_results($fines, $p);
    exit;
}
render_header('Fines', 'admin/fines.php');
?>
<p>Total outstanding: <strong><?= e(money($totalOwed)) ?></strong></p>
<form class="filters card" method="get" data-live-search="#results">
    <input type="search" name="q" value="<?= e($q) ?>" placeholder="Search member or book" data-search-input aria-label="Search fines">
    <select name="status" aria-label="Status">
        <?php foreach (['outstanding' => 'Outstanding', 'paid' => 'Paid', 'waived' => 'Waived', 'all' => 'All'] as $k => $label): ?>
            <option value="<?= e($k) ?>" <?= $status === $k ? 'selected' : '' ?>><?= e($label) ?></option>
        <?php endforeach; ?>
    </select>
    <button class="btn btn-primary">Search</button>
</form>
<div id="results"><?php render_results($fines, $p); ?></div>
<?php render_footer(); ?>
~~~~

### `smart-library/admin/index.php`

~~~~php
<?php
require __DIR__ . '/../includes/bootstrap.php';
require_staff();

$books = db_one('SELECT COUNT(*) AS titles, COALESCE(SUM(total_copies),0) AS copies FROM books WHERE is_archived = 0');
$issued = (int) db_value("SELECT COUNT(*) FROM issues WHERE status = 'issued'");
$overdueCount = (int) db_value("SELECT COUNT(*) FROM issues WHERE status = 'issued' AND due_date < ?", [today()]);
$collected = (float) db_value('SELECT COALESCE(SUM(amount),0) FROM fine_payments');
$collectedMonth = (float) db_value('SELECT COALESCE(SUM(amount),0) FROM fine_payments WHERE paid_at >= ?', [date('Y-m-01 00:00:00')]);
$outstanding = (float) db_value('SELECT COALESCE(SUM(' . OUTSTANDING_SQL . '),0) FROM fines f');
$activeMembers = (int) db_value("SELECT COUNT(*) FROM members WHERE status = 'active'");

$overdue = db_all(
    "SELECT i.id, i.due_date, i.status, b.title, u.full_name, m.id AS member_id
       FROM issues i JOIN books b ON b.id = i.book_id JOIN members m ON m.id = i.member_id JOIN users u ON u.id = m.user_id
      WHERE i.status = 'issued' AND i.due_date < ? ORDER BY i.due_date LIMIT 6", [today()]);
$activity = db_all(
    'SELECT l.action, l.description, l.created_at, u.full_name FROM activity_log l
  LEFT JOIN users u ON u.id = l.user_id ORDER BY l.created_at DESC, l.id DESC LIMIT 10');
$popular = db_all(
    'SELECT b.title, COUNT(*) AS loans FROM issues i JOIN books b ON b.id = i.book_id
      GROUP BY b.id, b.title ORDER BY loans DESC, b.title LIMIT 5');

// Loans per day for the last 14 days, including days with none.
$from = date('Y-m-d', strtotime('-13 days'));
$perDay = [];
foreach (db_all('SELECT issue_date, COUNT(*) AS n FROM issues WHERE issue_date >= ? GROUP BY issue_date', [$from]) as $row) {
    $perDay[$row['issue_date']] = (int) $row['n'];
}
$peak = max(1, $perDay ? max($perDay) : 1);

render_header('Dashboard', 'admin/index.php');
?>
<div class="stats">
    <a class="stat card" href="<?= e(url('admin/books.php')) ?>">
        <span>Total books</span><strong><?= (int) $books['copies'] ?></strong><small><?= (int) $books['titles'] ?> titles</small></a>
    <a class="stat card" href="<?= e(url('admin/returns.php')) ?>">
        <span>Books issued</span><strong><?= $issued ?></strong><small><?= $activeMembers ?> active members</small></a>
    <a class="stat card <?= $overdueCount ? 'stat-danger' : '' ?>" href="<?= e(url('admin/reports.php', ['type' => 'overdue'])) ?>">
        <span>Overdue items</span><strong><?= $overdueCount ?></strong><small>need follow-up</small></a>
    <a class="stat card" href="<?= e(url('admin/fines.php')) ?>">
        <span>Fines collected</span><strong><?= e(money($collected)) ?></strong>
        <small><?= e(money($collectedMonth)) ?> this month · <?= e(money($outstanding)) ?> outstanding</small></a>
</div>

<div class="grid grid-2">
    <section class="card">
        <h2>Loans, last 14 days</h2>
        <div class="chart">
            <?php for ($i = 13; $i >= 0; $i--):
                $day = date('Y-m-d', strtotime("-{$i} days"));
                $n = $perDay[$day] ?? 0; ?>
                <div class="bar-col" title="<?= e(fmt_date($day) . ': ' . $n) ?>">
                    <span class="bar-value"><?= $n ?: '' ?></span>
                    <span class="bar" style="height: <?= (int) round($n / $peak * 100) ?>px"></span>
                    <span class="bar-label"><?= e(date('d', strtotime($day))) ?></span>
                </div>
            <?php endfor; ?>
        </div>
    </section>
    <section class="card">
        <h2>Most borrowed</h2>
        <ol class="rank">
            <?php foreach ($popular as $p): ?>
                <li><span><?= e($p['title']) ?></span><strong><?= (int) $p['loans'] ?></strong></li>
            <?php endforeach; ?>
        </ol>
        <?php if (!$popular): ?><p class="empty">No loans yet.</p><?php endif; ?>
    </section>
</div>

<div class="grid grid-2">
    <section class="card">
        <h2>Overdue now</h2>
        <?php if (!$overdue): ?>
            <p class="empty">Nothing is overdue.</p>
        <?php else: ?>
            <div class="table-wrap"><table>
                <thead><tr><th>Book</th><th>Member</th><th>Due</th><th></th></tr></thead>
                <tbody>
                <?php foreach ($overdue as $o): ?>
                    <tr>
                        <td><?= e($o['title']) ?><br><?= loan_badge($o) ?></td>
                        <td><a href="<?= e(url('admin/member_view.php', ['id' => $o['member_id']])) ?>"><?= e($o['full_name']) ?></a></td>
                        <td><?= e(fmt_date($o['due_date'])) ?></td>
                        <td><a class="btn btn-sm" href="<?= e(url('admin/return_book.php', ['id' => $o['id']])) ?>">Return</a></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table></div>
        <?php endif; ?>
    </section>
    <section class="card">
        <h2>Recent activity</h2>
        <ul class="timeline">
            <?php foreach ($activity as $a): ?>
                <li><span><?= e($a['description']) ?></span>
                    <small><?= e(fmt_datetime($a['created_at'])) ?> · <?= e($a['full_name'] ?? 'System') ?></small></li>
            <?php endforeach; ?>
        </ul>
        <?php if (!$activity): ?><p class="empty">No activity yet.</p><?php endif; ?>
    </section>
</div>
<?php render_footer(); ?>
~~~~

### `smart-library/admin/issue.php`

~~~~php
<?php
require __DIR__ . '/../includes/bootstrap.php';
$user = require_staff();

$memberId = get_int('member_id');
$bookId = get_int('book_id');

if (is_post()) {
    $memberId = post_int('member_id');
    $bookId = post_int('book_id');
    try {
        $issueId = issue_book($memberId, $bookId, (int) $user['id']);
        flash('success', 'Book issued successfully.');
        redirect('receipt.php', ['type' => 'issue', 'id' => $issueId]);
    } catch (LibraryException $ex) {
        flash('danger', $ex->getMessage());
        redirect('admin/issue.php', ['member_id' => $memberId, 'book_id' => $bookId]);
    }
}

$member = $memberId ? db_one('SELECT m.*, u.full_name FROM members m JOIN users u ON u.id = m.user_id WHERE m.id = ?', [$memberId]) : null;
$book = $bookId ? db_one('SELECT b.*, a.name AS author FROM books b JOIN authors a ON a.id = b.author_id WHERE b.id = ? AND b.is_archived = 0', [$bookId]) : null;
$reasons = $member ? member_block_reasons($member) : [];
$hasOverdue = $member && db_value("SELECT 1 FROM issues WHERE member_id = ? AND status = 'issued' AND due_date < ? LIMIT 1", [$memberId, today()]);
$period = max(1, (int) setting('loan_period_days', '14'));
$due = date('Y-m-d', strtotime("+{$period} days"));

/** A search box that fills a hidden id field (see initPickers in app.js). */
function picker(string $type, string $field, string $label, ?int $id, string $text): void
{ ?>
    <div class="picker" data-picker="<?= e(url('admin/lookup.php', ['type' => $type])) ?>">
        <label>
            <?= e($label) ?>
            <input type="text" class="picker-input" value="<?= e($text) ?>" placeholder="Start typing…" autocomplete="off" required>
        </label>
        <input type="hidden" name="<?= e($field) ?>" value="<?= $id ?: '' ?>">
        <ul class="picker-list" hidden></ul>
        <small class="picker-note"></small>
    </div>
<?php }

render_header('Issue Book', 'admin/issue.php');
?>
<div class="grid grid-2">
    <form class="card" method="post" data-validate novalidate>
        <?= csrf_field() ?>
        <?php picker('member', 'member_id', 'Member (name, code or email)', $member ? (int) $member['id'] : null,
            $member ? $member['full_name'] . ' (' . $member['member_code'] . ')' : ''); ?>
        <?php picker('book', 'book_id', 'Book (title, author or ISBN)', $book ? (int) $book['id'] : null,
            $book ? $book['title'] . ' — ' . $book['author'] : ''); ?>
        <dl class="facts">
            <dt>Issue date</dt><dd><?= e(fmt_date(today())) ?></dd>
            <dt>Due date</dt><dd><strong><?= e(fmt_date($due)) ?></strong> (<?= $period ?>-day loan)</dd>
        </dl>
        <button class="btn btn-primary">Issue book</button>
    </form>
    <section class="card">
        <h2>Checks</h2>
        <?php if ($member): ?>
            <h3><?= e($member['full_name']) ?></h3>
            <?php if ($reasons): foreach ($reasons as $reason): ?>
                <div class="alert alert-danger"><?= e($reason) ?></div>
            <?php endforeach; else: ?>
                <div class="alert alert-success">Eligible to borrow: <?= member_active_loans($memberId) ?> of <?= e(setting('max_books_per_member')) ?> books on loan.</div>
            <?php endif; ?>
            <?php if ($hasOverdue): ?><div class="alert alert-warning">This member has overdue books.</div><?php endif; ?>
        <?php endif; ?>
        <?php if ($book): ?>
            <h3><?= e($book['title']) ?></h3>
            <p><?= (int) $book['available_copies'] ?> of <?= (int) $book['total_copies'] ?> copies available.</p>
        <?php endif; ?>
        <ul class="muted">
            <li>Limit: <?= e(setting('max_books_per_member')) ?> books per member.</li>
            <li>Deactivated members and members with unpaid fines are blocked.</li>
            <li>Hold queue order is respected for reserved titles.</li>
        </ul>
    </section>
</div>
<?php render_footer(); ?>
~~~~

### `smart-library/admin/lookup.php`

~~~~php
<?php
/** JSON type-ahead used by the issue screen. */
require __DIR__ . '/../includes/bootstrap.php';

header('Content-Type: application/json; charset=utf-8');
if (!is_staff()) {
    http_response_code(401);
    exit(json_encode(['error' => 'Not signed in']));
}
$q = mb_substr(get_str('q'), 0, 100);
$results = [];

if (get_str('type') === 'member') {
    $like = like_term($q);
    $rows = db_all(
        'SELECT m.id, m.status, m.member_code, u.full_name FROM members m JOIN users u ON u.id = m.user_id
          WHERE u.full_name LIKE ? OR m.member_code LIKE ? OR u.email LIKE ? ORDER BY u.full_name LIMIT 8',
        [$like, $like, $like]);
    foreach ($rows as $m) {
        $reasons = member_block_reasons($m);
        $results[] = [
            'id'      => (int) $m['id'],
            'label'   => $m['full_name'] . ' (' . $m['member_code'] . ')',
            'note'    => $reasons ? 'Blocked: ' . implode(' ', $reasons)
                : 'Eligible · ' . member_active_loans((int) $m['id']) . ' of ' . setting('max_books_per_member') . ' books on loan',
            'blocked' => (bool) $reasons,
        ];
    }
} else {
    $f = ['q' => $q, 'category' => 0, 'author' => 0, 'availability' => '', 'sort' => 'title', 'archived' => false];
    foreach (catalog_search($f, 1, 8)['rows'] as $b) {
        $results[] = [
            'id'      => (int) $b['id'],
            'label'   => $b['title'] . ' — ' . $b['author'],
            'note'    => 'ISBN ' . $b['isbn'] . ' · ' . $b['available_copies'] . ' of ' . $b['total_copies'] . ' available',
            'blocked' => (int) $b['available_copies'] < 1,
        ];
    }
}
echo json_encode($results);
~~~~

### `smart-library/admin/member_form.php`

~~~~php
<?php
/** Register or edit a member (creates the linked login account). */
require __DIR__ . '/../includes/bootstrap.php';
require_staff();

$id = get_int('id');
$member = null;
if ($id) {
    $member = db_one('SELECT m.*, u.username, u.full_name, u.email FROM members m JOIN users u ON u.id = m.user_id WHERE m.id = ?', [$id]);
    if ($member === null) {
        flash('danger', 'Member not found.');
        redirect('admin/members.php');
    }
}
$form = $member ?? ['username' => '', 'full_name' => '', 'email' => '', 'phone' => '', 'address' => ''];
$errors = [];

if (is_post()) {
    foreach (['full_name', 'email', 'phone', 'address'] as $field) {
        $form[$field] = post_str($field);
    }
    if (!$id) {
        $form['username'] = post_str('username');
    }
    $password = post_raw('password');
    $userId = (int) ($member['user_id'] ?? 0);

    if ($form['full_name'] === '' || mb_strlen($form['full_name']) > 120) $errors[] = 'Full name is required.';
    if (!filter_var($form['email'], FILTER_VALIDATE_EMAIL) || strlen($form['email']) > 190) $errors[] = 'Enter a valid email address.';
    elseif (db_value('SELECT 1 FROM users WHERE email = ? AND id <> ?', [$form['email'], $userId])) $errors[] = 'That email is already registered.';
    if (!preg_match('/^[0-9+\-() ]{0,20}$/', $form['phone'])) $errors[] = 'Phone may contain digits, spaces and + - ( ) only.';
    if (mb_strlen($form['address']) > 255) $errors[] = 'Address is too long.';
    if (!$id) {
        if (!preg_match('/^[A-Za-z0-9_.]{3,50}$/', $form['username'])) $errors[] = 'Username must be 3–50 letters, digits, dots or underscores.';
        elseif (db_value('SELECT 1 FROM users WHERE username = ?', [$form['username']])) $errors[] = 'That username is taken.';
    }
    if ((!$id || $password !== '') && ($error = password_error($password))) $errors[] = $error;

    if (!$errors) {
        $savedId = db_transaction(function () use ($id, $userId, $form, $password) {
            if ($id) {
                db_query('UPDATE users SET full_name = ?, email = ? WHERE id = ?', [$form['full_name'], $form['email'], $userId]);
                db_query('UPDATE members SET phone = ?, address = ? WHERE id = ?', [$form['phone'], $form['address'], $id]);
                if ($password !== '') {
                    db_query('UPDATE users SET password_hash = ?, failed_attempts = 0, locked_until = NULL WHERE id = ?',
                        [password_hash($password, PASSWORD_DEFAULT), $userId]);
                }
                log_activity('member', 'Updated ' . $form['full_name']);
                return $id;
            }
            db_query("INSERT INTO users (role_id, username, password_hash, full_name, email)
                      VALUES ((SELECT id FROM roles WHERE name = 'member'), ?, ?, ?, ?)",
                [$form['username'], password_hash($password, PASSWORD_DEFAULT), $form['full_name'], $form['email']]);
            $newUserId = (int) db()->lastInsertId();
            // The code is derived from the unique user id, so concurrent registrations cannot clash.
            $code = sprintf('MEM-%04d', $newUserId);
            db_query('INSERT INTO members (user_id, member_code, phone, address, joined_date) VALUES (?, ?, ?, ?, ?)',
                [$newUserId, $code, $form['phone'], $form['address'], today()]);
            $memberId = (int) db()->lastInsertId();
            log_activity('member', 'Registered ' . $form['full_name']);
            return $memberId;
        });
        flash('success', $id ? 'Member updated.' : 'Member registered.');
        redirect('admin/member_view.php', ['id' => $savedId]);
    }
}

render_header($id ? 'Edit Member' : 'Register Member', 'admin/members.php');
?>
<?php foreach ($errors as $error): ?><div class="alert alert-danger" role="alert"><?= e($error) ?></div><?php endforeach; ?>
<form class="card form-grid" method="post" data-validate novalidate>
    <?= csrf_field() ?>
    <label>Full name * <input type="text" name="full_name" value="<?= e($form['full_name']) ?>" required maxlength="120"></label>
    <label>Email * <input type="email" name="email" value="<?= e($form['email']) ?>" required maxlength="190"></label>
    <label>Phone <input type="tel" name="phone" value="<?= e($form['phone']) ?>" maxlength="20" pattern="[0-9+\-\(\) ]*"></label>
    <label>Address <input type="text" name="address" value="<?= e($form['address']) ?>" maxlength="255"></label>
    <label>Username * <input type="text" name="username" value="<?= e($form['username']) ?>" <?= $id ? 'disabled' : 'required' ?> minlength="3" maxlength="50" pattern="[A-Za-z0-9_.]+" autocomplete="off"></label>
    <label><?= $id ? 'Reset password (optional)' : 'Initial password *' ?>
        <input type="password" name="password" <?= $id ? '' : 'required' ?> minlength="8" maxlength="72" data-password autocomplete="new-password">
        <small>At least 8 characters, with a letter and a number.</small></label>
    <div class="span-2 actions">
        <button class="btn btn-primary"><?= $id ? 'Save changes' : 'Register' ?></button>
        <a class="btn" href="<?= e(url('admin/members.php')) ?>">Cancel</a>
    </div>
</form>
<?php render_footer(); ?>
~~~~

### `smart-library/admin/member_view.php`

~~~~php
<?php
require __DIR__ . '/../includes/bootstrap.php';
require __DIR__ . '/../includes/history.php';
require_staff();

$id = get_int('id');
$member = db_one('SELECT m.*, u.full_name, u.email, u.username FROM members m JOIN users u ON u.id = m.user_id WHERE m.id = ?', [$id]);
if ($member === null) {
    flash('danger', 'Member not found.');
    redirect('admin/members.php');
}
$reasons = member_block_reasons($member);

render_header($member['full_name'], 'admin/members.php');
?>
<section class="card">
    <dl class="facts">
        <dt>Member code</dt><dd><?= e($member['member_code']) ?></dd>
        <dt>Username</dt><dd><?= e($member['username']) ?></dd>
        <dt>Email</dt><dd><?= e($member['email']) ?></dd>
        <dt>Phone</dt><dd><?= e($member['phone']) ?></dd>
        <dt>Address</dt><dd><?= e($member['address']) ?></dd>
        <dt>Joined</dt><dd><?= e(fmt_date($member['joined_date'])) ?></dd>
        <dt>Status</dt><dd><?= $member['status'] === 'active' ? badge('Active', 'success') : badge('Deactivated', 'neutral') ?></dd>
        <dt>Open loans</dt><dd><?= member_active_loans($id) ?></dd>
        <dt>Unpaid fines</dt><dd><?= e(money(member_outstanding($id))) ?></dd>
    </dl>
    <?php foreach ($reasons as $reason): ?><div class="alert alert-warning">Cannot borrow: <?= e($reason) ?></div><?php endforeach; ?>
    <div class="actions">
        <?php if (!$reasons): ?><a class="btn btn-primary" href="<?= e(url('admin/issue.php', ['member_id' => $id])) ?>">Issue a book</a><?php endif; ?>
        <a class="btn" href="<?= e(url('admin/member_form.php', ['id' => $id])) ?>">Edit</a>
        <a class="btn" href="<?= e(url('admin/fines.php', ['q' => $member['member_code']])) ?>">Take payment</a>
    </div>
</section>
<?php render_history($id); ?>
<?php render_footer(); ?>
~~~~

### `smart-library/admin/members.php`

~~~~php
<?php
/** Member list, search, activate / deactivate. */
require __DIR__ . '/../includes/bootstrap.php';
require_staff();

if (is_post()) {
    $id = post_int('id');
    $status = post_str('status') === 'active' ? 'active' : 'inactive';
    $member = db_one('SELECT m.id, u.full_name FROM members m JOIN users u ON u.id = m.user_id WHERE m.id = ?', [$id]);
    if ($member) {
        db_query('UPDATE members SET status = ? WHERE id = ?', [$status, $id]);
        if ($status === 'inactive') {
            db_query("UPDATE reservations SET status = 'cancelled' WHERE member_id = ? AND status = 'pending'", [$id]);
        }
        log_activity('member', ($status === 'active' ? 'Reactivated ' : 'Deactivated ') . $member['full_name']);
        flash('success', $member['full_name'] . ($status === 'active' ? ' reactivated.' : ' deactivated.'));
    }
    redirect('admin/members.php');
}

$q = mb_substr(get_str('q'), 0, 100);
$status = get_str('status');
$where = ['1 = 1'];
$params = [];
if ($q !== '') {
    $where[] = '(u.full_name LIKE ? OR u.email LIKE ? OR m.member_code LIKE ? OR m.phone LIKE ?)';
    $params = array_fill(0, 4, like_term($q));
}
if (in_array($status, ['active', 'inactive'], true)) {
    $where[] = 'm.status = ?';
    $params[] = $status;
}
$from = ' FROM members m JOIN users u ON u.id = m.user_id WHERE ' . implode(' AND ', $where);
$p = paginate((int) db_value('SELECT COUNT(*)' . $from, $params), 10, get_int('page', 1));
$members = db_all(
    "SELECT m.*, u.full_name, u.email,
            (SELECT COUNT(*) FROM issues i WHERE i.member_id = m.id AND i.status = 'issued') AS loans,
            (SELECT COALESCE(SUM(" . OUTSTANDING_SQL . "),0) FROM fines f JOIN issues i2 ON i2.id = f.issue_id WHERE i2.member_id = m.id) AS owed
     $from ORDER BY u.full_name LIMIT ? OFFSET ?",
    array_merge($params, [$p['per_page'], $p['offset']]));

function render_results(array $members, array $p): void
{ ?>
    <?php if (!$members): ?>
        <div class="card empty">No members found.</div>
    <?php else: ?>
        <div class="card table-wrap"><table>
            <thead><tr><th>Code</th><th>Name</th><th>Phone</th><th>Loans</th><th>Unpaid fines</th><th>Status</th><th>Actions</th></tr></thead>
            <tbody>
            <?php foreach ($members as $m): ?>
                <tr>
                    <td><?= e($m['member_code']) ?></td>
                    <td><a href="<?= e(url('admin/member_view.php', ['id' => $m['id']])) ?>"><?= e($m['full_name']) ?></a><br><small><?= e($m['email']) ?></small></td>
                    <td><?= e($m['phone']) ?></td>
                    <td><?= (int) $m['loans'] ?></td>
                    <td><?= $m['owed'] > 0 ? badge(money($m['owed']), 'danger') : '—' ?></td>
                    <td><?= $m['status'] === 'active' ? badge('Active', 'success') : badge('Deactivated', 'neutral') ?></td>
                    <td class="row-actions">
                        <a class="btn btn-sm" href="<?= e(url('admin/member_form.php', ['id' => $m['id']])) ?>">Edit</a>
                        <form method="post" <?= $m['status'] === 'active' ? 'data-confirm="Deactivate this member? Their holds will be cancelled."' : '' ?>>
                            <?= csrf_field() ?>
                            <input type="hidden" name="id" value="<?= (int) $m['id'] ?>">
                            <?php if ($m['status'] === 'active'): ?>
                                <button class="btn btn-sm btn-danger" name="status" value="inactive">Deactivate</button>
                            <?php else: ?>
                                <button class="btn btn-sm" name="status" value="active">Reactivate</button>
                            <?php endif; ?>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table></div>
        <?= pagination_links($p, 'admin/members.php') ?>
    <?php endif;
}

if (is_partial()) {
    render_results($members, $p);
    exit;
}
render_header('Members', 'admin/members.php');
?>
<div class="toolbar"><a class="btn btn-primary" href="<?= e(url('admin/member_form.php')) ?>">+ Register member</a></div>
<form class="filters card" method="get" data-live-search="#results">
    <input type="search" name="q" value="<?= e($q) ?>" placeholder="Search name, email, code or phone" data-search-input aria-label="Search members">
    <select name="status" aria-label="Status">
        <option value="">All statuses</option>
        <option value="active" <?= $status === 'active' ? 'selected' : '' ?>>Active</option>
        <option value="inactive" <?= $status === 'inactive' ? 'selected' : '' ?>>Deactivated</option>
    </select>
    <button class="btn btn-primary">Search</button>
</form>
<div id="results"><?php render_results($members, $p); ?></div>
<?php render_footer(); ?>
~~~~

### `smart-library/admin/reports.php`

~~~~php
<?php
/** Issued-books and overdue reports: on screen, printable and CSV. */
require __DIR__ . '/../includes/bootstrap.php';
require_staff();

$type = get_str('type') === 'overdue' ? 'overdue' : 'issued';
$from = valid_date(get_str('from'));
$to = valid_date(get_str('to'));

$where = ["i.status = 'issued'"];
$params = [];
if ($type === 'overdue') {
    $where[] = 'i.due_date < ?';
    $params[] = today();
}
if ($from) {
    $where[] = 'i.issue_date >= ?';
    $params[] = $from;
}
if ($to) {
    $where[] = 'i.issue_date <= ?';
    $params[] = $to;
}
$rows = db_all(
    'SELECT i.*, b.title, b.isbn, u.full_name, u.email, m.member_code, m.phone FROM issues i
       JOIN books b ON b.id = i.book_id JOIN members m ON m.id = i.member_id JOIN users u ON u.id = m.user_id
      WHERE ' . implode(' AND ', $where) . ' ORDER BY i.due_date, i.id', $params);

$rate = (float) setting('fine_per_day', '0');
$cap = (float) setting('fine_cap', '0');
$totalFine = 0.0;
foreach ($rows as &$row) {
    $row['days'] = days_overdue($row['due_date'], today());
    $row['estimate'] = calculate_fine($row['days'], $rate, $cap);
    $totalFine += $row['estimate'];
}
unset($row);

if (get_str('format') === 'csv') {
    $header = ['Loan No', 'ISBN', 'Title', 'Member Code', 'Member', 'Email', 'Phone', 'Issued', 'Due'];
    if ($type === 'overdue') {
        array_push($header, 'Days Overdue', 'Estimated Fine');
    }
    $data = array_map(function ($r) use ($type) {
        $line = [doc_no('ISS', (int) $r['id']), $r['isbn'], $r['title'], $r['member_code'], $r['full_name'], $r['email'], $r['phone'], $r['issue_date'], $r['due_date']];
        if ($type === 'overdue') {
            array_push($line, $r['days'], number_format($r['estimate'], 2, '.', ''));
        }
        return $line;
    }, $rows);
    send_csv($type . '-report-' . today() . '.csv', $header, $data);
}

$title = $type === 'overdue' ? 'Overdue Report' : 'Issued Books Report';
render_header($title, 'admin/reports.php');
?>
<div class="tabs no-print">
    <a class="<?= $type === 'issued' ? 'active' : '' ?>" href="<?= e(url('admin/reports.php', ['type' => 'issued'])) ?>">Issued books</a>
    <a class="<?= $type === 'overdue' ? 'active' : '' ?>" href="<?= e(url('admin/reports.php', ['type' => 'overdue'])) ?>">Overdue</a>
</div>
<form class="filters card no-print" method="get">
    <input type="hidden" name="type" value="<?= e($type) ?>">
    <label>Issued from <input type="date" name="from" value="<?= e($from) ?>"></label>
    <label>to <input type="date" name="to" value="<?= e($to) ?>"></label>
    <button class="btn btn-primary">Apply</button>
    <a class="btn" href="<?= e(url('admin/reports.php', array_filter(['type' => $type, 'from' => $from, 'to' => $to, 'format' => 'csv']))) ?>">Export CSV</a>
    <button type="button" class="btn" data-print>Print</button>
</form>
<section class="card">
    <h2><?= e(setting('library_name')) ?> — <?= e($title) ?></h2>
    <p class="muted">As of <?= e(fmt_date(today())) ?> · <?= count($rows) ?> record(s)<?= $type === 'overdue' ? ' · estimated fines ' . e(money($totalFine)) : '' ?></p>
    <?php if (!$rows): ?><p class="empty">Nothing to report.</p><?php else: ?>
    <div class="table-wrap"><table>
        <thead><tr><th>Loan</th><th>Book</th><th>Member</th><th>Issued</th><th>Due</th>
            <?php if ($type === 'overdue'): ?><th>Days</th><th>Est. fine</th><?php else: ?><th>Status</th><?php endif; ?></tr></thead>
        <tbody>
        <?php foreach ($rows as $r): ?>
            <tr>
                <td><?= e(doc_no('ISS', (int) $r['id'])) ?></td>
                <td><?= e($r['title']) ?><br><small><?= e($r['isbn']) ?></small></td>
                <td><?= e($r['full_name']) ?><br><small><?= e($r['member_code'] . ' · ' . $r['phone']) ?></small></td>
                <td><?= e(fmt_date($r['issue_date'])) ?></td>
                <td><?= e(fmt_date($r['due_date'])) ?></td>
                <?php if ($type === 'overdue'): ?><td><?= (int) $r['days'] ?></td><td><?= e(money($r['estimate'])) ?></td>
                <?php else: ?><td><?= loan_badge($r) ?></td><?php endif; ?>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table></div>
    <?php endif; ?>
</section>
<?php render_footer(); ?>
~~~~

### `smart-library/admin/reservations.php`

~~~~php
<?php
require __DIR__ . '/../includes/bootstrap.php';
require_staff();

if (is_post()) {
    try {
        cancel_reservation(post_int('id'));
        log_activity('reserve', 'Cancelled a hold');
        flash('success', 'Reservation cancelled.');
    } catch (LibraryException $ex) {
        flash('danger', $ex->getMessage());
    }
    redirect('admin/reservations.php');
}

$rows = db_all(
    "SELECT r.*, b.title, b.available_copies, u.full_name, m.member_code FROM reservations r
       JOIN books b ON b.id = r.book_id JOIN members m ON m.id = r.member_id JOIN users u ON u.id = m.user_id
      WHERE r.status = 'pending' ORDER BY b.title, r.id");

render_header('Reservations', 'admin/reservations.php');
?>
<?php if (!$rows): ?>
    <div class="card empty">There are no pending reservations.</div>
<?php else: ?>
    <div class="card table-wrap"><table>
        <thead><tr><th>Book</th><th>Queue</th><th>Member</th><th>Placed</th><th>Shelf status</th><th>Actions</th></tr></thead>
        <tbody>
        <?php $position = []; foreach ($rows as $r):
            $n = $position[$r['book_id']] = ($position[$r['book_id']] ?? 0) + 1; ?>
            <tr>
                <td><?= e($r['title']) ?></td>
                <td>#<?= $n ?></td>
                <td><?= e($r['full_name']) ?><br><small><?= e($r['member_code']) ?></small></td>
                <td><?= e(fmt_datetime($r['created_at'])) ?></td>
                <td><?= $r['available_copies'] >= $n ? badge('Ready for pickup', 'success') : badge('Waiting', 'warning') ?></td>
                <td class="row-actions">
                    <?php if ($r['available_copies'] >= $n): ?>
                        <a class="btn btn-sm btn-primary" href="<?= e(url('admin/issue.php', ['member_id' => $r['member_id'], 'book_id' => $r['book_id']])) ?>">Issue</a>
                    <?php endif; ?>
                    <form method="post" data-confirm="Cancel this reservation?">
                        <?= csrf_field() ?>
                        <input type="hidden" name="id" value="<?= (int) $r['id'] ?>">
                        <button class="btn btn-sm btn-danger">Cancel</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table></div>
<?php endif; ?>
<?php render_footer(); ?>
~~~~

### `smart-library/admin/return_book.php`

~~~~php
<?php
/** Confirm a return: preview the fine, record condition and optional payment. */
require __DIR__ . '/../includes/bootstrap.php';
$user = require_staff();
$id = get_int('id');

if (is_post()) {
    $payRaw = post_str('pay_amount');
    try {
        if ($payRaw !== '' && !preg_match('/^\d{1,7}(\.\d{1,2})?$/', $payRaw)) {
            throw new LibraryException('Enter the payment as a number with up to 2 decimals.');
        }
        $result = return_book($id, post_str('return_date'), post_str('book_condition'), post_str('notes'),
            (float) $payRaw, post_str('method', 'cash'), (int) $user['id']);
        flash($result['fine'] > 0 ? 'warning' : 'success', $result['fine'] > 0
            ? 'Returned ' . $result['overdue_days'] . ' day(s) late. Fine: ' . money($result['fine']) . '.'
            : 'Book returned on time.');
        redirect('receipt.php', ['type' => 'return', 'id' => $id]);
    } catch (LibraryException $ex) {
        flash('danger', $ex->getMessage());
        redirect('admin/return_book.php', ['id' => $id]);
    }
}

$loan = db_one(
    "SELECT i.*, b.title, u.full_name, m.member_code FROM issues i
       JOIN books b ON b.id = i.book_id JOIN members m ON m.id = i.member_id JOIN users u ON u.id = m.user_id
      WHERE i.id = ? AND i.status = 'issued'", [$id]);
if ($loan === null) {
    flash('danger', 'That loan does not exist or has already been returned.');
    redirect('admin/returns.php');
}
$rate = (float) setting('fine_per_day', '0');
$cap = (float) setting('fine_cap', '0');
$days = days_overdue($loan['due_date'], today());
$fine = calculate_fine($days, $rate, $cap);

render_header('Return Book', 'admin/returns.php');
?>
<div class="grid grid-2">
    <section class="card">
        <h2><?= e($loan['title']) ?></h2>
        <dl class="facts">
            <dt>Member</dt><dd><?= e($loan['full_name']) ?> (<?= e($loan['member_code']) ?>)</dd>
            <dt>Issued</dt><dd><?= e(fmt_date($loan['issue_date'])) ?></dd>
            <dt>Due</dt><dd><?= e(fmt_date($loan['due_date'])) ?> <?= loan_badge($loan) ?></dd>
        </dl>
        <div class="fine-preview" data-fine-preview data-due="<?= e($loan['due_date']) ?>" data-rate="<?= e($rate) ?>"
             data-cap="<?= e($cap) ?>" data-currency="<?= e(setting('currency_symbol', '$')) ?>">
            <span>Overdue days <strong data-days><?= $days ?></strong></span>
            <span>Fine <strong data-fine><?= e(money($fine)) ?></strong></span>
        </div>
        <p class="muted">Rate <?= e(money($rate)) ?> per day<?= $cap > 0 ? ', capped at ' . e(money($cap)) : ', no cap' ?>.</p>
    </section>
    <form class="card" method="post" data-validate data-confirm="Confirm this return?" novalidate>
        <?= csrf_field() ?>
        <label>Return date
            <input type="date" name="return_date" value="<?= e(today()) ?>" min="<?= e($loan['issue_date']) ?>" max="<?= e(today()) ?>" required></label>
        <label>Book condition
            <select name="book_condition"><option value="good">Good</option><option value="worn">Worn</option><option value="damaged">Damaged</option></select></label>
        <label>Notes <input type="text" name="notes" maxlength="255"></label>
        <fieldset>
            <legend>Payment (leave blank to record the fine as unpaid)</legend>
            <label>Amount received <input type="number" name="pay_amount" min="0" step="0.01"></label>
            <label>Method <select name="method"><option value="cash">Cash</option><option value="card">Card</option><option value="online">Online</option></select></label>
        </fieldset>
        <button class="btn btn-primary">Complete return</button>
    </form>
</div>
<?php render_footer(); ?>
~~~~

### `smart-library/admin/returns.php`

~~~~php
<?php
/** Open loans with search; entry point for returning and renewing. */
require __DIR__ . '/../includes/bootstrap.php';
require_staff();

if (is_post()) {
    try {
        $due = renew_issue(post_int('issue_id'));
        flash('success', 'Loan renewed. New due date: ' . fmt_date($due) . '.');
    } catch (LibraryException $ex) {
        flash('danger', $ex->getMessage());
    }
    redirect('admin/returns.php');
}

$q = mb_substr(get_str('q'), 0, 100);
$where = "i.status = 'issued'";
$params = [];
if ($q !== '') {
    $where .= ' AND (b.title LIKE ? OR b.isbn LIKE ? OR u.full_name LIKE ? OR m.member_code LIKE ?)';
    $params = array_fill(0, 4, like_term($q));
}
if (get_str('overdue') === '1') {
    $where .= ' AND i.due_date < ?';
    $params[] = today();
}
$from = " FROM issues i JOIN books b ON b.id = i.book_id JOIN members m ON m.id = i.member_id JOIN users u ON u.id = m.user_id WHERE $where";
$p = paginate((int) db_value('SELECT COUNT(*)' . $from, $params), 10, get_int('page', 1));
$loans = db_all("SELECT i.*, b.title, b.isbn, u.full_name, m.member_code $from ORDER BY i.due_date, i.id LIMIT ? OFFSET ?",
    array_merge($params, [$p['per_page'], $p['offset']]));

function render_results(array $loans, array $p): void
{ ?>
    <?php if (!$loans): ?>
        <div class="card empty">No open loans found.</div>
    <?php else: ?>
        <div class="card table-wrap"><table>
            <thead><tr><th>Loan</th><th>Book</th><th>Member</th><th>Issued</th><th>Due</th><th>Status</th><th>Actions</th></tr></thead>
            <tbody>
            <?php foreach ($loans as $l): ?>
                <tr>
                    <td><a href="<?= e(url('receipt.php', ['type' => 'issue', 'id' => $l['id']])) ?>"><?= e(doc_no('ISS', (int) $l['id'])) ?></a></td>
                    <td><?= e($l['title']) ?><br><small><?= e($l['isbn']) ?></small></td>
                    <td><?= e($l['full_name']) ?><br><small><?= e($l['member_code']) ?></small></td>
                    <td><?= e(fmt_date($l['issue_date'])) ?></td>
                    <td><?= e(fmt_date($l['due_date'])) ?></td>
                    <td><?= loan_badge($l) ?></td>
                    <td class="row-actions">
                        <a class="btn btn-sm btn-primary" href="<?= e(url('admin/return_book.php', ['id' => $l['id']])) ?>">Return</a>
                        <form method="post">
                            <?= csrf_field() ?>
                            <input type="hidden" name="issue_id" value="<?= (int) $l['id'] ?>">
                            <button class="btn btn-sm">Renew</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table></div>
        <?= pagination_links($p, 'admin/returns.php') ?>
    <?php endif;
}

if (is_partial()) {
    render_results($loans, $p);
    exit;
}
render_header('Loans & Returns', 'admin/returns.php');
?>
<form class="filters card" method="get" data-live-search="#results">
    <input type="search" name="q" value="<?= e($q) ?>" placeholder="Search book, ISBN, member name or code" data-search-input aria-label="Search loans">
    <label class="check"><input type="checkbox" name="overdue" value="1" <?= get_str('overdue') === '1' ? 'checked' : '' ?>> Overdue only</label>
    <button class="btn btn-primary">Search</button>
</form>
<div id="results"><?php render_results($loans, $p); ?></div>
<?php render_footer(); ?>
~~~~

### `smart-library/admin/settings.php`

~~~~php
<?php
/** Admin only: loan period, fine rules and limits (stored in the settings table). */
require __DIR__ . '/../includes/bootstrap.php';
require_role('admin');

// key => [label, input type, min, max, help text]
$fields = [
    'library_name'         => ['Library name', 'text', null, 100, ''],
    'currency_symbol'      => ['Currency symbol', 'text', null, 5, ''],
    'loan_period_days'     => ['Loan period (days)', 'int', 1, 365, 'Applies to new issues and renewals.'],
    'fine_per_day'         => ['Fine per overdue day', 'money', 0, 1000, 'Applies to returns processed from now on.'],
    'fine_cap'             => ['Maximum fine per loan', 'money', 0, 100000, '0 means no cap.'],
    'max_books_per_member' => ['Books per member', 'int', 1, 50, ''],
    'max_renewals'         => ['Renewals per loan', 'int', 0, 10, '0 disables renewals.'],
];

if (is_post()) {
    $values = [];
    $errors = [];
    foreach ($fields as $key => [$label, $type, $min, $max]) {
        $v = post_str($key);
        if ($type === 'text') {
            if ($v === '' || mb_strlen($v) > $max) $errors[] = "$label is required (max $max characters).";
        } elseif ($type === 'int') {
            if (filter_var($v, FILTER_VALIDATE_INT, ['options' => ['min_range' => $min, 'max_range' => $max]]) === false) $errors[] = "$label must be a whole number from $min to $max.";
        } elseif (!preg_match('/^\d{1,6}(\.\d{1,2})?$/', $v) || (float) $v > $max) {
            $errors[] = "$label must be an amount from $min to $max.";
        }
        $values[$key] = $v;
    }
    if ($errors) {
        flash('danger', implode(' ', $errors));
    } else {
        db_transaction(function () use ($values) {
            foreach ($values as $key => $value) {
                db_query('REPLACE INTO settings (setting_key, setting_value) VALUES (?, ?)', [$key, $value]);
            }
            log_activity('settings', 'Updated library settings');
        });
        flash('success', 'Settings saved.');
    }
    redirect('admin/settings.php');
}

render_header('Settings', 'admin/settings.php');
?>
<form class="card form-grid" method="post" data-validate novalidate>
    <?= csrf_field() ?>
    <?php foreach ($fields as $key => [$label, $type, $min, $max, $help]): ?>
        <label><?= e($label) ?>
            <?php if ($type === 'text'): ?>
                <input type="text" name="<?= e($key) ?>" value="<?= e(setting($key)) ?>" required maxlength="<?= (int) $max ?>">
            <?php else: ?>
                <input type="number" name="<?= e($key) ?>" value="<?= e(setting($key)) ?>" required min="<?= $min ?>" max="<?= $max ?>" step="<?= $type === 'money' ? '0.01' : '1' ?>">
            <?php endif; ?>
            <?php if ($help): ?><small><?= e($help) ?></small><?php endif; ?>
        </label>
    <?php endforeach; ?>
    <div class="span-2"><button class="btn btn-primary">Save settings</button></div>
</form>
<?php render_footer(); ?>
~~~~

### `smart-library/admin/taxonomy.php`

~~~~php
<?php
/** Manage authors and categories. Items still used by books cannot be deleted. */
require __DIR__ . '/../includes/bootstrap.php';
require_staff();

// Table and column names come only from this whitelist, never from the request.
$types = [
    'author'   => ['table' => 'authors',    'fk' => 'author_id',   'max' => 150, 'label' => 'Authors'],
    'category' => ['table' => 'categories', 'fk' => 'category_id', 'max' => 100, 'label' => 'Categories'],
];

if (is_post()) {
    $type = $types[post_str('type')] ?? null;
    $id = post_int('id');
    $name = post_str('name');
    if ($type) {
        if (post_str('action') === 'delete') {
            if (db_value("SELECT 1 FROM books WHERE {$type['fk']} = ? LIMIT 1", [$id])) {
                flash('danger', 'It is still used by one or more books.');
            } else {
                db_query("DELETE FROM {$type['table']} WHERE id = ?", [$id]);
                flash('success', 'Deleted.');
            }
        } elseif ($name === '' || mb_strlen($name) > $type['max']) {
            flash('danger', 'Enter a name of up to ' . $type['max'] . ' characters.');
        } elseif (db_value("SELECT 1 FROM {$type['table']} WHERE name = ? AND id <> ?", [$name, $id])) {
            flash('danger', 'That name already exists.');
        } else {
            if ($id) {
                db_query("UPDATE {$type['table']} SET name = ? WHERE id = ?", [$name, $id]);
            } else {
                db_query("INSERT INTO {$type['table']} (name) VALUES (?)", [$name]);
            }
            flash('success', 'Saved.');
        }
    }
    redirect('admin/taxonomy.php');
}

render_header('Authors & Categories', 'admin/taxonomy.php');
?>
<div class="grid grid-2">
<?php foreach ($types as $key => $type):
    $rows = db_all("SELECT t.id, t.name, COUNT(b.id) AS books FROM {$type['table']} t
                     LEFT JOIN books b ON b.{$type['fk']} = t.id GROUP BY t.id, t.name ORDER BY t.name"); ?>
    <section class="card">
        <h2><?= e($type['label']) ?></h2>
        <form method="post" class="inline-form" data-validate novalidate>
            <?= csrf_field() ?>
            <input type="hidden" name="type" value="<?= e($key) ?>">
            <input type="text" name="name" placeholder="New <?= e($key) ?>" required maxlength="<?= (int) $type['max'] ?>" aria-label="New <?= e($key) ?>">
            <button class="btn btn-primary">Add</button>
        </form>
        <ul class="edit-list">
        <?php foreach ($rows as $row): ?>
            <li>
                <form method="post" class="inline-form" data-validate novalidate>
                    <?= csrf_field() ?>
                    <input type="hidden" name="type" value="<?= e($key) ?>">
                    <input type="hidden" name="id" value="<?= (int) $row['id'] ?>">
                    <input type="text" name="name" value="<?= e($row['name']) ?>" required maxlength="<?= (int) $type['max'] ?>" aria-label="Name">
                    <small><?= (int) $row['books'] ?> books</small>
                    <button class="btn btn-sm" name="action" value="save">Rename</button>
                    <?php if (!$row['books']): ?><button class="btn btn-sm btn-danger" name="action" value="delete">Delete</button><?php endif; ?>
                </form>
            </li>
        <?php endforeach; ?>
        </ul>
    </section>
<?php endforeach; ?>
</div>
<?php render_footer(); ?>
~~~~

### `smart-library/admin/users.php`

~~~~php
<?php
/** Admin only: manage admin and librarian accounts. */
require __DIR__ . '/../includes/bootstrap.php';
$user = require_role('admin');

if (is_post()) {
    $action = post_str('action');
    if ($action === 'create') {
        $username = post_str('username');
        $name = post_str('full_name');
        $email = post_str('email');
        $role = post_str('role') === 'admin' ? 'admin' : 'librarian';
        $password = post_raw('password');
        if (!preg_match('/^[A-Za-z0-9_.]{3,50}$/', $username) || $name === '' || mb_strlen($name) > 120
            || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 190) {
            flash('danger', 'Enter a valid name, email and username (3–50 letters, digits, . or _).');
        } elseif ($error = password_error($password)) {
            flash('danger', $error);
        } elseif (db_value('SELECT 1 FROM users WHERE username = ? OR email = ?', [$username, $email])) {
            flash('danger', 'Username or email already in use.');
        } else {
            db_query('INSERT INTO users (role_id, username, password_hash, full_name, email)
                      VALUES ((SELECT id FROM roles WHERE name = ?), ?, ?, ?, ?)',
                [$role, $username, password_hash($password, PASSWORD_DEFAULT), $name, $email]);
            log_activity('user', "Created $role account $username");
            flash('success', 'Staff account created.');
        }
    } else {
        $id = post_int('id');
        $target = db_one("SELECT u.id, u.username, u.is_active FROM users u JOIN roles r ON r.id = u.role_id
                           WHERE u.id = ? AND r.name IN ('admin','librarian')", [$id]);
        if (!$target) {
            flash('danger', 'Account not found.');
        } elseif ($action === 'toggle') {
            // Blocking self-deactivation also guarantees one active admin always remains.
            if ($id === (int) $user['id']) {
                flash('danger', 'You cannot disable your own account.');
            } else {
                db_query('UPDATE users SET is_active = ? WHERE id = ?', [$target['is_active'] ? 0 : 1, $id]);
                log_activity('user', ($target['is_active'] ? 'Disabled ' : 'Enabled ') . $target['username']);
                flash('success', 'Account updated.');
            }
        } elseif ($action === 'reset') {
            $password = post_raw('password');
            if ($error = password_error($password)) {
                flash('danger', $error);
            } else {
                db_query('UPDATE users SET password_hash = ?, failed_attempts = 0, locked_until = NULL WHERE id = ?',
                    [password_hash($password, PASSWORD_DEFAULT), $id]);
                log_activity('user', 'Reset password for ' . $target['username']);
                flash('success', 'Password reset.');
            }
        }
    }
    redirect('admin/users.php');
}

$staff = db_all("SELECT u.*, r.name AS role FROM users u JOIN roles r ON r.id = u.role_id
                  WHERE r.name IN ('admin','librarian') ORDER BY u.full_name");
render_header('Staff Accounts', 'admin/users.php');
?>
<div class="card table-wrap"><table>
    <thead><tr><th>Name</th><th>Role</th><th>Last sign-in</th><th>Status</th><th>Reset password</th><th>Actions</th></tr></thead>
    <tbody>
    <?php foreach ($staff as $s): ?>
        <tr>
            <td><?= e($s['full_name']) ?><br><small><?= e($s['username'] . ' · ' . $s['email']) ?></small></td>
            <td><?= e(ucfirst($s['role'])) ?></td>
            <td><?= e(fmt_datetime($s['last_login_at'])) ?></td>
            <td><?= $s['is_active'] ? badge('Active', 'success') : badge('Disabled', 'neutral') ?></td>
            <td>
                <form method="post" class="inline-form" data-validate novalidate>
                    <?= csrf_field() ?>
                    <input type="hidden" name="id" value="<?= (int) $s['id'] ?>">
                    <input type="password" name="password" placeholder="New password" required minlength="8" data-password aria-label="New password" autocomplete="new-password">
                    <button class="btn btn-sm" name="action" value="reset">Reset</button>
                </form>
            </td>
            <td>
                <?php if ((int) $s['id'] !== (int) $user['id']): ?>
                    <form method="post" data-confirm="Change this account's status?">
                        <?= csrf_field() ?>
                        <input type="hidden" name="id" value="<?= (int) $s['id'] ?>">
                        <button class="btn btn-sm" name="action" value="toggle"><?= $s['is_active'] ? 'Disable' : 'Enable' ?></button>
                    </form>
                <?php endif; ?>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table></div>
<form class="card form-grid" method="post" data-validate novalidate>
    <h2 class="span-2">Add staff account</h2>
    <?= csrf_field() ?>
    <label>Full name <input type="text" name="full_name" required maxlength="120"></label>
    <label>Email <input type="email" name="email" required maxlength="190"></label>
    <label>Username <input type="text" name="username" required minlength="3" maxlength="50" pattern="[A-Za-z0-9_.]+" autocomplete="off"></label>
    <label>Password <input type="password" name="password" required minlength="8" data-password autocomplete="new-password"></label>
    <label>Role <select name="role"><option value="librarian">Librarian</option><option value="admin">Admin</option></select></label>
    <div class="span-2"><button class="btn btn-primary" name="action" value="create">Create account</button></div>
</form>
<?php render_footer(); ?>
~~~~

### `smart-library/member/catalog.php`

~~~~php
<?php
/** Member catalog search with hold placement. */
require __DIR__ . '/../includes/bootstrap.php';
$user = require_role('member');
$memberId = (int) $user['member_id'];

if (is_post()) {
    try {
        place_reservation(post_int('book_id'), $memberId);
        flash('success', 'Hold placed. We will keep your place in the queue.');
    } catch (LibraryException $ex) {
        flash('danger', $ex->getMessage());
    }
    redirect('member/catalog.php');
}

$filters = catalog_filters();
$result = catalog_search($filters, get_int('page', 1));

function render_results(array $result, int $memberId): void
{
    $p = $result['p']; ?>
    <p class="muted"><?= (int) $p['total'] ?> result<?= $p['total'] === 1 ? '' : 's' ?></p>
    <?php if (!$result['rows']): ?>
        <div class="card empty">No books match your search.</div>
    <?php else: ?>
        <div class="book-grid">
        <?php foreach ($result['rows'] as $b): ?>
            <article class="card book">
                <?= cover_html($b) ?>
                <div>
                    <h3><?= e($b['title']) ?></h3>
                    <p><?= e($b['author']) ?></p>
                    <small><?= e($b['category']) ?> · Shelf <?= e($b['shelf_location']) ?> · ISBN <?= e($b['isbn']) ?></small>
                    <?php if ($b['description']): ?><p class="muted"><?= e($b['description']) ?></p><?php endif; ?>
                    <?php if (copies_free_for($b, $memberId) > 0): ?>
                        <?= badge('Available', 'success') ?>
                    <?php else: ?>
                        <?= badge('Not available', 'danger') ?>
                        <form method="post">
                            <?= csrf_field() ?>
                            <input type="hidden" name="book_id" value="<?= (int) $b['id'] ?>">
                            <button class="btn btn-sm">Place hold</button>
                        </form>
                    <?php endif; ?>
                </div>
            </article>
        <?php endforeach; ?>
        </div>
        <?= pagination_links($p, 'member/catalog.php') ?>
    <?php endif;
}

if (is_partial()) {
    render_results($result, $memberId);
    exit;
}
render_header('Catalog', 'member/catalog.php');
render_catalog_filters($filters, 'member/catalog.php');
?>
<div id="results"><?php render_results($result, $memberId); ?></div>
<?php render_footer(); ?>
~~~~

### `smart-library/member/history.php`

~~~~php
<?php
require __DIR__ . '/../includes/bootstrap.php';
require __DIR__ . '/../includes/history.php';
$user = require_role('member');

render_header('History & Fines', 'member/history.php');
echo '<p>Outstanding balance: <strong>' . e(money(member_outstanding((int) $user['member_id']))) . '</strong></p>';
render_history((int) $user['member_id']);
render_footer();
~~~~

### `smart-library/member/index.php`

~~~~php
<?php
/** Member home: current loans, holds and balance. */
require __DIR__ . '/../includes/bootstrap.php';
$user = require_role('member');
$memberId = (int) $user['member_id'];

if (is_post()) {
    try {
        if (post_str('action') === 'renew') {
            $due = renew_issue(post_int('id'), $memberId);
            flash('success', 'Renewed. New due date: ' . fmt_date($due) . '.');
        } else {
            cancel_reservation(post_int('id'), $memberId);
            flash('success', 'Hold cancelled.');
        }
    } catch (LibraryException $ex) {
        flash('danger', $ex->getMessage());
    }
    redirect('member/index.php');
}

$loans = db_all("SELECT i.*, b.title, a.name AS author FROM issues i JOIN books b ON b.id = i.book_id
                   JOIN authors a ON a.id = b.author_id WHERE i.member_id = ? AND i.status = 'issued' ORDER BY i.due_date", [$memberId]);
$holds = db_all("SELECT r.*, b.title, b.available_copies,
                    (SELECT COUNT(*) FROM reservations q WHERE q.book_id = r.book_id AND q.status = 'pending' AND q.id <= r.id) AS position
                   FROM reservations r JOIN books b ON b.id = r.book_id WHERE r.member_id = ? AND r.status = 'pending' ORDER BY r.id", [$memberId]);
$owed = member_outstanding($memberId);
$status = db_value('SELECT status FROM members WHERE id = ?', [$memberId]);

render_header('My Library', 'member/index.php');
?>
<?php if ($status !== 'active'): ?><div class="alert alert-danger">Your membership is deactivated. Please contact the library.</div><?php endif; ?>
<?php if ($owed > 0): ?><div class="alert alert-warning">You have unpaid fines of <?= e(money($owed)) ?>. Borrowing is paused until they are paid at the desk.</div><?php endif; ?>
<div class="stats">
    <div class="stat card"><span>On loan</span><strong><?= count($loans) ?></strong><small>limit <?= e(setting('max_books_per_member')) ?></small></div>
    <div class="stat card"><span>Holds</span><strong><?= count($holds) ?></strong><small>in the queue</small></div>
    <div class="stat card <?= $owed > 0 ? 'stat-danger' : '' ?>"><span>Fines due</span><strong><?= e(money($owed)) ?></strong><small>pay at the desk</small></div>
</div>
<section class="card">
    <h2>Current loans</h2>
    <?php if (!$loans): ?><p class="empty">You have no books on loan. <a href="<?= e(url('member/catalog.php')) ?>">Browse the catalog</a>.</p><?php else: ?>
    <div class="table-wrap"><table>
        <thead><tr><th>Book</th><th>Issued</th><th>Due</th><th>Status</th><th></th></tr></thead>
        <tbody>
        <?php foreach ($loans as $l): ?>
            <tr>
                <td><?= e($l['title']) ?><br><small><?= e($l['author']) ?></small></td>
                <td><?= e(fmt_date($l['issue_date'])) ?></td>
                <td><?= e(fmt_date($l['due_date'])) ?></td>
                <td><?= loan_badge($l) ?></td>
                <td>
                    <form method="post">
                        <?= csrf_field() ?>
                        <input type="hidden" name="id" value="<?= (int) $l['id'] ?>">
                        <button class="btn btn-sm" name="action" value="renew">Renew</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table></div>
    <?php endif; ?>
</section>
<section class="card">
    <h2>My holds</h2>
    <?php if (!$holds): ?><p class="empty">No holds.</p><?php else: ?>
    <div class="table-wrap"><table>
        <thead><tr><th>Book</th><th>Queue position</th><th>Status</th><th></th></tr></thead>
        <tbody>
        <?php foreach ($holds as $h): ?>
            <tr>
                <td><?= e($h['title']) ?></td>
                <td>#<?= (int) $h['position'] ?></td>
                <td><?= $h['available_copies'] >= $h['position'] ? badge('Ready for pickup', 'success') : badge('Waiting', 'warning') ?></td>
                <td>
                    <form method="post" data-confirm="Cancel this hold?">
                        <?= csrf_field() ?>
                        <input type="hidden" name="id" value="<?= (int) $h['id'] ?>">
                        <button class="btn btn-sm btn-danger" name="action" value="cancel">Cancel</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table></div>
    <?php endif; ?>
</section>
<?php render_footer(); ?>
~~~~

### `smart-library/assets/css/style.css`

~~~~css
/* Smart Library theme */
:root {
    --bg: #f4f5f1; --surface: #ffffff; --text: #1c2523; --muted: #5d6b67; --border: #dde2dc;
    --primary: #0f6b5c; --primary-text: #ffffff; --accent: #e6a43a;
    --side: #12332e; --side-text: #cfe0db;
    --ok: #1c7a46; --ok-bg: #e1f3e8; --warn: #8a5a00; --warn-bg: #fdf0d5; --bad: #b3261e; --bad-bg: #fce8e6;
    --radius: 10px; --shadow: 0 1px 2px rgba(0,0,0,.06), 0 4px 14px rgba(0,0,0,.04);
}
:root[data-theme="dark"] {
    --bg: #111715; --surface: #1a2321; --text: #e6ece9; --muted: #9db0aa; --border: #2d3a37;
    --primary: #3fb59f; --primary-text: #06211c; --side: #0b1f1c;
    --ok: #7fdca5; --ok-bg: #15382a; --warn: #f4c66a; --warn-bg: #3a2e12; --bad: #ff9d95; --bad-bg: #44201d;
    color-scheme: dark;
}
* { box-sizing: border-box; }
[hidden] { display: none !important; }
body { margin: 0; background: var(--bg); color: var(--text); font: 15px/1.5 system-ui, -apple-system, "Segoe UI", Roboto, sans-serif; }
a { color: var(--primary); }
h1 { font-size: 1.35rem; margin: 0; }
h2 { font-size: 1.05rem; margin: 0 0 .8rem; }
h3 { font-size: 1rem; margin: .2rem 0; }
small { color: var(--muted); font-size: .82rem; }
.muted { color: var(--muted); }
.right { text-align: right; }
.text-danger { color: var(--bad); }
.skip { position: absolute; left: -999px; }
.skip:focus { left: 8px; top: 8px; z-index: 50; background: var(--surface); padding: .5rem; }
:focus-visible { outline: 3px solid var(--accent); outline-offset: 1px; }

/* layout */
.app { display: flex; min-height: 100vh; }
.sidebar { width: 240px; flex-shrink: 0; background: var(--side); color: var(--side-text); display: flex; flex-direction: column; position: sticky; top: 0; height: 100vh; overflow-y: auto; }
.brand { display: flex; align-items: center; gap: .6rem; padding: 1.1rem 1rem; font-weight: 700; line-height: 1.2; }
.brand-mark { background: var(--accent); color: #24190a; border-radius: 8px; padding: .35rem .5rem; font-size: .85rem; }
.sidebar nav { display: flex; flex-direction: column; gap: 2px; padding: 0 .6rem; flex: 1; }
.sidebar nav a { color: var(--side-text); text-decoration: none; padding: .55rem .7rem; border-radius: 8px; display: flex; gap: .7rem; }
.sidebar nav a:hover { background: rgba(255,255,255,.08); }
.sidebar nav a.active { background: rgba(255,255,255,.14); color: #fff; box-shadow: inset 3px 0 0 var(--accent); }
.icon { width: 1.2rem; text-align: center; }
.signout { padding: 1rem; display: grid; gap: .6rem; border-top: 1px solid rgba(255,255,255,.12); }
.signout small { display: block; color: var(--side-text); }
.signout .btn { background: transparent; color: var(--side-text); border-color: rgba(255,255,255,.25); }
.content { flex: 1; min-width: 0; }
.topbar { display: flex; align-items: center; gap: .8rem; padding: .8rem 1.5rem; background: var(--surface); border-bottom: 1px solid var(--border); position: sticky; top: 0; z-index: 10; }
.topbar h1 { flex: 1; }
.topbar .menu-btn { display: none; }
main { padding: 1.5rem; max-width: 1300px; }

/* cards and grids */
.card { background: var(--surface); border: 1px solid var(--border); border-radius: var(--radius); box-shadow: var(--shadow); padding: 1.1rem; margin-bottom: 1.1rem; }
.grid { display: grid; gap: 1.1rem; align-items: start; }
.grid-2 { grid-template-columns: repeat(2, minmax(0, 1fr)); }
.stats { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1.1rem; }
.stat { display: flex; flex-direction: column; text-decoration: none; color: var(--text); border-top: 4px solid var(--primary); }
.stat span { color: var(--muted); }
.stat strong { font-size: 2rem; line-height: 1.25; }
.stat-danger { border-top-color: var(--bad); }
a.stat:hover { transform: translateY(-2px); transition: transform .15s; }

/* forms */
label { display: block; margin-bottom: .8rem; font-weight: 600; font-size: .9rem; }
label small, .field-error { display: block; font-weight: 400; }
input, select, textarea { font: inherit; color: var(--text); background: var(--surface); border: 1px solid var(--border); border-radius: 8px; padding: .5rem .65rem; width: 100%; margin-top: .25rem; font-weight: 400; }
input[type=checkbox] { width: auto; margin: 0 .35rem 0 0; }
input:disabled { opacity: .6; }
.invalid { border-color: var(--bad); }
.field-error { color: var(--bad); font-size: .82rem; }
fieldset { border: 1px solid var(--border); border-radius: 8px; margin: 0 0 .8rem; }
.form-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 0 1rem; }
.span-2 { grid-column: 1 / -1; }
.check { display: inline-flex; align-items: center; margin: 0; }
.filters { display: flex; flex-wrap: wrap; gap: .6rem; align-items: center; }
.filters input, .filters select { width: auto; margin: 0; }
.filters input[type=search] { flex: 1 1 260px; }
.filters label { margin: 0; display: inline-flex; gap: .4rem; align-items: center; }
.inline-form { display: flex; gap: .4rem; align-items: center; margin-bottom: .4rem; }
.inline-form input, .inline-form select { margin: 0; width: auto; min-width: 0; flex: 1; }
.inline-form input[type=number] { width: 6rem; flex: 0 0 6rem; }
.edit-list { list-style: none; padding: 0; margin: .8rem 0 0; }
.cover-field { display: flex; gap: 1rem; align-items: center; flex-wrap: wrap; margin-bottom: 1rem; }

/* buttons */
.btn { display: inline-block; font: inherit; font-weight: 600; cursor: pointer; text-decoration: none; text-align: center; background: var(--surface); color: var(--text); border: 1px solid var(--border); border-radius: 8px; padding: .48rem .9rem; }
.btn:hover { filter: brightness(.96); }
.btn-primary { background: var(--primary); border-color: var(--primary); color: var(--primary-text); }
.btn-danger { color: var(--bad); border-color: var(--bad); }
.btn-sm { padding: .22rem .6rem; font-size: .83rem; }
.btn-block { display: block; width: 100%; }
.actions, .toolbar { display: flex; gap: .6rem; flex-wrap: wrap; margin-top: .5rem; }
.toolbar { justify-content: flex-end; margin: 0 0 .8rem; }
/* action cells stay table cells so row borders line up */
.row-actions { white-space: nowrap; }
.row-actions > * { display: inline-block; vertical-align: middle; margin: 0 .3rem 0 0; }
.row-actions > .inline-form { display: inline-flex; }

/* tables */
.table-wrap { overflow-x: auto; }
table { width: 100%; border-collapse: collapse; }
th, td { text-align: left; padding: .6rem .55rem; border-bottom: 1px solid var(--border); vertical-align: middle; }
th { font-size: .76rem; text-transform: uppercase; letter-spacing: .04em; color: var(--muted); }
tbody tr:hover { background: color-mix(in srgb, var(--primary) 6%, transparent); }

/* badges, alerts, toasts */
.badge { display: inline-block; padding: .12rem .55rem; border-radius: 99px; font-size: .78rem; font-weight: 700; white-space: nowrap; }
.badge-success, .alert-success { background: var(--ok-bg); color: var(--ok); }
.badge-warning, .alert-warning { background: var(--warn-bg); color: var(--warn); }
.badge-danger, .alert-danger { background: var(--bad-bg); color: var(--bad); }
.badge-neutral { background: var(--border); color: var(--text); }
.alert { padding: .65rem .9rem; border-radius: 8px; margin-bottom: .8rem; }
.toasts { position: fixed; right: 1rem; bottom: 1rem; display: grid; gap: .5rem; z-index: 100; max-width: min(380px, calc(100vw - 2rem)); }
.toast { display: flex; gap: .8rem; align-items: start; background: var(--surface); border: 1px solid var(--border); border-left: 5px solid var(--primary); border-radius: 8px; padding: .75rem .9rem; box-shadow: 0 8px 24px rgba(0,0,0,.18); animation: slide .25s ease-out; }
.toast-danger { border-left-color: var(--bad); }
.toast-warning { border-left-color: var(--accent); }
.toast button { background: none; border: 0; color: var(--muted); cursor: pointer; font-size: 1.1rem; line-height: 1; margin-left: auto; }
@keyframes slide { from { transform: translateX(30px); opacity: 0; } }

/* dashboard */
.chart { display: flex; align-items: flex-end; gap: 4px; height: 150px; }
.bar-col { flex: 1; display: flex; flex-direction: column; align-items: center; justify-content: flex-end; height: 100%; }
.bar { width: 100%; max-width: 26px; background: var(--primary); border-radius: 4px 4px 0 0; min-height: 2px; }
.bar-value, .bar-label { font-size: .72rem; color: var(--muted); }
.rank { margin: 0; padding-left: 1.2rem; }
.rank li { padding: .3rem 0; }
.rank li span { display: inline-block; width: calc(100% - 2.5rem); }
.timeline { list-style: none; padding: 0; margin: 0; }
.timeline li { border-left: 3px solid var(--border); padding: 0 0 .7rem .8rem; }
.timeline small { display: block; }
.empty { text-align: center; color: var(--muted); padding: 1rem; }

/* catalog */
.cover { width: 96px; height: 136px; object-fit: cover; border-radius: 6px; flex-shrink: 0; }
.cover-sm { width: 38px; height: 54px; border-radius: 4px; }
.cover-gen { display: flex; align-items: center; justify-content: center; color: #fff; font: 700 2rem Georgia, serif; border-left: 5px solid rgba(0,0,0,.25); }
.cover-sm.cover-gen { font-size: 1rem; border-left-width: 3px; }
.tone-0 { background: #0f6b5c; } .tone-1 { background: #8c3b2e; } .tone-2 { background: #31527a; }
.tone-3 { background: #6a4a7c; } .tone-4 { background: #8a6414; } .tone-5 { background: #3f5f2f; }
.book-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(320px, 1fr)); gap: 1.1rem; margin-bottom: 1rem; }
.book { display: flex; gap: 1rem; margin: 0; }
.book p { margin: .2rem 0 .4rem; }
.book form { margin-top: .5rem; }
.loading { opacity: .5; }
.pagination { display: flex; gap: .3rem; flex-wrap: wrap; margin-bottom: 1rem; }
.page { padding: .35rem .75rem; border: 1px solid var(--border); border-radius: 8px; text-decoration: none; background: var(--surface); }
.page.active { background: var(--primary); color: var(--primary-text); border-color: var(--primary); }
.page.disabled { color: var(--muted); opacity: .5; }
.tabs { display: flex; gap: 1rem; margin-bottom: 1rem; }
.tabs a { text-decoration: none; padding-bottom: .3rem; border-bottom: 3px solid transparent; }
.tabs a.active { border-color: var(--accent); font-weight: 700; }

/* picker */
.picker { position: relative; margin-bottom: 1rem; }
.picker label { margin-bottom: .2rem; }
.picker-list { position: absolute; z-index: 20; left: 0; right: 0; list-style: none; margin: 0; padding: .25rem; background: var(--surface); border: 1px solid var(--border); border-radius: 8px; box-shadow: 0 10px 30px rgba(0,0,0,.2); max-height: 300px; overflow-y: auto; }
.picker-list button { display: block; width: 100%; text-align: left; background: none; border: 0; color: inherit; font: inherit; padding: .45rem .6rem; border-radius: 6px; cursor: pointer; }
.picker-list button:hover, .picker-list button:focus { background: var(--border); }
.picker-list small { display: block; }

/* detail views and receipts */
.facts { display: grid; grid-template-columns: max-content 1fr; gap: .35rem 1.2rem; margin: 0 0 1rem; }
.facts dt { color: var(--muted); }
.facts dd { margin: 0; overflow-wrap: anywhere; }
.fine-preview { display: flex; gap: 2rem; background: var(--bg); border-radius: 8px; padding: .8rem 1rem; }
.fine-preview strong { display: block; font-size: 1.6rem; }
.receipt { max-width: 620px; margin-inline: auto; }
.receipt-head { display: flex; justify-content: space-between; gap: 1rem; border-bottom: 2px dashed var(--border); margin-bottom: 1rem; }
.totals td:last-child { text-align: right; }
.totals .grand td { font-weight: 700; font-size: 1.1rem; }

/* sign-in */
.centered { min-height: 100vh; display: grid; place-items: center; padding: 1rem; background: linear-gradient(135deg, var(--side), var(--primary)); }
.auth-card { width: min(380px, 100%); padding: 1.8rem; }
.auth-card .brand { padding: 0 0 1rem; }
.auth-card h1 { margin-bottom: 1rem; }

/* responsive */
@media (max-width: 900px) {
    .sidebar { position: fixed; z-index: 40; left: 0; transform: translateX(-100%); visibility: hidden; transition: transform .2s, visibility .2s; }
    .sidebar-open .sidebar { transform: none; visibility: visible; box-shadow: 0 0 0 100vmax rgba(0,0,0,.45); }
    .topbar .menu-btn { display: inline-block; }
    .grid-2, .form-grid { grid-template-columns: minmax(0, 1fr); }
    main { padding: 1rem; }
    .topbar { padding: .7rem 1rem; }
}
@media (max-width: 480px) {
    .book-grid { grid-template-columns: minmax(0, 1fr); }
    .chart { gap: 2px; }
}

/* print */
@media print {
    :root, :root[data-theme="dark"] { --bg: #fff; --surface: #fff; --text: #000; --muted: #444; --border: #bbb; }
    .sidebar, .topbar, .toasts, .no-print, .skip { display: none !important; }
    main { padding: 0; max-width: none; }
    .card { box-shadow: none; border: 0; padding: 0; }
    .table-wrap { overflow: visible; }
}
~~~~

### `smart-library/assets/js/app.js`

~~~~javascript
// Smart Library front-end behaviour (no dependencies).
(function () {
    'use strict';

    const $$ = (sel, root = document) => Array.from(root.querySelectorAll(sel));

    function debounce(fn, ms) {
        let timer;
        return (...args) => {
            clearTimeout(timer);
            timer = setTimeout(() => fn(...args), ms);
        };
    }

    // ---------- toasts ----------
    function toast(message, type = 'success') {
        let box = document.querySelector('.toasts');
        const el = document.createElement('div');
        el.className = 'toast toast-' + type;
        el.setAttribute('role', 'status');
        const span = document.createElement('span');
        span.textContent = message;
        const close = document.createElement('button');
        close.type = 'button';
        close.textContent = '×';
        close.setAttribute('aria-label', 'Dismiss');
        el.append(span, close);
        box.append(el);
        armToast(el);
    }

    function armToast(el) {
        el.querySelector('button').addEventListener('click', () => el.remove());
        // Errors stay until dismissed; everything else fades after 5 seconds.
        if (!el.classList.contains('toast-danger')) {
            setTimeout(() => el.remove(), 5000);
        }
    }
    $$('.toast').forEach(armToast);

    // ---------- form validation ----------
    function isbnValid(raw) {
        const s = raw.replace(/[\s-]/g, '').toUpperCase();
        if (/^\d{13}$/.test(s)) {
            return [...s].reduce((sum, d, i) => sum + Number(d) * (i % 2 ? 3 : 1), 0) % 10 === 0;
        }
        if (/^\d{9}[\dX]$/.test(s)) {
            return [...s].reduce((sum, d, i) => sum + (d === 'X' ? 10 : Number(d)) * (10 - i), 0) % 11 === 0;
        }
        return false;
    }

    function customMessage(input, form) {
        const value = input.value;
        if (input.required && input.type !== 'file' && value.trim() === '') return 'This field is required.';
        if (value === '') return '';
        if (input.matches('[data-isbn]') && !isbnValid(value)) return 'Not a valid ISBN-10 or ISBN-13.';
        if (input.matches('[data-password]') && (value.length < 8 || !/[A-Za-z]/.test(value) || !/\d/.test(value))) {
            return 'Use at least 8 characters with a letter and a number.';
        }
        if (input.dataset.match && value !== form.elements[input.dataset.match].value) return 'Passwords do not match.';
        if (input.type === 'file' && input.files[0] && input.dataset.maxBytes) {
            if (input.files[0].size > Number(input.dataset.maxBytes)) return 'File is larger than 2 MB.';
            if (!['image/jpeg', 'image/png', 'image/webp'].includes(input.files[0].type)) return 'Choose a JPG, PNG or WEBP image.';
        }
        return '';
    }

    function validateField(input, form) {
        input.setCustomValidity('');
        input.setCustomValidity(customMessage(input, form));
        const holder = input.closest('label') || input.parentElement;
        let note = holder.querySelector(':scope > .field-error');
        const message = input.validity.valid ? '' : input.validationMessage;
        input.classList.toggle('invalid', message !== '');
        if (message && !note) {
            note = document.createElement('span');
            note.className = 'field-error';
            holder.append(note);
        }
        if (note) note.textContent = message;
        return message === '';
    }

    $$('form[data-validate]').forEach((form) => {
        form.addEventListener('submit', (event) => {
            const fields = $$('input:not([type=hidden]), select, textarea', form).filter((f) => !f.disabled);
            const bad = fields.filter((f) => !validateField(f, form));
            // Pickers need a real selection, not just typed text.
            $$('.picker', form).forEach((p) => {
                if (!p.querySelector('input[type=hidden]').value) {
                    const input = p.querySelector('.picker-input');
                    p.querySelector('.picker-note').textContent = 'Choose an item from the list.';
                    input.classList.add('invalid');
                    bad.push(input);
                }
            });
            if (bad.length) {
                event.preventDefault();
                event.stopImmediatePropagation();
                bad[0].focus();
                toast('Please correct the highlighted fields.', 'danger');
            }
        });
        form.addEventListener('input', (event) => {
            if (event.target.classList.contains('invalid') && !event.target.classList.contains('picker-input')) {
                validateField(event.target, form);
            }
        });
    });

    // ---------- confirmations (delegated, so it also covers live-search results) ----------
    document.addEventListener('submit', (event) => {
        const message = event.target.dataset.confirm;
        if (!event.defaultPrevented && message && !window.confirm(message)) {
            event.preventDefault();
        }
    });

    // ---------- live search ----------
    $$('form[data-live-search]').forEach((form) => {
        const target = document.querySelector(form.dataset.liveSearch);
        let controller;
        const run = async () => {
            const params = new URLSearchParams(new FormData(form));
            const base = form.getAttribute('action') || window.location.pathname;
            history.replaceState(null, '', base + '?' + params);
            params.set('partial', '1');
            if (controller) controller.abort(); // drop the stale request
            controller = new AbortController();
            target.classList.add('loading');
            try {
                const response = await fetch(base + '?' + params, { signal: controller.signal });
                if (response.status === 401) return window.location.reload();
                if (!response.ok) throw new Error(response.statusText);
                // Server-rendered and escaped HTML from our own origin.
                target.innerHTML = await response.text();
                target.classList.remove('loading');
            } catch (error) {
                if (error.name !== 'AbortError') {
                    target.classList.remove('loading');
                    toast('Search failed. Please try again.', 'danger');
                }
            }
        };
        const delayed = debounce(run, 300);
        form.addEventListener('input', delayed);
        form.addEventListener('change', delayed);
    });

    // ---------- type-ahead pickers on the issue screen ----------
    $$('[data-picker]').forEach((picker) => {
        const input = picker.querySelector('.picker-input');
        const hidden = picker.querySelector('input[type=hidden]');
        const list = picker.querySelector('.picker-list');
        const note = picker.querySelector('.picker-note');
        let sequence = 0;

        const choose = (item) => {
            input.value = item.label;
            input.classList.remove('invalid');
            input.setCustomValidity('');
            $$('.field-error', picker).forEach((el) => { el.textContent = ''; });
            hidden.value = item.id;
            note.textContent = item.note;
            note.classList.toggle('text-danger', item.blocked);
            list.hidden = true;
        };

        const search = debounce(async () => {
            const mine = ++sequence;
            const response = await fetch(picker.dataset.picker + '&q=' + encodeURIComponent(input.value.trim()));
            if (response.status === 401) return window.location.reload();
            const items = await response.json();
            if (mine !== sequence) return;
            list.replaceChildren(...items.map((item) => {
                const li = document.createElement('li');
                const button = document.createElement('button');
                button.type = 'button';
                const title = document.createElement('strong');
                title.textContent = item.label;
                const detail = document.createElement('small');
                detail.textContent = item.note;
                if (item.blocked) detail.className = 'text-danger';
                button.append(title, detail);
                button.addEventListener('click', () => choose(item));
                li.append(button);
                return li;
            }));
            if (!items.length) {
                const li = document.createElement('li');
                li.className = 'empty';
                li.textContent = 'No matches';
                list.append(li);
            }
            list.hidden = false;
        }, 250);

        input.addEventListener('input', () => {
            hidden.value = '';
            note.textContent = '';
            search();
        });
        input.addEventListener('focus', () => { if (!hidden.value) search(); });
        picker.addEventListener('keydown', (event) => {
            if (event.key === 'Escape') list.hidden = true;
            if (event.key === 'ArrowDown' || event.key === 'ArrowUp') {
                const buttons = $$('button', list);
                const index = buttons.indexOf(document.activeElement) + (event.key === 'ArrowDown' ? 1 : -1);
                (buttons[index] || input).focus();
                event.preventDefault();
            }
        });
        document.addEventListener('click', (event) => {
            if (!picker.contains(event.target)) list.hidden = true;
        });
    });

    // ---------- live fine preview on the return screen ----------
    const preview = document.querySelector('[data-fine-preview]');
    const returnDate = document.querySelector('input[name=return_date]');
    if (preview && returnDate) {
        returnDate.addEventListener('change', () => {
            if (!returnDate.value) return;
            const days = Math.max(0, Math.round((Date.parse(returnDate.value) - Date.parse(preview.dataset.due)) / 86400000));
            const cap = Number(preview.dataset.cap);
            let fine = days * Number(preview.dataset.rate);
            if (cap > 0) fine = Math.min(fine, cap);
            preview.querySelector('[data-days]').textContent = days;
            preview.querySelector('[data-fine]').textContent = preview.dataset.currency + fine.toFixed(2);
        });
    }

    // ---------- cover preview ----------
    $$('input[type=file][data-preview]').forEach((input) => {
        input.addEventListener('change', () => {
            const img = document.querySelector(input.dataset.preview);
            const file = input.files[0];
            img.hidden = !(file && file.type.startsWith('image/'));
            if (!img.hidden) img.src = URL.createObjectURL(file);
        });
    });

    // ---------- page controls ----------
    document.addEventListener('click', (event) => {
        if (event.target.closest('[data-print]')) window.print();
        if (event.target.closest('[data-toggle-sidebar]')) {
            document.body.classList.toggle('sidebar-open');
        } else if (!event.target.closest('#sidebar')) {
            document.body.classList.remove('sidebar-open');
        }
        if (event.target.closest('[data-toggle-theme]')) {
            const next = document.documentElement.dataset.theme === 'dark' ? 'light' : 'dark';
            document.documentElement.dataset.theme = next;
            try { localStorage.setItem('slms-theme', next); } catch (e) { /* ignore */ }
        }
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') document.body.classList.remove('sidebar-open');
        const search = document.querySelector('[data-search-input]');
        if (event.key === '/' && search && !/INPUT|TEXTAREA|SELECT/.test(document.activeElement.tagName)) {
            event.preventDefault();
            search.focus();
        }
    });
})();
~~~~

### `smart-library/assets/js/theme.js`

~~~~javascript
// Runs in <head> so the saved theme applies before first paint.
(function () {
    try {
        var saved = localStorage.getItem('slms-theme');
        var dark = saved ? saved === 'dark' : window.matchMedia('(prefers-color-scheme: dark)').matches;
        document.documentElement.dataset.theme = dark ? 'dark' : 'light';
    } catch (e) { /* storage unavailable: keep the light theme */ }
})();
~~~~

### `smart-library/uploads/.htaccess`

~~~~apache
Options -Indexes
# Uploaded content must never be executed.
<FilesMatch "(?i)\.(php\d?|phtml|phar|pl|py|cgi|sh)$">
    Require all denied
</FilesMatch>
~~~~

### `smart-library/uploads/covers/.gitkeep`

*(empty file that keeps the folder in the ZIP)*

### `smart-library/docs/.htaccess`

~~~~apache
Require all denied
~~~~

### `smart-library/docs/samples/catalog-search-results.html`

~~~~html
<!doctype html>
<!-- Static sample captured from the running application with the seed data. Links and forms are inactive. -->
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Catalog · City Central Library</title>
    <style>
/* Smart Library theme */
:root {
    --bg: #f4f5f1; --surface: #ffffff; --text: #1c2523; --muted: #5d6b67; --border: #dde2dc;
    --primary: #0f6b5c; --primary-text: #ffffff; --accent: #e6a43a;
    --side: #12332e; --side-text: #cfe0db;
    --ok: #1c7a46; --ok-bg: #e1f3e8; --warn: #8a5a00; --warn-bg: #fdf0d5; --bad: #b3261e; --bad-bg: #fce8e6;
    --radius: 10px; --shadow: 0 1px 2px rgba(0,0,0,.06), 0 4px 14px rgba(0,0,0,.04);
}
:root[data-theme="dark"] {
    --bg: #111715; --surface: #1a2321; --text: #e6ece9; --muted: #9db0aa; --border: #2d3a37;
    --primary: #3fb59f; --primary-text: #06211c; --side: #0b1f1c;
    --ok: #7fdca5; --ok-bg: #15382a; --warn: #f4c66a; --warn-bg: #3a2e12; --bad: #ff9d95; --bad-bg: #44201d;
    color-scheme: dark;
}
* { box-sizing: border-box; }
[hidden] { display: none !important; }
body { margin: 0; background: var(--bg); color: var(--text); font: 15px/1.5 system-ui, -apple-system, "Segoe UI", Roboto, sans-serif; }
a { color: var(--primary); }
h1 { font-size: 1.35rem; margin: 0; }
h2 { font-size: 1.05rem; margin: 0 0 .8rem; }
h3 { font-size: 1rem; margin: .2rem 0; }
small { color: var(--muted); font-size: .82rem; }
.muted { color: var(--muted); }
.right { text-align: right; }
.text-danger { color: var(--bad); }
.skip { position: absolute; left: -999px; }
.skip:focus { left: 8px; top: 8px; z-index: 50; background: var(--surface); padding: .5rem; }
:focus-visible { outline: 3px solid var(--accent); outline-offset: 1px; }
/* layout */
.app { display: flex; min-height: 100vh; }
.sidebar { width: 240px; flex-shrink: 0; background: var(--side); color: var(--side-text); display: flex; flex-direction: column; position: sticky; top: 0; height: 100vh; overflow-y: auto; }
.brand { display: flex; align-items: center; gap: .6rem; padding: 1.1rem 1rem; font-weight: 700; line-height: 1.2; }
.brand-mark { background: var(--accent); color: #24190a; border-radius: 8px; padding: .35rem .5rem; font-size: .85rem; }
.sidebar nav { display: flex; flex-direction: column; gap: 2px; padding: 0 .6rem; flex: 1; }
.sidebar nav a { color: var(--side-text); text-decoration: none; padding: .55rem .7rem; border-radius: 8px; display: flex; gap: .7rem; }
.sidebar nav a:hover { background: rgba(255,255,255,.08); }
.sidebar nav a.active { background: rgba(255,255,255,.14); color: #fff; box-shadow: inset 3px 0 0 var(--accent); }
.icon { width: 1.2rem; text-align: center; }
.signout { padding: 1rem; display: grid; gap: .6rem; border-top: 1px solid rgba(255,255,255,.12); }
.signout small { display: block; color: var(--side-text); }
.signout .btn { background: transparent; color: var(--side-text); border-color: rgba(255,255,255,.25); }
.content { flex: 1; min-width: 0; }
.topbar { display: flex; align-items: center; gap: .8rem; padding: .8rem 1.5rem; background: var(--surface); border-bottom: 1px solid var(--border); position: sticky; top: 0; z-index: 10; }
.topbar h1 { flex: 1; }
.topbar .menu-btn { display: none; }
main { padding: 1.5rem; max-width: 1300px; }
/* cards and grids */
.card { background: var(--surface); border: 1px solid var(--border); border-radius: var(--radius); box-shadow: var(--shadow); padding: 1.1rem; margin-bottom: 1.1rem; }
.grid { display: grid; gap: 1.1rem; align-items: start; }
.grid-2 { grid-template-columns: repeat(2, minmax(0, 1fr)); }
.stats { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1.1rem; }
.stat { display: flex; flex-direction: column; text-decoration: none; color: var(--text); border-top: 4px solid var(--primary); }
.stat span { color: var(--muted); }
.stat strong { font-size: 2rem; line-height: 1.25; }
.stat-danger { border-top-color: var(--bad); }
a.stat:hover { transform: translateY(-2px); transition: transform .15s; }
/* forms */
label { display: block; margin-bottom: .8rem; font-weight: 600; font-size: .9rem; }
label small, .field-error { display: block; font-weight: 400; }
input, select, textarea { font: inherit; color: var(--text); background: var(--surface); border: 1px solid var(--border); border-radius: 8px; padding: .5rem .65rem; width: 100%; margin-top: .25rem; font-weight: 400; }
input[type=checkbox] { width: auto; margin: 0 .35rem 0 0; }
input:disabled { opacity: .6; }
.invalid { border-color: var(--bad); }
.field-error { color: var(--bad); font-size: .82rem; }
fieldset { border: 1px solid var(--border); border-radius: 8px; margin: 0 0 .8rem; }
.form-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 0 1rem; }
.span-2 { grid-column: 1 / -1; }
.check { display: inline-flex; align-items: center; margin: 0; }
.filters { display: flex; flex-wrap: wrap; gap: .6rem; align-items: center; }
.filters input, .filters select { width: auto; margin: 0; }
.filters input[type=search] { flex: 1 1 260px; }
.filters label { margin: 0; display: inline-flex; gap: .4rem; align-items: center; }
.inline-form { display: flex; gap: .4rem; align-items: center; margin-bottom: .4rem; }
.inline-form input, .inline-form select { margin: 0; width: auto; min-width: 0; flex: 1; }
.inline-form input[type=number] { width: 6rem; flex: 0 0 6rem; }
.edit-list { list-style: none; padding: 0; margin: .8rem 0 0; }
.cover-field { display: flex; gap: 1rem; align-items: center; flex-wrap: wrap; margin-bottom: 1rem; }
/* buttons */
.btn { display: inline-block; font: inherit; font-weight: 600; cursor: pointer; text-decoration: none; text-align: center; background: var(--surface); color: var(--text); border: 1px solid var(--border); border-radius: 8px; padding: .48rem .9rem; }
.btn:hover { filter: brightness(.96); }
.btn-primary { background: var(--primary); border-color: var(--primary); color: var(--primary-text); }
.btn-danger { color: var(--bad); border-color: var(--bad); }
.btn-sm { padding: .22rem .6rem; font-size: .83rem; }
.btn-block { display: block; width: 100%; }
.actions, .toolbar { display: flex; gap: .6rem; flex-wrap: wrap; margin-top: .5rem; }
.toolbar { justify-content: flex-end; margin: 0 0 .8rem; }
/* action cells stay table cells so row borders line up */
.row-actions { white-space: nowrap; }
.row-actions > * { display: inline-block; vertical-align: middle; margin: 0 .3rem 0 0; }
.row-actions > .inline-form { display: inline-flex; }
/* tables */
.table-wrap { overflow-x: auto; }
table { width: 100%; border-collapse: collapse; }
th, td { text-align: left; padding: .6rem .55rem; border-bottom: 1px solid var(--border); vertical-align: middle; }
th { font-size: .76rem; text-transform: uppercase; letter-spacing: .04em; color: var(--muted); }
tbody tr:hover { background: color-mix(in srgb, var(--primary) 6%, transparent); }
/* badges, alerts, toasts */
.badge { display: inline-block; padding: .12rem .55rem; border-radius: 99px; font-size: .78rem; font-weight: 700; white-space: nowrap; }
.badge-success, .alert-success { background: var(--ok-bg); color: var(--ok); }
.badge-warning, .alert-warning { background: var(--warn-bg); color: var(--warn); }
.badge-danger, .alert-danger { background: var(--bad-bg); color: var(--bad); }
.badge-neutral { background: var(--border); color: var(--text); }
.alert { padding: .65rem .9rem; border-radius: 8px; margin-bottom: .8rem; }
.toasts { position: fixed; right: 1rem; bottom: 1rem; display: grid; gap: .5rem; z-index: 100; max-width: min(380px, calc(100vw - 2rem)); }
.toast { display: flex; gap: .8rem; align-items: start; background: var(--surface); border: 1px solid var(--border); border-left: 5px solid var(--primary); border-radius: 8px; padding: .75rem .9rem; box-shadow: 0 8px 24px rgba(0,0,0,.18); animation: slide .25s ease-out; }
.toast-danger { border-left-color: var(--bad); }
.toast-warning { border-left-color: var(--accent); }
.toast button { background: none; border: 0; color: var(--muted); cursor: pointer; font-size: 1.1rem; line-height: 1; margin-left: auto; }
@keyframes slide { from { transform: translateX(30px); opacity: 0; } }
/* dashboard */
.chart { display: flex; align-items: flex-end; gap: 4px; height: 150px; }
.bar-col { flex: 1; display: flex; flex-direction: column; align-items: center; justify-content: flex-end; height: 100%; }
.bar { width: 100%; max-width: 26px; background: var(--primary); border-radius: 4px 4px 0 0; min-height: 2px; }
.bar-value, .bar-label { font-size: .72rem; color: var(--muted); }
.rank { margin: 0; padding-left: 1.2rem; }
.rank li { padding: .3rem 0; }
.rank li span { display: inline-block; width: calc(100% - 2.5rem); }
.timeline { list-style: none; padding: 0; margin: 0; }
.timeline li { border-left: 3px solid var(--border); padding: 0 0 .7rem .8rem; }
.timeline small { display: block; }
.empty { text-align: center; color: var(--muted); padding: 1rem; }
/* catalog */
.cover { width: 96px; height: 136px; object-fit: cover; border-radius: 6px; flex-shrink: 0; }
.cover-sm { width: 38px; height: 54px; border-radius: 4px; }
.cover-gen { display: flex; align-items: center; justify-content: center; color: #fff; font: 700 2rem Georgia, serif; border-left: 5px solid rgba(0,0,0,.25); }
.cover-sm.cover-gen { font-size: 1rem; border-left-width: 3px; }
.tone-0 { background: #0f6b5c; } .tone-1 { background: #8c3b2e; } .tone-2 { background: #31527a; }
.tone-3 { background: #6a4a7c; } .tone-4 { background: #8a6414; } .tone-5 { background: #3f5f2f; }
.book-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(320px, 1fr)); gap: 1.1rem; margin-bottom: 1rem; }
.book { display: flex; gap: 1rem; margin: 0; }
.book p { margin: .2rem 0 .4rem; }
.book form { margin-top: .5rem; }
.loading { opacity: .5; }
.pagination { display: flex; gap: .3rem; flex-wrap: wrap; margin-bottom: 1rem; }
.page { padding: .35rem .75rem; border: 1px solid var(--border); border-radius: 8px; text-decoration: none; background: var(--surface); }
.page.active { background: var(--primary); color: var(--primary-text); border-color: var(--primary); }
.page.disabled { color: var(--muted); opacity: .5; }
.tabs { display: flex; gap: 1rem; margin-bottom: 1rem; }
.tabs a { text-decoration: none; padding-bottom: .3rem; border-bottom: 3px solid transparent; }
.tabs a.active { border-color: var(--accent); font-weight: 700; }
/* picker */
.picker { position: relative; margin-bottom: 1rem; }
.picker label { margin-bottom: .2rem; }
.picker-list { position: absolute; z-index: 20; left: 0; right: 0; list-style: none; margin: 0; padding: .25rem; background: var(--surface); border: 1px solid var(--border); border-radius: 8px; box-shadow: 0 10px 30px rgba(0,0,0,.2); max-height: 300px; overflow-y: auto; }
.picker-list button { display: block; width: 100%; text-align: left; background: none; border: 0; color: inherit; font: inherit; padding: .45rem .6rem; border-radius: 6px; cursor: pointer; }
.picker-list button:hover, .picker-list button:focus { background: var(--border); }
.picker-list small { display: block; }
/* detail views and receipts */
.facts { display: grid; grid-template-columns: max-content 1fr; gap: .35rem 1.2rem; margin: 0 0 1rem; }
.facts dt { color: var(--muted); }
.facts dd { margin: 0; overflow-wrap: anywhere; }
.fine-preview { display: flex; gap: 2rem; background: var(--bg); border-radius: 8px; padding: .8rem 1rem; }
.fine-preview strong { display: block; font-size: 1.6rem; }
.receipt { max-width: 620px; margin-inline: auto; }
.receipt-head { display: flex; justify-content: space-between; gap: 1rem; border-bottom: 2px dashed var(--border); margin-bottom: 1rem; }
.totals td:last-child { text-align: right; }
.totals .grand td { font-weight: 700; font-size: 1.1rem; }
/* sign-in */
.centered { min-height: 100vh; display: grid; place-items: center; padding: 1rem; background: linear-gradient(135deg, var(--side), var(--primary)); }
.auth-card { width: min(380px, 100%); padding: 1.8rem; }
.auth-card .brand { padding: 0 0 1rem; }
.auth-card h1 { margin-bottom: 1rem; }
/* responsive */
@media (max-width: 900px) {
    .sidebar { position: fixed; z-index: 40; left: 0; transform: translateX(-100%); visibility: hidden; transition: transform .2s, visibility .2s; }
    .sidebar-open .sidebar { transform: none; visibility: visible; box-shadow: 0 0 0 100vmax rgba(0,0,0,.45); }
    .topbar .menu-btn { display: inline-block; }
    .grid-2, .form-grid { grid-template-columns: minmax(0, 1fr); }
    main { padding: 1rem; }
    .topbar { padding: .7rem 1rem; }
}
@media (max-width: 480px) {
    .book-grid { grid-template-columns: minmax(0, 1fr); }
    .chart { gap: 2px; }
}
/* print */
@media print {
    :root, :root[data-theme="dark"] { --bg: #fff; --surface: #fff; --text: #000; --muted: #444; --border: #bbb; }
    .sidebar, .topbar, .toasts, .no-print, .skip { display: none !important; }
    main { padding: 0; max-width: none; }
    .card { box-shadow: none; border: 0; padding: 0; }
    .table-wrap { overflow: visible; }
}
</style>
</head>
    <body>
<a class="skip" href="#main">Skip to content</a>
<div class="app">
    <aside class="sidebar" id="sidebar">
        <div class="brand"><span class="brand-mark">SL</span><span>City Central Library</span></div>
        <nav>
                            <a href="#" class=""><span class="icon" aria-hidden="true">⌂</span>Dashboard</a>
                            <a href="#" class="active"><span class="icon" aria-hidden="true">⌕</span>Catalog</a>
                            <a href="#" class=""><span class="icon" aria-hidden="true">↗</span>Issue Book</a>
                            <a href="#" class=""><span class="icon" aria-hidden="true">↙</span>Loans &amp; Returns</a>
                            <a href="#" class=""><span class="icon" aria-hidden="true">◷</span>Reservations</a>
                            <a href="#" class=""><span class="icon" aria-hidden="true">☺</span>Members</a>
                            <a href="#" class=""><span class="icon" aria-hidden="true">¤</span>Fines</a>
                            <a href="#" class=""><span class="icon" aria-hidden="true">≡</span>Reports</a>
                            <a href="#" class=""><span class="icon" aria-hidden="true">✎</span>Authors &amp; Categories</a>
                            <a href="#" class=""><span class="icon" aria-hidden="true">●</span>My Account</a>
                    </nav>
        <form method="post" action="#" class="signout">
            <input type="hidden" name="csrf_token" value="sample">            <div><strong>Priya Raman</strong><small>Librarian</small></div>
            <button class="btn btn-block">Sign out</button>
        </form>
    </aside>
    <div class="content">
        <header class="topbar">
            <button type="button" class="btn menu-btn" data-toggle-sidebar aria-label="Open menu">☰</button>
            <h1>Catalog</h1>
            <button type="button" class="btn" data-toggle-theme aria-label="Toggle dark mode">◐</button>
        </header>
        <main id="main">
    <div class="toolbar"><a class="btn btn-primary" href="#">+ Add book</a></div>
    <form class="filters card" method="get" action="#" data-live-search="#results">
        <input type="search" name="q" value="orwell" placeholder="Search title, author, ISBN or category  ( / )" maxlength="100" data-search-input aria-label="Keyword">
        <select name="category" aria-label="Category">
            <option value="">All categories</option>
                            <option value="5" >Business</option>
                            <option value="1" >Computer Science</option>
                            <option value="2" >Fiction</option>
                            <option value="4" >History</option>
                            <option value="3" >Science</option>
                            <option value="6" >Self-Development</option>
                    </select>
        <select name="author" aria-label="Author">
            <option value="">All authors</option>
                            <option value="2" >Andrew Hunt</option>
                            <option value="8" >Carl Sagan</option>
                            <option value="12" >Daniel Kahneman</option>
                            <option value="10" >Eric Ries</option>
                            <option value="13" >Erich Gamma</option>
                            <option value="14" >F. Scott Fitzgerald</option>
                            <option value="4" >George Orwell</option>
                            <option value="5" >Harper Lee</option>
                            <option value="16" >J.R.R. Tolkien</option>
                            <option value="11" >James Clear</option>
                            <option value="6" >Jane Austen</option>
                            <option value="15" >Martin Fowler</option>
                            <option value="1" >Robert C. Martin</option>
                            <option value="7" >Stephen Hawking</option>
                            <option value="3" >Thomas H. Cormen</option>
                            <option value="9" >Yuval Noah Harari</option>
                    </select>
        <select name="availability" aria-label="Availability">
            <option value="">Any availability</option>
            <option value="available" >Available now</option>
            <option value="out" >All copies out</option>
        </select>
        <select name="sort" aria-label="Sort by">
                            <option value="title" selected>Sort: Title</option>
                            <option value="author" >Sort: Author</option>
                            <option value="newest" >Sort: Recently added</option>
                            <option value="year" >Sort: Publication year</option>
                    </select>
                    <label class="check"><input type="checkbox" name="archived" value="1" > Archived</label>
                <button class="btn btn-primary">Search</button>
        <a class="btn" href="#">Reset</a>
    </form>
    <div id="results">    <p class="muted">2 results</p>
            <div class="card table-wrap"><table>
            <thead><tr><th>Cover</th><th>Title / Author</th><th>ISBN</th><th>Category</th><th>Shelf</th><th>Available</th><th>Actions</th></tr></thead>
            <tbody>
                            <tr>
                    <td><span class="cover cover-sm cover-gen tone-4" aria-hidden="true">A</span></td>
                    <td><strong>Animal Farm</strong><br><small>George Orwell · 1996</small></td>
                    <td>9780451526342</td>
                    <td>Fiction</td>
                    <td>FI-02</td>
                    <td><span class="badge badge-success">3 / 3</span></td>
                    <td class="row-actions">
                                                                                    <a class="btn btn-sm btn-primary" href="#">Issue</a>
                                                        <a class="btn btn-sm" href="#">Edit</a>
                                                <form method="post" data-confirm="Delete this book?">
                            <input type="hidden" name="csrf_token" value="sample">                            <input type="hidden" name="id" value="7">
                                                            <button class="btn btn-sm btn-danger" name="action" value="delete">Delete</button>
                                                    </form>
                    </td>
                </tr>
                            <tr>
                    <td><span class="cover cover-sm cover-gen tone-5" aria-hidden="true">N</span></td>
                    <td><strong>Nineteen Eighty-Four</strong><br><small>George Orwell · 1961</small></td>
                    <td>9780451524935</td>
                    <td>Fiction</td>
                    <td>FI-01</td>
                    <td><span class="badge badge-success">5 / 5</span></td>
                    <td class="row-actions">
                                                                                    <a class="btn btn-sm btn-primary" href="#">Issue</a>
                                                        <a class="btn btn-sm" href="#">Edit</a>
                                                <form method="post" data-confirm="Delete this book?">
                            <input type="hidden" name="csrf_token" value="sample">                            <input type="hidden" name="id" value="6">
                                                            <button class="btn btn-sm btn-danger" name="action" value="delete">Delete</button>
                                                    </form>
                    </td>
                </tr>
                        </tbody>
        </table></div>
            </div>
        </main>
    </div>
</div>
</body>
</html>
~~~~

### `smart-library/docs/samples/dashboard.html`

~~~~html
<!doctype html>
<!-- Static sample captured from the running application with the seed data. Links and forms are inactive. -->
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard · City Central Library</title>
    <style>
/* Smart Library theme */
:root {
    --bg: #f4f5f1; --surface: #ffffff; --text: #1c2523; --muted: #5d6b67; --border: #dde2dc;
    --primary: #0f6b5c; --primary-text: #ffffff; --accent: #e6a43a;
    --side: #12332e; --side-text: #cfe0db;
    --ok: #1c7a46; --ok-bg: #e1f3e8; --warn: #8a5a00; --warn-bg: #fdf0d5; --bad: #b3261e; --bad-bg: #fce8e6;
    --radius: 10px; --shadow: 0 1px 2px rgba(0,0,0,.06), 0 4px 14px rgba(0,0,0,.04);
}
:root[data-theme="dark"] {
    --bg: #111715; --surface: #1a2321; --text: #e6ece9; --muted: #9db0aa; --border: #2d3a37;
    --primary: #3fb59f; --primary-text: #06211c; --side: #0b1f1c;
    --ok: #7fdca5; --ok-bg: #15382a; --warn: #f4c66a; --warn-bg: #3a2e12; --bad: #ff9d95; --bad-bg: #44201d;
    color-scheme: dark;
}
* { box-sizing: border-box; }
[hidden] { display: none !important; }
body { margin: 0; background: var(--bg); color: var(--text); font: 15px/1.5 system-ui, -apple-system, "Segoe UI", Roboto, sans-serif; }
a { color: var(--primary); }
h1 { font-size: 1.35rem; margin: 0; }
h2 { font-size: 1.05rem; margin: 0 0 .8rem; }
h3 { font-size: 1rem; margin: .2rem 0; }
small { color: var(--muted); font-size: .82rem; }
.muted { color: var(--muted); }
.right { text-align: right; }
.text-danger { color: var(--bad); }
.skip { position: absolute; left: -999px; }
.skip:focus { left: 8px; top: 8px; z-index: 50; background: var(--surface); padding: .5rem; }
:focus-visible { outline: 3px solid var(--accent); outline-offset: 1px; }
/* layout */
.app { display: flex; min-height: 100vh; }
.sidebar { width: 240px; flex-shrink: 0; background: var(--side); color: var(--side-text); display: flex; flex-direction: column; position: sticky; top: 0; height: 100vh; overflow-y: auto; }
.brand { display: flex; align-items: center; gap: .6rem; padding: 1.1rem 1rem; font-weight: 700; line-height: 1.2; }
.brand-mark { background: var(--accent); color: #24190a; border-radius: 8px; padding: .35rem .5rem; font-size: .85rem; }
.sidebar nav { display: flex; flex-direction: column; gap: 2px; padding: 0 .6rem; flex: 1; }
.sidebar nav a { color: var(--side-text); text-decoration: none; padding: .55rem .7rem; border-radius: 8px; display: flex; gap: .7rem; }
.sidebar nav a:hover { background: rgba(255,255,255,.08); }
.sidebar nav a.active { background: rgba(255,255,255,.14); color: #fff; box-shadow: inset 3px 0 0 var(--accent); }
.icon { width: 1.2rem; text-align: center; }
.signout { padding: 1rem; display: grid; gap: .6rem; border-top: 1px solid rgba(255,255,255,.12); }
.signout small { display: block; color: var(--side-text); }
.signout .btn { background: transparent; color: var(--side-text); border-color: rgba(255,255,255,.25); }
.content { flex: 1; min-width: 0; }
.topbar { display: flex; align-items: center; gap: .8rem; padding: .8rem 1.5rem; background: var(--surface); border-bottom: 1px solid var(--border); position: sticky; top: 0; z-index: 10; }
.topbar h1 { flex: 1; }
.topbar .menu-btn { display: none; }
main { padding: 1.5rem; max-width: 1300px; }
/* cards and grids */
.card { background: var(--surface); border: 1px solid var(--border); border-radius: var(--radius); box-shadow: var(--shadow); padding: 1.1rem; margin-bottom: 1.1rem; }
.grid { display: grid; gap: 1.1rem; align-items: start; }
.grid-2 { grid-template-columns: repeat(2, minmax(0, 1fr)); }
.stats { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1.1rem; }
.stat { display: flex; flex-direction: column; text-decoration: none; color: var(--text); border-top: 4px solid var(--primary); }
.stat span { color: var(--muted); }
.stat strong { font-size: 2rem; line-height: 1.25; }
.stat-danger { border-top-color: var(--bad); }
a.stat:hover { transform: translateY(-2px); transition: transform .15s; }
/* forms */
label { display: block; margin-bottom: .8rem; font-weight: 600; font-size: .9rem; }
label small, .field-error { display: block; font-weight: 400; }
input, select, textarea { font: inherit; color: var(--text); background: var(--surface); border: 1px solid var(--border); border-radius: 8px; padding: .5rem .65rem; width: 100%; margin-top: .25rem; font-weight: 400; }
input[type=checkbox] { width: auto; margin: 0 .35rem 0 0; }
input:disabled { opacity: .6; }
.invalid { border-color: var(--bad); }
.field-error { color: var(--bad); font-size: .82rem; }
fieldset { border: 1px solid var(--border); border-radius: 8px; margin: 0 0 .8rem; }
.form-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 0 1rem; }
.span-2 { grid-column: 1 / -1; }
.check { display: inline-flex; align-items: center; margin: 0; }
.filters { display: flex; flex-wrap: wrap; gap: .6rem; align-items: center; }
.filters input, .filters select { width: auto; margin: 0; }
.filters input[type=search] { flex: 1 1 260px; }
.filters label { margin: 0; display: inline-flex; gap: .4rem; align-items: center; }
.inline-form { display: flex; gap: .4rem; align-items: center; margin-bottom: .4rem; }
.inline-form input, .inline-form select { margin: 0; width: auto; min-width: 0; flex: 1; }
.inline-form input[type=number] { width: 6rem; flex: 0 0 6rem; }
.edit-list { list-style: none; padding: 0; margin: .8rem 0 0; }
.cover-field { display: flex; gap: 1rem; align-items: center; flex-wrap: wrap; margin-bottom: 1rem; }
/* buttons */
.btn { display: inline-block; font: inherit; font-weight: 600; cursor: pointer; text-decoration: none; text-align: center; background: var(--surface); color: var(--text); border: 1px solid var(--border); border-radius: 8px; padding: .48rem .9rem; }
.btn:hover { filter: brightness(.96); }
.btn-primary { background: var(--primary); border-color: var(--primary); color: var(--primary-text); }
.btn-danger { color: var(--bad); border-color: var(--bad); }
.btn-sm { padding: .22rem .6rem; font-size: .83rem; }
.btn-block { display: block; width: 100%; }
.actions, .toolbar { display: flex; gap: .6rem; flex-wrap: wrap; margin-top: .5rem; }
.toolbar { justify-content: flex-end; margin: 0 0 .8rem; }
/* action cells stay table cells so row borders line up */
.row-actions { white-space: nowrap; }
.row-actions > * { display: inline-block; vertical-align: middle; margin: 0 .3rem 0 0; }
.row-actions > .inline-form { display: inline-flex; }
/* tables */
.table-wrap { overflow-x: auto; }
table { width: 100%; border-collapse: collapse; }
th, td { text-align: left; padding: .6rem .55rem; border-bottom: 1px solid var(--border); vertical-align: middle; }
th { font-size: .76rem; text-transform: uppercase; letter-spacing: .04em; color: var(--muted); }
tbody tr:hover { background: color-mix(in srgb, var(--primary) 6%, transparent); }
/* badges, alerts, toasts */
.badge { display: inline-block; padding: .12rem .55rem; border-radius: 99px; font-size: .78rem; font-weight: 700; white-space: nowrap; }
.badge-success, .alert-success { background: var(--ok-bg); color: var(--ok); }
.badge-warning, .alert-warning { background: var(--warn-bg); color: var(--warn); }
.badge-danger, .alert-danger { background: var(--bad-bg); color: var(--bad); }
.badge-neutral { background: var(--border); color: var(--text); }
.alert { padding: .65rem .9rem; border-radius: 8px; margin-bottom: .8rem; }
.toasts { position: fixed; right: 1rem; bottom: 1rem; display: grid; gap: .5rem; z-index: 100; max-width: min(380px, calc(100vw - 2rem)); }
.toast { display: flex; gap: .8rem; align-items: start; background: var(--surface); border: 1px solid var(--border); border-left: 5px solid var(--primary); border-radius: 8px; padding: .75rem .9rem; box-shadow: 0 8px 24px rgba(0,0,0,.18); animation: slide .25s ease-out; }
.toast-danger { border-left-color: var(--bad); }
.toast-warning { border-left-color: var(--accent); }
.toast button { background: none; border: 0; color: var(--muted); cursor: pointer; font-size: 1.1rem; line-height: 1; margin-left: auto; }
@keyframes slide { from { transform: translateX(30px); opacity: 0; } }
/* dashboard */
.chart { display: flex; align-items: flex-end; gap: 4px; height: 150px; }
.bar-col { flex: 1; display: flex; flex-direction: column; align-items: center; justify-content: flex-end; height: 100%; }
.bar { width: 100%; max-width: 26px; background: var(--primary); border-radius: 4px 4px 0 0; min-height: 2px; }
.bar-value, .bar-label { font-size: .72rem; color: var(--muted); }
.rank { margin: 0; padding-left: 1.2rem; }
.rank li { padding: .3rem 0; }
.rank li span { display: inline-block; width: calc(100% - 2.5rem); }
.timeline { list-style: none; padding: 0; margin: 0; }
.timeline li { border-left: 3px solid var(--border); padding: 0 0 .7rem .8rem; }
.timeline small { display: block; }
.empty { text-align: center; color: var(--muted); padding: 1rem; }
/* catalog */
.cover { width: 96px; height: 136px; object-fit: cover; border-radius: 6px; flex-shrink: 0; }
.cover-sm { width: 38px; height: 54px; border-radius: 4px; }
.cover-gen { display: flex; align-items: center; justify-content: center; color: #fff; font: 700 2rem Georgia, serif; border-left: 5px solid rgba(0,0,0,.25); }
.cover-sm.cover-gen { font-size: 1rem; border-left-width: 3px; }
.tone-0 { background: #0f6b5c; } .tone-1 { background: #8c3b2e; } .tone-2 { background: #31527a; }
.tone-3 { background: #6a4a7c; } .tone-4 { background: #8a6414; } .tone-5 { background: #3f5f2f; }
.book-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(320px, 1fr)); gap: 1.1rem; margin-bottom: 1rem; }
.book { display: flex; gap: 1rem; margin: 0; }
.book p { margin: .2rem 0 .4rem; }
.book form { margin-top: .5rem; }
.loading { opacity: .5; }
.pagination { display: flex; gap: .3rem; flex-wrap: wrap; margin-bottom: 1rem; }
.page { padding: .35rem .75rem; border: 1px solid var(--border); border-radius: 8px; text-decoration: none; background: var(--surface); }
.page.active { background: var(--primary); color: var(--primary-text); border-color: var(--primary); }
.page.disabled { color: var(--muted); opacity: .5; }
.tabs { display: flex; gap: 1rem; margin-bottom: 1rem; }
.tabs a { text-decoration: none; padding-bottom: .3rem; border-bottom: 3px solid transparent; }
.tabs a.active { border-color: var(--accent); font-weight: 700; }
/* picker */
.picker { position: relative; margin-bottom: 1rem; }
.picker label { margin-bottom: .2rem; }
.picker-list { position: absolute; z-index: 20; left: 0; right: 0; list-style: none; margin: 0; padding: .25rem; background: var(--surface); border: 1px solid var(--border); border-radius: 8px; box-shadow: 0 10px 30px rgba(0,0,0,.2); max-height: 300px; overflow-y: auto; }
.picker-list button { display: block; width: 100%; text-align: left; background: none; border: 0; color: inherit; font: inherit; padding: .45rem .6rem; border-radius: 6px; cursor: pointer; }
.picker-list button:hover, .picker-list button:focus { background: var(--border); }
.picker-list small { display: block; }
/* detail views and receipts */
.facts { display: grid; grid-template-columns: max-content 1fr; gap: .35rem 1.2rem; margin: 0 0 1rem; }
.facts dt { color: var(--muted); }
.facts dd { margin: 0; overflow-wrap: anywhere; }
.fine-preview { display: flex; gap: 2rem; background: var(--bg); border-radius: 8px; padding: .8rem 1rem; }
.fine-preview strong { display: block; font-size: 1.6rem; }
.receipt { max-width: 620px; margin-inline: auto; }
.receipt-head { display: flex; justify-content: space-between; gap: 1rem; border-bottom: 2px dashed var(--border); margin-bottom: 1rem; }
.totals td:last-child { text-align: right; }
.totals .grand td { font-weight: 700; font-size: 1.1rem; }
/* sign-in */
.centered { min-height: 100vh; display: grid; place-items: center; padding: 1rem; background: linear-gradient(135deg, var(--side), var(--primary)); }
.auth-card { width: min(380px, 100%); padding: 1.8rem; }
.auth-card .brand { padding: 0 0 1rem; }
.auth-card h1 { margin-bottom: 1rem; }
/* responsive */
@media (max-width: 900px) {
    .sidebar { position: fixed; z-index: 40; left: 0; transform: translateX(-100%); visibility: hidden; transition: transform .2s, visibility .2s; }
    .sidebar-open .sidebar { transform: none; visibility: visible; box-shadow: 0 0 0 100vmax rgba(0,0,0,.45); }
    .topbar .menu-btn { display: inline-block; }
    .grid-2, .form-grid { grid-template-columns: minmax(0, 1fr); }
    main { padding: 1rem; }
    .topbar { padding: .7rem 1rem; }
}
@media (max-width: 480px) {
    .book-grid { grid-template-columns: minmax(0, 1fr); }
    .chart { gap: 2px; }
}
/* print */
@media print {
    :root, :root[data-theme="dark"] { --bg: #fff; --surface: #fff; --text: #000; --muted: #444; --border: #bbb; }
    .sidebar, .topbar, .toasts, .no-print, .skip { display: none !important; }
    main { padding: 0; max-width: none; }
    .card { box-shadow: none; border: 0; padding: 0; }
    .table-wrap { overflow: visible; }
}
</style>
</head>
    <body>
<a class="skip" href="#main">Skip to content</a>
<div class="app">
    <aside class="sidebar" id="sidebar">
        <div class="brand"><span class="brand-mark">SL</span><span>City Central Library</span></div>
        <nav>
                            <a href="#" class="active"><span class="icon" aria-hidden="true">⌂</span>Dashboard</a>
                            <a href="#" class=""><span class="icon" aria-hidden="true">⌕</span>Catalog</a>
                            <a href="#" class=""><span class="icon" aria-hidden="true">↗</span>Issue Book</a>
                            <a href="#" class=""><span class="icon" aria-hidden="true">↙</span>Loans &amp; Returns</a>
                            <a href="#" class=""><span class="icon" aria-hidden="true">◷</span>Reservations</a>
                            <a href="#" class=""><span class="icon" aria-hidden="true">☺</span>Members</a>
                            <a href="#" class=""><span class="icon" aria-hidden="true">¤</span>Fines</a>
                            <a href="#" class=""><span class="icon" aria-hidden="true">≡</span>Reports</a>
                            <a href="#" class=""><span class="icon" aria-hidden="true">✎</span>Authors &amp; Categories</a>
                            <a href="#" class=""><span class="icon" aria-hidden="true">●</span>My Account</a>
                    </nav>
        <form method="post" action="#" class="signout">
            <input type="hidden" name="csrf_token" value="sample">            <div><strong>Priya Raman</strong><small>Librarian</small></div>
            <button class="btn btn-block">Sign out</button>
        </form>
    </aside>
    <div class="content">
        <header class="topbar">
            <button type="button" class="btn menu-btn" data-toggle-sidebar aria-label="Open menu">☰</button>
            <h1>Dashboard</h1>
            <button type="button" class="btn" data-toggle-theme aria-label="Toggle dark mode">◐</button>
        </header>
        <main id="main">
    <div class="stats">
    <a class="stat card" href="#">
        <span>Total books</span><strong>52</strong><small>18 titles</small></a>
    <a class="stat card" href="#">
        <span>Books issued</span><strong>6</strong><small>6 active members</small></a>
    <a class="stat card stat-danger" href="#">
        <span>Overdue items</span><strong>2</strong><small>need follow-up</small></a>
    <a class="stat card" href="#">
        <span>Fines collected</span><strong>$9.00</strong>
        <small>$0.00 this month · $3.00 outstanding</small></a>
</div>
<div class="grid grid-2">
    <section class="card">
        <h2>Loans, last 14 days</h2>
        <div class="chart">
                            <div class="bar-col" title="22 Nov 2026: 0">
                    <span class="bar-value"></span>
                    <span class="bar" style="height: 0px"></span>
                    <span class="bar-label">22</span>
                </div>
                            <div class="bar-col" title="23 Nov 2026: 0">
                    <span class="bar-value"></span>
                    <span class="bar" style="height: 0px"></span>
                    <span class="bar-label">23</span>
                </div>
                            <div class="bar-col" title="24 Nov 2026: 0">
                    <span class="bar-value"></span>
                    <span class="bar" style="height: 0px"></span>
                    <span class="bar-label">24</span>
                </div>
                            <div class="bar-col" title="25 Nov 2026: 1">
                    <span class="bar-value">1</span>
                    <span class="bar" style="height: 100px"></span>
                    <span class="bar-label">25</span>
                </div>
                            <div class="bar-col" title="26 Nov 2026: 0">
                    <span class="bar-value"></span>
                    <span class="bar" style="height: 0px"></span>
                    <span class="bar-label">26</span>
                </div>
                            <div class="bar-col" title="27 Nov 2026: 0">
                    <span class="bar-value"></span>
                    <span class="bar" style="height: 0px"></span>
                    <span class="bar-label">27</span>
                </div>
                            <div class="bar-col" title="28 Nov 2026: 0">
                    <span class="bar-value"></span>
                    <span class="bar" style="height: 0px"></span>
                    <span class="bar-label">28</span>
                </div>
                            <div class="bar-col" title="29 Nov 2026: 0">
                    <span class="bar-value"></span>
                    <span class="bar" style="height: 0px"></span>
                    <span class="bar-label">29</span>
                </div>
                            <div class="bar-col" title="30 Nov 2026: 1">
                    <span class="bar-value">1</span>
                    <span class="bar" style="height: 100px"></span>
                    <span class="bar-label">30</span>
                </div>
                            <div class="bar-col" title="01 Dec 2026: 0">
                    <span class="bar-value"></span>
                    <span class="bar" style="height: 0px"></span>
                    <span class="bar-label">01</span>
                </div>
                            <div class="bar-col" title="02 Dec 2026: 0">
                    <span class="bar-value"></span>
                    <span class="bar" style="height: 0px"></span>
                    <span class="bar-label">02</span>
                </div>
                            <div class="bar-col" title="03 Dec 2026: 1">
                    <span class="bar-value">1</span>
                    <span class="bar" style="height: 100px"></span>
                    <span class="bar-label">03</span>
                </div>
                            <div class="bar-col" title="04 Dec 2026: 0">
                    <span class="bar-value"></span>
                    <span class="bar" style="height: 0px"></span>
                    <span class="bar-label">04</span>
                </div>
                            <div class="bar-col" title="05 Dec 2026: 1">
                    <span class="bar-value">1</span>
                    <span class="bar" style="height: 100px"></span>
                    <span class="bar-label">05</span>
                </div>
                    </div>
    </section>
    <section class="card">
        <h2>Most borrowed</h2>
        <ol class="rank">
                            <li><span>Clean Code</span><strong>2</strong></li>
                            <li><span>A Brief History of Time</span><strong>1</strong></li>
                            <li><span>Atomic Habits</span><strong>1</strong></li>
                            <li><span>Introduction to Algorithms</span><strong>1</strong></li>
                            <li><span>Nineteen Eighty-Four</span><strong>1</strong></li>
                    </ol>
            </section>
</div>
<div class="grid grid-2">
    <section class="card">
        <h2>Overdue now</h2>
                    <div class="table-wrap"><table>
                <thead><tr><th>Book</th><th>Member</th><th>Due</th><th></th></tr></thead>
                <tbody>
                                    <tr>
                        <td>Introduction to Algorithms<br><span class="badge badge-danger">Overdue 11d</span></td>
                        <td><a href="#">Emeka Eze</a></td>
                        <td>24 Nov 2026</td>
                        <td><a class="btn btn-sm" href="#">Return</a></td>
                    </tr>
                                    <tr>
                        <td>A Brief History of Time<br><span class="badge badge-danger">Overdue 6d</span></td>
                        <td><a href="#">Alice Johnson</a></td>
                        <td>29 Nov 2026</td>
                        <td><a class="btn btn-sm" href="#">Return</a></td>
                    </tr>
                                </tbody>
            </table></div>
            </section>
    <section class="card">
        <h2>Recent activity</h2>
        <ul class="timeline">
                            <li><span>Issued &quot;The Lean Startup&quot; to Fatima Hassan</span>
                    <small>05 Dec 2026, 13:46 · Priya Raman</small></li>
                            <li><span>Issued &quot;To Kill a Mockingbird&quot; to Fatima Hassan</span>
                    <small>03 Dec 2026, 13:46 · Priya Raman</small></li>
                            <li><span>Issued &quot;Clean Code&quot; to Alice Johnson</span>
                    <small>30 Nov 2026, 13:46 · Priya Raman</small></li>
                            <li><span>Received $4.00 from Chen Wei</span>
                    <small>27 Nov 2026, 13:46 · Priya Raman</small></li>
                            <li><span>Returned &quot;Clean Code&quot; from Chen Wei</span>
                    <small>27 Nov 2026, 13:46 · Priya Raman</small></li>
                    </ul>
            </section>
</div>
        </main>
    </div>
</div>
</body>
</html>
~~~~

### `smart-library/docs/samples/issue-receipt.html`

~~~~html
<!doctype html>
<!-- Static sample captured from the running application with the seed data. Links and forms are inactive. -->
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Issue Receipt · City Central Library</title>
    <style>
/* Smart Library theme */
:root {
    --bg: #f4f5f1; --surface: #ffffff; --text: #1c2523; --muted: #5d6b67; --border: #dde2dc;
    --primary: #0f6b5c; --primary-text: #ffffff; --accent: #e6a43a;
    --side: #12332e; --side-text: #cfe0db;
    --ok: #1c7a46; --ok-bg: #e1f3e8; --warn: #8a5a00; --warn-bg: #fdf0d5; --bad: #b3261e; --bad-bg: #fce8e6;
    --radius: 10px; --shadow: 0 1px 2px rgba(0,0,0,.06), 0 4px 14px rgba(0,0,0,.04);
}
:root[data-theme="dark"] {
    --bg: #111715; --surface: #1a2321; --text: #e6ece9; --muted: #9db0aa; --border: #2d3a37;
    --primary: #3fb59f; --primary-text: #06211c; --side: #0b1f1c;
    --ok: #7fdca5; --ok-bg: #15382a; --warn: #f4c66a; --warn-bg: #3a2e12; --bad: #ff9d95; --bad-bg: #44201d;
    color-scheme: dark;
}
* { box-sizing: border-box; }
[hidden] { display: none !important; }
body { margin: 0; background: var(--bg); color: var(--text); font: 15px/1.5 system-ui, -apple-system, "Segoe UI", Roboto, sans-serif; }
a { color: var(--primary); }
h1 { font-size: 1.35rem; margin: 0; }
h2 { font-size: 1.05rem; margin: 0 0 .8rem; }
h3 { font-size: 1rem; margin: .2rem 0; }
small { color: var(--muted); font-size: .82rem; }
.muted { color: var(--muted); }
.right { text-align: right; }
.text-danger { color: var(--bad); }
.skip { position: absolute; left: -999px; }
.skip:focus { left: 8px; top: 8px; z-index: 50; background: var(--surface); padding: .5rem; }
:focus-visible { outline: 3px solid var(--accent); outline-offset: 1px; }
/* layout */
.app { display: flex; min-height: 100vh; }
.sidebar { width: 240px; flex-shrink: 0; background: var(--side); color: var(--side-text); display: flex; flex-direction: column; position: sticky; top: 0; height: 100vh; overflow-y: auto; }
.brand { display: flex; align-items: center; gap: .6rem; padding: 1.1rem 1rem; font-weight: 700; line-height: 1.2; }
.brand-mark { background: var(--accent); color: #24190a; border-radius: 8px; padding: .35rem .5rem; font-size: .85rem; }
.sidebar nav { display: flex; flex-direction: column; gap: 2px; padding: 0 .6rem; flex: 1; }
.sidebar nav a { color: var(--side-text); text-decoration: none; padding: .55rem .7rem; border-radius: 8px; display: flex; gap: .7rem; }
.sidebar nav a:hover { background: rgba(255,255,255,.08); }
.sidebar nav a.active { background: rgba(255,255,255,.14); color: #fff; box-shadow: inset 3px 0 0 var(--accent); }
.icon { width: 1.2rem; text-align: center; }
.signout { padding: 1rem; display: grid; gap: .6rem; border-top: 1px solid rgba(255,255,255,.12); }
.signout small { display: block; color: var(--side-text); }
.signout .btn { background: transparent; color: var(--side-text); border-color: rgba(255,255,255,.25); }
.content { flex: 1; min-width: 0; }
.topbar { display: flex; align-items: center; gap: .8rem; padding: .8rem 1.5rem; background: var(--surface); border-bottom: 1px solid var(--border); position: sticky; top: 0; z-index: 10; }
.topbar h1 { flex: 1; }
.topbar .menu-btn { display: none; }
main { padding: 1.5rem; max-width: 1300px; }
/* cards and grids */
.card { background: var(--surface); border: 1px solid var(--border); border-radius: var(--radius); box-shadow: var(--shadow); padding: 1.1rem; margin-bottom: 1.1rem; }
.grid { display: grid; gap: 1.1rem; align-items: start; }
.grid-2 { grid-template-columns: repeat(2, minmax(0, 1fr)); }
.stats { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1.1rem; }
.stat { display: flex; flex-direction: column; text-decoration: none; color: var(--text); border-top: 4px solid var(--primary); }
.stat span { color: var(--muted); }
.stat strong { font-size: 2rem; line-height: 1.25; }
.stat-danger { border-top-color: var(--bad); }
a.stat:hover { transform: translateY(-2px); transition: transform .15s; }
/* forms */
label { display: block; margin-bottom: .8rem; font-weight: 600; font-size: .9rem; }
label small, .field-error { display: block; font-weight: 400; }
input, select, textarea { font: inherit; color: var(--text); background: var(--surface); border: 1px solid var(--border); border-radius: 8px; padding: .5rem .65rem; width: 100%; margin-top: .25rem; font-weight: 400; }
input[type=checkbox] { width: auto; margin: 0 .35rem 0 0; }
input:disabled { opacity: .6; }
.invalid { border-color: var(--bad); }
.field-error { color: var(--bad); font-size: .82rem; }
fieldset { border: 1px solid var(--border); border-radius: 8px; margin: 0 0 .8rem; }
.form-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 0 1rem; }
.span-2 { grid-column: 1 / -1; }
.check { display: inline-flex; align-items: center; margin: 0; }
.filters { display: flex; flex-wrap: wrap; gap: .6rem; align-items: center; }
.filters input, .filters select { width: auto; margin: 0; }
.filters input[type=search] { flex: 1 1 260px; }
.filters label { margin: 0; display: inline-flex; gap: .4rem; align-items: center; }
.inline-form { display: flex; gap: .4rem; align-items: center; margin-bottom: .4rem; }
.inline-form input, .inline-form select { margin: 0; width: auto; min-width: 0; flex: 1; }
.inline-form input[type=number] { width: 6rem; flex: 0 0 6rem; }
.edit-list { list-style: none; padding: 0; margin: .8rem 0 0; }
.cover-field { display: flex; gap: 1rem; align-items: center; flex-wrap: wrap; margin-bottom: 1rem; }
/* buttons */
.btn { display: inline-block; font: inherit; font-weight: 600; cursor: pointer; text-decoration: none; text-align: center; background: var(--surface); color: var(--text); border: 1px solid var(--border); border-radius: 8px; padding: .48rem .9rem; }
.btn:hover { filter: brightness(.96); }
.btn-primary { background: var(--primary); border-color: var(--primary); color: var(--primary-text); }
.btn-danger { color: var(--bad); border-color: var(--bad); }
.btn-sm { padding: .22rem .6rem; font-size: .83rem; }
.btn-block { display: block; width: 100%; }
.actions, .toolbar { display: flex; gap: .6rem; flex-wrap: wrap; margin-top: .5rem; }
.toolbar { justify-content: flex-end; margin: 0 0 .8rem; }
/* action cells stay table cells so row borders line up */
.row-actions { white-space: nowrap; }
.row-actions > * { display: inline-block; vertical-align: middle; margin: 0 .3rem 0 0; }
.row-actions > .inline-form { display: inline-flex; }
/* tables */
.table-wrap { overflow-x: auto; }
table { width: 100%; border-collapse: collapse; }
th, td { text-align: left; padding: .6rem .55rem; border-bottom: 1px solid var(--border); vertical-align: middle; }
th { font-size: .76rem; text-transform: uppercase; letter-spacing: .04em; color: var(--muted); }
tbody tr:hover { background: color-mix(in srgb, var(--primary) 6%, transparent); }
/* badges, alerts, toasts */
.badge { display: inline-block; padding: .12rem .55rem; border-radius: 99px; font-size: .78rem; font-weight: 700; white-space: nowrap; }
.badge-success, .alert-success { background: var(--ok-bg); color: var(--ok); }
.badge-warning, .alert-warning { background: var(--warn-bg); color: var(--warn); }
.badge-danger, .alert-danger { background: var(--bad-bg); color: var(--bad); }
.badge-neutral { background: var(--border); color: var(--text); }
.alert { padding: .65rem .9rem; border-radius: 8px; margin-bottom: .8rem; }
.toasts { position: fixed; right: 1rem; bottom: 1rem; display: grid; gap: .5rem; z-index: 100; max-width: min(380px, calc(100vw - 2rem)); }
.toast { display: flex; gap: .8rem; align-items: start; background: var(--surface); border: 1px solid var(--border); border-left: 5px solid var(--primary); border-radius: 8px; padding: .75rem .9rem; box-shadow: 0 8px 24px rgba(0,0,0,.18); animation: slide .25s ease-out; }
.toast-danger { border-left-color: var(--bad); }
.toast-warning { border-left-color: var(--accent); }
.toast button { background: none; border: 0; color: var(--muted); cursor: pointer; font-size: 1.1rem; line-height: 1; margin-left: auto; }
@keyframes slide { from { transform: translateX(30px); opacity: 0; } }
/* dashboard */
.chart { display: flex; align-items: flex-end; gap: 4px; height: 150px; }
.bar-col { flex: 1; display: flex; flex-direction: column; align-items: center; justify-content: flex-end; height: 100%; }
.bar { width: 100%; max-width: 26px; background: var(--primary); border-radius: 4px 4px 0 0; min-height: 2px; }
.bar-value, .bar-label { font-size: .72rem; color: var(--muted); }
.rank { margin: 0; padding-left: 1.2rem; }
.rank li { padding: .3rem 0; }
.rank li span { display: inline-block; width: calc(100% - 2.5rem); }
.timeline { list-style: none; padding: 0; margin: 0; }
.timeline li { border-left: 3px solid var(--border); padding: 0 0 .7rem .8rem; }
.timeline small { display: block; }
.empty { text-align: center; color: var(--muted); padding: 1rem; }
/* catalog */
.cover { width: 96px; height: 136px; object-fit: cover; border-radius: 6px; flex-shrink: 0; }
.cover-sm { width: 38px; height: 54px; border-radius: 4px; }
.cover-gen { display: flex; align-items: center; justify-content: center; color: #fff; font: 700 2rem Georgia, serif; border-left: 5px solid rgba(0,0,0,.25); }
.cover-sm.cover-gen { font-size: 1rem; border-left-width: 3px; }
.tone-0 { background: #0f6b5c; } .tone-1 { background: #8c3b2e; } .tone-2 { background: #31527a; }
.tone-3 { background: #6a4a7c; } .tone-4 { background: #8a6414; } .tone-5 { background: #3f5f2f; }
.book-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(320px, 1fr)); gap: 1.1rem; margin-bottom: 1rem; }
.book { display: flex; gap: 1rem; margin: 0; }
.book p { margin: .2rem 0 .4rem; }
.book form { margin-top: .5rem; }
.loading { opacity: .5; }
.pagination { display: flex; gap: .3rem; flex-wrap: wrap; margin-bottom: 1rem; }
.page { padding: .35rem .75rem; border: 1px solid var(--border); border-radius: 8px; text-decoration: none; background: var(--surface); }
.page.active { background: var(--primary); color: var(--primary-text); border-color: var(--primary); }
.page.disabled { color: var(--muted); opacity: .5; }
.tabs { display: flex; gap: 1rem; margin-bottom: 1rem; }
.tabs a { text-decoration: none; padding-bottom: .3rem; border-bottom: 3px solid transparent; }
.tabs a.active { border-color: var(--accent); font-weight: 700; }
/* picker */
.picker { position: relative; margin-bottom: 1rem; }
.picker label { margin-bottom: .2rem; }
.picker-list { position: absolute; z-index: 20; left: 0; right: 0; list-style: none; margin: 0; padding: .25rem; background: var(--surface); border: 1px solid var(--border); border-radius: 8px; box-shadow: 0 10px 30px rgba(0,0,0,.2); max-height: 300px; overflow-y: auto; }
.picker-list button { display: block; width: 100%; text-align: left; background: none; border: 0; color: inherit; font: inherit; padding: .45rem .6rem; border-radius: 6px; cursor: pointer; }
.picker-list button:hover, .picker-list button:focus { background: var(--border); }
.picker-list small { display: block; }
/* detail views and receipts */
.facts { display: grid; grid-template-columns: max-content 1fr; gap: .35rem 1.2rem; margin: 0 0 1rem; }
.facts dt { color: var(--muted); }
.facts dd { margin: 0; overflow-wrap: anywhere; }
.fine-preview { display: flex; gap: 2rem; background: var(--bg); border-radius: 8px; padding: .8rem 1rem; }
.fine-preview strong { display: block; font-size: 1.6rem; }
.receipt { max-width: 620px; margin-inline: auto; }
.receipt-head { display: flex; justify-content: space-between; gap: 1rem; border-bottom: 2px dashed var(--border); margin-bottom: 1rem; }
.totals td:last-child { text-align: right; }
.totals .grand td { font-weight: 700; font-size: 1.1rem; }
/* sign-in */
.centered { min-height: 100vh; display: grid; place-items: center; padding: 1rem; background: linear-gradient(135deg, var(--side), var(--primary)); }
.auth-card { width: min(380px, 100%); padding: 1.8rem; }
.auth-card .brand { padding: 0 0 1rem; }
.auth-card h1 { margin-bottom: 1rem; }
/* responsive */
@media (max-width: 900px) {
    .sidebar { position: fixed; z-index: 40; left: 0; transform: translateX(-100%); visibility: hidden; transition: transform .2s, visibility .2s; }
    .sidebar-open .sidebar { transform: none; visibility: visible; box-shadow: 0 0 0 100vmax rgba(0,0,0,.45); }
    .topbar .menu-btn { display: inline-block; }
    .grid-2, .form-grid { grid-template-columns: minmax(0, 1fr); }
    main { padding: 1rem; }
    .topbar { padding: .7rem 1rem; }
}
@media (max-width: 480px) {
    .book-grid { grid-template-columns: minmax(0, 1fr); }
    .chart { gap: 2px; }
}
/* print */
@media print {
    :root, :root[data-theme="dark"] { --bg: #fff; --surface: #fff; --text: #000; --muted: #444; --border: #bbb; }
    .sidebar, .topbar, .toasts, .no-print, .skip { display: none !important; }
    main { padding: 0; max-width: none; }
    .card { box-shadow: none; border: 0; padding: 0; }
    .table-wrap { overflow: visible; }
}
</style>
</head>
    <body>
<a class="skip" href="#main">Skip to content</a>
<div class="app">
    <aside class="sidebar" id="sidebar">
        <div class="brand"><span class="brand-mark">SL</span><span>City Central Library</span></div>
        <nav>
                            <a href="#" class=""><span class="icon" aria-hidden="true">⌂</span>Dashboard</a>
                            <a href="#" class=""><span class="icon" aria-hidden="true">⌕</span>Catalog</a>
                            <a href="#" class=""><span class="icon" aria-hidden="true">↗</span>Issue Book</a>
                            <a href="#" class=""><span class="icon" aria-hidden="true">↙</span>Loans &amp; Returns</a>
                            <a href="#" class=""><span class="icon" aria-hidden="true">◷</span>Reservations</a>
                            <a href="#" class=""><span class="icon" aria-hidden="true">☺</span>Members</a>
                            <a href="#" class=""><span class="icon" aria-hidden="true">¤</span>Fines</a>
                            <a href="#" class=""><span class="icon" aria-hidden="true">≡</span>Reports</a>
                            <a href="#" class=""><span class="icon" aria-hidden="true">✎</span>Authors &amp; Categories</a>
                            <a href="#" class=""><span class="icon" aria-hidden="true">●</span>My Account</a>
                    </nav>
        <form method="post" action="#" class="signout">
            <input type="hidden" name="csrf_token" value="sample">            <div><strong>Priya Raman</strong><small>Librarian</small></div>
            <button class="btn btn-block">Sign out</button>
        </form>
    </aside>
    <div class="content">
        <header class="topbar">
            <button type="button" class="btn menu-btn" data-toggle-sidebar aria-label="Open menu">☰</button>
            <h1>Issue Receipt</h1>
            <button type="button" class="btn" data-toggle-theme aria-label="Toggle dark mode">◐</button>
        </header>
        <main id="main">
    <div class="receipt card">
    <div class="receipt-head">
        <div><h2>City Central Library</h2><p class="muted">Issue Receipt</p></div>
        <div class="right"><strong>ISS-000011</strong><br><small>Printed 05 Dec 2026, 13:46</small></div>
    </div>
    <dl class="facts">
        <dt>Member</dt><dd>Brian Okafor (MEM-0002)</dd>
        <dt>Book</dt><dd>The Pragmatic Programmer — Andrew Hunt</dd>
        <dt>ISBN</dt><dd>9780201616224</dd>
        <dt>Issued on</dt><dd>05 Dec 2026</dd>
        <dt>Due date</dt><dd><strong>19 Dec 2026</strong></dd>
                    <dt>Issued by</dt><dd>Priya Raman</dd>
            </dl>
            <p class="muted">Please return or renew the book by the due date. Overdue fine: $0.50 per day.</p>
        <div class="actions no-print">
        <button type="button" class="btn btn-primary" data-print>Print receipt</button>
                    <a class="btn" href="#">Member record</a>
            <a class="btn" href="#">Next transaction</a>
            </div>
</div>
        </main>
    </div>
</div>
</body>
</html>
~~~~

### `smart-library/docs/samples/return-with-fine-receipt.html`

~~~~html
<!doctype html>
<!-- Static sample captured from the running application with the seed data. Links and forms are inactive. -->
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Return Receipt · City Central Library</title>
    <style>
/* Smart Library theme */
:root {
    --bg: #f4f5f1; --surface: #ffffff; --text: #1c2523; --muted: #5d6b67; --border: #dde2dc;
    --primary: #0f6b5c; --primary-text: #ffffff; --accent: #e6a43a;
    --side: #12332e; --side-text: #cfe0db;
    --ok: #1c7a46; --ok-bg: #e1f3e8; --warn: #8a5a00; --warn-bg: #fdf0d5; --bad: #b3261e; --bad-bg: #fce8e6;
    --radius: 10px; --shadow: 0 1px 2px rgba(0,0,0,.06), 0 4px 14px rgba(0,0,0,.04);
}
:root[data-theme="dark"] {
    --bg: #111715; --surface: #1a2321; --text: #e6ece9; --muted: #9db0aa; --border: #2d3a37;
    --primary: #3fb59f; --primary-text: #06211c; --side: #0b1f1c;
    --ok: #7fdca5; --ok-bg: #15382a; --warn: #f4c66a; --warn-bg: #3a2e12; --bad: #ff9d95; --bad-bg: #44201d;
    color-scheme: dark;
}
* { box-sizing: border-box; }
[hidden] { display: none !important; }
body { margin: 0; background: var(--bg); color: var(--text); font: 15px/1.5 system-ui, -apple-system, "Segoe UI", Roboto, sans-serif; }
a { color: var(--primary); }
h1 { font-size: 1.35rem; margin: 0; }
h2 { font-size: 1.05rem; margin: 0 0 .8rem; }
h3 { font-size: 1rem; margin: .2rem 0; }
small { color: var(--muted); font-size: .82rem; }
.muted { color: var(--muted); }
.right { text-align: right; }
.text-danger { color: var(--bad); }
.skip { position: absolute; left: -999px; }
.skip:focus { left: 8px; top: 8px; z-index: 50; background: var(--surface); padding: .5rem; }
:focus-visible { outline: 3px solid var(--accent); outline-offset: 1px; }
/* layout */
.app { display: flex; min-height: 100vh; }
.sidebar { width: 240px; flex-shrink: 0; background: var(--side); color: var(--side-text); display: flex; flex-direction: column; position: sticky; top: 0; height: 100vh; overflow-y: auto; }
.brand { display: flex; align-items: center; gap: .6rem; padding: 1.1rem 1rem; font-weight: 700; line-height: 1.2; }
.brand-mark { background: var(--accent); color: #24190a; border-radius: 8px; padding: .35rem .5rem; font-size: .85rem; }
.sidebar nav { display: flex; flex-direction: column; gap: 2px; padding: 0 .6rem; flex: 1; }
.sidebar nav a { color: var(--side-text); text-decoration: none; padding: .55rem .7rem; border-radius: 8px; display: flex; gap: .7rem; }
.sidebar nav a:hover { background: rgba(255,255,255,.08); }
.sidebar nav a.active { background: rgba(255,255,255,.14); color: #fff; box-shadow: inset 3px 0 0 var(--accent); }
.icon { width: 1.2rem; text-align: center; }
.signout { padding: 1rem; display: grid; gap: .6rem; border-top: 1px solid rgba(255,255,255,.12); }
.signout small { display: block; color: var(--side-text); }
.signout .btn { background: transparent; color: var(--side-text); border-color: rgba(255,255,255,.25); }
.content { flex: 1; min-width: 0; }
.topbar { display: flex; align-items: center; gap: .8rem; padding: .8rem 1.5rem; background: var(--surface); border-bottom: 1px solid var(--border); position: sticky; top: 0; z-index: 10; }
.topbar h1 { flex: 1; }
.topbar .menu-btn { display: none; }
main { padding: 1.5rem; max-width: 1300px; }
/* cards and grids */
.card { background: var(--surface); border: 1px solid var(--border); border-radius: var(--radius); box-shadow: var(--shadow); padding: 1.1rem; margin-bottom: 1.1rem; }
.grid { display: grid; gap: 1.1rem; align-items: start; }
.grid-2 { grid-template-columns: repeat(2, minmax(0, 1fr)); }
.stats { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1.1rem; }
.stat { display: flex; flex-direction: column; text-decoration: none; color: var(--text); border-top: 4px solid var(--primary); }
.stat span { color: var(--muted); }
.stat strong { font-size: 2rem; line-height: 1.25; }
.stat-danger { border-top-color: var(--bad); }
a.stat:hover { transform: translateY(-2px); transition: transform .15s; }
/* forms */
label { display: block; margin-bottom: .8rem; font-weight: 600; font-size: .9rem; }
label small, .field-error { display: block; font-weight: 400; }
input, select, textarea { font: inherit; color: var(--text); background: var(--surface); border: 1px solid var(--border); border-radius: 8px; padding: .5rem .65rem; width: 100%; margin-top: .25rem; font-weight: 400; }
input[type=checkbox] { width: auto; margin: 0 .35rem 0 0; }
input:disabled { opacity: .6; }
.invalid { border-color: var(--bad); }
.field-error { color: var(--bad); font-size: .82rem; }
fieldset { border: 1px solid var(--border); border-radius: 8px; margin: 0 0 .8rem; }
.form-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 0 1rem; }
.span-2 { grid-column: 1 / -1; }
.check { display: inline-flex; align-items: center; margin: 0; }
.filters { display: flex; flex-wrap: wrap; gap: .6rem; align-items: center; }
.filters input, .filters select { width: auto; margin: 0; }
.filters input[type=search] { flex: 1 1 260px; }
.filters label { margin: 0; display: inline-flex; gap: .4rem; align-items: center; }
.inline-form { display: flex; gap: .4rem; align-items: center; margin-bottom: .4rem; }
.inline-form input, .inline-form select { margin: 0; width: auto; min-width: 0; flex: 1; }
.inline-form input[type=number] { width: 6rem; flex: 0 0 6rem; }
.edit-list { list-style: none; padding: 0; margin: .8rem 0 0; }
.cover-field { display: flex; gap: 1rem; align-items: center; flex-wrap: wrap; margin-bottom: 1rem; }
/* buttons */
.btn { display: inline-block; font: inherit; font-weight: 600; cursor: pointer; text-decoration: none; text-align: center; background: var(--surface); color: var(--text); border: 1px solid var(--border); border-radius: 8px; padding: .48rem .9rem; }
.btn:hover { filter: brightness(.96); }
.btn-primary { background: var(--primary); border-color: var(--primary); color: var(--primary-text); }
.btn-danger { color: var(--bad); border-color: var(--bad); }
.btn-sm { padding: .22rem .6rem; font-size: .83rem; }
.btn-block { display: block; width: 100%; }
.actions, .toolbar { display: flex; gap: .6rem; flex-wrap: wrap; margin-top: .5rem; }
.toolbar { justify-content: flex-end; margin: 0 0 .8rem; }
/* action cells stay table cells so row borders line up */
.row-actions { white-space: nowrap; }
.row-actions > * { display: inline-block; vertical-align: middle; margin: 0 .3rem 0 0; }
.row-actions > .inline-form { display: inline-flex; }
/* tables */
.table-wrap { overflow-x: auto; }
table { width: 100%; border-collapse: collapse; }
th, td { text-align: left; padding: .6rem .55rem; border-bottom: 1px solid var(--border); vertical-align: middle; }
th { font-size: .76rem; text-transform: uppercase; letter-spacing: .04em; color: var(--muted); }
tbody tr:hover { background: color-mix(in srgb, var(--primary) 6%, transparent); }
/* badges, alerts, toasts */
.badge { display: inline-block; padding: .12rem .55rem; border-radius: 99px; font-size: .78rem; font-weight: 700; white-space: nowrap; }
.badge-success, .alert-success { background: var(--ok-bg); color: var(--ok); }
.badge-warning, .alert-warning { background: var(--warn-bg); color: var(--warn); }
.badge-danger, .alert-danger { background: var(--bad-bg); color: var(--bad); }
.badge-neutral { background: var(--border); color: var(--text); }
.alert { padding: .65rem .9rem; border-radius: 8px; margin-bottom: .8rem; }
.toasts { position: fixed; right: 1rem; bottom: 1rem; display: grid; gap: .5rem; z-index: 100; max-width: min(380px, calc(100vw - 2rem)); }
.toast { display: flex; gap: .8rem; align-items: start; background: var(--surface); border: 1px solid var(--border); border-left: 5px solid var(--primary); border-radius: 8px; padding: .75rem .9rem; box-shadow: 0 8px 24px rgba(0,0,0,.18); animation: slide .25s ease-out; }
.toast-danger { border-left-color: var(--bad); }
.toast-warning { border-left-color: var(--accent); }
.toast button { background: none; border: 0; color: var(--muted); cursor: pointer; font-size: 1.1rem; line-height: 1; margin-left: auto; }
@keyframes slide { from { transform: translateX(30px); opacity: 0; } }
/* dashboard */
.chart { display: flex; align-items: flex-end; gap: 4px; height: 150px; }
.bar-col { flex: 1; display: flex; flex-direction: column; align-items: center; justify-content: flex-end; height: 100%; }
.bar { width: 100%; max-width: 26px; background: var(--primary); border-radius: 4px 4px 0 0; min-height: 2px; }
.bar-value, .bar-label { font-size: .72rem; color: var(--muted); }
.rank { margin: 0; padding-left: 1.2rem; }
.rank li { padding: .3rem 0; }
.rank li span { display: inline-block; width: calc(100% - 2.5rem); }
.timeline { list-style: none; padding: 0; margin: 0; }
.timeline li { border-left: 3px solid var(--border); padding: 0 0 .7rem .8rem; }
.timeline small { display: block; }
.empty { text-align: center; color: var(--muted); padding: 1rem; }
/* catalog */
.cover { width: 96px; height: 136px; object-fit: cover; border-radius: 6px; flex-shrink: 0; }
.cover-sm { width: 38px; height: 54px; border-radius: 4px; }
.cover-gen { display: flex; align-items: center; justify-content: center; color: #fff; font: 700 2rem Georgia, serif; border-left: 5px solid rgba(0,0,0,.25); }
.cover-sm.cover-gen { font-size: 1rem; border-left-width: 3px; }
.tone-0 { background: #0f6b5c; } .tone-1 { background: #8c3b2e; } .tone-2 { background: #31527a; }
.tone-3 { background: #6a4a7c; } .tone-4 { background: #8a6414; } .tone-5 { background: #3f5f2f; }
.book-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(320px, 1fr)); gap: 1.1rem; margin-bottom: 1rem; }
.book { display: flex; gap: 1rem; margin: 0; }
.book p { margin: .2rem 0 .4rem; }
.book form { margin-top: .5rem; }
.loading { opacity: .5; }
.pagination { display: flex; gap: .3rem; flex-wrap: wrap; margin-bottom: 1rem; }
.page { padding: .35rem .75rem; border: 1px solid var(--border); border-radius: 8px; text-decoration: none; background: var(--surface); }
.page.active { background: var(--primary); color: var(--primary-text); border-color: var(--primary); }
.page.disabled { color: var(--muted); opacity: .5; }
.tabs { display: flex; gap: 1rem; margin-bottom: 1rem; }
.tabs a { text-decoration: none; padding-bottom: .3rem; border-bottom: 3px solid transparent; }
.tabs a.active { border-color: var(--accent); font-weight: 700; }
/* picker */
.picker { position: relative; margin-bottom: 1rem; }
.picker label { margin-bottom: .2rem; }
.picker-list { position: absolute; z-index: 20; left: 0; right: 0; list-style: none; margin: 0; padding: .25rem; background: var(--surface); border: 1px solid var(--border); border-radius: 8px; box-shadow: 0 10px 30px rgba(0,0,0,.2); max-height: 300px; overflow-y: auto; }
.picker-list button { display: block; width: 100%; text-align: left; background: none; border: 0; color: inherit; font: inherit; padding: .45rem .6rem; border-radius: 6px; cursor: pointer; }
.picker-list button:hover, .picker-list button:focus { background: var(--border); }
.picker-list small { display: block; }
/* detail views and receipts */
.facts { display: grid; grid-template-columns: max-content 1fr; gap: .35rem 1.2rem; margin: 0 0 1rem; }
.facts dt { color: var(--muted); }
.facts dd { margin: 0; overflow-wrap: anywhere; }
.fine-preview { display: flex; gap: 2rem; background: var(--bg); border-radius: 8px; padding: .8rem 1rem; }
.fine-preview strong { display: block; font-size: 1.6rem; }
.receipt { max-width: 620px; margin-inline: auto; }
.receipt-head { display: flex; justify-content: space-between; gap: 1rem; border-bottom: 2px dashed var(--border); margin-bottom: 1rem; }
.totals td:last-child { text-align: right; }
.totals .grand td { font-weight: 700; font-size: 1.1rem; }
/* sign-in */
.centered { min-height: 100vh; display: grid; place-items: center; padding: 1rem; background: linear-gradient(135deg, var(--side), var(--primary)); }
.auth-card { width: min(380px, 100%); padding: 1.8rem; }
.auth-card .brand { padding: 0 0 1rem; }
.auth-card h1 { margin-bottom: 1rem; }
/* responsive */
@media (max-width: 900px) {
    .sidebar { position: fixed; z-index: 40; left: 0; transform: translateX(-100%); visibility: hidden; transition: transform .2s, visibility .2s; }
    .sidebar-open .sidebar { transform: none; visibility: visible; box-shadow: 0 0 0 100vmax rgba(0,0,0,.45); }
    .topbar .menu-btn { display: inline-block; }
    .grid-2, .form-grid { grid-template-columns: minmax(0, 1fr); }
    main { padding: 1rem; }
    .topbar { padding: .7rem 1rem; }
}
@media (max-width: 480px) {
    .book-grid { grid-template-columns: minmax(0, 1fr); }
    .chart { gap: 2px; }
}
/* print */
@media print {
    :root, :root[data-theme="dark"] { --bg: #fff; --surface: #fff; --text: #000; --muted: #444; --border: #bbb; }
    .sidebar, .topbar, .toasts, .no-print, .skip { display: none !important; }
    main { padding: 0; max-width: none; }
    .card { box-shadow: none; border: 0; padding: 0; }
    .table-wrap { overflow: visible; }
}
</style>
</head>
    <body>
<a class="skip" href="#main">Skip to content</a>
<div class="app">
    <aside class="sidebar" id="sidebar">
        <div class="brand"><span class="brand-mark">SL</span><span>City Central Library</span></div>
        <nav>
                            <a href="#" class=""><span class="icon" aria-hidden="true">⌂</span>Dashboard</a>
                            <a href="#" class=""><span class="icon" aria-hidden="true">⌕</span>Catalog</a>
                            <a href="#" class=""><span class="icon" aria-hidden="true">↗</span>Issue Book</a>
                            <a href="#" class=""><span class="icon" aria-hidden="true">↙</span>Loans &amp; Returns</a>
                            <a href="#" class=""><span class="icon" aria-hidden="true">◷</span>Reservations</a>
                            <a href="#" class=""><span class="icon" aria-hidden="true">☺</span>Members</a>
                            <a href="#" class=""><span class="icon" aria-hidden="true">¤</span>Fines</a>
                            <a href="#" class=""><span class="icon" aria-hidden="true">≡</span>Reports</a>
                            <a href="#" class=""><span class="icon" aria-hidden="true">✎</span>Authors &amp; Categories</a>
                            <a href="#" class=""><span class="icon" aria-hidden="true">●</span>My Account</a>
                    </nav>
        <form method="post" action="#" class="signout">
            <input type="hidden" name="csrf_token" value="sample">            <div><strong>Priya Raman</strong><small>Librarian</small></div>
            <button class="btn btn-block">Sign out</button>
        </form>
    </aside>
    <div class="content">
        <header class="topbar">
            <button type="button" class="btn menu-btn" data-toggle-sidebar aria-label="Open menu">☰</button>
            <h1>Return Receipt</h1>
            <button type="button" class="btn" data-toggle-theme aria-label="Toggle dark mode">◐</button>
        </header>
        <main id="main">
    <div class="receipt card">
    <div class="receipt-head">
        <div><h2>City Central Library</h2><p class="muted">Return Receipt</p></div>
        <div class="right"><strong>RET-000005</strong><br><small>Printed 05 Dec 2026, 13:46</small></div>
    </div>
    <dl class="facts">
        <dt>Member</dt><dd>Alice Johnson (MEM-0001)</dd>
        <dt>Book</dt><dd>A Brief History of Time — Stephen Hawking</dd>
        <dt>ISBN</dt><dd>9780553380163</dd>
        <dt>Issued on</dt><dd>15 Nov 2026</dd>
        <dt>Due date</dt><dd><strong>29 Nov 2026</strong></dd>
                    <dt>Returned on</dt><dd>05 Dec 2026</dd>
            <dt>Overdue days</dt><dd>6</dd>
            <dt>Condition</dt><dd>Good</dd>
                        <dt>Received by</dt><dd>Priya Raman</dd>
            </dl>
            <table class="totals">
            <tr><td>Fine (6 days × $0.50)</td><td>$3.00</td></tr>
                                    <tr><td>Total paid to date</td><td>$1.00</td></tr>
            <tr class="grand"><td>Balance due</td><td>$2.00</td></tr>
            <tr><td>Payment status</td><td><span class="badge badge-warning">Partial</span></td></tr>
        </table>
        <div class="actions no-print">
        <button type="button" class="btn btn-primary" data-print>Print receipt</button>
                    <a class="btn" href="#">Member record</a>
            <a class="btn" href="#">Next transaction</a>
            </div>
</div>
        </main>
    </div>
</div>
</body>
</html>
~~~~

### `smart-library/docs/screenshots-description.md`

~~~~markdown
# Page layouts and expected output

Signed-in pages share one layout: a dark green **sidebar** on the left (library name, role-specific links, user name and *Sign out*), a **top bar** with the page title and dark-mode button, and the content area. Below 900 px the sidebar slides in from a menu button. Messages appear as **toasts** at the bottom right.

Static captures of four pages are in `docs/samples/` and open directly in a browser (links and forms are inactive). Their dates reflect the day they were captured.

## Sign in (`login.php`)
Centered card with username and password. Empty fields are highlighted; wrong credentials show a red message.

## Dashboard (`admin/index.php`) — sample: `samples/dashboard.html`
- Four stat cards: *Total books* (copies and titles), *Books issued*, *Overdue items* (red when above zero), *Fines collected* (with this month and outstanding)
- Bar chart of loans over 14 days, and the five most borrowed titles
- Overdue list with *Return* buttons, and the ten latest activities

## Catalog, staff (`admin/books.php`) — sample: `samples/catalog-search-results.html`
Filter bar (keyword, category, author, availability, sort, archived) above a table of cover, title and author, ISBN, category, shelf, available/total badge and *Issue / Edit / Delete* buttons. Results refresh while typing. The sample searches "orwell" and shows two books.

## Add / edit book (`admin/book_form.php`)
Two-column form with cover file chooser and preview. Errors are listed at the top and beside fields.

## Authors & Categories (`admin/taxonomy.php`)
Two cards with an add box and a renameable list; *Delete* appears only for unused entries.

## Issue Book (`admin/issue.php`)
Left: member and book type-ahead fields with eligibility notes, issue date and computed due date. Right: checks and rules.

## Issue receipt (`receipt.php?type=issue&id=…`) — sample: `samples/issue-receipt.html`
Library name, number `ISS-000000`, member, book, ISBN, issue date, due date, issuing staff, daily fine reminder and *Print receipt*.

## Loans & Returns (`admin/returns.php`)
Searchable table of open loans with *On loan*, *Due today* or *Overdue Nd* badges, and *Return* and *Renew* buttons.

## Process return (`admin/return_book.php?id=…`)
Left: loan details with overdue days and fine, which update when the return date changes. Right: date, condition, notes, payment amount and method.

## Return-with-fine receipt (`receipt.php?type=return&id=…`) — sample: `samples/return-with-fine-receipt.html`
Number `RET-000000`, loan details, return date, overdue days, then fine breakdown, amount paid, balance and status. The sample is 6 days × $0.50 = $3.00, $1.00 paid, $2.00 due, **Partial**.

## Payment receipt (`receipt.php?type=payment&id=…`)
Number `PAY-000000`, payment date and method, the fine, this payment and the balance.

## Reservations (`admin/reservations.php`)
Pending holds grouped by book with queue number, *Ready for pickup* or *Waiting*, and *Issue* / *Cancel*.

## Members (`admin/members.php`, `member_form.php`, `member_view.php`)
Searchable list with loans, unpaid fines and status. The record page shows details, reasons the member is blocked, fine history, payments and loan history.

## Fines (`admin/fines.php`)
Total outstanding, filter bar, and a table with an inline payment form per fine (*Waive* for admins).

## Reports (`admin/reports.php`)
Tabs for *Issued books* and *Overdue*, date filters, *Export CSV* and *Print*. Printing hides navigation and controls.

## Staff Accounts and Settings (`admin/users.php`, `admin/settings.php`)
Admin only. Account table with reset and disable controls plus a create form; settings form with validation.

## My Library (`member/index.php`)
Cards for loans, holds and fines due; tables of current loans (*Renew*) and holds (*Cancel*).

## Member catalog (`member/catalog.php`)
Grid of book cards with cover, author, category, shelf, description, availability and *Place hold*.

## History & Fines (`member/history.php`) and My Account (`account.php`)
Outstanding balance with fine, payment and loan tables; password and contact forms.
~~~~
