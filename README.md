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
