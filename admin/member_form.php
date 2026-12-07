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
