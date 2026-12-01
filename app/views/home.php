<section>
    <h1 class="glitch">Парфюмерия и косметика</h1>
    <?php if ($message): ?><div class="notice"><?= e($message) ?></div><?php endif; ?>
    <p class="lead">Нишевые ароматы и уходовая косметика с доставкой. Выберите аромат по семейству или подберите уход за кожей.</p>

    <h2>Категории</h2>
    <div class="flex-cont">
        <?php foreach ($categories as $category): ?>
            <a class="flex-c" href="index.php?page=catalog&amp;category=<?= (int)$category['id'] ?>"><?= e($category['name']) ?></a>
        <?php endforeach; ?>
    </div>

    <h2>Новинки</h2>
    <div class="catalog-grid">
        <?php foreach ($products as $product): ?>
            <?php require __DIR__ . '/product_card.php'; ?>
        <?php endforeach; ?>
    </div>
    <p class="center"><a href="index.php?page=catalog" class="view-details">Весь каталог</a></p>
</section>
