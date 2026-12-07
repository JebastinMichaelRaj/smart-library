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
