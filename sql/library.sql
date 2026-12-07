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
