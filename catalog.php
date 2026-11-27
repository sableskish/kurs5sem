<h1>Каталог</h1>
<ul>
    <?php foreach ($products as $product): ?>
        <li><?= e($product['brand']) ?> <?= e($product['name']) ?> - <?= e($product['price']) ?> руб.</li>
    <?php endforeach; ?>
</ul>
