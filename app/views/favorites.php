<section>
    <h1 class="glitch">Избранное</h1>
    <?php if ($message): ?><div class="notice"><?= e($message) ?></div><?php endif; ?>

    <?php if (!$products): ?>
        <div class="no-reviews">В избранном пока ничего нет</div>
        <p class="center"><a href="index.php?page=catalog" class="view-details">Перейти в каталог</a></p>
    <?php else: ?>
        <div class="catalog-grid">
            <?php foreach ($products as $card): ?>
                <?php require __DIR__ . '/product_card.php'; ?>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>
