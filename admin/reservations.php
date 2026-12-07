<?php
require __DIR__ . '/../includes/bootstrap.php';
require_staff();

if (is_post()) {
    try {
        cancel_reservation(post_int('id'));
        log_activity('reserve', 'Cancelled a hold');
        flash('success', 'Reservation cancelled.');
    } catch (LibraryException $ex) {
        flash('danger', $ex->getMessage());
    }
    redirect('admin/reservations.php');
}

$rows = db_all(
    "SELECT r.*, b.title, b.available_copies, u.full_name, m.member_code FROM reservations r
       JOIN books b ON b.id = r.book_id JOIN members m ON m.id = r.member_id JOIN users u ON u.id = m.user_id
      WHERE r.status = 'pending' ORDER BY b.title, r.id");

render_header('Reservations', 'admin/reservations.php');
?>
<?php if (!$rows): ?>
    <div class="card empty">There are no pending reservations.</div>
<?php else: ?>
    <div class="card table-wrap"><table>
        <thead><tr><th>Book</th><th>Queue</th><th>Member</th><th>Placed</th><th>Shelf status</th><th>Actions</th></tr></thead>
        <tbody>
        <?php $position = []; foreach ($rows as $r):
            $n = $position[$r['book_id']] = ($position[$r['book_id']] ?? 0) + 1; ?>
            <tr>
                <td><?= e($r['title']) ?></td>
                <td>#<?= $n ?></td>
                <td><?= e($r['full_name']) ?><br><small><?= e($r['member_code']) ?></small></td>
                <td><?= e(fmt_datetime($r['created_at'])) ?></td>
                <td><?= $r['available_copies'] >= $n ? badge('Ready for pickup', 'success') : badge('Waiting', 'warning') ?></td>
                <td class="row-actions">
                    <?php if ($r['available_copies'] >= $n): ?>
                        <a class="btn btn-sm btn-primary" href="<?= e(url('admin/issue.php', ['member_id' => $r['member_id'], 'book_id' => $r['book_id']])) ?>">Issue</a>
                    <?php endif; ?>
                    <form method="post" data-confirm="Cancel this reservation?">
                        <?= csrf_field() ?>
                        <input type="hidden" name="id" value="<?= (int) $r['id'] ?>">
                        <button class="btn btn-sm btn-danger">Cancel</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table></div>
<?php endif; ?>
<?php render_footer(); ?>
