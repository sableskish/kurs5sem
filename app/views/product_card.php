<article class="perfume-card">
    <div class="perfume-image">
        <?php if ($product['image']): ?>
            <img src="img/<?= e($product['image']) ?>" alt="<?= e($product['name']) ?>">
        <?php else: ?>
            <span>🧴</span>
        <?php endif; ?>
    </div>
    <div class="perfume-info">
        <div class="perfume-name"><?= e($product['name']) ?></div>
        <div class="perfume-brand"><?= e($product['brand']) ?></div>
        <div class="perfume-price"><?= money($product['price']) ?></div>
        <div class="perfume-description"><?= e($product['description']) ?></div>
        <a href="index.php?page=product&amp;id=<?= (int)$product['id'] ?>" class="view-details">Подробнее</a>
    </div>
</article>
