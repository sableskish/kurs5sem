<?php
class Order
{
    const BONUS_PERCENT = 5;
    const BONUS_LIMIT = 30;

    public static function total($cart)
    {
        $total = 0;
        foreach ($cart as $productId => $quantity) {
            $product = Product::find($productId);
            if ($product) {
                $total += $product['price'] * $quantity;
            }
        }
        return $total;
    }

    public static function maxBonus($total, $balance)
    {
        return min($balance, intdiv($total * self::BONUS_LIMIT, 100));
    }

    public static function create($userId, $address, $phone, $cart, $useBonus = false)
    {
        $pdo = Database::get();
        $pdo->beginTransaction();
        try {
            $total = 0;
            $products = [];
            foreach ($cart as $productId => $quantity) {
                $product = Product::find($productId);
                if (!$product) {
                    throw new Exception('Товар не найден');
                }
                if ($product['stock'] < $quantity) {
                    throw new Exception('Недостаточно товара: ' . $product['name']);
                }
                $products[$productId] = $product;
                $total += $product['price'] * $quantity;
            }

            $stmt = $pdo->prepare('SELECT bonus FROM users WHERE id = ?');
            $stmt->execute([$userId]);
            $balance = (int)$stmt->fetchColumn();
            $used = $useBonus ? self::maxBonus($total, $balance) : 0;
            $earned = intdiv(($total - $used) * self::BONUS_PERCENT, 100);

            $stmt = $pdo->prepare('INSERT INTO orders (user_id, address, phone, bonus_used, bonus_earned) VALUES (?, ?, ?, ?, ?)');
            $stmt->execute([$userId, $address, $phone, $used, $earned]);
            $orderId = $pdo->lastInsertId();

            $item = $pdo->prepare('INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)');
            foreach ($cart as $productId => $quantity) {
                $item->execute([$orderId, $productId, $quantity, $products[$productId]['price']]);
            }

            $stmt = $pdo->prepare('UPDATE users SET bonus = bonus - ? + ? WHERE id = ?');
            $stmt->execute([$used, $earned, $userId]);

            $pdo->commit();
            return $orderId;
        } catch (Exception $e) {
            $pdo->rollBack();
            throw $e;
        }
    }

    public static function forUser($userId)
    {
        $stmt = Database::get()->prepare('SELECT o.*, t.total, (t.total - o.bonus_used) AS payable FROM orders o JOIN order_totals t ON t.order_id = o.id WHERE o.user_id = ? ORDER BY o.id DESC');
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
