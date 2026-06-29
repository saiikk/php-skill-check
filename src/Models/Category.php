<?php

namespace App\Models;

use PDO;

class Category
{
    protected static function table(): string
    {
        return 'categories';
    }
    /** カテゴリを全件取得する */
    public static function all(): array
    {
        $stmt = db()->query("SELECT * FROM " . static::table() . " ORDER BY id");
        return $stmt->fetchAll();
    }
}
