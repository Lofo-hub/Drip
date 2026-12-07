<?php
require_once __DIR__ . '/controllers/AuthController.php';
require_once __DIR__ . '/services/Validator.php';
require_once __DIR__ . '/services/UserService.php';
require_once __DIR__ . '/repositories/UserRepository.php';

Flight::route('GET /register', ['AuthController', 'showRegister']);
Flight::route('POST /register', ['AuthController', 'postRegister']);
Flight::route('POST /api/validate/register', ['AuthController', 'validateRegisterAjax']);
Flight::route('GET /hello', function() {
 /** @var PDO $pdo */
    $pdo = Flight::db();
    $sqliteVersion = (string) $pdo->query('SELECT sqlite_version()')->fetchColumn();

    Flight::render('hello', [
        'sqlite_version' => $sqliteVersion,
    ]);
});
