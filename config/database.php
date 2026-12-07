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
