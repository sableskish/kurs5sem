<section>
    <h1 class="glitch">Каталог</h1>
    <?php if ($message): ?><div class="notice"><?= e($message) ?></div><?php endif; ?>

    <div class="filters">
        <h3>Фильтры</h3>
        <form method="get" action="index.php" class="filter-group">
            <input type="hidden" name="page" value="catalog">
            <select name="category">
                <option value="0">Все категории</option>
                <?php foreach ($categories as $category): ?>
                    <option value="<?= (int)$category['id'] ?>" <?= $categoryId == $category['id'] ? 'selected' : '' ?>><?= e($category['name']) ?></option>
                <?php endforeach; ?>
            </select>
            <input type="text" name="q" value="<?= e($search) ?>" placeholder="Поиск по названию или бренду">
            <button type="submit" class="buy-button small">Найти</button>
        </form>
    </div>

    <?php if (!$products): ?>
        <div class="no-reviews">Ничего не найдено</div>
    <?php else: ?>
        <div class="catalog-grid">
            <?php foreach ($products as $product): ?>
                <?php require __DIR__ . '/product_card.php'; ?>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>
