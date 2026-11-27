<?php
class Product
{
    public static function all()
    {
        return Database::get()->query('SELECT * FROM products ORDER BY id')->fetchAll();
    }
}
