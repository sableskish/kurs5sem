<?php
class User
{
    public static function create($name, $email, $password)
    {
        $stmt = Database::get()->prepare('INSERT INTO users (name, email, password_hash) VALUES (?, ?, ?)');
        $stmt->execute([$name, $email, password_hash($password, PASSWORD_DEFAULT)]);
        return Database::get()->lastInsertId();
    }

    public static function findByEmail($email)
    {
        $stmt = Database::get()->prepare('SELECT * FROM users WHERE email = ?');
        $stmt->execute([$email]);
        return $stmt->fetch();
    }

    public static function find($id)
    {
        $stmt = Database::get()->prepare('SELECT id, name, email, bonus FROM users WHERE id = ?');
        $stmt->execute([$id]);
        return $stmt->fetch();
    }
}
