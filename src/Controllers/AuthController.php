<?php

namespace App\Controllers;

use App\Models\User;

class AuthController
{
    public function showLogin(): void
    {
        view('auth/login');
    }

    public function showRegister(): void
    {
        view('auth/register');
    }

    public function login(): void
    {
        $email = trim($_POST['email'] ?? '');
        $password = trim($_POST['password'] ?? '');

        $user = User::attemptLogin($email, $password);

        if ($user) {
            $_SESSION['user_id'] = $user['id'];
            header('Location: /?page=index');
            exit;
        }

        header('Location: /?page=login&error=1');
        exit;
    }

    public function register(): void
    {
        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $password = trim($_POST['password'] ?? '');

        if ($email === '' || $password === '') {
            header('Location: /?page=register&error=empty');
            exit;
        }

        User::create($name, $email, $password);;

        header('Location: /?page=login&created=1');
        exit;
    }

    public function logout(): void
    {
        session_destroy();
        header('Location: /?page=login');
        exit;
    }
}
