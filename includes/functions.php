<?php
/** General-purpose helpers: escaping, URLs, input, flash messages, formatting, pagination. */

/** Escape a value for safe HTML output. */
function e($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** Web path of the application root, so the app works from any sub-folder. */
function base_url(): string
{
    static $base = null;
    if ($base === null) {
        $root   = str_replace('\\', '/', (string) realpath(dirname(__DIR__)));
        $script = str_replace('\\', '/', (string) realpath($_SERVER['SCRIPT_FILENAME']));
        $name   = str_replace('\\', '/', $_SERVER['SCRIPT_NAME']);
        $rel    = substr($script, strlen($root));            // e.g. /admin/books.php
        $base   = str_ends_with(strtolower($name), strtolower($rel))
            ? substr($name, 0, strlen($name) - strlen($rel))
            : '';
    }
    return $base;
}

function url(string $path, array $query = []): string
{
    $url = base_url() . '/' . ltrim($path, '/');
    return $query ? $url . '?' . http_build_query($query) : $url;
}

function redirect(string $path, array $query = []): void
{
    header('Location: ' . url($path, $query));
    exit;
}

// ----- request input (arrays sent where a string is expected are ignored) -----
function get_str(string $key, string $default = ''): string
{
    return isset($_GET[$key]) && is_string($_GET[$key]) ? trim($_GET[$key]) : $default;
}

function post_str(string $key, string $default = ''): string
{
    return isset($_POST[$key]) && is_string($_POST[$key]) ? trim($_POST[$key]) : $default;
}

/** Untrimmed value, for passwords. */
function post_raw(string $key): string
{
    return isset($_POST[$key]) && is_string($_POST[$key]) ? $_POST[$key] : '';
}

function get_int(string $key, int $default = 0): int
{
    $v = filter_var(get_str($key), FILTER_VALIDATE_INT);
    return $v === false ? $default : $v;
}

function post_int(string $key, int $default = 0): int
{
    $v = filter_var(post_str($key), FILTER_VALIDATE_INT);
    return $v === false ? $default : $v;
}

function is_post(): bool
{
    return ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST';
}

/** True for live-search requests that only need the results fragment. */
function is_partial(): bool
{
    return get_str('partial') === '1';
}

/** Valid Y-m-d date string, or null. */
function valid_date(string $value): ?string
{
    $d = DateTime::createFromFormat('!Y-m-d', $value);
    return $d && $d->format('Y-m-d') === $value ? $value : null;
}

// ----- flash messages (shown as toast notifications) -----
function flash(string $type, string $message): void
{
    $_SESSION['flash'][] = ['type' => $type, 'message' => $message];
}

function take_flashes(): array
{
    $messages = $_SESSION['flash'] ?? [];
    unset($_SESSION['flash']);
    return $messages;
}

// ----- formatting -----
function today(): string
{
    return date('Y-m-d');
}

function fmt_date(?string $value): string
{
    return $value ? date('d M Y', strtotime($value)) : '—';
}

function fmt_datetime(?string $value): string
{
    return $value ? date('d M Y, H:i', strtotime($value)) : '—';
}

function money($amount): string
{
    return setting('currency_symbol', '$') . number_format((float) $amount, 2);
}

function doc_no(string $prefix, int $id): string
{
    return sprintf('%s-%06d', $prefix, $id);
}

function badge(string $text, string $tone = 'neutral'): string
{
    return '<span class="badge badge-' . e($tone) . '">' . e($text) . '</span>';
}

function fine_badge(string $status): string
{
    $tones = ['paid' => 'success', 'partial' => 'warning', 'unpaid' => 'danger', 'waived' => 'neutral'];
    return badge(ucfirst($status), $tones[$status] ?? 'neutral');
}

/** Status badge for a loan row containing `status` and `due_date`. */
function loan_badge(array $loan): string
{
    if ($loan['status'] === 'returned') {
        return badge('Returned', 'neutral');
    }
    $days = days_overdue($loan['due_date'], today());
    if ($days > 0) {
        return badge('Overdue ' . $days . 'd', 'danger');
    }
    return $loan['due_date'] === today() ? badge('Due today', 'warning') : badge('On loan', 'success');
}

/** Escape LIKE wildcards so user input is matched literally. */
function like_term(string $term): string
{
    return '%' . addcslashes($term, '%_\\') . '%';
}

// ----- pagination -----
function paginate(int $total, int $perPage, int $page): array
{
    $pages = max(1, (int) ceil($total / $perPage));
    $page  = min(max(1, $page), $pages);
    return ['total' => $total, 'per_page' => $perPage, 'page' => $page, 'pages' => $pages,
            'offset' => ($page - 1) * $perPage];
}

function pagination_links(array $p, string $path): string
{
    if ($p['pages'] <= 1) {
        return '';
    }
    $query = array_filter($_GET, 'is_string');
    unset($query['partial']);
    $link = function (int $page, string $label, bool $active = false, bool $disabled = false) use ($query, $path) {
        if ($disabled) {
            return '<span class="page disabled">' . $label . '</span>';
        }
        $query['page'] = $page;
        return '<a class="page' . ($active ? ' active' : '') . '" href="' . e(url($path, $query)) . '">' . $label . '</a>';
    };
    $html = '<nav class="pagination" aria-label="Pagination">';
    $html .= $link($p['page'] - 1, '&lsaquo; Prev', false, $p['page'] <= 1);
    for ($i = max(1, $p['page'] - 2); $i <= min($p['pages'], $p['page'] + 2); $i++) {
        $html .= $link($i, (string) $i, $i === $p['page']);
    }
    $html .= $link($p['page'] + 1, 'Next &rsaquo;', false, $p['page'] >= $p['pages']);
    return $html . '</nav>';
}

// ----- CSV export -----
function send_csv(string $filename, array $header, array $rows): void
{
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="' . $filename . '"');
    $out = fopen('php://output', 'w');
    fwrite($out, "\xEF\xBB\xBF"); // BOM so Excel detects UTF-8
    foreach (array_merge([$header], $rows) as $row) {
        // Neutralise spreadsheet formula injection.
        $safe = array_map(function ($cell) {
            $cell = (string) $cell;
            return preg_match('/^[=+\-@\t\r]/', $cell) ? "'" . $cell : $cell;
        }, $row);
        fputcsv($out, $safe, ',', '"', '');
    }
    fclose($out);
    exit;
}
