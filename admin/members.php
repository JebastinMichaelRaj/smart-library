<?php
/** Member list, search, activate / deactivate. */
require __DIR__ . '/../includes/bootstrap.php';
require_staff();

if (is_post()) {
    $id = post_int('id');
    $status = post_str('status') === 'active' ? 'active' : 'inactive';
    $member = db_one('SELECT m.id, u.full_name FROM members m JOIN users u ON u.id = m.user_id WHERE m.id = ?', [$id]);
    if ($member) {
        db_query('UPDATE members SET status = ? WHERE id = ?', [$status, $id]);
        if ($status === 'inactive') {
            db_query("UPDATE reservations SET status = 'cancelled' WHERE member_id = ? AND status = 'pending'", [$id]);
        }
        log_activity('member', ($status === 'active' ? 'Reactivated ' : 'Deactivated ') . $member['full_name']);
        flash('success', $member['full_name'] . ($status === 'active' ? ' reactivated.' : ' deactivated.'));
    }
    redirect('admin/members.php');
}

$q = mb_substr(get_str('q'), 0, 100);
$status = get_str('status');
$where = ['1 = 1'];
$params = [];
if ($q !== '') {
    $where[] = '(u.full_name LIKE ? OR u.email LIKE ? OR m.member_code LIKE ? OR m.phone LIKE ?)';
    $params = array_fill(0, 4, like_term($q));
}
if (in_array($status, ['active', 'inactive'], true)) {
    $where[] = 'm.status = ?';
    $params[] = $status;
}
$from = ' FROM members m JOIN users u ON u.id = m.user_id WHERE ' . implode(' AND ', $where);
$p = paginate((int) db_value('SELECT COUNT(*)' . $from, $params), 10, get_int('page', 1));
$members = db_all(
    "SELECT m.*, u.full_name, u.email,
            (SELECT COUNT(*) FROM issues i WHERE i.member_id = m.id AND i.status = 'issued') AS loans,
            (SELECT COALESCE(SUM(" . OUTSTANDING_SQL . "),0) FROM fines f JOIN issues i2 ON i2.id = f.issue_id WHERE i2.member_id = m.id) AS owed
     $from ORDER BY u.full_name LIMIT ? OFFSET ?",
    array_merge($params, [$p['per_page'], $p['offset']]));

function render_results(array $members, array $p): void
{ ?>
    <?php if (!$members): ?>
        <div class="card empty">No members found.</div>
    <?php else: ?>
        <div class="card table-wrap"><table>
            <thead><tr><th>Code</th><th>Name</th><th>Phone</th><th>Loans</th><th>Unpaid fines</th><th>Status</th><th>Actions</th></tr></thead>
            <tbody>
            <?php foreach ($members as $m): ?>
                <tr>
                    <td><?= e($m['member_code']) ?></td>
                    <td><a href="<?= e(url('admin/member_view.php', ['id' => $m['id']])) ?>"><?= e($m['full_name']) ?></a><br><small><?= e($m['email']) ?></small></td>
                    <td><?= e($m['phone']) ?></td>
                    <td><?= (int) $m['loans'] ?></td>
                    <td><?= $m['owed'] > 0 ? badge(money($m['owed']), 'danger') : '—' ?></td>
                    <td><?= $m['status'] === 'active' ? badge('Active', 'success') : badge('Deactivated', 'neutral') ?></td>
                    <td class="row-actions">
                        <a class="btn btn-sm" href="<?= e(url('admin/member_form.php', ['id' => $m['id']])) ?>">Edit</a>
                        <form method="post" <?= $m['status'] === 'active' ? 'data-confirm="Deactivate this member? Their holds will be cancelled."' : '' ?>>
                            <?= csrf_field() ?>
                            <input type="hidden" name="id" value="<?= (int) $m['id'] ?>">
                            <?php if ($m['status'] === 'active'): ?>
                                <button class="btn btn-sm btn-danger" name="status" value="inactive">Deactivate</button>
                            <?php else: ?>
                                <button class="btn btn-sm" name="status" value="active">Reactivate</button>
                            <?php endif; ?>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table></div>
        <?= pagination_links($p, 'admin/members.php') ?>
    <?php endif;
}

if (is_partial()) {
    render_results($members, $p);
    exit;
}
render_header('Members', 'admin/members.php');
?>
<div class="toolbar"><a class="btn btn-primary" href="<?= e(url('admin/member_form.php')) ?>">+ Register member</a></div>
<form class="filters card" method="get" data-live-search="#results">
    <input type="search" name="q" value="<?= e($q) ?>" placeholder="Search name, email, code or phone" data-search-input aria-label="Search members">
    <select name="status" aria-label="Status">
        <option value="">All statuses</option>
        <option value="active" <?= $status === 'active' ? 'selected' : '' ?>>Active</option>
        <option value="inactive" <?= $status === 'inactive' ? 'selected' : '' ?>>Deactivated</option>
    </select>
    <button class="btn btn-primary">Search</button>
</form>
<div id="results"><?php render_results($members, $p); ?></div>
<?php render_footer(); ?>
