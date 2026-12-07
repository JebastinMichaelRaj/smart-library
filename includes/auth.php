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
