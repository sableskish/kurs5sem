<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title><?= e($title) ?> - Парфюмерия</title>
    <link rel="icon" href="img/favicon.png">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <nav>
        <a href="index.php">Главная</a>
        <a href="index.php?page=catalog">Каталог</a>
        <a href="index.php?page=cart">Корзина (<?= (int)$cartCount ?>)</a>
        <?php if ($currentUser): ?>
            <a href="index.php?page=logout">Выход (<?= e($currentUser['name']) ?>)</a>
        <?php else: ?>
            <a href="index.php?page=login">Вход</a>
            <a href="index.php?page=register">Регистрация</a>
        <?php endif; ?>
    </nav>
    <main>
