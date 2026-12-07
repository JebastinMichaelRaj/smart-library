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
