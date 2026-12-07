<?php
/** Printable receipts: ?type=issue|return (id = issue id) or ?type=payment (id = payment id). */
require __DIR__ . '/includes/bootstrap.php';
$user = require_login();
$type = get_str('type', 'issue');
$id = get_int('id');

if (!in_array($type, ['issue', 'return', 'payment'], true)) {
    render_error_page('Not found', 'Unknown receipt type.');
}
$payment = null;
if ($type === 'payment') {
    $payment = db_one(
        'SELECT p.*, f.issue_id, s.full_name AS staff FROM fine_payments p
           JOIN fines f ON f.id = p.fine_id JOIN users s ON s.id = p.received_by WHERE p.id = ?', [$id]);
    $issueId = (int) ($payment['issue_id'] ?? 0);
} else {
    $issueId = $id;
}

$r = db_one(
    'SELECT i.*, b.title, b.isbn, a.name AS author, m.id AS member_id, m.member_code, u.full_name AS member_name,
            s.full_name AS issued_by_name, r.return_date, r.overdue_days, r.book_condition, r.notes,
            r.id AS return_id, rs.full_name AS received_by_name,
            f.id AS fine_id, f.rate_per_day, f.amount, f.amount_paid, f.status AS fine_status, f.overdue_days AS fine_days
       FROM issues i
       JOIN books b ON b.id = i.book_id
       JOIN authors a ON a.id = b.author_id
       JOIN members m ON m.id = i.member_id
       JOIN users u ON u.id = m.user_id
       JOIN users s ON s.id = i.issued_by
  LEFT JOIN `returns` r ON r.issue_id = i.id
  LEFT JOIN users rs ON rs.id = r.received_by
  LEFT JOIN fines f ON f.issue_id = i.id
      WHERE i.id = ?', [$issueId]);

// Members may only see their own receipts.
if ($r === null || (!is_staff() && (int) $r['member_id'] !== (int) $user['member_id'])
    || ($type === 'return' && $r['return_id'] === null)) {
    http_response_code(404);
    render_error_page('Not found', 'That receipt does not exist.');
}

$titles = ['issue' => 'Issue Receipt', 'return' => 'Return Receipt', 'payment' => 'Payment Receipt'];
$number = ['issue' => doc_no('ISS', $issueId), 'return' => doc_no('RET', (int) $r['return_id']), 'payment' => doc_no('PAY', $id)][$type];

render_header($titles[$type]);
?>
<div class="receipt card">
    <div class="receipt-head">
        <div><h2><?= e(setting('library_name')) ?></h2><p class="muted"><?= e($titles[$type]) ?></p></div>
        <div class="right"><strong><?= e($number) ?></strong><br><small>Printed <?= e(fmt_datetime(date('Y-m-d H:i:s'))) ?></small></div>
    </div>
    <dl class="facts">
        <dt>Member</dt><dd><?= e($r['member_name']) ?> (<?= e($r['member_code']) ?>)</dd>
        <dt>Book</dt><dd><?= e($r['title']) ?> — <?= e($r['author']) ?></dd>
        <dt>ISBN</dt><dd><?= e($r['isbn']) ?></dd>
        <dt>Issued on</dt><dd><?= e(fmt_date($r['issue_date'])) ?></dd>
        <dt>Due date</dt><dd><strong><?= e(fmt_date($r['due_date'])) ?></strong></dd>
        <?php if ($type === 'issue'): ?>
            <dt>Issued by</dt><dd><?= e($r['issued_by_name']) ?></dd>
        <?php elseif ($type === 'return'): ?>
            <dt>Returned on</dt><dd><?= e(fmt_date($r['return_date'])) ?></dd>
            <dt>Overdue days</dt><dd><?= (int) $r['overdue_days'] ?></dd>
            <dt>Condition</dt><dd><?= e(ucfirst($r['book_condition'])) ?></dd>
            <?php if ($r['notes'] !== ''): ?><dt>Notes</dt><dd><?= e($r['notes']) ?></dd><?php endif; ?>
            <dt>Received by</dt><dd><?= e($r['received_by_name']) ?></dd>
        <?php else: ?>
            <dt>Paid on</dt><dd><?= e(fmt_datetime($payment['paid_at'])) ?></dd>
            <dt>Method</dt><dd><?= e(ucfirst($payment['method'])) ?></dd>
            <dt>Received by</dt><dd><?= e($payment['staff']) ?></dd>
        <?php endif; ?>
    </dl>
    <?php if ($type !== 'issue' && $r['fine_id'] !== null):
        $balance = $r['fine_status'] === 'waived' ? 0 : $r['amount'] - $r['amount_paid']; ?>
        <table class="totals">
            <tr><td>Fine (<?= (int) $r['fine_days'] ?> days × <?= e(money($r['rate_per_day'])) ?>)</td><td><?= e(money($r['amount'])) ?></td></tr>
            <?php if ((float) $r['amount'] < round($r['fine_days'] * $r['rate_per_day'], 2)): ?>
                <tr><td colspan="2"><small>Maximum fine cap applied.</small></td></tr>
            <?php endif; ?>
            <?php if ($type === 'payment'): ?><tr><td>This payment</td><td><?= e(money($payment['amount'])) ?></td></tr><?php endif; ?>
            <tr><td>Total paid to date</td><td><?= e(money($r['amount_paid'])) ?></td></tr>
            <tr class="grand"><td>Balance due</td><td><?= e(money($balance)) ?></td></tr>
            <tr><td>Payment status</td><td><?= fine_badge($r['fine_status']) ?></td></tr>
        </table>
    <?php elseif ($type === 'return'): ?>
        <p class="alert alert-success">Returned on time. No fine is due.</p>
    <?php else: ?>
        <p class="muted">Please return or renew the book by the due date. Overdue fine: <?= e(money(setting('fine_per_day'))) ?> per day.</p>
    <?php endif; ?>
    <div class="actions no-print">
        <button type="button" class="btn btn-primary" data-print>Print receipt</button>
        <?php if (is_staff()): ?>
            <a class="btn" href="<?= e(url('admin/member_view.php', ['id' => $r['member_id']])) ?>">Member record</a>
            <a class="btn" href="<?= e(url($type === 'issue' ? 'admin/issue.php' : 'admin/returns.php')) ?>">Next transaction</a>
        <?php else: ?>
            <a class="btn" href="<?= e(url('member/history.php')) ?>">Back to history</a>
        <?php endif; ?>
    </div>
</div>
<?php render_footer(); ?>
