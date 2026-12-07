<?php
/** Confirm a return: preview the fine, record condition and optional payment. */
require __DIR__ . '/../includes/bootstrap.php';
$user = require_staff();
$id = get_int('id');

if (is_post()) {
    $payRaw = post_str('pay_amount');
    try {
        if ($payRaw !== '' && !preg_match('/^\d{1,7}(\.\d{1,2})?$/', $payRaw)) {
            throw new LibraryException('Enter the payment as a number with up to 2 decimals.');
        }
        $result = return_book($id, post_str('return_date'), post_str('book_condition'), post_str('notes'),
            (float) $payRaw, post_str('method', 'cash'), (int) $user['id']);
        flash($result['fine'] > 0 ? 'warning' : 'success', $result['fine'] > 0
            ? 'Returned ' . $result['overdue_days'] . ' day(s) late. Fine: ' . money($result['fine']) . '.'
            : 'Book returned on time.');
        redirect('receipt.php', ['type' => 'return', 'id' => $id]);
    } catch (LibraryException $ex) {
        flash('danger', $ex->getMessage());
        redirect('admin/return_book.php', ['id' => $id]);
    }
}

$loan = db_one(
    "SELECT i.*, b.title, u.full_name, m.member_code FROM issues i
       JOIN books b ON b.id = i.book_id JOIN members m ON m.id = i.member_id JOIN users u ON u.id = m.user_id
      WHERE i.id = ? AND i.status = 'issued'", [$id]);
if ($loan === null) {
    flash('danger', 'That loan does not exist or has already been returned.');
    redirect('admin/returns.php');
}
$rate = (float) setting('fine_per_day', '0');
$cap = (float) setting('fine_cap', '0');
$days = days_overdue($loan['due_date'], today());
$fine = calculate_fine($days, $rate, $cap);

render_header('Return Book', 'admin/returns.php');
?>
<div class="grid grid-2">
    <section class="card">
        <h2><?= e($loan['title']) ?></h2>
        <dl class="facts">
            <dt>Member</dt><dd><?= e($loan['full_name']) ?> (<?= e($loan['member_code']) ?>)</dd>
            <dt>Issued</dt><dd><?= e(fmt_date($loan['issue_date'])) ?></dd>
            <dt>Due</dt><dd><?= e(fmt_date($loan['due_date'])) ?> <?= loan_badge($loan) ?></dd>
        </dl>
        <div class="fine-preview" data-fine-preview data-due="<?= e($loan['due_date']) ?>" data-rate="<?= e($rate) ?>"
             data-cap="<?= e($cap) ?>" data-currency="<?= e(setting('currency_symbol', '$')) ?>">
            <span>Overdue days <strong data-days><?= $days ?></strong></span>
            <span>Fine <strong data-fine><?= e(money($fine)) ?></strong></span>
        </div>
        <p class="muted">Rate <?= e(money($rate)) ?> per day<?= $cap > 0 ? ', capped at ' . e(money($cap)) : ', no cap' ?>.</p>
    </section>
    <form class="card" method="post" data-validate data-confirm="Confirm this return?" novalidate>
        <?= csrf_field() ?>
        <label>Return date
            <input type="date" name="return_date" value="<?= e(today()) ?>" min="<?= e($loan['issue_date']) ?>" max="<?= e(today()) ?>" required></label>
        <label>Book condition
            <select name="book_condition"><option value="good">Good</option><option value="worn">Worn</option><option value="damaged">Damaged</option></select></label>
        <label>Notes <input type="text" name="notes" maxlength="255"></label>
        <fieldset>
            <legend>Payment (leave blank to record the fine as unpaid)</legend>
            <label>Amount received <input type="number" name="pay_amount" min="0" step="0.01"></label>
            <label>Method <select name="method"><option value="cash">Cash</option><option value="card">Card</option><option value="online">Online</option></select></label>
        </fieldset>
        <button class="btn btn-primary">Complete return</button>
    </form>
</div>
<?php render_footer(); ?>
