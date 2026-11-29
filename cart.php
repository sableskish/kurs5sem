<h1>Корзина</h1>
<?php if (!$items): ?>
    <p class="no-reviews">Корзина пуста</p>
<?php else: ?>
    <form method="post" action="index.php?page=cart_update">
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
                    <td><?= e($item['name']) ?> (<?= e($item['brand']) ?>)</td>
                    <td><?= money($item['price']) ?></td>
                    <td><input type="number" name="quantity[<?= (int)$item['id'] ?>]" value="<?= (int)$item['quantity'] ?>" min="0"></td>
                    <td><?= money($item['sum']) ?></td>
                    <td><a href="index.php?page=cart_remove&amp;id=<?= (int)$item['id'] ?>">Удалить</a></td>
                </tr>
            <?php endforeach; ?>
        </table>
        <p class="total">Итого: <?= money($total) ?></p>
        <button type="submit" class="buy-button">Пересчитать</button>
        <a href="index.php?page=checkout" class="buy-button">Оформить заказ</a>
    </form>
<?php endif; ?>
