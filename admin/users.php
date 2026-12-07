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
