<?php

require_once __DIR__ . '/helpers.php';
require_once __DIR__ . '/controllers/AuthController.php';
require_once __DIR__ . '/controllers/CustomerController.php';
require_once __DIR__ . '/services/Validator.php';
require_once __DIR__ . '/services/UserService.php';
require_once __DIR__ . '/repositories/UserRepository.php';
require_once __DIR__ . '/repositories/CustomerRepository.php';
require_once __DIR__ . '/services/Auth.php';
require_once __DIR__ . '/controllers/ProductController.php';
require_once __DIR__ . '/repositories/ProductRepository.php';
require_once __DIR__ . '/services/ImageUploader.php';

Flight::route('GET /login',   ['AuthController', 'showLogin']);
Flight::route('POST /login',  ['AuthController', 'postLogin']);
Flight::route('POST /logout', ['AuthController', 'logout']);

Flight::map('notFound', function () {
    render_error(404, "La page demandée est introuvable.");
});

Flight::route('GET /', function () {
    Flight::redirect(base_url(Auth::user() ? '/customers' : '/login'));
});

Flight::route('GET /register', ['AuthController', 'showRegister']);
Flight::route('POST /register', ['AuthController', 'postRegister']);
Flight::route('POST /api/validate/register', ['AuthController', 'validateRegisterAjax']);

Flight::route('GET /customers', ['CustomerController', 'index']);
Flight::route('GET /customers/create', ['CustomerController', 'createForm']);
Flight::route('POST /customers', ['CustomerController', 'store']);
Flight::route('GET /customers/@id:[0-9]+', ['CustomerController', 'show']);
Flight::route('GET /customers/@id:[0-9]+/edit', ['CustomerController', 'editForm']);
Flight::route('POST /customers/@id:[0-9]+', ['CustomerController', 'update']);
Flight::route('GET /customers/@id:[0-9]+/delete', ['CustomerController', 'deleteConfirm']);
Flight::route('POST /customers/@id:[0-9]+/delete', ['CustomerController', 'destroy']);

Flight::route('GET /products',                     ['ProductController', 'index']);
Flight::route('GET /products/create',              ['ProductController', 'createForm']);
Flight::route('POST /products',                    ['ProductController', 'store']);
Flight::route('GET /products/@id:[0-9]+',          ['ProductController', 'show']);
Flight::route('GET /products/@id:[0-9]+/edit',     ['ProductController', 'editForm']);
Flight::route('POST /products/@id:[0-9]+',         ['ProductController', 'update']);

