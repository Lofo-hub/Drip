<?php

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/helpers.php';

error_reporting(E_ALL);
ini_set('display_errors', '0');
ini_set('log_errors', '1');

if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
    session_start();
}

if (!is_dir(dirname(DB_PATH))) {
    mkdir(dirname(DB_PATH), 0775, true);
}

Flight::register('db', 'PDO', [
    'sqlite:' . DB_PATH,
    null,
    null,
    [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ],
], function ($pdo) {
    $pdo->exec('PRAGMA foreign_keys = ON');
});

Flight::set('flight.views.path', __DIR__ . '/views');

Flight::map('error', function (Throwable $e) {
    error_log((string) $e);
    render_error(500, "Une erreur est survenue. Veuillez réessayer plus tard.");
});

require_once __DIR__ . '/routes.php';