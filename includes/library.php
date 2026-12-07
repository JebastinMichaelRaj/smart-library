<?php
/** Circulation business rules: issue, renew, return, fines, payments and holds. */

/** An error whose message is safe to show to the user. */
class LibraryException extends RuntimeException
{
}

/** SQL expression for what is still owed on a fine row aliased `f`. */
const OUTSTANDING_SQL = "CASE WHEN f.status = 'waived' THEN 0 ELSE f.amount - f.amount_paid END";

function setting(string $key, string $default = ''): string
{
    static $cache = null;
    if ($cache === null) {
        $cache = [];
        foreach (db_all('SELECT setting_key, setting_value FROM settings') as $row) {
            $cache[$row['setting_key']] = $row['setting_value'];
        }
    }
    return $cache[$key] ?? $default;
}

function log_activity(string $action, string $description): void
{
    $userId = current_user()['id'] ?? null;
    db_query('INSERT INTO activity_log (user_id, action, description) VALUES (?, ?, ?)',
        [$userId === null ? null : (int) $userId, $action, mb_substr($description, 0, 255)]);
}

/** Whole days between the due date and the return date (never negative). */
function days_overdue(string $dueDate, string $returnDate): int
{
    $diff = (new DateTime($dueDate))->diff(new DateTime($returnDate));
    return $diff->invert ? 0 : $diff->days;
}

/** fine = overdue days x daily rate, limited to the cap when the cap is above zero. */
function calculate_fine(int $days, float $rate, float $cap): float
{
    $amount = round($days * $rate, 2);
    return ($cap > 0 && $amount > $cap) ? round($cap, 2) : $amount;
}

function member_outstanding(int $memberId): float
{
    return (float) db_value(
        'SELECT COALESCE(SUM(' . OUTSTANDING_SQL . '), 0)
           FROM fines f JOIN issues i ON i.id = f.issue_id WHERE i.member_id = ?',
        [$memberId]
    );
}

function member_active_loans(int $memberId): int
{
    return (int) db_value("SELECT COUNT(*) FROM issues WHERE member_id = ? AND status = 'issued'", [$memberId]);
}

/** Reasons (if any) why a member may not borrow right now. */
function member_block_reasons(array $member): array
{
    $reasons = [];
    if ($member['status'] !== 'active') {
        $reasons[] = 'Membership is deactivated.';
    }
    $owed = member_outstanding((int) $member['id']);
    if ($owed > 0) {
        $reasons[] = 'Unpaid fines of ' . money($owed) . '.';
    }
    $limit = (int) setting('max_books_per_member', '3');
    if (member_active_loans((int) $member['id']) >= $limit) {
        $reasons[] = 'Issue limit of ' . $limit . ' books reached.';
    }
    return $reasons;
}

/**
 * Copies on the shelf that are not spoken for by the hold queue.
 * Holds placed before this member's own hold take priority over them.
 */
function copies_free_for(array $book, int $memberId): int
{
    $bookId = (int) $book['id'];
    $own = db_value("SELECT id FROM reservations WHERE book_id = ? AND member_id = ? AND status = 'pending'", [$bookId, $memberId]);
    $sql = "SELECT COUNT(*) FROM reservations r JOIN members m ON m.id = r.member_id
             WHERE r.book_id = ? AND r.status = 'pending' AND m.status = 'active' AND r.member_id <> ?";
    $params = [$bookId, $memberId];
    if ($own !== null) {
        $sql .= ' AND r.id < ?';
        $params[] = (int) $own;
    }
    return (int) $book['available_copies'] - (int) db_value($sql, $params);
}

/** Issue a book. Row locks stop two desks lending the same last copy. Returns the issue id. */
function issue_book(int $memberId, int $bookId, int $staffId): int
{
    $period = max(1, (int) setting('loan_period_days', '14'));

    return db_transaction(function () use ($memberId, $bookId, $staffId, $period) {
        $member = db_one('SELECT m.id, m.status, u.full_name FROM members m JOIN users u ON u.id = m.user_id
                           WHERE m.id = ? FOR UPDATE', [$memberId]);
        if ($member === null) {
            throw new LibraryException('Please select a valid member.');
        }
        $book = db_one('SELECT id, title, available_copies, is_archived FROM books WHERE id = ? FOR UPDATE', [$bookId]);
        if ($book === null || $book['is_archived']) {
            throw new LibraryException('Please select a valid book.');
        }
        $reasons = member_block_reasons($member);
        if ($reasons) {
            throw new LibraryException('Cannot issue: ' . implode(' ', $reasons));
        }
        if (db_value("SELECT 1 FROM issues WHERE member_id = ? AND book_id = ? AND status = 'issued'", [$memberId, $bookId])) {
            throw new LibraryException('This member already has a copy of this book.');
        }
        if ((int) $book['available_copies'] < 1) {
            throw new LibraryException('No copies of "' . $book['title'] . '" are available.');
        }
        if (copies_free_for($book, $memberId) < 1) {
            throw new LibraryException('The available copies are reserved for members ahead in the hold queue.');
        }

        $due = (new DateTime(today()))->modify("+{$period} days")->format('Y-m-d');
        db_query('INSERT INTO issues (book_id, member_id, issued_by, issue_date, due_date) VALUES (?, ?, ?, ?, ?)',
            [$bookId, $memberId, $staffId, today(), $due]);
        $issueId = (int) db()->lastInsertId();
        db_query('UPDATE books SET available_copies = available_copies - 1 WHERE id = ?', [$bookId]);
        db_query("UPDATE reservations SET status = 'fulfilled' WHERE book_id = ? AND member_id = ? AND status = 'pending'",
            [$bookId, $memberId]);
        log_activity('issue', 'Issued "' . $book['title'] . '" to ' . $member['full_name']);
        return $issueId;
    });
}

/** Extend a loan by one loan period. $memberId restricts members to their own loans. */
function renew_issue(int $issueId, ?int $memberId = null): string
{
    $period = max(1, (int) setting('loan_period_days', '14'));
    $max    = (int) setting('max_renewals', '2');

    return db_transaction(function () use ($issueId, $memberId, $period, $max) {
        $loan = db_one(
            'SELECT i.*, b.title, m.status AS member_status FROM issues i
               JOIN books b ON b.id = i.book_id JOIN members m ON m.id = i.member_id
              WHERE i.id = ? FOR UPDATE', [$issueId]);
        if ($loan === null || $loan['status'] !== 'issued' || ($memberId !== null && (int) $loan['member_id'] !== $memberId)) {
            throw new LibraryException('Loan not found.');
        }
        if ($loan['member_status'] !== 'active') {
            throw new LibraryException('Membership is deactivated.');
        }
        if (days_overdue($loan['due_date'], today()) > 0) {
            throw new LibraryException('Overdue loans cannot be renewed. Please return the book.');
        }
        if (member_outstanding((int) $loan['member_id']) > 0) {
            throw new LibraryException('Unpaid fines must be cleared before renewing.');
        }
        if ((int) $loan['renew_count'] >= $max) {
            throw new LibraryException('The maximum of ' . $max . ' renewals has been reached.');
        }
        if (db_value("SELECT 1 FROM reservations WHERE book_id = ? AND status = 'pending' LIMIT 1", [(int) $loan['book_id']])) {
            throw new LibraryException('Another member is waiting for this book.');
        }
        $due = (new DateTime($loan['due_date']))->modify("+{$period} days")->format('Y-m-d');
        db_query('UPDATE issues SET due_date = ?, renew_count = renew_count + 1 WHERE id = ?', [$due, $issueId]);
        log_activity('renew', 'Renewed "' . $loan['title'] . '" until ' . fmt_date($due));
        return $due;
    });
}

/**
 * Mark a loan returned, create the fine if overdue and optionally take payment.
 * Returns ['overdue_days' => int, 'fine' => float].
 */
function return_book(int $issueId, string $returnDate, string $condition, string $notes,
                     float $payNow, string $method, int $staffId): array
{
    $rate = max(0.0, (float) setting('fine_per_day', '0'));
    $cap  = max(0.0, (float) setting('fine_cap', '0'));

    return db_transaction(function () use ($issueId, $returnDate, $condition, $notes, $payNow, $method, $staffId, $rate, $cap) {
        $loan = db_one(
            'SELECT i.*, b.title, u.full_name FROM issues i
               JOIN books b ON b.id = i.book_id
               JOIN members m ON m.id = i.member_id
               JOIN users u ON u.id = m.user_id
              WHERE i.id = ? FOR UPDATE', [$issueId]);
        if ($loan === null || $loan['status'] !== 'issued') {
            throw new LibraryException('This loan does not exist or has already been returned.');
        }
        if (valid_date($returnDate) === null || $returnDate < $loan['issue_date'] || $returnDate > today()) {
            throw new LibraryException('Return date must be between the issue date and today.');
        }
        if (!in_array($condition, ['good', 'worn', 'damaged'], true)) {
            throw new LibraryException('Invalid book condition.');
        }

        $days = days_overdue($loan['due_date'], $returnDate);
        $fine = calculate_fine($days, $rate, $cap);

        db_query('INSERT INTO `returns` (issue_id, return_date, overdue_days, book_condition, notes, received_by) VALUES (?, ?, ?, ?, ?, ?)',
            [$issueId, $returnDate, $days, $condition, mb_substr($notes, 0, 255), $staffId]);
        db_query("UPDATE issues SET status = 'returned' WHERE id = ?", [$issueId]);
        db_query('UPDATE books SET available_copies = LEAST(total_copies, available_copies + 1) WHERE id = ?', [(int) $loan['book_id']]);
        log_activity('return', 'Returned "' . $loan['title'] . '" from ' . $loan['full_name']);

        if ($fine > 0) {
            db_query('INSERT INTO fines (issue_id, overdue_days, rate_per_day, amount) VALUES (?, ?, ?, ?)',
                [$issueId, $days, number_format($rate, 2, '.', ''), number_format($fine, 2, '.', '')]);
            $fineId = (int) db()->lastInsertId();
            if ($payNow > 0) {
                apply_payment($fineId, $payNow, $method, $staffId);
            }
        } elseif ($payNow > 0) {
            throw new LibraryException('No fine is due, so no payment can be recorded.');
        }
        return ['overdue_days' => $days, 'fine' => $fine];
    });
}

/** Must run inside a transaction. Returns the payment id. */
function apply_payment(int $fineId, float $amount, string $method, int $staffId): int
{
    $fine = db_one(
        'SELECT f.*, u.full_name FROM fines f
           JOIN issues i ON i.id = f.issue_id
           JOIN members m ON m.id = i.member_id
           JOIN users u ON u.id = m.user_id
          WHERE f.id = ? FOR UPDATE', [$fineId]);
    if ($fine === null || $fine['status'] === 'waived' || $fine['status'] === 'paid') {
        throw new LibraryException('This fine has no outstanding balance.');
    }
    if (!in_array($method, ['cash', 'card', 'online'], true)) {
        throw new LibraryException('Choose a valid payment method.');
    }
    // Compare in cents to avoid floating-point surprises.
    $owed = (int) round(((float) $fine['amount'] - (float) $fine['amount_paid']) * 100);
    $pay  = (int) round($amount * 100);
    if ($pay < 1 || $pay > $owed) {
        throw new LibraryException('Payment must be between 0.01 and the outstanding ' . money($owed / 100) . '.');
    }
    $paid = (int) round((float) $fine['amount_paid'] * 100) + $pay;
    db_query('UPDATE fines SET amount_paid = ?, status = ? WHERE id = ?',
        [number_format($paid / 100, 2, '.', ''), $pay === $owed ? 'paid' : 'partial', $fineId]);
    db_query('INSERT INTO fine_payments (fine_id, amount, method, received_by) VALUES (?, ?, ?, ?)',
        [$fineId, number_format($pay / 100, 2, '.', ''), $method, $staffId]);
    $paymentId = (int) db()->lastInsertId();
    log_activity('payment', 'Received ' . money($pay / 100) . ' from ' . $fine['full_name']);
    return $paymentId;
}

function record_payment(int $fineId, float $amount, string $method, int $staffId): int
{
    return db_transaction(fn () => apply_payment($fineId, $amount, $method, $staffId));
}

function waive_fine(int $fineId): void
{
    $count = db_query("UPDATE fines SET status = 'waived' WHERE id = ? AND status IN ('unpaid','partial')", [$fineId])->rowCount();
    if ($count !== 1) {
        throw new LibraryException('Only outstanding fines can be waived.');
    }
    log_activity('waive', 'Waived the balance of fine ' . doc_no('FIN', $fineId));
}

function place_reservation(int $bookId, int $memberId): void
{
    db_transaction(function () use ($bookId, $memberId) {
        $member = db_one('SELECT id, status FROM members WHERE id = ? FOR UPDATE', [$memberId]);
        $book = db_one('SELECT id, title, available_copies, is_archived FROM books WHERE id = ? FOR UPDATE', [$bookId]);
        if ($member === null || $member['status'] !== 'active') {
            throw new LibraryException('Only active members can reserve books.');
        }
        if (member_outstanding($memberId) > 0) {
            throw new LibraryException('Clear your unpaid fines before reserving.');
        }
        if ($book === null || $book['is_archived']) {
            throw new LibraryException('Book not found.');
        }
        if (db_value("SELECT 1 FROM issues WHERE book_id = ? AND member_id = ? AND status = 'issued'", [$bookId, $memberId])
            || db_value("SELECT 1 FROM reservations WHERE book_id = ? AND member_id = ? AND status = 'pending'", [$bookId, $memberId])) {
            throw new LibraryException('You already have this book or a hold on it.');
        }
        if (copies_free_for($book, $memberId) > 0) {
            throw new LibraryException('A copy is on the shelf now - just ask at the desk.');
        }
        db_query('INSERT INTO reservations (book_id, member_id) VALUES (?, ?)', [$bookId, $memberId]);
        log_activity('reserve', 'Hold placed on "' . $book['title'] . '"');
    });
}

function cancel_reservation(int $reservationId, ?int $memberId = null): void
{
    $sql = "UPDATE reservations SET status = 'cancelled' WHERE id = ? AND status = 'pending'";
    $params = [$reservationId];
    if ($memberId !== null) {
        $sql .= ' AND member_id = ?';
        $params[] = $memberId;
    }
    if (db_query($sql, $params)->rowCount() !== 1) {
        throw new LibraryException('Reservation not found.');
    }
}
