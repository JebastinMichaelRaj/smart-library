<?php
/** Member catalog search with hold placement. */
require __DIR__ . '/../includes/bootstrap.php';
$user = require_role('member');
$memberId = (int) $user['member_id'];

if (is_post()) {
    try {
        place_reservation(post_int('book_id'), $memberId);
        flash('success', 'Hold placed. We will keep your place in the queue.');
    } catch (LibraryException $ex) {
        flash('danger', $ex->getMessage());
    }
    redirect('member/catalog.php');
}

$filters = catalog_filters();
$result = catalog_search($filters, get_int('page', 1));

function render_results(array $result, int $memberId): void
{
    $p = $result['p']; ?>
    <p class="muted"><?= (int) $p['total'] ?> result<?= $p['total'] === 1 ? '' : 's' ?></p>
    <?php if (!$result['rows']): ?>
        <div class="card empty">No books match your search.</div>
    <?php else: ?>
        <div class="book-grid">
        <?php foreach ($result['rows'] as $b): ?>
            <article class="card book">
                <?= cover_html($b) ?>
                <div>
                    <h3><?= e($b['title']) ?></h3>
                    <p><?= e($b['author']) ?></p>
                    <small><?= e($b['category']) ?> · Shelf <?= e($b['shelf_location']) ?> · ISBN <?= e($b['isbn']) ?></small>
                    <?php if ($b['description']): ?><p class="muted"><?= e($b['description']) ?></p><?php endif; ?>
                    <?php if (copies_free_for($b, $memberId) > 0): ?>
                        <?= badge('Available', 'success') ?>
                    <?php else: ?>
                        <?= badge('Not available', 'danger') ?>
                        <form method="post">
                            <?= csrf_field() ?>
                            <input type="hidden" name="book_id" value="<?= (int) $b['id'] ?>">
                            <button class="btn btn-sm">Place hold</button>
                        </form>
                    <?php endif; ?>
                </div>
            </article>
        <?php endforeach; ?>
        </div>
        <?= pagination_links($p, 'member/catalog.php') ?>
    <?php endif;
}

if (is_partial()) {
    render_results($result, $memberId);
    exit;
}
render_header('Catalog', 'member/catalog.php');
render_catalog_filters($filters, 'member/catalog.php');
?>
<div id="results"><?php render_results($result, $memberId); ?></div>
<?php render_footer(); ?>
