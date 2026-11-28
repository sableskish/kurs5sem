<?php
require __DIR__ . '/../app/core/Database.php';
require __DIR__ . '/../app/core/helpers.php';
require __DIR__ . '/../app/core/Controller.php';
require __DIR__ . '/../app/models/Product.php';
require __DIR__ . '/../app/controllers/HomeController.php';
require __DIR__ . '/../app/controllers/CatalogController.php';
require __DIR__ . '/../app/controllers/ProductController.php';

$routes = [
    'home' => ['HomeController', 'index'],
    'catalog' => ['CatalogController', 'index'],
    'product' => ['ProductController', 'show']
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
