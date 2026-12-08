<?php

require_once __DIR__ . '/helpers.php';
require_once __DIR__ . '/controllers/AuthController.php';
require_once __DIR__ . '/controllers/CustomerController.php';
require_once __DIR__ . '/services/Validator.php';
require_once __DIR__ . '/services/UserService.php';
require_once __DIR__ . '/repositories/UserRepository.php';
require_once __DIR__ . '/repositories/CustomerRepository.php';

Flight::map('notFound', function () {
    http_response_code(404);
    Flight::render('errors/404');
});

Flight::route('GET /', function () {
    Flight::redirect(BASE_URL . '/customers');
});

Flight::route('GET /register', ['AuthController', 'showRegister']);
Flight::route('POST /register', ['AuthController', 'postRegister']);
Flight::route('POST /api/validate/register', ['AuthController', 'validateRegisterAjax']);

Flight::route('GET /customers', ['CustomerController', 'index']);
Flight::route('GET /customers/create', ['CustomerController', 'createForm']);
Flight::route('POST /customers', ['CustomerController', 'store']);
Flight::route('GET /customers/@id', ['CustomerController', 'show']);
Flight::route('GET /customers/@id/edit', ['CustomerController', 'editForm']);
Flight::route('POST /customers/@id', ['CustomerController', 'update']);
Flight::route('GET /customers/@id/delete', ['CustomerController', 'deleteConfirm']);
Flight::route('POST /customers/@id/delete', ['CustomerController', 'destroy']);


