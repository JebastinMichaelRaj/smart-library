<?php
require __DIR__ . '/includes/bootstrap.php';

if (is_post()) {   // CSRF token already verified by bootstrap
    logout_user();
    flash('success', 'You have signed out.');
}
redirect('login.php');
