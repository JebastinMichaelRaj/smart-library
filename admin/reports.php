<?php
/** Issued-books and overdue reports: on screen, printable and CSV. */
require __DIR__ . '/../includes/bootstrap.php';
require_staff();

$type = get_str('type') === 'overdue' ? 'overdue' : 'issued';
$from = valid_date(get_str('from'));
$to = valid_date(get_str('to'));

$where = ["i.status = 'issued'"];
$params = [];
if ($type === 'overdue') {
    $where[] = 'i.due_date < ?';
    $params[] = today();
}
if ($from) {
    $where[] = 'i.issue_date >= ?';
    $params[] = $from;
}
if ($to) {
    $where[] = 'i.issue_date <= ?';
    $params[] = $to;
}
$rows = db_all(
    'SELECT i.*, b.title, b.isbn, u.full_name, u.email, m.member_code, m.phone FROM issues i
       JOIN books b ON b.id = i.book_id JOIN members m ON m.id = i.member_id JOIN users u ON u.id = m.user_id
      WHERE ' . implode(' AND ', $where) . ' ORDER BY i.due_date, i.id', $params);

$rate = (float) setting('fine_per_day', '0');
$cap = (float) setting('fine_cap', '0');
$totalFine = 0.0;
foreach ($rows as &$row) {
    $row['days'] = days_overdue($row['due_date'], today());
    $row['estimate'] = calculate_fine($row['days'], $rate, $cap);
    $totalFine += $row['estimate'];
}
unset($row);

if (get_str('format') === 'csv') {
    $header = ['Loan No', 'ISBN', 'Title', 'Member Code', 'Member', 'Email', 'Phone', 'Issued', 'Due'];
    if ($type === 'overdue') {
        array_push($header, 'Days Overdue', 'Estimated Fine');
    }
    $data = array_map(function ($r) use ($type) {
        $line = [doc_no('ISS', (int) $r['id']), $r['isbn'], $r['title'], $r['member_code'], $r['full_name'], $r['email'], $r['phone'], $r['issue_date'], $r['due_date']];
        if ($type === 'overdue') {
            array_push($line, $r['days'], number_format($r['estimate'], 2, '.', ''));
        }
        return $line;
    }, $rows);
    send_csv($type . '-report-' . today() . '.csv', $header, $data);
}

$title = $type === 'overdue' ? 'Overdue Report' : 'Issued Books Report';
render_header($title, 'admin/reports.php');
?>
<div class="tabs no-print">
    <a class="<?= $type === 'issued' ? 'active' : '' ?>" href="<?= e(url('admin/reports.php', ['type' => 'issued'])) ?>">Issued books</a>
    <a class="<?= $type === 'overdue' ? 'active' : '' ?>" href="<?= e(url('admin/reports.php', ['type' => 'overdue'])) ?>">Overdue</a>
</div>
<form class="filters card no-print" method="get">
    <input type="hidden" name="type" value="<?= e($type) ?>">
    <label>Issued from <input type="date" name="from" value="<?= e($from) ?>"></label>
    <label>to <input type="date" name="to" value="<?= e($to) ?>"></label>
    <button class="btn btn-primary">Apply</button>
    <a class="btn" href="<?= e(url('admin/reports.php', array_filter(['type' => $type, 'from' => $from, 'to' => $to, 'format' => 'csv']))) ?>">Export CSV</a>
    <button type="button" class="btn" data-print>Print</button>
</form>
<section class="card">
    <h2><?= e(setting('library_name')) ?> — <?= e($title) ?></h2>
    <p class="muted">As of <?= e(fmt_date(today())) ?> · <?= count($rows) ?> record(s)<?= $type === 'overdue' ? ' · estimated fines ' . e(money($totalFine)) : '' ?></p>
    <?php if (!$rows): ?><p class="empty">Nothing to report.</p><?php else: ?>
    <div class="table-wrap"><table>
        <thead><tr><th>Loan</th><th>Book</th><th>Member</th><th>Issued</th><th>Due</th>
            <?php if ($type === 'overdue'): ?><th>Days</th><th>Est. fine</th><?php else: ?><th>Status</th><?php endif; ?></tr></thead>
        <tbody>
        <?php foreach ($rows as $r): ?>
            <tr>
                <td><?= e(doc_no('ISS', (int) $r['id'])) ?></td>
                <td><?= e($r['title']) ?><br><small><?= e($r['isbn']) ?></small></td>
                <td><?= e($r['full_name']) ?><br><small><?= e($r['member_code'] . ' · ' . $r['phone']) ?></small></td>
                <td><?= e(fmt_date($r['issue_date'])) ?></td>
                <td><?= e(fmt_date($r['due_date'])) ?></td>
                <?php if ($type === 'overdue'): ?><td><?= (int) $r['days'] ?></td><td><?= e(money($r['estimate'])) ?></td>
                <?php else: ?><td><?= loan_badge($r) ?></td><?php endif; ?>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table></div>
    <?php endif; ?>
</section>
<?php render_footer(); ?>
