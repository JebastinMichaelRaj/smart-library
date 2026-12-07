<?php
/** Staff catalog: search, delete / archive / restore. Add and edit live in book_form.php. */
require __DIR__ . '/../includes/bootstrap.php';
require_staff();

if (is_post()) {
    $id = post_int('id');
    try {
        $message = db_transaction(function () use ($id) {
            $book = db_one('SELECT * FROM books WHERE id = ? FOR UPDATE', [$id]);
            if ($book === null) {
                throw new LibraryException('Book not found.');
            }
            if (post_str('action') === 'restore') {
                db_query('UPDATE books SET is_archived = 0 WHERE id = ?', [$id]);
                log_activity('catalog', 'Restored "' . $book['title'] . '"');
                return ['Book restored to the catalog.', null];
            }
            if (db_value("SELECT 1 FROM issues WHERE book_id = ? AND status = 'issued' LIMIT 1", [$id])) {
                throw new LibraryException('This book has copies on loan and cannot be deleted.');
            }
            // Books with loan history are archived so that past records stay intact.
            if (db_value('SELECT 1 FROM issues WHERE book_id = ? LIMIT 1', [$id])) {
                db_query('UPDATE books SET is_archived = 1 WHERE id = ?', [$id]);
                db_query("UPDATE reservations SET status = 'cancelled' WHERE book_id = ? AND status = 'pending'", [$id]);
                log_activity('catalog', 'Archived "' . $book['title'] . '"');
                return ['Book has loan history, so it was archived instead of deleted.', null];
            }
            db_query('DELETE FROM books WHERE id = ?', [$id]);
            log_activity('catalog', 'Deleted "' . $book['title'] . '"');
            return ['Book deleted.', $book['cover_image']];
        });
        delete_cover($message[1]);
        flash('success', $message[0]);
    } catch (LibraryException $ex) {
        flash('danger', $ex->getMessage());
    }
    redirect('admin/books.php');
}

$filters = catalog_filters();
$result = catalog_search($filters, get_int('page', 1));

function render_results(array $result): void
{
    $p = $result['p']; ?>
    <p class="muted"><?= (int) $p['total'] ?> result<?= $p['total'] === 1 ? '' : 's' ?></p>
    <?php if (!$result['rows']): ?>
        <div class="card empty">No books match your search.</div>
    <?php else: ?>
        <div class="card table-wrap"><table>
            <thead><tr><th>Cover</th><th>Title / Author</th><th>ISBN</th><th>Category</th><th>Shelf</th><th>Available</th><th>Actions</th></tr></thead>
            <tbody>
            <?php foreach ($result['rows'] as $b): ?>
                <tr>
                    <td><?= cover_html($b, 'sm') ?></td>
                    <td><strong><?= e($b['title']) ?></strong><br><small><?= e($b['author']) ?><?= $b['published_year'] ? ' · ' . (int) $b['published_year'] : '' ?></small></td>
                    <td><?= e($b['isbn']) ?></td>
                    <td><?= e($b['category']) ?></td>
                    <td><?= e($b['shelf_location']) ?></td>
                    <td><?= badge($b['available_copies'] . ' / ' . $b['total_copies'], $b['available_copies'] > 0 ? 'success' : 'danger') ?></td>
                    <td class="row-actions">
                        <?php if (!$b['is_archived']): ?>
                            <?php if ($b['available_copies'] > 0): ?>
                                <a class="btn btn-sm btn-primary" href="<?= e(url('admin/issue.php', ['book_id' => $b['id']])) ?>">Issue</a>
                            <?php endif; ?>
                            <a class="btn btn-sm" href="<?= e(url('admin/book_form.php', ['id' => $b['id']])) ?>">Edit</a>
                        <?php endif; ?>
                        <form method="post" <?= $b['is_archived'] ? '' : 'data-confirm="Delete this book?"' ?>>
                            <?= csrf_field() ?>
                            <input type="hidden" name="id" value="<?= (int) $b['id'] ?>">
                            <?php if ($b['is_archived']): ?>
                                <button class="btn btn-sm" name="action" value="restore">Restore</button>
                            <?php else: ?>
                                <button class="btn btn-sm btn-danger" name="action" value="delete">Delete</button>
                            <?php endif; ?>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table></div>
        <?= pagination_links($p, 'admin/books.php') ?>
    <?php endif;
}

if (is_partial()) {
    render_results($result);
    exit;
}

render_header('Catalog', 'admin/books.php');
?>
<div class="toolbar"><a class="btn btn-primary" href="<?= e(url('admin/book_form.php')) ?>">+ Add book</a></div>
<?php render_catalog_filters($filters, 'admin/books.php'); ?>
<div id="results"><?php render_results($result); ?></div>
<?php render_footer(); ?>
