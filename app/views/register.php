<section class="form-section">
    <h1 class="glitch">Регистрация</h1>
    <?php if ($error): ?><div class="error"><?= e($error) ?></div><?php endif; ?>
    <form method="post" action="index.php?page=register">
        <input type="hidden" name="token" value="<?= e($token) ?>">
        <label for="name">Имя:</label>
        <input type="text" id="name" name="name" value="<?= e($name) ?>" placeholder="Введите имя" maxlength="50" required>
        <label for="email">Почта:</label>
        <input type="email" id="email" name="email" value="<?= e($email) ?>" placeholder="Введите почту" required>
        <label for="password">Пароль:</label>
        <input type="password" id="password" name="password" placeholder="Не короче 6 символов" minlength="6" required>
        <button type="submit" class="buy-button">Создать аккаунт</button>
    </form>
    <p>Уже есть аккаунт? <a href="index.php?page=login">Войти</a></p>
</section>
