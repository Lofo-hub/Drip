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

// Messages flash : affichés une seule fois, après une redirection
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
    render_page('errors/error', 'Erreur ' . $code, ['code' => $code, 'message' => $message]);
}

function product_image_url(?string $name): ?string
{
    return ($name !== null && $name !== '') ? base_url('/uploads/products/' . rawurlencode($name)) : null;
}
function money($amount): string
{
    return number_format((float)$amount, 0, ',', ' ') . ' Ar';
}