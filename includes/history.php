<?php
/** Loan, fine and payment history tables shared by the staff member view and the member portal. */

function member_loans(int $memberId): array
{
    return db_all(
        'SELECT i.*, b.title, r.return_date FROM issues i JOIN books b ON b.id = i.book_id
      LEFT JOIN `returns` r ON r.issue_id = i.id WHERE i.member_id = ? ORDER BY i.issue_date DESC, i.id DESC', [$memberId]);
}

function render_history(int $memberId): void
{
    $loans = member_loans($memberId);
    $fines = db_all(
        'SELECT f.*, b.title, ' . OUTSTANDING_SQL . ' AS balance FROM fines f
           JOIN issues i ON i.id = f.issue_id JOIN books b ON b.id = i.book_id
          WHERE i.member_id = ? ORDER BY f.created_at DESC, f.id DESC', [$memberId]);
    $payments = db_all(
        'SELECT p.*, b.title FROM fine_payments p JOIN fines f ON f.id = p.fine_id
           JOIN issues i ON i.id = f.issue_id JOIN books b ON b.id = i.book_id
          WHERE i.member_id = ? ORDER BY p.paid_at DESC, p.id DESC', [$memberId]);
    ?>
    <section class="card">
        <h2>Fine history</h2>
        <?php if (!$fines): ?><p class="empty">No fines on record.</p><?php else: ?>
        <div class="table-wrap"><table>
            <thead><tr><th>Date</th><th>Book</th><th>Days late</th><th>Fine</th><th>Paid</th><th>Balance</th><th>Status</th></tr></thead>
            <tbody>
            <?php foreach ($fines as $f): ?>
                <tr>
                    <td><?= e(fmt_date($f['created_at'])) ?></td>
                    <td><a href="<?= e(url('receipt.php', ['type' => 'return', 'id' => $f['issue_id']])) ?>"><?= e($f['title']) ?></a></td>
                    <td><?= (int) $f['overdue_days'] ?></td>
                    <td><?= e(money($f['amount'])) ?></td>
                    <td><?= e(money($f['amount_paid'])) ?></td>
                    <td><?= e(money($f['balance'])) ?></td>
                    <td><?= fine_badge($f['status']) ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table></div>
        <?php endif; ?>
    </section>
    <?php if ($payments): ?>
    <section class="card">
        <h2>Payments</h2>
        <div class="table-wrap"><table>
            <thead><tr><th>Receipt</th><th>Date</th><th>Book</th><th>Method</th><th>Amount</th></tr></thead>
            <tbody>
            <?php foreach ($payments as $p): ?>
                <tr>
                    <td><a href="<?= e(url('receipt.php', ['type' => 'payment', 'id' => $p['id']])) ?>"><?= e(doc_no('PAY', (int) $p['id'])) ?></a></td>
                    <td><?= e(fmt_datetime($p['paid_at'])) ?></td>
                    <td><?= e($p['title']) ?></td>
                    <td><?= e(ucfirst($p['method'])) ?></td>
                    <td><?= e(money($p['amount'])) ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table></div>
    </section>
    <?php endif; ?>
    <section class="card">
        <h2>Loan history</h2>
        <?php if (!$loans): ?><p class="empty">No loans yet.</p><?php else: ?>
        <div class="table-wrap"><table>
            <thead><tr><th>Loan</th><th>Book</th><th>Issued</th><th>Due</th><th>Returned</th><th>Status</th></tr></thead>
            <tbody>
            <?php foreach ($loans as $l): ?>
                <tr>
                    <td><a href="<?= e(url('receipt.php', ['type' => 'issue', 'id' => $l['id']])) ?>"><?= e(doc_no('ISS', (int) $l['id'])) ?></a></td>
                    <td><?= e($l['title']) ?></td>
                    <td><?= e(fmt_date($l['issue_date'])) ?></td>
                    <td><?= e(fmt_date($l['due_date'])) ?></td>
                    <td><?= e(fmt_date($l['return_date'])) ?></td>
                    <td><?= loan_badge($l) ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table></div>
        <?php endif; ?>
    </section>
    <?php
}
