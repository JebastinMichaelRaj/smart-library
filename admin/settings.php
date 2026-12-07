<?php
/** Admin only: loan period, fine rules and limits (stored in the settings table). */
require __DIR__ . '/../includes/bootstrap.php';
require_role('admin');

// key => [label, input type, min, max, help text]
$fields = [
    'library_name'         => ['Library name', 'text', null, 100, ''],
    'currency_symbol'      => ['Currency symbol', 'text', null, 5, ''],
    'loan_period_days'     => ['Loan period (days)', 'int', 1, 365, 'Applies to new issues and renewals.'],
    'fine_per_day'         => ['Fine per overdue day', 'money', 0, 1000, 'Applies to returns processed from now on.'],
    'fine_cap'             => ['Maximum fine per loan', 'money', 0, 100000, '0 means no cap.'],
    'max_books_per_member' => ['Books per member', 'int', 1, 50, ''],
    'max_renewals'         => ['Renewals per loan', 'int', 0, 10, '0 disables renewals.'],
];

if (is_post()) {
    $values = [];
    $errors = [];
    foreach ($fields as $key => [$label, $type, $min, $max]) {
        $v = post_str($key);
        if ($type === 'text') {
            if ($v === '' || mb_strlen($v) > $max) $errors[] = "$label is required (max $max characters).";
        } elseif ($type === 'int') {
            if (filter_var($v, FILTER_VALIDATE_INT, ['options' => ['min_range' => $min, 'max_range' => $max]]) === false) $errors[] = "$label must be a whole number from $min to $max.";
        } elseif (!preg_match('/^\d{1,6}(\.\d{1,2})?$/', $v) || (float) $v > $max) {
            $errors[] = "$label must be an amount from $min to $max.";
        }
        $values[$key] = $v;
    }
    if ($errors) {
        flash('danger', implode(' ', $errors));
    } else {
        db_transaction(function () use ($values) {
            foreach ($values as $key => $value) {
                db_query('REPLACE INTO settings (setting_key, setting_value) VALUES (?, ?)', [$key, $value]);
            }
            log_activity('settings', 'Updated library settings');
        });
        flash('success', 'Settings saved.');
    }
    redirect('admin/settings.php');
}

render_header('Settings', 'admin/settings.php');
?>
<form class="card form-grid" method="post" data-validate novalidate>
    <?= csrf_field() ?>
    <?php foreach ($fields as $key => [$label, $type, $min, $max, $help]): ?>
        <label><?= e($label) ?>
            <?php if ($type === 'text'): ?>
                <input type="text" name="<?= e($key) ?>" value="<?= e(setting($key)) ?>" required maxlength="<?= (int) $max ?>">
            <?php else: ?>
                <input type="number" name="<?= e($key) ?>" value="<?= e(setting($key)) ?>" required min="<?= $min ?>" max="<?= $max ?>" step="<?= $type === 'money' ? '0.01' : '1' ?>">
            <?php endif; ?>
            <?php if ($help): ?><small><?= e($help) ?></small><?php endif; ?>
        </label>
    <?php endforeach; ?>
    <div class="span-2"><button class="btn btn-primary">Save settings</button></div>
</form>
<?php render_footer(); ?>
