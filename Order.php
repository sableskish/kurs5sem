<?php
class Order
{
    public static function create($userId, $address, $phone, $cart)
    {
        $pdo = Database::get();
        $stmt = $pdo->prepare('INSERT INTO orders (user_id, address, phone) VALUES (?, ?, ?)');
        $stmt->execute([$userId, $address, $phone]);
        $orderId = $pdo->lastInsertId();

        foreach ($cart as $productId => $quantity) {
            $product = Product::find($productId);
            $item = $pdo->prepare('INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)');
            $item->execute([$orderId, $productId, $quantity, $product['price']]);
            $update = $pdo->prepare('UPDATE products SET stock = stock - ? WHERE id = ?');
            $update->execute([$quantity, $productId]);
        }
        return $orderId;
    }

    public static function forUser($userId)
    {
        $stmt = Database::get()->prepare('SELECT o.*, SUM(i.quantity * i.price) AS total FROM orders o JOIN order_items i ON i.order_id = o.id WHERE o.user_id = ? GROUP BY o.id ORDER BY o.id DESC');
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    }

    public static function items($orderId)
    {
        $stmt = Database::get()->prepare('SELECT i.quantity, i.price, p.name, p.brand FROM order_items i JOIN products p ON p.id = i.product_id WHERE i.order_id = ?');
        $stmt->execute([$orderId]);
        return $stmt->fetchAll();
    }
}
