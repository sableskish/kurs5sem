<?php
class Order
{
    public static function create($userId, $address, $phone, $cart)
    {
        $pdo = Database::get();
        $pdo->beginTransaction();
        try {
            $stmt = $pdo->prepare('INSERT INTO orders (user_id, address, phone) VALUES (?, ?, ?)');
            $stmt->execute([$userId, $address, $phone]);
            $orderId = $pdo->lastInsertId();

            $item = $pdo->prepare('INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)');
            foreach ($cart as $productId => $quantity) {
                $product = Product::find($productId);
                if (!$product) {
                    throw new Exception('Товар не найден');
                }
                if ($product['stock'] < $quantity) {
                    throw new Exception('Недостаточно товара: ' . $product['name']);
                }
                $item->execute([$orderId, $productId, $quantity, $product['price']]);
            }
            $pdo->commit();
            return $orderId;
        } catch (Exception $e) {
            $pdo->rollBack();
            throw $e;
        }
    }

    public static function forUser($userId)
    {
        $stmt = Database::get()->prepare('SELECT o.*, t.total FROM orders o JOIN order_totals t ON t.order_id = o.id WHERE o.user_id = ? ORDER BY o.id DESC');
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
