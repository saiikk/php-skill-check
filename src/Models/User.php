<?php

namespace App\Models;

class User
{
    public static function create($name, $email, $password): void
    {
        $hash = password_hash($password, PASSWORD_DEFAULT);

        $stmt = db()->prepare("
        INSERT INTO users (name, email, password)
        VALUES (:name, :email, :password)
    ");

        $stmt->execute([
            ':name' => $name,
            ':email' => $email,
            ':password' => $hash
        ]);
    }

    public static function attemptLogin($email, $password): ?array
    {
        $stmt = db()->prepare("SELECT * FROM users WHERE email = :email");
        $stmt->execute([':email' => $email]);

        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            return $user;
        }

        return null;
    }
}
