<section>
    <a href="index.php?page=catalog" class="back-button">← Назад к каталогу</a>
    <?php if ($message): ?><div class="notice"><?= e($message) ?></div><?php endif; ?>

    <div class="perfume-header">
        <div class="perfume-image-large">
            <?php $img = productImage($product['image']); ?>
            <?php if ($img): ?>
                <img src="<?= e($img) ?>" alt="<?= e($product['name']) ?>">
            <?php else: ?>
                <span>🧴</span>
            <?php endif; ?>
        </div>
        <div class="basic-info">
            <h1 class="glitch"><?= e($product['name']) ?></h1>
            <div class="perfume-brand"><?= e($product['brand']) ?></div>
            <div class="perfume-price"><?= money($product['price']) ?></div>
            <div class="perfume-description"><?= e($product['description']) ?></div>
            <div class="flex-cont">
                <div class="flex-c"><?= e($product['category']) ?></div>
                <div class="flex-c"><?= e($product['volume']) ?></div>
                <div class="flex-c">
                    <?= $product['stock'] > 0 ? 'В наличии: ' . (int)$product['stock'] . ' шт.' : 'Нет в наличии' ?>
                    <?= $product['stock'] > 0 && $product['stock'] <= 5 ? ' (осталось мало)' : '' ?>
                </div>
            </div>
            <?php if ($product['stock'] > 0): ?>
                <form method="post" action="index.php?page=cart_add" class="buy-form">
                    <input type="hidden" name="token" value="<?= e($token) ?>">
                    <input type="hidden" name="product_id" value="<?= (int)$product['id'] ?>">
                    <input type="number" name="quantity" value="1" min="1" max="<?= (int)$product['stock'] ?>">
                    <button type="submit" class="buy-button">В корзину</button>
                </form>
            <?php endif; ?>
            <?php if ($currentUser): ?>
                <form method="post" action="index.php?page=favorite_toggle" class="buy-form">
                    <input type="hidden" name="token" value="<?= e($token) ?>">
                    <input type="hidden" name="product_id" value="<?= (int)$product['id'] ?>">
                    <button type="submit" class="buy-button secondary-button"><?= $isFavorite ? 'Убрать из избранного' : 'В избранное' ?></button>
                </form>
            <?php endif; ?>
        </div>
    </div>

    <?php if ($similar): ?>
        <h2>Похожие товары</h2>
        <div class="catalog-grid">
            <?php foreach ($similar as $card): ?>
                <?php require __DIR__ . '/product_card.php'; ?>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>
