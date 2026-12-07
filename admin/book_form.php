<?php
/** Add or edit a book, including cover upload. */
require __DIR__ . '/../includes/bootstrap.php';
require_staff();

/** ISBN-10 or ISBN-13 checksum. */
function valid_isbn(string $isbn): bool
{
    if (preg_match('/^\d{13}$/', $isbn)) {
        $sum = 0;
        for ($i = 0; $i < 13; $i++) {
            $sum += (int) $isbn[$i] * ($i % 2 ? 3 : 1);
        }
        return $sum % 10 === 0;
    }
    if (preg_match('/^\d{9}[\dX]$/', $isbn)) {
        $sum = 0;
        for ($i = 0; $i < 10; $i++) {
            $sum += ($isbn[$i] === 'X' ? 10 : (int) $isbn[$i]) * (10 - $i);
        }
        return $sum % 11 === 0;
    }
    return false;
}

/** Find an author by name, creating it when new. */
function author_id(string $name): int
{
    $id = db_value('SELECT id FROM authors WHERE name = ?', [$name]);
    if ($id === null) {
        db_query('INSERT INTO authors (name) VALUES (?)', [$name]);
        $id = db()->lastInsertId();
    }
    return (int) $id;
}

$id = get_int('id');
$book = null;
if ($id) {
    $book = db_one('SELECT b.*, a.name AS author FROM books b JOIN authors a ON a.id = b.author_id WHERE b.id = ?', [$id]);
    if ($book === null) {
        flash('danger', 'Book not found.');
        redirect('admin/books.php');
    }
}
$form = $book ?? ['isbn' => '', 'title' => '', 'author' => '', 'category_id' => '', 'publisher' => '',
    'published_year' => '', 'shelf_location' => '', 'description' => '', 'total_copies' => 1, 'cover_image' => null];
$errors = [];

if (is_post()) {
    foreach (['title', 'author', 'publisher', 'shelf_location', 'description'] as $field) {
        $form[$field] = post_str($field);
    }
    $form['isbn'] = strtoupper(preg_replace('/[\s\-]/', '', post_str('isbn')));
    $form['category_id'] = post_int('category_id');
    $form['published_year'] = post_str('published_year');
    $form['total_copies'] = post_int('total_copies', -1);

    if ($form['title'] === '' || mb_strlen($form['title']) > 200) $errors[] = 'Title is required (maximum 200 characters).';
    if ($form['author'] === '' || mb_strlen($form['author']) > 150) $errors[] = 'Author is required (maximum 150 characters).';
    if (!valid_isbn($form['isbn'])) $errors[] = 'Enter a valid ISBN-10 or ISBN-13 (the check digit must match).';
    elseif (db_value('SELECT 1 FROM books WHERE isbn = ? AND id <> ?', [$form['isbn'], $id])) $errors[] = 'Another book (possibly archived) already uses this ISBN.';
    if (!db_value('SELECT 1 FROM categories WHERE id = ?', [$form['category_id']])) $errors[] = 'Choose a category.';
    if (mb_strlen($form['publisher']) > 150 || mb_strlen($form['shelf_location']) > 30 || mb_strlen($form['description']) > 2000) $errors[] = 'Publisher, shelf or description is too long.';
    $year = $form['published_year'] === '' ? null : filter_var($form['published_year'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1000, 'max_range' => (int) date('Y') + 1]]);
    if ($year === false) $errors[] = 'Publication year is not valid.';
    if ($form['total_copies'] < 0 || $form['total_copies'] > 999) $errors[] = 'Copies must be between 0 and 999.';

    $newCover = null;
    if (!$errors) {
        try {
            $newCover = save_cover('cover');
            $oldCover = db_transaction(function () use ($id, $form, $year, $newCover) {
                $current = $id ? db_one('SELECT * FROM books WHERE id = ? FOR UPDATE', [$id]) : null;
                $onLoan = $current ? $current['total_copies'] - $current['available_copies'] : 0;
                if ($form['total_copies'] < $onLoan) {
                    throw new LibraryException("Copies cannot be fewer than the $onLoan currently on loan.");
                }
                $cover = $newCover ?? ($current['cover_image'] ?? null);
                if (post_str('remove_cover') === '1' && !$newCover) {
                    $cover = null;
                }
                $values = [$form['isbn'], $form['title'], author_id($form['author']), $form['category_id'], $form['publisher'],
                    $year, $form['shelf_location'], $form['description'], $cover, $form['total_copies'], $form['total_copies'] - $onLoan];
                if ($id) {
                    db_query('UPDATE books SET isbn=?, title=?, author_id=?, category_id=?, publisher=?, published_year=?,
                              shelf_location=?, description=?, cover_image=?, total_copies=?, available_copies=? WHERE id=?',
                        array_merge($values, [$id]));
                } else {
                    db_query('INSERT INTO books (isbn, title, author_id, category_id, publisher, published_year,
                              shelf_location, description, cover_image, total_copies, available_copies) VALUES (?,?,?,?,?,?,?,?,?,?,?)', $values);
                }
                log_activity('catalog', ($id ? 'Updated "' : 'Added "') . $form['title'] . '"');
                $old = $current['cover_image'] ?? null;
                return $old !== $cover ? $old : null;
            });
            delete_cover($oldCover);
            flash('success', $id ? 'Book updated.' : 'Book added.');
            redirect('admin/books.php', ['q' => $form['isbn']]);
        } catch (LibraryException $ex) {
            delete_cover($newCover);
            $errors[] = $ex->getMessage();
        }
    }
}

$categories = db_all('SELECT id, name FROM categories ORDER BY name');
$authors = db_all('SELECT name FROM authors ORDER BY name');
render_header($id ? 'Edit Book' : 'Add Book', 'admin/books.php');
?>
<?php foreach ($errors as $error): ?><div class="alert alert-danger" role="alert"><?= e($error) ?></div><?php endforeach; ?>
<form class="card form-grid" method="post" enctype="multipart/form-data" data-validate novalidate>
    <?= csrf_field() ?>
    <label>Title * <input type="text" name="title" value="<?= e($form['title']) ?>" required maxlength="200"></label>
    <label>Author * <input type="text" name="author" value="<?= e($form['author']) ?>" required maxlength="150" list="authors">
        <small>Pick an existing author or type a new name.</small></label>
    <datalist id="authors"><?php foreach ($authors as $a): ?><option value="<?= e($a['name']) ?>"><?php endforeach; ?></datalist>
    <label>ISBN * <input type="text" name="isbn" value="<?= e($form['isbn']) ?>" required maxlength="20" data-isbn></label>
    <label>Category *
        <select name="category_id" required>
            <option value="">Choose…</option>
            <?php foreach ($categories as $c): ?>
                <option value="<?= (int) $c['id'] ?>" <?= (int) $form['category_id'] === (int) $c['id'] ? 'selected' : '' ?>><?= e($c['name']) ?></option>
            <?php endforeach; ?>
        </select></label>
    <label>Publisher <input type="text" name="publisher" value="<?= e($form['publisher']) ?>" maxlength="150"></label>
    <label>Publication year <input type="number" name="published_year" value="<?= e($form['published_year']) ?>" min="1000" max="<?= date('Y') + 1 ?>"></label>
    <label>Shelf location <input type="text" name="shelf_location" value="<?= e($form['shelf_location']) ?>" maxlength="30"></label>
    <label>Total copies * <input type="number" name="total_copies" value="<?= e($form['total_copies']) ?>" required min="0" max="999"></label>
    <label class="span-2">Description <textarea name="description" rows="3" maxlength="2000"><?= e($form['description']) ?></textarea></label>
    <div class="span-2 cover-field">
        <?= $book ? cover_html($book) : '' ?>
        <label>Cover image (JPG, PNG or WEBP, max 2 MB)
            <input type="file" name="cover" accept="image/jpeg,image/png,image/webp" data-max-bytes="<?= MAX_COVER_BYTES ?>" data-preview="#cover-preview"></label>
        <img id="cover-preview" class="cover" alt="Selected cover preview" hidden>
        <?php if ($book && $book['cover_image']): ?>
            <label class="check"><input type="checkbox" name="remove_cover" value="1"> Remove current cover</label>
        <?php endif; ?>
    </div>
    <div class="span-2 actions">
        <button class="btn btn-primary"><?= $id ? 'Save changes' : 'Add book' ?></button>
        <a class="btn" href="<?= e(url('admin/books.php')) ?>">Cancel</a>
    </div>
</form>
<?php render_footer(); ?>
