<?php
require __DIR__ . '/../includes/bootstrap.php';
require_staff();

$books = db_one('SELECT COUNT(*) AS titles, COALESCE(SUM(total_copies),0) AS copies FROM books WHERE is_archived = 0');
$issued = (int) db_value("SELECT COUNT(*) FROM issues WHERE status = 'issued'");
$overdueCount = (int) db_value("SELECT COUNT(*) FROM issues WHERE status = 'issued' AND due_date < ?", [today()]);
$collected = (float) db_value('SELECT COALESCE(SUM(amount),0) FROM fine_payments');
$collectedMonth = (float) db_value('SELECT COALESCE(SUM(amount),0) FROM fine_payments WHERE paid_at >= ?', [date('Y-m-01 00:00:00')]);
$outstanding = (float) db_value('SELECT COALESCE(SUM(' . OUTSTANDING_SQL . '),0) FROM fines f');
$activeMembers = (int) db_value("SELECT COUNT(*) FROM members WHERE status = 'active'");

$overdue = db_all(
    "SELECT i.id, i.due_date, i.status, b.title, u.full_name, m.id AS member_id
       FROM issues i JOIN books b ON b.id = i.book_id JOIN members m ON m.id = i.member_id JOIN users u ON u.id = m.user_id
      WHERE i.status = 'issued' AND i.due_date < ? ORDER BY i.due_date LIMIT 6", [today()]);
$activity = db_all(
    'SELECT l.action, l.description, l.created_at, u.full_name FROM activity_log l
  LEFT JOIN users u ON u.id = l.user_id ORDER BY l.created_at DESC, l.id DESC LIMIT 10');
$popular = db_all(
    'SELECT b.title, COUNT(*) AS loans FROM issues i JOIN books b ON b.id = i.book_id
      GROUP BY b.id, b.title ORDER BY loans DESC, b.title LIMIT 5');

// Loans per day for the last 14 days, including days with none.
$from = date('Y-m-d', strtotime('-13 days'));
$perDay = [];
foreach (db_all('SELECT issue_date, COUNT(*) AS n FROM issues WHERE issue_date >= ? GROUP BY issue_date', [$from]) as $row) {
    $perDay[$row['issue_date']] = (int) $row['n'];
}
$peak = max(1, $perDay ? max($perDay) : 1);

render_header('Dashboard', 'admin/index.php');
?>
<div class="stats">
    <a class="stat card" href="<?= e(url('admin/books.php')) ?>">
        <span>Total books</span><strong><?= (int) $books['copies'] ?></strong><small><?= (int) $books['titles'] ?> titles</small></a>
    <a class="stat card" href="<?= e(url('admin/returns.php')) ?>">
        <span>Books issued</span><strong><?= $issued ?></strong><small><?= $activeMembers ?> active members</small></a>
    <a class="stat card <?= $overdueCount ? 'stat-danger' : '' ?>" href="<?= e(url('admin/reports.php', ['type' => 'overdue'])) ?>">
        <span>Overdue items</span><strong><?= $overdueCount ?></strong><small>need follow-up</small></a>
    <a class="stat card" href="<?= e(url('admin/fines.php')) ?>">
        <span>Fines collected</span><strong><?= e(money($collected)) ?></strong>
        <small><?= e(money($collectedMonth)) ?> this month · <?= e(money($outstanding)) ?> outstanding</small></a>
</div>

<div class="grid grid-2">
    <section class="card">
        <h2>Loans, last 14 days</h2>
        <div class="chart">
            <?php for ($i = 13; $i >= 0; $i--):
                $day = date('Y-m-d', strtotime("-{$i} days"));
                $n = $perDay[$day] ?? 0; ?>
                <div class="bar-col" title="<?= e(fmt_date($day) . ': ' . $n) ?>">
                    <span class="bar-value"><?= $n ?: '' ?></span>
                    <span class="bar" style="height: <?= (int) round($n / $peak * 100) ?>px"></span>
                    <span class="bar-label"><?= e(date('d', strtotime($day))) ?></span>
                </div>
            <?php endfor; ?>
        </div>
    </section>
    <section class="card">
        <h2>Most borrowed</h2>
        <ol class="rank">
            <?php foreach ($popular as $p): ?>
                <li><span><?= e($p['title']) ?></span><strong><?= (int) $p['loans'] ?></strong></li>
            <?php endforeach; ?>
        </ol>
        <?php if (!$popular): ?><p class="empty">No loans yet.</p><?php endif; ?>
    </section>
</div>

<div class="grid grid-2">
    <section class="card">
        <h2>Overdue now</h2>
        <?php if (!$overdue): ?>
            <p class="empty">Nothing is overdue.</p>
        <?php else: ?>
            <div class="table-wrap"><table>
                <thead><tr><th>Book</th><th>Member</th><th>Due</th><th></th></tr></thead>
                <tbody>
                <?php foreach ($overdue as $o): ?>
                    <tr>
                        <td><?= e($o['title']) ?><br><?= loan_badge($o) ?></td>
                        <td><a href="<?= e(url('admin/member_view.php', ['id' => $o['member_id']])) ?>"><?= e($o['full_name']) ?></a></td>
                        <td><?= e(fmt_date($o['due_date'])) ?></td>
                        <td><a class="btn btn-sm" href="<?= e(url('admin/return_book.php', ['id' => $o['id']])) ?>">Return</a></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table></div>
        <?php endif; ?>
    </section>
    <section class="card">
        <h2>Recent activity</h2>
        <ul class="timeline">
            <?php foreach ($activity as $a): ?>
                <li><span><?= e($a['description']) ?></span>
                    <small><?= e(fmt_datetime($a['created_at'])) ?> · <?= e($a['full_name'] ?? 'System') ?></small></li>
            <?php endforeach; ?>
        </ul>
        <?php if (!$activity): ?><p class="empty">No activity yet.</p><?php endif; ?>
    </section>
</div>
<?php render_footer(); ?>
