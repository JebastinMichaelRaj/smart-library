<?php
require __DIR__ . '/../includes/bootstrap.php';
$user = require_staff();

$memberId = get_int('member_id');
$bookId = get_int('book_id');

if (is_post()) {
    $memberId = post_int('member_id');
    $bookId = post_int('book_id');
    try {
        $issueId = issue_book($memberId, $bookId, (int) $user['id']);
        flash('success', 'Book issued successfully.');
        redirect('receipt.php', ['type' => 'issue', 'id' => $issueId]);
    } catch (LibraryException $ex) {
        flash('danger', $ex->getMessage());
        redirect('admin/issue.php', ['member_id' => $memberId, 'book_id' => $bookId]);
    }
}

$member = $memberId ? db_one('SELECT m.*, u.full_name FROM members m JOIN users u ON u.id = m.user_id WHERE m.id = ?', [$memberId]) : null;
$book = $bookId ? db_one('SELECT b.*, a.name AS author FROM books b JOIN authors a ON a.id = b.author_id WHERE b.id = ? AND b.is_archived = 0', [$bookId]) : null;
$reasons = $member ? member_block_reasons($member) : [];
$hasOverdue = $member && db_value("SELECT 1 FROM issues WHERE member_id = ? AND status = 'issued' AND due_date < ? LIMIT 1", [$memberId, today()]);
$period = max(1, (int) setting('loan_period_days', '14'));
$due = date('Y-m-d', strtotime("+{$period} days"));

/** A search box that fills a hidden id field (see initPickers in app.js). */
function picker(string $type, string $field, string $label, ?int $id, string $text): void
{ ?>
    <div class="picker" data-picker="<?= e(url('admin/lookup.php', ['type' => $type])) ?>">
        <label>
            <?= e($label) ?>
            <input type="text" class="picker-input" value="<?= e($text) ?>" placeholder="Start typing…" autocomplete="off" required>
        </label>
        <input type="hidden" name="<?= e($field) ?>" value="<?= $id ?: '' ?>">
        <ul class="picker-list" hidden></ul>
        <small class="picker-note"></small>
    </div>
<?php }

render_header('Issue Book', 'admin/issue.php');
?>
<div class="grid grid-2">
    <form class="card" method="post" data-validate novalidate>
        <?= csrf_field() ?>
        <?php picker('member', 'member_id', 'Member (name, code or email)', $member ? (int) $member['id'] : null,
            $member ? $member['full_name'] . ' (' . $member['member_code'] . ')' : ''); ?>
        <?php picker('book', 'book_id', 'Book (title, author or ISBN)', $book ? (int) $book['id'] : null,
            $book ? $book['title'] . ' — ' . $book['author'] : ''); ?>
        <dl class="facts">
            <dt>Issue date</dt><dd><?= e(fmt_date(today())) ?></dd>
            <dt>Due date</dt><dd><strong><?= e(fmt_date($due)) ?></strong> (<?= $period ?>-day loan)</dd>
        </dl>
        <button class="btn btn-primary">Issue book</button>
    </form>
    <section class="card">
        <h2>Checks</h2>
        <?php if ($member): ?>
            <h3><?= e($member['full_name']) ?></h3>
            <?php if ($reasons): foreach ($reasons as $reason): ?>
                <div class="alert alert-danger"><?= e($reason) ?></div>
            <?php endforeach; else: ?>
                <div class="alert alert-success">Eligible to borrow: <?= member_active_loans($memberId) ?> of <?= e(setting('max_books_per_member')) ?> books on loan.</div>
            <?php endif; ?>
            <?php if ($hasOverdue): ?><div class="alert alert-warning">This member has overdue books.</div><?php endif; ?>
        <?php endif; ?>
        <?php if ($book): ?>
            <h3><?= e($book['title']) ?></h3>
            <p><?= (int) $book['available_copies'] ?> of <?= (int) $book['total_copies'] ?> copies available.</p>
        <?php endif; ?>
        <ul class="muted">
            <li>Limit: <?= e(setting('max_books_per_member')) ?> books per member.</li>
            <li>Deactivated members and members with unpaid fines are blocked.</li>
            <li>Hold queue order is respected for reserved titles.</li>
        </ul>
    </section>
</div>
<?php render_footer(); ?>
