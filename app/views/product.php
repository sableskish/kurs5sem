<section>
    <a href="index.php?page=catalog" class="back-button">← Назад к каталогу</a>
    <?php if ($message): ?><div class="notice"><?= e($message) ?></div><?php endif; ?>

    <div class="perfume-header">
        <div class="perfume-image-large">
            <?php if ($product['image']): ?>
                <img src="img/<?= e($product['image']) ?>" alt="<?= e($product['name']) ?>">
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
        </div>
    </div>
</section>
