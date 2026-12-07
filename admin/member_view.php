<?php
require __DIR__ . '/../includes/bootstrap.php';
require __DIR__ . '/../includes/history.php';
require_staff();

$id = get_int('id');
$member = db_one('SELECT m.*, u.full_name, u.email, u.username FROM members m JOIN users u ON u.id = m.user_id WHERE m.id = ?', [$id]);
if ($member === null) {
    flash('danger', 'Member not found.');
    redirect('admin/members.php');
}
$reasons = member_block_reasons($member);

render_header($member['full_name'], 'admin/members.php');
?>
<section class="card">
    <dl class="facts">
        <dt>Member code</dt><dd><?= e($member['member_code']) ?></dd>
        <dt>Username</dt><dd><?= e($member['username']) ?></dd>
        <dt>Email</dt><dd><?= e($member['email']) ?></dd>
        <dt>Phone</dt><dd><?= e($member['phone']) ?></dd>
        <dt>Address</dt><dd><?= e($member['address']) ?></dd>
        <dt>Joined</dt><dd><?= e(fmt_date($member['joined_date'])) ?></dd>
        <dt>Status</dt><dd><?= $member['status'] === 'active' ? badge('Active', 'success') : badge('Deactivated', 'neutral') ?></dd>
        <dt>Open loans</dt><dd><?= member_active_loans($id) ?></dd>
        <dt>Unpaid fines</dt><dd><?= e(money(member_outstanding($id))) ?></dd>
    </dl>
    <?php foreach ($reasons as $reason): ?><div class="alert alert-warning">Cannot borrow: <?= e($reason) ?></div><?php endforeach; ?>
    <div class="actions">
        <?php if (!$reasons): ?><a class="btn btn-primary" href="<?= e(url('admin/issue.php', ['member_id' => $id])) ?>">Issue a book</a><?php endif; ?>
        <a class="btn" href="<?= e(url('admin/member_form.php', ['id' => $id])) ?>">Edit</a>
        <a class="btn" href="<?= e(url('admin/fines.php', ['q' => $member['member_code']])) ?>">Take payment</a>
    </div>
</section>
<?php render_history($id); ?>
<?php render_footer(); ?>
