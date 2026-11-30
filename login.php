<section class="form-section">
    <h1 class="glitch">Вход</h1>
    <?php if ($message): ?><div class="notice"><?= e($message) ?></div><?php endif; ?>
    <?php if ($error): ?><div class="error"><?= e($error) ?></div><?php endif; ?>
    <form method="post" action="index.php?page=login">
        <input type="hidden" name="token" value="<?= e($token) ?>">
        <label for="email">Почта:</label>
        <input type="email" id="email" name="email" value="<?= e($email) ?>" placeholder="Введите почту" required>
        <label for="password">Пароль:</label>
        <input type="password" id="password" name="password" placeholder="Введите пароль" required>
        <button type="submit" class="buy-button">Войти</button>
    </form>
    <p>Нет аккаунта? <a href="index.php?page=register">Создать аккаунт</a></p>
</section>
