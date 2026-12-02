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
            <select name="sort">
                <option value="">Сортировка</option>
                <option value="price_asc" <?= $sort == 'price_asc' ? 'selected' : '' ?>>Сначала дешёвые</option>
                <option value="price_desc" <?= $sort == 'price_desc' ? 'selected' : '' ?>>Сначала дорогие</option>
                <option value="name" <?= $sort == 'name' ? 'selected' : '' ?>>По названию</option>
            </select>
            <input type="number" name="price_from" value="<?= $priceFrom > 0 ? (int)$priceFrom : '' ?>" placeholder="Цена от" min="0">
            <input type="number" name="price_to" value="<?= $priceTo > 0 ? (int)$priceTo : '' ?>" placeholder="Цена до" min="0">
            <button type="submit" class="buy-button small">Найти</button>
        </form>
    </div>

    <?php if (!$products): ?>
        <div class="no-reviews">Ничего не найдено</div>
    <?php else: ?>
        <div class="catalog-grid">
            <?php foreach ($products as $card): ?>
                <?php require __DIR__ . '/product_card.php'; ?>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>
