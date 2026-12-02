<section class="form-section">
    <h1 class="glitch">Оформление заказа</h1>
    <?php if ($error): ?><div class="error"><?= e($error) ?></div><?php endif; ?>
    <div class="spec-card">
        <div class="spec-item">
            <div class="spec-label">Сумма заказа</div>
            <div class="spec-value"><?= money($total) ?></div>
        </div>
        <div class="spec-item">
            <div class="spec-label">Баллов на счёте</div>
            <div class="spec-value"><?= (int)$balance ?></div>
        </div>
        <div class="spec-item">
            <div class="spec-value">За заказ начисляется 5 % от оплаченной суммы, списать баллами можно до 30 % суммы.</div>
        </div>
    </div>
    <form method="post" action="index.php?page=checkout">
        <input type="hidden" name="token" value="<?= e($token) ?>">
        <label for="address">Адрес доставки:</label>
        <input type="text" id="address" name="address" value="<?= e($address) ?>" placeholder="Город, улица, дом, квартира" required>
        <label for="phone">Телефон:</label>
        <input type="tel" id="phone" name="phone" value="<?= e($phone) ?>" placeholder="+7 900 000-00-00" required>
        <?php if ($maxBonus > 0): ?>
            <label for="use_bonus"><input type="checkbox" id="use_bonus" name="use_bonus"> Списать <?= (int)$maxBonus ?> баллов</label>
        <?php endif; ?>
        <button type="submit" class="buy-button">Подтвердить заказ</button>
    </form>
    <p><a href="index.php?page=cart">← Вернуться в корзину</a></p>
</section>
