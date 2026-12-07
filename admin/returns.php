<?php
/** Open loans with search; entry point for returning and renewing. */
require __DIR__ . '/../includes/bootstrap.php';
require_staff();

if (is_post()) {
    try {
        $due = renew_issue(post_int('issue_id'));
        flash('success', 'Loan renewed. New due date: ' . fmt_date($due) . '.');
    } catch (LibraryException $ex) {
        flash('danger', $ex->getMessage());
    }
    redirect('admin/returns.php');
}

$q = mb_substr(get_str('q'), 0, 100);
$where = "i.status = 'issued'";
$params = [];
if ($q !== '') {
    $where .= ' AND (b.title LIKE ? OR b.isbn LIKE ? OR u.full_name LIKE ? OR m.member_code LIKE ?)';
    $params = array_fill(0, 4, like_term($q));
}
if (get_str('overdue') === '1') {
    $where .= ' AND i.due_date < ?';
    $params[] = today();
}
$from = " FROM issues i JOIN books b ON b.id = i.book_id JOIN members m ON m.id = i.member_id JOIN users u ON u.id = m.user_id WHERE $where";
$p = paginate((int) db_value('SELECT COUNT(*)' . $from, $params), 10, get_int('page', 1));
$loans = db_all("SELECT i.*, b.title, b.isbn, u.full_name, m.member_code $from ORDER BY i.due_date, i.id LIMIT ? OFFSET ?",
    array_merge($params, [$p['per_page'], $p['offset']]));

function render_results(array $loans, array $p): void
{ ?>
    <?php if (!$loans): ?>
        <div class="card empty">No open loans found.</div>
    <?php else: ?>
        <div class="card table-wrap"><table>
            <thead><tr><th>Loan</th><th>Book</th><th>Member</th><th>Issued</th><th>Due</th><th>Status</th><th>Actions</th></tr></thead>
            <tbody>
            <?php foreach ($loans as $l): ?>
                <tr>
                    <td><a href="<?= e(url('receipt.php', ['type' => 'issue', 'id' => $l['id']])) ?>"><?= e(doc_no('ISS', (int) $l['id'])) ?></a></td>
                    <td><?= e($l['title']) ?><br><small><?= e($l['isbn']) ?></small></td>
                    <td><?= e($l['full_name']) ?><br><small><?= e($l['member_code']) ?></small></td>
                    <td><?= e(fmt_date($l['issue_date'])) ?></td>
                    <td><?= e(fmt_date($l['due_date'])) ?></td>
                    <td><?= loan_badge($l) ?></td>
                    <td class="row-actions">
                        <a class="btn btn-sm btn-primary" href="<?= e(url('admin/return_book.php', ['id' => $l['id']])) ?>">Return</a>
                        <form method="post">
                            <?= csrf_field() ?>
                            <input type="hidden" name="issue_id" value="<?= (int) $l['id'] ?>">
                            <button class="btn btn-sm">Renew</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table></div>
        <?= pagination_links($p, 'admin/returns.php') ?>
    <?php endif;
}

if (is_partial()) {
    render_results($loans, $p);
    exit;
}
render_header('Loans & Returns', 'admin/returns.php');
?>
<form class="filters card" method="get" data-live-search="#results">
    <input type="search" name="q" value="<?= e($q) ?>" placeholder="Search book, ISBN, member name or code" data-search-input aria-label="Search loans">
    <label class="check"><input type="checkbox" name="overdue" value="1" <?= get_str('overdue') === '1' ? 'checked' : '' ?>> Overdue only</label>
    <button class="btn btn-primary">Search</button>
</form>
<div id="results"><?php render_results($loans, $p); ?></div>
<?php render_footer(); ?>
