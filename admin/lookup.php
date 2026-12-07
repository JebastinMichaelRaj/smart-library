<?php
/** JSON type-ahead used by the issue screen. */
require __DIR__ . '/../includes/bootstrap.php';

header('Content-Type: application/json; charset=utf-8');
if (!is_staff()) {
    http_response_code(401);
    exit(json_encode(['error' => 'Not signed in']));
}
$q = mb_substr(get_str('q'), 0, 100);
$results = [];

if (get_str('type') === 'member') {
    $like = like_term($q);
    $rows = db_all(
        'SELECT m.id, m.status, m.member_code, u.full_name FROM members m JOIN users u ON u.id = m.user_id
          WHERE u.full_name LIKE ? OR m.member_code LIKE ? OR u.email LIKE ? ORDER BY u.full_name LIMIT 8',
        [$like, $like, $like]);
    foreach ($rows as $m) {
        $reasons = member_block_reasons($m);
        $results[] = [
            'id'      => (int) $m['id'],
            'label'   => $m['full_name'] . ' (' . $m['member_code'] . ')',
            'note'    => $reasons ? 'Blocked: ' . implode(' ', $reasons)
                : 'Eligible · ' . member_active_loans((int) $m['id']) . ' of ' . setting('max_books_per_member') . ' books on loan',
            'blocked' => (bool) $reasons,
        ];
    }
} else {
    $f = ['q' => $q, 'category' => 0, 'author' => 0, 'availability' => '', 'sort' => 'title', 'archived' => false];
    foreach (catalog_search($f, 1, 8)['rows'] as $b) {
        $results[] = [
            'id'      => (int) $b['id'],
            'label'   => $b['title'] . ' — ' . $b['author'],
            'note'    => 'ISBN ' . $b['isbn'] . ' · ' . $b['available_copies'] . ' of ' . $b['total_copies'] . ' available',
            'blocked' => (int) $b['available_copies'] < 1,
        ];
    }
}
echo json_encode($results);
