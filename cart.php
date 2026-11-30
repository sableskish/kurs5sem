<section>
    <h1 class="glitch">Корзина</h1>
    <?php if ($message): ?><div class="notice"><?= e($message) ?></div><?php endif; ?>

    <?php if (!$items): ?>
        <div class="no-reviews">Корзина пуста</div>
        <p class="center"><a href="index.php?page=catalog" class="view-details">Перейти в каталог</a></p>
    <?php else: ?>
        <form method="post" action="index.php?page=cart_update">
            <input type="hidden" name="token" value="<?= e($token) ?>">
            <table class="table">
                <tr>
                    <th>Товар</th>
                    <th>Цена</th>
                    <th>Количество</th>
                    <th>Сумма</th>
                    <th></th>
                </tr>
                <?php foreach ($items as $item): ?>
                    <tr>
                        <td><?= e($item['name']) ?><br><span class="muted"><?= e($item['brand']) ?></span></td>
                        <td><?= money($item['price']) ?></td>
                        <td><input type="number" name="quantity[<?= (int)$item['id'] ?>]" value="<?= (int)$item['quantity'] ?>" min="0" max="<?= (int)$item['stock'] ?>"></td>
                        <td><?= money($item['sum']) ?></td>
                        <td>
                            <button type="submit" form="remove-<?= (int)$item['id'] ?>" class="link-button">Удалить</button>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </table>
            <div class="total">Итого: <?= money($total) ?></div>
            <div class="buy-section">
                <button type="submit" class="buy-button secondary-button">Пересчитать</button>
                <a href="index.php?page=checkout" class="buy-button link-as-button">Оформить заказ</a>
            </div>
        </form>
        <?php foreach ($items as $item): ?>
            <form id="remove-<?= (int)$item['id'] ?>" method="post" action="index.php?page=cart_remove">
                <input type="hidden" name="token" value="<?= e($token) ?>">
                <input type="hidden" name="product_id" value="<?= (int)$item['id'] ?>">
            </form>
        <?php endforeach; ?>
    <?php endif; ?>
</section>
