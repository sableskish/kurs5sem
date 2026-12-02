<?php
class Product
{
    public static function all($categoryId = 0, $search = '', $sort = '', $priceFrom = 0, $priceTo = 0)
    {
        $sql = 'SELECT p.*, c.name AS category FROM products p JOIN categories c ON c.id = p.category_id WHERE 1 = 1';
        $params = [];
        if ($categoryId > 0) {
            $sql .= ' AND p.category_id = ?';
            $params[] = $categoryId;
        }
        if ($search !== '') {
            $sql .= ' AND (p.name LIKE ? OR p.brand LIKE ?)';
            $params[] = '%' . $search . '%';
            $params[] = '%' . $search . '%';
        }
        if ($priceFrom > 0) {
            $sql .= ' AND p.price >= ?';
            $params[] = $priceFrom;
        }
        if ($priceTo > 0) {
            $sql .= ' AND p.price <= ?';
            $params[] = $priceTo;
        }
        $orders = ['price_asc' => 'p.price ASC', 'price_desc' => 'p.price DESC', 'name' => 'p.name ASC'];
        $sql .= ' ORDER BY ' . ($orders[$sort] ?? 'p.id');
        $stmt = Database::get()->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public static function find($id)
    {
        $stmt = Database::get()->prepare('SELECT p.*, c.name AS category FROM products p JOIN categories c ON c.id = p.category_id WHERE p.id = ?');
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public static function categories()
    {
        return Database::get()->query('SELECT * FROM categories ORDER BY id')->fetchAll();
    }

    public static function latest($count)
    {
        $stmt = Database::get()->prepare('SELECT * FROM products ORDER BY id DESC LIMIT ?');
        $stmt->bindValue(1, $count, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public static function similar($categoryId, $productId, $count)
    {
        $stmt = Database::get()->prepare('SELECT * FROM products WHERE category_id = ? AND id != ? ORDER BY id LIMIT ?');
        $stmt->bindValue(1, $categoryId, PDO::PARAM_INT);
        $stmt->bindValue(2, $productId, PDO::PARAM_INT);
        $stmt->bindValue(3, $count, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }
}
