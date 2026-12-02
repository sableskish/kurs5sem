<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($title) ?> - Парфюмерия</title>
    <link rel="icon" href="img/favicon.png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Prosto+One&family=Rubik+Glitch&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="bg-video">
        <video autoplay muted loop playsinline>
            <source src="video.mp4" type="video/mp4">
        </video>
    </div>
    <header>
        <nav class="header1">
            <a href="index.php">Главная</a>
            <a href="index.php?page=catalog">Каталог</a>
            <a href="index.php?page=cart">Корзина (<?= (int)$cartCount ?>)</a>
            <?php if ($currentUser): ?>
                <a href="index.php?page=favorites">Избранное</a>
                <a href="index.php?page=orders">Мои заказы</a>
                <form method="post" action="index.php?page=logout" class="logout-form">
                    <input type="hidden" name="token" value="<?= e($token) ?>">
                    <button type="submit">Выход (<?= e($currentUser['name']) ?>)</button>
                </form>
            <?php else: ?>
                <a href="index.php?page=login">Вход</a>
                <a href="index.php?page=register">Регистрация</a>
            <?php endif; ?>
        </nav>
    </header>
    <main>
