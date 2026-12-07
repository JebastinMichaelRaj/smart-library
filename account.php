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
