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
require_once __DIR__ . '/controllers/OrderController.php';
require_once __DIR__ . '/repositories/OrderRepository.php';
require_once __DIR__ . '/services/OrderService.php';
require_once __DIR__ . '/controllers/TrashController.php';
require_once __DIR__ . '/controllers/DashboardController.php';
require_once __DIR__ . '/repositories/DashboardRepository.php';
require_once __DIR__ . '/services/Chart.php';
require_once __DIR__ . '/controllers/ProfileController.php';

Flight::route('GET /dashboard', ['DashboardController', 'index']);

Flight::route('GET /orders',                                         ['OrderController', 'index']);
Flight::route('GET /orders/create',                                  ['OrderController', 'createForm']);
Flight::route('POST /orders',                                        ['OrderController', 'store']);
Flight::route('GET /orders/@id:[0-9]+',                              ['OrderController', 'show']);
Flight::route('POST /orders/@id:[0-9]+/lines',                       ['OrderController', 'addLine']);
Flight::route('POST /orders/@id:[0-9]+/lines/@lineId:[0-9]+/delete', ['OrderController', 'removeLine']);
Flight::route('POST /orders/@id:[0-9]+/status',                      ['OrderController', 'status']);

Flight::route('GET /login',   ['AuthController', 'showLogin']);
Flight::route('POST /login',  ['AuthController', 'postLogin']);
Flight::route('POST /logout', ['AuthController', 'logout']);

Flight::map('notFound', function () {
    render_error(404, "La page demandée est introuvable.");
});

Flight::route('GET /', function () {
    $user = Auth::user();
    $target = $user === null ? '/login' : (Auth::can(Auth::MANAGER) ? '/dashboard' : '/products');
    Flight::redirect(base_url($target));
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

Flight::route('GET /products/@id:[0-9]+/delete',  ['ProductController', 'deleteConfirm']);
Flight::route('POST /products/@id:[0-9]+/delete', ['ProductController', 'destroy']);

Flight::route('GET /trash',                                       ['TrashController', 'index']);
Flight::route('POST /trash/customers/@id:[0-9]+/restore',         ['TrashController', 'restoreCustomer']);
Flight::route('POST /trash/customers/@id:[0-9]+/purge',           ['TrashController', 'purgeCustomer']);
Flight::route('POST /trash/products/@id:[0-9]+/restore',          ['TrashController', 'restoreProduct']);
Flight::route('POST /trash/products/@id:[0-9]+/purge',            ['TrashController', 'purgeProduct']);

Flight::route('GET /profile',            ['ProfileController', 'index']);
Flight::route('POST /profile',           ['ProfileController', 'update']);
Flight::route('POST /profile/password',  ['ProfileController', 'password']);
