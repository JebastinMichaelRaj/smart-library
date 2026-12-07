<?php
/** Catalog search shared by the staff and member views, plus cover rendering. */

function catalog_filters(): array
{
    return [
        'q'            => mb_substr(get_str('q'), 0, 100),
        'category'     => get_int('category'),
        'author'       => get_int('author'),
        'availability' => get_str('availability'),   // '', 'available', 'out'
        'sort'         => get_str('sort', 'title'),  // title, author, newest, year
        'archived'     => get_str('archived') === '1' && is_staff(),
    ];
}

function catalog_search(array $f, int $page, int $perPage = 8): array
{
    $where  = ['b.is_archived = ?'];
    $params = [$f['archived'] ? 1 : 0];

    // Every word must match at least one of title, author, ISBN or category.
    foreach (preg_split('/\s+/', $f['q'], -1, PREG_SPLIT_NO_EMPTY) as $word) {
        $isbn = preg_match('/^[\d\-]+[Xx]?$/', $word) ? str_replace('-', '', $word) : $word;
        $where[] = '(b.title LIKE ? OR a.name LIKE ? OR b.isbn LIKE ? OR c.name LIKE ?)';
        array_push($params, like_term($word), like_term($word), like_term($isbn), like_term($word));
    }
    if ($f['category'] > 0) {
        $where[] = 'b.category_id = ?';
        $params[] = $f['category'];
    }
    if ($f['author'] > 0) {
        $where[] = 'b.author_id = ?';
        $params[] = $f['author'];
    }
    if ($f['availability'] === 'available') {
        $where[] = 'b.available_copies > 0';
    } elseif ($f['availability'] === 'out') {
        $where[] = 'b.available_copies = 0';
    }

    $from = ' FROM books b JOIN authors a ON a.id = b.author_id JOIN categories c ON c.id = b.category_id
             WHERE ' . implode(' AND ', $where);
    $p = paginate((int) db_value('SELECT COUNT(*)' . $from, $params), $perPage, $page);

    // ORDER BY cannot be parameterised, so only whitelisted fragments are used.
    $orders = ['title' => 'b.title', 'author' => 'a.name, b.title', 'newest' => 'b.id DESC', 'year' => 'b.published_year DESC, b.title'];
    $order = $orders[$f['sort']] ?? $orders['title'];

    $rows = db_all("SELECT b.*, a.name AS author, c.name AS category $from ORDER BY $order LIMIT ? OFFSET ?",
        array_merge($params, [$p['per_page'], $p['offset']]));
    return ['rows' => $rows, 'p' => $p];
}

function cover_html(array $book, string $size = ''): string
{
    $class = 'cover ' . ($size ? 'cover-' . $size : '');
    if (!empty($book['cover_image'])) {
        return '<img class="' . e($class) . '" src="' . e(url('uploads/covers/' . $book['cover_image'])) . '" alt="Cover of ' . e($book['title']) . '">';
    }
    // Generated placeholder: colour chosen from the title so it stays stable.
    $tone = abs(crc32($book['title'])) % 6;
    return '<span class="' . e($class) . ' cover-gen tone-' . $tone . '" aria-hidden="true">' . e(mb_substr($book['title'], 0, 1)) . '</span>';
}

function render_catalog_filters(array $f, string $path): void
{
    $categories = db_all('SELECT id, name FROM categories ORDER BY name');
    $authors = db_all('SELECT id, name FROM authors ORDER BY name');
    ?>
    <form class="filters card" method="get" action="<?= e(url($path)) ?>" data-live-search="#results">
        <input type="search" name="q" value="<?= e($f['q']) ?>" placeholder="Search title, author, ISBN or category  ( / )" maxlength="100" data-search-input aria-label="Keyword">
        <select name="category" aria-label="Category">
            <option value="">All categories</option>
            <?php foreach ($categories as $c): ?>
                <option value="<?= (int) $c['id'] ?>" <?= $f['category'] === (int) $c['id'] ? 'selected' : '' ?>><?= e($c['name']) ?></option>
            <?php endforeach; ?>
        </select>
        <select name="author" aria-label="Author">
            <option value="">All authors</option>
            <?php foreach ($authors as $a): ?>
                <option value="<?= (int) $a['id'] ?>" <?= $f['author'] === (int) $a['id'] ? 'selected' : '' ?>><?= e($a['name']) ?></option>
            <?php endforeach; ?>
        </select>
        <select name="availability" aria-label="Availability">
            <option value="">Any availability</option>
            <option value="available" <?= $f['availability'] === 'available' ? 'selected' : '' ?>>Available now</option>
            <option value="out" <?= $f['availability'] === 'out' ? 'selected' : '' ?>>All copies out</option>
        </select>
        <select name="sort" aria-label="Sort by">
            <?php foreach (['title' => 'Sort: Title', 'author' => 'Sort: Author', 'newest' => 'Sort: Recently added', 'year' => 'Sort: Publication year'] as $k => $label): ?>
                <option value="<?= e($k) ?>" <?= $f['sort'] === $k ? 'selected' : '' ?>><?= e($label) ?></option>
            <?php endforeach; ?>
        </select>
        <?php if (is_staff()): ?>
            <label class="check"><input type="checkbox" name="archived" value="1" <?= $f['archived'] ? 'checked' : '' ?>> Archived</label>
        <?php endif; ?>
        <button class="btn btn-primary">Search</button>
        <a class="btn" href="<?= e(url($path)) ?>">Reset</a>
    </form>
    <?php
}
