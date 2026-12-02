<?php
class Favorite
{
    public static function has($userId, $productId)
    {
        $stmt = Database::get()->prepare('SELECT 1 FROM favorites WHERE user_id = ? AND product_id = ?');
        $stmt->execute([$userId, $productId]);
        return (bool)$stmt->fetch();
    }

    public static function toggle($userId, $productId)
    {
        if (self::has($userId, $productId)) {
            $stmt = Database::get()->prepare('DELETE FROM favorites WHERE user_id = ? AND product_id = ?');
            $stmt->execute([$userId, $productId]);
            return false;
        }
        $stmt = Database::get()->prepare('INSERT INTO favorites (user_id, product_id) VALUES (?, ?)');
        $stmt->execute([$userId, $productId]);
        return true;
    }

    public static function forUser($userId)
    {
        $stmt = Database::get()->prepare('SELECT p.*, c.name AS category FROM favorites f JOIN products p ON p.id = f.product_id JOIN categories c ON c.id = p.category_id WHERE f.user_id = ? ORDER BY f.id DESC');
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    }
}
