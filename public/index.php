<?php
session_start();

require __DIR__ . '/../app/core/Database.php';
require __DIR__ . '/../app/core/helpers.php';
require __DIR__ . '/../app/core/Controller.php';
require __DIR__ . '/../app/models/Product.php';
require __DIR__ . '/../app/models/User.php';
require __DIR__ . '/../app/models/Order.php';
require __DIR__ . '/../app/models/Favorite.php';
require __DIR__ . '/../app/controllers/HomeController.php';
require __DIR__ . '/../app/controllers/CatalogController.php';
require __DIR__ . '/../app/controllers/ProductController.php';
require __DIR__ . '/../app/controllers/CartController.php';
require __DIR__ . '/../app/controllers/AuthController.php';
require __DIR__ . '/../app/controllers/OrderController.php';
require __DIR__ . '/../app/controllers/FavoriteController.php';

$routes = [
    'home' => ['HomeController', 'index'],
    'catalog' => ['CatalogController', 'index'],
    'product' => ['ProductController', 'show'],
    'cart' => ['CartController', 'index'],
    'cart_add' => ['CartController', 'add'],
    'cart_update' => ['CartController', 'update'],
    'cart_remove' => ['CartController', 'remove'],
    'login' => ['AuthController', 'login'],
    'register' => ['AuthController', 'register'],
    'logout' => ['AuthController', 'logout'],
    'checkout' => ['OrderController', 'checkout'],
    'orders' => ['OrderController', 'index'],
    'favorites' => ['FavoriteController', 'index'],
    'favorite_toggle' => ['FavoriteController', 'toggle']
];

$page = $_GET['page'] ?? 'home';

if (!isset($routes[$page])) {
    $controller = new HomeController();
    $controller->notFound();
    exit;
}

$controller = new $routes[$page][0]();
$method = $routes[$page][1];
$controller->$method();
