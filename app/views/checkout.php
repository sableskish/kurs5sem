<section class="form-section">
    <h1 class="glitch">Оформление заказа</h1>
    <?php if ($error): ?><div class="error"><?= e($error) ?></div><?php endif; ?>
    <form method="post" action="index.php?page=checkout">
        <input type="hidden" name="token" value="<?= e($token) ?>">
        <label for="address">Адрес доставки:</label>
        <input type="text" id="address" name="address" value="<?= e($address) ?>" placeholder="Город, улица, дом, квартира" required>
        <label for="phone">Телефон:</label>
        <input type="tel" id="phone" name="phone" value="<?= e($phone) ?>" placeholder="+7 900 000-00-00" required>
        <button type="submit" class="buy-button">Подтвердить заказ</button>
    </form>
    <p><a href="index.php?page=cart">← Вернуться в корзину</a></p>
</section>
