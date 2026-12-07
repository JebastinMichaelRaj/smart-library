<?php
/** Member home: current loans, holds and balance. */
require __DIR__ . '/../includes/bootstrap.php';
$user = require_role('member');
$memberId = (int) $user['member_id'];

if (is_post()) {
    try {
        if (post_str('action') === 'renew') {
            $due = renew_issue(post_int('id'), $memberId);
            flash('success', 'Renewed. New due date: ' . fmt_date($due) . '.');
        } else {
            cancel_reservation(post_int('id'), $memberId);
            flash('success', 'Hold cancelled.');
        }
    } catch (LibraryException $ex) {
        flash('danger', $ex->getMessage());
    }
    redirect('member/index.php');
}

$loans = db_all("SELECT i.*, b.title, a.name AS author FROM issues i JOIN books b ON b.id = i.book_id
                   JOIN authors a ON a.id = b.author_id WHERE i.member_id = ? AND i.status = 'issued' ORDER BY i.due_date", [$memberId]);
$holds = db_all("SELECT r.*, b.title, b.available_copies,
                    (SELECT COUNT(*) FROM reservations q WHERE q.book_id = r.book_id AND q.status = 'pending' AND q.id <= r.id) AS position
                   FROM reservations r JOIN books b ON b.id = r.book_id WHERE r.member_id = ? AND r.status = 'pending' ORDER BY r.id", [$memberId]);
$owed = member_outstanding($memberId);
$status = db_value('SELECT status FROM members WHERE id = ?', [$memberId]);

render_header('My Library', 'member/index.php');
?>
<?php if ($status !== 'active'): ?><div class="alert alert-danger">Your membership is deactivated. Please contact the library.</div><?php endif; ?>
<?php if ($owed > 0): ?><div class="alert alert-warning">You have unpaid fines of <?= e(money($owed)) ?>. Borrowing is paused until they are paid at the desk.</div><?php endif; ?>
<div class="stats">
    <div class="stat card"><span>On loan</span><strong><?= count($loans) ?></strong><small>limit <?= e(setting('max_books_per_member')) ?></small></div>
    <div class="stat card"><span>Holds</span><strong><?= count($holds) ?></strong><small>in the queue</small></div>
    <div class="stat card <?= $owed > 0 ? 'stat-danger' : '' ?>"><span>Fines due</span><strong><?= e(money($owed)) ?></strong><small>pay at the desk</small></div>
</div>
<section class="card">
    <h2>Current loans</h2>
    <?php if (!$loans): ?><p class="empty">You have no books on loan. <a href="<?= e(url('member/catalog.php')) ?>">Browse the catalog</a>.</p><?php else: ?>
    <div class="table-wrap"><table>
        <thead><tr><th>Book</th><th>Issued</th><th>Due</th><th>Status</th><th></th></tr></thead>
        <tbody>
        <?php foreach ($loans as $l): ?>
            <tr>
                <td><?= e($l['title']) ?><br><small><?= e($l['author']) ?></small></td>
                <td><?= e(fmt_date($l['issue_date'])) ?></td>
                <td><?= e(fmt_date($l['due_date'])) ?></td>
                <td><?= loan_badge($l) ?></td>
                <td>
                    <form method="post">
                        <?= csrf_field() ?>
                        <input type="hidden" name="id" value="<?= (int) $l['id'] ?>">
                        <button class="btn btn-sm" name="action" value="renew">Renew</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table></div>
    <?php endif; ?>
</section>
<section class="card">
    <h2>My holds</h2>
    <?php if (!$holds): ?><p class="empty">No holds.</p><?php else: ?>
    <div class="table-wrap"><table>
        <thead><tr><th>Book</th><th>Queue position</th><th>Status</th><th></th></tr></thead>
        <tbody>
        <?php foreach ($holds as $h): ?>
            <tr>
                <td><?= e($h['title']) ?></td>
                <td>#<?= (int) $h['position'] ?></td>
                <td><?= $h['available_copies'] >= $h['position'] ? badge('Ready for pickup', 'success') : badge('Waiting', 'warning') ?></td>
                <td>
                    <form method="post" data-confirm="Cancel this hold?">
                        <?= csrf_field() ?>
                        <input type="hidden" name="id" value="<?= (int) $h['id'] ?>">
                        <button class="btn btn-sm btn-danger" name="action" value="cancel">Cancel</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table></div>
    <?php endif; ?>
</section>
<?php render_footer(); ?>
