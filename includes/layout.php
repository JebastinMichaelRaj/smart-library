<?php
/** Page chrome: header with sidebar, footer, toasts and standalone error page. */

function nav_items(array $user): array
{
    if ($user['role'] === 'member') {
        return [
            'member/index.php'   => ['My Library', '⌂'],
            'member/catalog.php' => ['Catalog', '⌕'],
            'member/history.php' => ['History & Fines', '≡'],
            'account.php'        => ['My Account', '☺'],
        ];
    }
    $items = [
        'admin/index.php'        => ['Dashboard', '⌂'],
        'admin/books.php'        => ['Catalog', '⌕'],
        'admin/issue.php'        => ['Issue Book', '↗'],
        'admin/returns.php'      => ['Loans & Returns', '↙'],
        'admin/reservations.php' => ['Reservations', '◷'],
        'admin/members.php'      => ['Members', '☺'],
        'admin/fines.php'        => ['Fines', '¤'],
        'admin/reports.php'      => ['Reports', '≡'],
        'admin/taxonomy.php'     => ['Authors & Categories', '✎'],
    ];
    if ($user['role'] === 'admin') {
        $items['admin/users.php']    = ['Staff Accounts', '★'];
        $items['admin/settings.php'] = ['Settings', '⚙'];
    }
    $items['account.php'] = ['My Account', '●'];
    return $items;
}

function page_head(string $title): void
{
    ?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($title) ?> · <?= e(setting('library_name', 'Smart Library')) ?></title>
    <script src="<?= e(url('assets/js/theme.js')) ?>"></script>
    <link rel="stylesheet" href="<?= e(url('assets/css/style.css')) ?>">
</head>
    <?php
}

function render_header(string $title, string $active = ''): void
{
    $user = require_login();
    page_head($title);
    ?>
<body>
<a class="skip" href="#main">Skip to content</a>
<div class="app">
    <aside class="sidebar" id="sidebar">
        <div class="brand"><span class="brand-mark">SL</span><span><?= e(setting('library_name', 'Smart Library')) ?></span></div>
        <nav>
            <?php foreach (nav_items($user) as $path => [$label, $icon]): ?>
                <a href="<?= e(url($path)) ?>" class="<?= $active === $path ? 'active' : '' ?>"><span class="icon" aria-hidden="true"><?= $icon ?></span><?= e($label) ?></a>
            <?php endforeach; ?>
        </nav>
        <form method="post" action="<?= e(url('logout.php')) ?>" class="signout">
            <?= csrf_field() ?>
            <div><strong><?= e($user['full_name']) ?></strong><small><?= e(ucfirst($user['role'])) ?></small></div>
            <button class="btn btn-block">Sign out</button>
        </form>
    </aside>
    <div class="content">
        <header class="topbar">
            <button type="button" class="btn menu-btn" data-toggle-sidebar aria-label="Open menu">☰</button>
            <h1><?= e($title) ?></h1>
            <button type="button" class="btn" data-toggle-theme aria-label="Toggle dark mode">◐</button>
        </header>
        <main id="main">
    <?php
}

function render_toasts(): void
{
    echo '<div class="toasts" aria-live="polite">';
    foreach (take_flashes() as $f) {
        echo '<div class="toast toast-' . e($f['type']) . '" role="status"><span>' . e($f['message']) . '</span>'
            . '<button type="button" aria-label="Dismiss">×</button></div>';
    }
    echo '</div>';
}

function render_footer(): void
{
    ?>
        </main>
    </div>
</div>
<?php render_toasts(); ?>
<script src="<?= e(url('assets/js/app.js')) ?>"></script>
</body>
</html>
    <?php
}

function render_error_page(string $title, string $message): void
{
    page_head($title);
    echo '<body class="centered"><div class="card auth-card"><h1>' . e($title) . '</h1><p>' . e($message) . '</p>'
        . '<a class="btn btn-primary" href="' . e(url('index.php')) . '">Back to home</a></div></body></html>';
    exit;
}
