<?php
$file = __DIR__ . '/shop.db';
if (file_exists($file)) {
    unlink($file);
}
$pdo = new PDO('sqlite:' . $file);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$pdo->exec(file_get_contents(__DIR__ . '/schema.sql'));
$pdo->exec(file_get_contents(__DIR__ . '/seed.sql'));
echo "База данных создана: " . $file . PHP_EOL;
