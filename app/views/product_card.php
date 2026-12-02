<article class="perfume-card">
    <div class="perfume-image">
        <?php $img = productImage($card['image']); ?>
        <?php if ($img): ?>
            <img src="<?= e($img) ?>" alt="<?= e($card['name']) ?>">
        <?php else: ?>
            <span>🧴</span>
        <?php endif; ?>
    </div>
    <div class="perfume-info">
        <?php if ($card['stock'] == 0): ?>
            <div class="stock-tag out">Нет в наличии</div>
        <?php elseif ($card['stock'] <= 5): ?>
            <div class="stock-tag low">Осталось мало</div>
        <?php endif; ?>
        <div class="perfume-name"><?= e($card['name']) ?></div>
        <div class="perfume-brand"><?= e($card['brand']) ?></div>
        <div class="perfume-price"><?= money($card['price']) ?></div>
        <div class="perfume-description"><?= e($card['description']) ?></div>
        <a href="index.php?page=product&amp;id=<?= (int)$card['id'] ?>" class="view-details">Подробнее</a>
    </div>
</article>
