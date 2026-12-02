<section>
    <h1 class="glitch">Мои заказы</h1>
    <?php if ($message): ?><div class="notice"><?= e($message) ?></div><?php endif; ?>

    <?php if (!$orders): ?>
        <div class="no-reviews">Заказов пока нет</div>
    <?php endif; ?>

    <?php foreach ($orders as $order): ?>
        <div class="spec-card order">
            <h3>Заказ №<?= (int)$order['id'] ?> от <?= e($order['created_at']) ?></h3>
            <div class="spec-item">
                <div class="spec-label">Статус</div>
                <div class="spec-value"><?= e($order['status']) ?></div>
            </div>
            <div class="spec-item">
                <div class="spec-label">Доставка</div>
                <div class="spec-value"><?= e($order['address']) ?>, <?= e($order['phone']) ?></div>
            </div>
            <div class="spec-item">
                <div class="spec-label">Состав</div>
                <?php foreach ($order['items'] as $item): ?>
                    <div class="spec-value"><?= e($item['brand']) ?> <?= e($item['name']) ?> - <?= (int)$item['quantity'] ?> шт. x <?= money($item['price']) ?></div>
                <?php endforeach; ?>
            </div>
            <div class="spec-item">
                <div class="spec-label">Сумма заказа</div>
                <div class="spec-value"><?= money($order['total']) ?></div>
            </div>
            <div class="spec-item">
                <div class="spec-label">Баллы</div>
                <div class="spec-value">Списано: <?= (int)$order['bonus_used'] ?>, начислено: <?= (int)$order['bonus_earned'] ?></div>
            </div>
            <div class="spec-item">
                <div class="spec-label">К оплате</div>
                <div class="spec-value"><?= money($order['payable']) ?></div>
            </div>
        </div>
    <?php endforeach; ?>
</section>
