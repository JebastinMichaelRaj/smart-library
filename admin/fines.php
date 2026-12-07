<?php
/** Outstanding fines, payment recording and (admin only) waiving. */
require __DIR__ . '/../includes/bootstrap.php';
$user = require_staff();

if (is_post()) {
    try {
        if (post_str('action') === 'waive') {
            require_role('admin');
            waive_fine(post_int('fine_id'));
            flash('success', 'Fine waived.');
        } else {
            $amount = post_str('amount');
            if (!preg_match('/^\d{1,7}(\.\d{1,2})?$/', $amount)) {
                throw new LibraryException('Enter the payment as a number with up to 2 decimals.');
            }
            $paymentId = record_payment(post_int('fine_id'), (float) $amount, post_str('method'), (int) $user['id']);
            flash('success', 'Payment recorded.');
            redirect('receipt.php', ['type' => 'payment', 'id' => $paymentId]);
        }
    } catch (LibraryException $ex) {
        flash('danger', $ex->getMessage());
    }
    redirect('admin/fines.php');
}

$q = mb_substr(get_str('q'), 0, 100);
$status = get_str('status', 'outstanding');
$where = ['1 = 1'];
$params = [];
if ($status === 'outstanding') {
    $where[] = "f.status IN ('unpaid','partial')";
} elseif (in_array($status, ['paid', 'waived'], true)) {
    $where[] = 'f.status = ?';
    $params[] = $status;
}
if ($q !== '') {
    $where[] = '(u.full_name LIKE ? OR m.member_code LIKE ? OR b.title LIKE ?)';
    array_push($params, like_term($q), like_term($q), like_term($q));
}
$from = ' FROM fines f JOIN issues i ON i.id = f.issue_id JOIN books b ON b.id = i.book_id
          JOIN members m ON m.id = i.member_id JOIN users u ON u.id = m.user_id WHERE ' . implode(' AND ', $where);
$p = paginate((int) db_value('SELECT COUNT(*)' . $from, $params), 10, get_int('page', 1));
$fines = db_all('SELECT f.*, b.title, u.full_name, m.member_code, m.id AS member_id, ' . OUTSTANDING_SQL . " AS balance $from
                 ORDER BY f.created_at DESC, f.id DESC LIMIT ? OFFSET ?", array_merge($params, [$p['per_page'], $p['offset']]));
$totalOwed = (float) db_value('SELECT COALESCE(SUM(' . OUTSTANDING_SQL . '),0) FROM fines f');

function render_results(array $fines, array $p): void
{ ?>
    <?php if (!$fines): ?>
        <div class="card empty">No fines match.</div>
    <?php else: ?>
        <div class="card table-wrap"><table>
            <thead><tr><th>Fine</th><th>Member</th><th>Book</th><th>Days</th><th>Amount</th><th>Balance</th><th>Status</th><th>Record payment</th></tr></thead>
            <tbody>
            <?php foreach ($fines as $f): ?>
                <tr>
                    <td><?= e(doc_no('FIN', (int) $f['id'])) ?></td>
                    <td><a href="<?= e(url('admin/member_view.php', ['id' => $f['member_id']])) ?>"><?= e($f['full_name']) ?></a><br><small><?= e($f['member_code']) ?></small></td>
                    <td><?= e($f['title']) ?></td>
                    <td><?= (int) $f['overdue_days'] ?></td>
                    <td><?= e(money($f['amount'])) ?></td>
                    <td><strong><?= e(money($f['balance'])) ?></strong></td>
                    <td><?= fine_badge($f['status']) ?></td>
                    <td class="row-actions">
                        <?php if ($f['balance'] > 0): ?>
                            <form method="post" class="inline-form" data-validate novalidate>
                                <?= csrf_field() ?>
                                <input type="hidden" name="fine_id" value="<?= (int) $f['id'] ?>">
                                <input type="number" name="amount" value="<?= e(number_format((float) $f['balance'], 2, '.', '')) ?>" min="0.01"
                                       max="<?= e(number_format((float) $f['balance'], 2, '.', '')) ?>" step="0.01" required aria-label="Amount">
                                <select name="method" aria-label="Method"><option value="cash">Cash</option><option value="card">Card</option><option value="online">Online</option></select>
                                <button class="btn btn-sm btn-primary">Pay</button>
                            </form>
                            <?php if (is_admin()): ?>
                                <form method="post" data-confirm="Waive the remaining balance?">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="fine_id" value="<?= (int) $f['id'] ?>">
                                    <button class="btn btn-sm" name="action" value="waive">Waive</button>
                                </form>
                            <?php endif; ?>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table></div>
        <?= pagination_links($p, 'admin/fines.php') ?>
    <?php endif;
}

if (is_partial()) {
    render_results($fines, $p);
    exit;
}
render_header('Fines', 'admin/fines.php');
?>
<p>Total outstanding: <strong><?= e(money($totalOwed)) ?></strong></p>
<form class="filters card" method="get" data-live-search="#results">
    <input type="search" name="q" value="<?= e($q) ?>" placeholder="Search member or book" data-search-input aria-label="Search fines">
    <select name="status" aria-label="Status">
        <?php foreach (['outstanding' => 'Outstanding', 'paid' => 'Paid', 'waived' => 'Waived', 'all' => 'All'] as $k => $label): ?>
            <option value="<?= e($k) ?>" <?= $status === $k ? 'selected' : '' ?>><?= e($label) ?></option>
        <?php endforeach; ?>
    </select>
    <button class="btn btn-primary">Search</button>
</form>
<div id="results"><?php render_results($fines, $p); ?></div>
<?php render_footer(); ?>
