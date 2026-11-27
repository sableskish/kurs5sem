<?php
require __DIR__ . '/../app/core/Database.php';
require __DIR__ . '/../app/core/helpers.php';
require __DIR__ . '/../app/core/Controller.php';
require __DIR__ . '/../app/models/Product.php';
require __DIR__ . '/../app/controllers/HomeController.php';
require __DIR__ . '/../app/controllers/CatalogController.php';

$page = $_GET['page'] ?? 'home';

if ($page == 'catalog') {
    $controller = new CatalogController();
} else {
    $controller = new HomeController();
}
$controller->index();
