<?php

function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function base_url(string $path = ''): string
{
    $base = rtrim(BASE_URL, '/');
    $path = ltrim($path, '/');

    return $path === '' ? ($base ?: '/') : $base . '/' . $path;
}

function cls_invalid(array $errors, string $field): string
{
    return ($errors[$field] ?? '') !== '' ? 'is-invalid' : '';
}

function flash(string $type, string $message): void
{
    $_SESSION['flash'][] = ['type' => $type, 'message' => $message];
}

function get_flashes(): array
{
    $flashes = $_SESSION['flash'] ?? [];
    unset($_SESSION['flash']);
    return $flashes;
}

// Protection CSRF
function csrf_token(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf" value="' . e(csrf_token()) . '">';
}

function csrf_check(): bool
{
    $token = (string) (Flight::request()->data->csrf ?? '');
    return hash_equals($_SESSION['csrf'] ?? '', $token);
}

function render_page(string $tpl, string $title, array $data = [], bool $full = false): void
{
    Flight::render($tpl, $data, 'body');
    Flight::render('layout', ['title' => $title, 'full' => $full]);
}

function render_error(int $code, string $message): void
{
    http_response_code($code);
    function render_error(int $code, string $message): void
{
    http_response_code($code);
    Flight::response()->status($code);   // sinon Flight renvoie 200 malgré la page d'erreur
    render_page('errors/error', 'Erreur ' . $code, ['code' => $code, 'message' => $message]);
}
}

function product_image_url(?string $name): ?string
{
    return ($name !== null && $name !== '') ? base_url('/uploads/products/' . rawurlencode($name)) : null;
}
function money($amount): string
{
    return number_format((float)$amount, 0, ',', ' ') . ' Ar';
}

function list_url(string $path, array $params): string
{
    $params = array_filter($params, fn($v) => $v !== '' && $v !== null);
    return base_url($path) . ($params ? '?' . http_build_query($params) : '');
}

function query_str(string $key, int $max = 100): string
{
    $v = Flight::request()->query[$key] ?? '';
    return is_string($v) ? mb_substr(trim($v), 0, $max) : '';
}

function query_date(string $key): string
{
    $v = query_str($key, 10);
    $d = DateTime::createFromFormat('Y-m-d', $v);
    return ($d && $d->format('Y-m-d') === $v) ? $v : '';
}

function query_sort(array $allowed, string $defaultCol, string $defaultDir = 'desc'): array
{
    $col = query_str('sort', 30);
    if (!isset($allowed[$col])) $col = $defaultCol;
    $dir = strtolower(query_str('dir', 4));
    if (!in_array($dir, ['asc', 'desc'], true)) $dir = $defaultDir;
    return [$col, $dir];
}

function sort_th(string $path, array $params, string $col, string $label): string
{
    $active = ($params['sort'] ?? '') === $col;
    $dir = $params['dir'] ?? 'asc';
    $newDir = ($active && $dir === 'asc') ? 'desc' : 'asc';
    $arrow = $active ? ($dir === 'asc' ? ' ▲' : ' ▼') : '';
    $url = list_url($path, array_merge($params, ['sort' => $col, 'dir' => $newDir, 'page' => '']));
    return '<a href="' . e($url) . '">' . e($label) . $arrow . '</a>';
}

function form_field(string $name, string $label, array $values, array $errors, array $opts = []): string
{
    $type     = $opts['type'] ?? 'text';
    $attrs    = $opts['attrs'] ?? [];
    $hint     = (string)($opts['hint'] ?? '');
    $required = !empty($opts['required']);
    $error    = (string)($errors[$name] ?? '');

    $describedBy = [];
    if ($hint !== '')  $describedBy[] = $name . '-hint';
    if ($error !== '') $describedBy[] = $name . '-error';

    $html  = '<div class="mb-3">';
    $html .= '<label for="' . e($name) . '" class="form-label">' . e($label)
           . ($required ? ' <span aria-hidden="true">*</span>' : '') . '</label>';
    $html .= '<input type="' . e($type) . '" id="' . e($name) . '" name="' . e($name) . '"'
           . ' class="form-control ' . ($error !== '' ? 'is-invalid' : '') . '"';
    if ($type !== 'password') $html .= ' value="' . e((string)($values[$name] ?? '')) . '"';
    if ($required)            $html .= ' aria-required="true"';
    if ($error !== '')        $html .= ' aria-invalid="true"';
    if ($describedBy)         $html .= ' aria-describedby="' . e(implode(' ', $describedBy)) . '"';
    foreach ($attrs as $k => $v) $html .= ' ' . e((string)$k) . '="' . e((string)$v) . '"';
    $html .= '>';
    if ($hint !== '') $html .= '<div class="form-text" id="' . e($name) . '-hint">' . e($hint) . '</div>';
    $html .= '<div class="invalid-feedback" id="' . e($name) . '-error">' . e($error) . '</div>';
    $html .= '</div>';

    return $html;
}