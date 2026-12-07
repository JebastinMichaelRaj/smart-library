<?php
/** Manage authors and categories. Items still used by books cannot be deleted. */
require __DIR__ . '/../includes/bootstrap.php';
require_staff();

// Table and column names come only from this whitelist, never from the request.
$types = [
    'author'   => ['table' => 'authors',    'fk' => 'author_id',   'max' => 150, 'label' => 'Authors'],
    'category' => ['table' => 'categories', 'fk' => 'category_id', 'max' => 100, 'label' => 'Categories'],
];

if (is_post()) {
    $type = $types[post_str('type')] ?? null;
    $id = post_int('id');
    $name = post_str('name');
    if ($type) {
        if (post_str('action') === 'delete') {
            if (db_value("SELECT 1 FROM books WHERE {$type['fk']} = ? LIMIT 1", [$id])) {
                flash('danger', 'It is still used by one or more books.');
            } else {
                db_query("DELETE FROM {$type['table']} WHERE id = ?", [$id]);
                flash('success', 'Deleted.');
            }
        } elseif ($name === '' || mb_strlen($name) > $type['max']) {
            flash('danger', 'Enter a name of up to ' . $type['max'] . ' characters.');
        } elseif (db_value("SELECT 1 FROM {$type['table']} WHERE name = ? AND id <> ?", [$name, $id])) {
            flash('danger', 'That name already exists.');
        } else {
            if ($id) {
                db_query("UPDATE {$type['table']} SET name = ? WHERE id = ?", [$name, $id]);
            } else {
                db_query("INSERT INTO {$type['table']} (name) VALUES (?)", [$name]);
            }
            flash('success', 'Saved.');
        }
    }
    redirect('admin/taxonomy.php');
}

render_header('Authors & Categories', 'admin/taxonomy.php');
?>
<div class="grid grid-2">
<?php foreach ($types as $key => $type):
    $rows = db_all("SELECT t.id, t.name, COUNT(b.id) AS books FROM {$type['table']} t
                     LEFT JOIN books b ON b.{$type['fk']} = t.id GROUP BY t.id, t.name ORDER BY t.name"); ?>
    <section class="card">
        <h2><?= e($type['label']) ?></h2>
        <form method="post" class="inline-form" data-validate novalidate>
            <?= csrf_field() ?>
            <input type="hidden" name="type" value="<?= e($key) ?>">
            <input type="text" name="name" placeholder="New <?= e($key) ?>" required maxlength="<?= (int) $type['max'] ?>" aria-label="New <?= e($key) ?>">
            <button class="btn btn-primary">Add</button>
        </form>
        <ul class="edit-list">
        <?php foreach ($rows as $row): ?>
            <li>
                <form method="post" class="inline-form" data-validate novalidate>
                    <?= csrf_field() ?>
                    <input type="hidden" name="type" value="<?= e($key) ?>">
                    <input type="hidden" name="id" value="<?= (int) $row['id'] ?>">
                    <input type="text" name="name" value="<?= e($row['name']) ?>" required maxlength="<?= (int) $type['max'] ?>" aria-label="Name">
                    <small><?= (int) $row['books'] ?> books</small>
                    <button class="btn btn-sm" name="action" value="save">Rename</button>
                    <?php if (!$row['books']): ?><button class="btn btn-sm btn-danger" name="action" value="delete">Delete</button><?php endif; ?>
                </form>
            </li>
        <?php endforeach; ?>
        </ul>
    </section>
<?php endforeach; ?>
</div>
<?php render_footer(); ?>
