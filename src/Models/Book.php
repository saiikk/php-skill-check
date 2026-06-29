<?php

namespace App\Models;

use PDO;

class Book extends Model
{
    protected static function table(): string
    {
        return 'books';
    }

    public static function all(): array
    {
        $sql = "SELECT books.*, categories.name AS category_name
                FROM " . static::table() .
            " JOIN categories ON categories.id = books.category_id
                ORDER BY books.id DESC";
        return db()->query($sql)->fetchAll();
    }

    public static function find(int $id): ?array
    {
        $stmt = self::db()->prepare("SELECT * FROM " . static::table() . " WHERE id = :id ");

        $stmt->execute([':id' => $id]);

        return $stmt->fetch() ?: null;
    }

    public static function create(array $data): void
    {
        $stmt = self::db()->prepare(
            "INSERT INTO " . static::table() . " (title, author, category_id, price) VALUES (:title, :author, :category_id, :price)"
        );

        $stmt->execute($data);
    }

    public static function update(int $id, array $data): void
    {
        $stmt = self::db()->prepare(
            "UPDATE " . static::table() .
                " SET title = :title,
            author = :author,
            category_id = :category_id,
            price = :price
            WHERE id = :id"
        );

        $stmt->execute([
            ':id' => $id,
            ':title' => $data['title'],
            ':author' => $data['author'],
            ':category_id' => $data['category_id'],
            ':price' => $data['price'],
        ]);
    }

    /**
     * ★応用課題: 削除
     * ヒント: DELETE FROM books WHERE id = ? を prepare()/execute()。
     */
    public static function delete(int $id): void
    {
        $pdo = db();

        $stmt = self::db()->prepare("DELETE FROM " . static::table() . " WHERE id = :id");

        $stmt->execute([':id' => $id]);
    }
}
