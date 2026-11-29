<h1>Корзина</h1>
<?php if (!$items): ?>
    <p class="no-reviews">Корзина пуста</p>
<?php else: ?>
    <table class="table">
        <tr>
            <th>Товар</th>
            <th>Цена</th>
            <th>Количество</th>
            <th>Сумма</th>
        </tr>
        <?php foreach ($items as $item): ?>
            <tr>
                <td><?= e($item['name']) ?> (<?= e($item['brand']) ?>)</td>
                <td><?= money($item['price']) ?></td>
                <td><?= (int)$item['quantity'] ?></td>
                <td><?= money($item['sum']) ?></td>
            </tr>
        <?php endforeach; ?>
    </table>
    <p class="total">Итого: <?= money($total) ?></p>
<?php endif; ?>
