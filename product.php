<p><a href="index.php?page=catalog">Назад к каталогу</a></p>
<h1><?= e($product['name']) ?></h1>
<?php if ($product['image']): ?>
    <p><img src="img/<?= e($product['image']) ?>" alt="<?= e($product['name']) ?>" height="250"></p>
<?php endif; ?>
<p><?= e($product['brand']) ?></p>
<p><?= money($product['price']) ?></p>
<p><?= e($product['description']) ?></p>
<p>Категория: <?= e($product['category']) ?>, объём: <?= e($product['volume']) ?></p>
<p>В наличии: <?= (int)$product['stock'] ?> шт.</p>
<p><a class="buy-button" href="index.php?page=cart_add&amp;id=<?= (int)$product['id'] ?>">Добавить в корзину</a></p>
